<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;

class ChunkedPdfService
{
    /**
     * Generate a single PDF by rendering the data in chunks with DomPDF
     * and merging all chunk pages with FPDI/FPDF.
     */
    public function generate(
        Builder $query,
        string $view,
        array $extraData = [],
        int $chunkSize = 100,
        string $paper = 'a3',
        string $orientation = 'landscape'
    ): string {
        @set_time_limit(300);

        $total = (clone $query)->toBase()->count();
        $fpdi = new Fpdi($orientation === 'landscape' ? 'L' : 'P', 'mm', strtoupper($paper));

        $processed = 0;

        if ($total > 0) {
            $query->chunk($chunkSize, function ($barangs) use (
                &$processed,
                $fpdi,
                $view,
                $extraData,
                $paper,
                $orientation,
                $total
            ) {
                $count = $barangs->count();
                $isFirst = $processed === 0;
                $isLast = ($processed + $count) >= $total;

                $content = $this->renderChunk($view, array_merge($extraData, [
                    'barangs' => $barangs,
                    'startNumber' => $processed,
                    'showHeader' => $isFirst,
                    'showFooter' => $isLast,
                ]), $paper, $orientation);

                $this->appendPdf($fpdi, $content);

                $processed += $count;
                unset($content, $barangs);
                gc_collect_cycles();
            });
        } else {
            $content = $this->renderChunk($view, array_merge($extraData, [
                'barangs' => collect(),
                'startNumber' => 0,
                'showHeader' => true,
                'showFooter' => true,
            ]), $paper, $orientation);

            $this->appendPdf($fpdi, $content);
        }

        return $fpdi->Output('S');
    }

    protected function renderChunk(string $view, array $data, string $paper, string $orientation): string
    {
        $pdf = Pdf::loadView($view, $data)->setPaper($paper, $orientation);

        return $pdf->output();
    }

    protected function appendPdf(Fpdi $fpdi, string $pdfContent): void
    {
        $pageCount = $fpdi->setSourceFile(StreamReader::createByString($pdfContent));

        for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
            $templateId = $fpdi->importPage($pageNumber);
            $size = $fpdi->getTemplateSize($templateId);

            $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $fpdi->useTemplate($templateId, 0, 0, $size['width'], $size['height']);
        }
    }
}
