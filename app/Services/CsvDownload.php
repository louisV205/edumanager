<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvDownload
{
    public static function make(string $filename, array $headings, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headings, $rows) {
            $output = fopen('php://output', 'wb');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $headings, escape: '');

            foreach ($rows as $row) {
                $cells = array_map(
                    fn ($value) => is_string($value) && preg_match('/^(?:\s*[=+\-@]|[\t\r\n])/u', $value)
                        ? "'".$value : $value,
                    $row,
                );
                fputcsv($output, $cells, escape: '');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
