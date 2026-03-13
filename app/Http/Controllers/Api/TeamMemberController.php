<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FreedcampTaskResource;
use App\Http\Resources\TeamMemberResource;
use App\Http\Resources\TimeEntryResource;
use App\Models\FreedcampTask;
use App\Models\TeamMember;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamMemberController extends Controller
{
    public function index(): JsonResource
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $members = TeamMember::query()
            ->where('is_active', true)
            ->get()
            ->map(function (TeamMember $member) use ($start, $end): TeamMember {
                $total = TimeEntry::query()
                    ->where('member_id', $member->id)
                    ->whereBetween('logged_at', [$start, $end])
                    ->count();

                $compliant = TimeEntry::query()
                    ->where('member_id', $member->id)
                    ->whereBetween('logged_at', [$start, $end])
                    ->where('sop_compliant', true)
                    ->count();

                $minutes = (int) TimeEntry::query()
                    ->where('member_id', $member->id)
                    ->whereBetween('logged_at', [$start, $end])
                    ->sum('duration_minutes');

                $tasksCompleted = FreedcampTask::query()
                    ->where('assignee_member_id', $member->id)
                    ->where('status', 'done')
                    ->whereBetween('completed_at', [$start, $end])
                    ->count();

                $member->setAttribute('sop_score', $total > 0 ? round(($compliant / $total) * 100, 2) : 0.0);
                $member->setAttribute('tasks_completed', $tasksCompleted);
                $member->setAttribute('hours_logged', round($minutes / 60, 2));

                return $member;
            });

        return TeamMemberResource::collection($members);
    }

    public function show(string $id): JsonResource
    {
        $member = TeamMember::query()->findOrFail($id);
        $from = Carbon::now()->subDays(30);
        $to = Carbon::now();

        $sopViolations = TimeEntryResource::collection(
            TimeEntry::query()
                ->where('member_id', $member->id)
                ->where(function ($query): void {
                    $query->where('sop_compliant', false)
                        ->orWhereNotNull('violation_types');
                })
                ->orderByDesc('logged_at')
                ->limit(50)
                ->get()
        );

        $timeHistory = TimeEntryResource::collection(
            TimeEntry::query()
                ->where('member_id', $member->id)
                ->orderByDesc('logged_at')
                ->limit(50)
                ->get()
        );

        $taskHistory = FreedcampTaskResource::collection(
            FreedcampTask::query()
                ->where('assignee_member_id', $member->id)
                ->orderByDesc('updated_at')
                ->limit(50)
                ->get()
        );

        $heatmapRows = TimeEntry::query()
            ->selectRaw('DATE(logged_at) as day, SUM(duration_minutes) as minutes')
            ->where('member_id', $member->id)
            ->whereBetween('logged_at', [$from, $to])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $heatmap = $heatmapRows->map(fn ($row) => [
            'day' => $row->day,
            'hours' => round(((int) $row->minutes) / 60, 2),
        ])->values();

        return JsonResource::make([
            'member' => new TeamMemberResource($member),
            'sop_violations' => $sopViolations,
            'time_entries' => $timeHistory,
            'task_history' => $taskHistory,
            'activity_heatmap' => $heatmap,
        ]);
    }

    public function update(Request $request, string $id): JsonResource
    {
        $member = TeamMember::query()->findOrFail($id);

        $data = $request->validate([
            'name' => ['sometimes', 'string'],
            'email' => ['sometimes', 'email'],
            'outlook_user_id' => ['nullable', 'string'],
            'freedcamp_user_id' => ['nullable', 'string'],
            'role' => ['sometimes', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $member->update($data);

        return new TeamMemberResource($member);
    }
}
