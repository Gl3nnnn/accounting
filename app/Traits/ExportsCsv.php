<?php

namespace App\Traits;

use Symfony\Component\HttpFoundation\StreamedResponse;

trait ExportsCsv
{
    /**
     * Stream a CSV download for a given collection and headers.
     *
     * @param iterable $rows
     * @param array $headers
     * @param string $filename
     * @return StreamedResponse
     */
    protected function streamCsv(iterable $rows, array $headers, string $filename): StreamedResponse
    {
        $callback = function () use ($rows, $headers) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel compatibility
            fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));
            
            fputcsv($file, $headers);

            foreach ($rows as $row) {
                // Convert row to array if it's an object/Eloquent model
                $data = is_array($row) ? $row : $row->toArray();
                
                // If the row is an object, we might want to pick specific keys based on headers
                // But for now, we'll assume the rows are already prepared or we'll just values() them.
                fputcsv($file, array_values($data));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
