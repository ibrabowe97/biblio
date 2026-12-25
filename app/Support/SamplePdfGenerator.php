<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class SamplePdfGenerator
{
    /**
     * Generate a minimal valid multi-page PDF document for demo and testing purposes.
     */
    public static function ensureDemoPdf(string $relativePath = 'pdfs/demo-sample.pdf'): string
    {
        $disk = Storage::disk('local');

        if (! $disk->exists($relativePath)) {
            $disk->put($relativePath, self::buildMultiPagePdf([
                'BiblioHub - Document de demonstration (Page 1/3)',
                'Chapitre 1 : Decouverte de la bibliotheque numerique (Page 2/3)',
                'Chapitre 2 : Lecture, favoris et suivi de progression (Page 3/3)',
            ]));
        }

        return $relativePath;
    }

    /**
     * @param  list<string>  $pages
     */
    public static function buildMultiPagePdf(array $pages): string
    {
        $objects = [];

        // 1: Catalog, 2: Pages, 3: Font
        $pageObjectIds = [];
        $contentObjectIds = [];
        $nextId = 4;

        foreach ($pages as $index => $text) {
            $pageObjectIds[$index] = $nextId++;
            $contentObjectIds[$index] = $nextId++;
        }

        $kids = implode(' ', array_map(fn (int $id) => "{$id} 0 R", $pageObjectIds));
        $pageCount = count($pages);

        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = "<< /Type /Pages /Kids [{$kids}] /Count {$pageCount} >>";
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

        foreach ($pages as $index => $text) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
            $stream = "BT /F1 16 Tf 50 720 Td ({$escaped}) Tj ET";
            $length = strlen($stream);

            $pageId = $pageObjectIds[$index];
            $contentId = $contentObjectIds[$index];

            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = "<< /Length {$length} >>\nstream\n{$stream}\nendstream";
        }

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";

        foreach ($objects as $id => $body) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
