<?php

namespace App\Services;

use App\Models\Vote;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VoteExportService
{
    private const HEADERS = [
        'Nominee',
        'Category',
        'Edition',
        'Voter Name',
        'Voter Email',
        'Voter Phone',
        'Status',
        'Voted At',
    ];

    public function queryVotes(string $dateFrom, string $dateTo, ?int $categoryId): Collection
    {
        $from = Carbon::parse($dateFrom)->startOfDay();
        $to = Carbon::parse($dateTo)->endOfDay();

        return Vote::query()
            ->with(['nominee', 'category', 'edition'])
            ->whereBetween('created_at', [$from, $to])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('created_at')
            ->get();
    }

    public function download(string $format, string $dateFrom, string $dateTo, ?int $categoryId): StreamedResponse|BinaryFileResponse
    {
        $votes = $this->queryVotes($dateFrom, $dateTo, $categoryId);
        $timestamp = now()->format('Y-m-d_His');
        $baseName = "votes_{$timestamp}";

        return match ($format) {
            'xlsx' => $this->downloadExcel($votes, "{$baseName}.xlsx"),
            default => $this->downloadCsv($votes, "{$baseName}.csv"),
        };
    }

    private function downloadCsv(Collection $votes, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($votes) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, self::HEADERS);

            foreach ($votes as $vote) {
                fputcsv($handle, $this->rowValues($vote));
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function downloadExcel(Collection $votes, string $filename): BinaryFileResponse
    {
        $path = Storage::disk('local')->path('exports/'.$filename);

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $writer = new Writer(new Options);
        $writer->openToFile($path);
        $writer->addRow(Row::fromValues(self::HEADERS));

        foreach ($votes as $vote) {
            $writer->addRow(Row::fromValues($this->rowValues($vote)));
        }

        $writer->close();

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    private function rowValues(Vote $vote): array
    {
        return [
            $vote->nominee?->name ?? '',
            $vote->category?->name ?? '',
            $vote->edition?->year ?? '',
            $vote->voter_name ?? '',
            $vote->voter_email ?? '',
            $vote->voter_phone ?? '',
            $vote->status ?? '',
            $vote->created_at?->format('Y-m-d H:i:s') ?? '',
        ];
    }
}
