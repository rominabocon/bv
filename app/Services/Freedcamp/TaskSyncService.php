<?php

namespace App\Services\Freedcamp;

use App\Models\Client;
use App\Models\FreedcampTask;
use App\Models\TeamMember;
use App\Services\Config\ApiConfigService;
use App\Services\Sync\SyncBaseService;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TaskSyncService extends SyncBaseService
{
    private const VALID_CODES = ['DEV', 'FIX', 'QA', 'SUP', 'OPS', 'DOC', 'PM', 'MT'];
    private static array $seenTaskIds = [];

    public function __construct(
        private readonly FreedcampApiClient $client,
        private readonly ApiConfigService $config
    ) {
    }

    /**
     * @return array<int, array{id: string, name: string, client_name: string|null}>
     */
    public function syncProjects(): array
    {
        $payload = $this->client->get('/projects');
        $groups = $payload['data'] ?? $payload['projects'] ?? [];

        return $this->extractProjectsFromGroups($groups);
    }

    public function syncTasks(string $projectId, Carbon $since, ?string $clientId = null): int
    {
        $payload = $this->client->get('/tasks', ['project_id' => $projectId, 'since' => $since->toDateString()]);
        $tasks = $payload['data'] ?? $payload['tasks'] ?? [];
        $processed = 0;

        foreach ($tasks as $task) {
            if (!is_array($task)) {
                continue;
            }

            $taskId = (string) Arr::get($task, 'id');

            if ($taskId === '') {
                continue;
            }

            if (isset(self::$seenTaskIds[$taskId])) {
                continue;
            }

            self::$seenTaskIds[$taskId] = true;

            $title = (string) Arr::get($task, 'title', '');
            $status = $this->mapStatus((string) Arr::get($task, 'status', 'open'));
            $assigneeId = $this->mapAssigneeId($task);

            FreedcampTask::query()->updateOrCreate(
                ['freedcamp_task_id' => $taskId],
                [
                    'id' => (string) Str::uuid(),
                    'project_id' => $projectId,
                    'client_id' => $clientId,
                    'assignee_member_id' => $assigneeId,
                    'title' => $title,
                    'status' => $status,
                    'due_date' => Arr::get($task, 'due_date'),
                    'completed_at' => Arr::get($task, 'completed_at'),
                    'naming_convention_valid' => $this->isNamingConventionValid($title),
                    'time_logged_minutes' => (int) Arr::get($task, 'time_logged_minutes', 0),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $processed++;
        }

        return $processed;
    }

    public function syncAllProjects(Carbon $since): array
    {
        self::$seenTaskIds = [];
        $effectiveSince = $this->getLastSyncTime('freedcamp_tasks') ?? Carbon::now()->subDays(7);
        $projects = collect($this->syncProjects());

        if ($projects->isEmpty()) {
            Log::warning('No projects returned from Freedcamp API.');

            return [];
        }

        $clientsByName = Client::query()
            ->pluck('id', 'name')
            ->mapWithKeys(fn ($id, $name) => [mb_strtolower((string) $name) => $id])
            ->all();

        $results = [];

        $projects->chunk(10)->each(function ($chunk) use (&$results, $effectiveSince, $clientsByName): void {
            foreach ($chunk as $project) {
                $clientId = $this->resolveClientId($project['client_name'] ?? null, $clientsByName);

                try {
                    $count = $this->syncTasks($project['id'], $effectiveSince, $clientId);
                } catch (\Exception $e) {
                    Log::warning("Skipping project {$project['id']} - " . $e->getMessage());

                    continue;
                }

                usleep(250000);

                $results[] = [
                    'project_id' => $project['id'],
                    'project_name' => $project['name'] ?? '',
                    'client_id' => $clientId,
                    'tasks_synced' => $count,
                ];
            }
        });

        return $results;
    }

    /**
     * Match a Freedcamp project's client_name to a Client record.
     * Tries exact match first, then substring contains.
     *
     * @param array<string, string> $clientsByName lowercased client name => client ID
     */
    private function resolveClientId(?string $clientName, array $clientsByName): ?string
    {
        if ($clientName === null || $clientName === '') {
            return null;
        }

        $needle = mb_strtolower(trim($clientName));

        if (isset($clientsByName[$needle])) {
            return $clientsByName[$needle];
        }

        foreach ($clientsByName as $name => $id) {
            if (str_contains($name, $needle) || str_contains($needle, $name)) {
                return $id;
            }
        }

        return null;
    }

    private function isNamingConventionValid(string $title): bool
    {
        return (bool) preg_match('/^\d{2}-\d{2}-\d{4} - ('.implode('|', self::VALID_CODES).'):\s+.+$/', $title);
    }

    private function mapStatus(string $status): string
    {
        $normalized = strtolower($status);

        return match ($normalized) {
            'on_hold', 'hold', 'paused' => 'on_hold',
            'in_progress', 'in progress', 'progress' => 'in_progress',
            'qa', 'quality' => 'qa',
            'done', 'completed', 'complete' => 'done',
            default => 'open',
        };
    }

    private function mapAssigneeId(array $task): ?string
    {
        $freedcampId = Arr::get($task, 'assignee_id')
            ?? Arr::get($task, 'assigned_to')
            ?? Arr::get($task, 'assignee');

        if ($freedcampId === null || $freedcampId === '') {
            return null;
        }

        return TeamMember::query()
            ->where('freedcamp_user_id', $freedcampId)
            ->value('id');
    }

    /**
     * @param mixed $groups
     * @return array<int, array{id: string, name: string, client_name: string|null}>
     */
    private function extractProjectsFromGroups($groups): array
    {
        $projects = [];

        foreach (is_array($groups) ? $groups : [] as $group) {
            if (!is_array($group)) {
                continue;
            }

            $groupProjects = $group['projects'] ?? $group['data'] ?? $group;

            if (!is_array($groupProjects)) {
                continue;
            }

            foreach ($groupProjects as $projectKey => $project) {
                $projectId = '';
                $name = '';

                if (is_array($project)) {
                    $projectId = (string) (Arr::get($project, 'id')
                        ?? Arr::get($project, 'project_id')
                        ?? (is_string($projectKey) ? $projectKey : ''));
                    $name = (string) Arr::get($project, 'title', Arr::get($project, 'name', ''));
                } elseif (is_string($project)) {
                    $projectId = is_string($projectKey) ? $projectKey : '';
                    $name = $project;
                }

                if ($projectId === '') {
                    continue;
                }

                [$clientName] = array_pad(explode(' - ', $name), 2, null);

                $projects[] = [
                    'id' => $projectId,
                    'name' => $name,
                    'client_name' => $clientName,
                ];
            }
        }

        return collect($projects)
            ->filter(fn (array $project) => $project['id'] !== '')
            ->values()
            ->all();
    }
}
