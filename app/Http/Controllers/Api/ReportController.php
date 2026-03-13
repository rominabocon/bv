<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Claude\ReportNarrativeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class ReportController extends Controller
{
    public function generate(Request $request, ReportNarrativeService $service)
    {
        $data = $request->validate([
            'client_id' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['string'],
            'format' => ['nullable', 'string'],
        ]);

        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end = Carbon::parse($data['end_date'])->endOfDay();
        $report = $service->generateClientReport($data['client_id'], $start, $end);

        $sections = $data['sections'] ?? array_keys($report);
        $filtered = array_intersect_key($report, array_flip($sections));

        if ($request->wantsJson() || ($data['format'] ?? '') === 'json') {
            return JsonResource::make($filtered);
        }

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $section->addTitle('Client Report', 1);
        $section->addText("Reporting period: {$start->toDateString()} to {$end->toDateString()}");

        foreach ($filtered as $key => $content) {
            $title = str_replace('_', ' ', ucfirst($key));
            $section->addTitle($title, 2);
            $section->addText((string) $content);
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'report_');
        $filePath = $tempPath.'.docx';

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        $fileName = "report-{$data['client_id']}-{$start->toDateString()}-{$end->toDateString()}.docx";

        return response()->download($filePath, $fileName)->deleteFileAfterSend(true);
    }
}
