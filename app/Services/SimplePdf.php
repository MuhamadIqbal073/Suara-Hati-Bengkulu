<?php

namespace App\Services;

/**
 * Lightweight PDF generator for simple, dependency-free downloads.
 * Uses built-in PDF Type1 fonts so it works without an external package.
 */
class SimplePdf
{
    private array $pages = [];
    private float $width;
    private float $height;

    public function __construct(string $orientation = 'portrait')
    {
        $this->width = $orientation === 'landscape' ? 841.89 : 595.28;
        $this->height = $orientation === 'landscape' ? 595.28 : 841.89;
    }

    public function addPage(array $commands): void
    {
        $this->pages[] = implode("\n", $commands) . "\n";
    }

    public function download(string $filename)
    {
        $pdf = $this->build();
        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdf),
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function width(): float { return $this->width; }
    public function height(): float { return $this->height; }

    public static function text(array &$c, float $x, float $y, string $text, float $size = 9, bool $bold = false): void
    {
        $font = $bold ? 'F2' : 'F1';
        $text = self::encode($text);
        $c[] = "BT /{$font} {$size} Tf 1 0 0 1 " . self::n($x) . ' ' . self::n($y) . " Tm (" . self::escape($text) . ") Tj ET";
    }

    public static function line(array &$c, float $x1, float $y1, float $x2, float $y2): void
    {
        $c[] = self::n($x1) . ' ' . self::n($y1) . ' m ' . self::n($x2) . ' ' . self::n($y2) . " l S";
    }

    public static function fillColor(array &$c, float $r, float $g, float $b): void
    {
        $c[] = self::n($r) . ' ' . self::n($g) . ' ' . self::n($b) . ' rg';
    }

    public static function textColor(array &$c, float $r, float $g, float $b): void
    {
        $c[] = self::n($r) . ' ' . self::n($g) . ' ' . self::n($b) . ' rg';
    }

    public static function rect(array &$c, float $x, float $y, float $w, float $h, bool $fill = false): void
    {
        $c[] = self::n($x) . ' ' . self::n($y) . ' ' . self::n($w) . ' ' . self::n($h) . ' re ' . ($fill ? 'f' : 'S');
    }

    public static function wrap(string $text, int $maxChars): array
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
        if ($text === '') return [''];
        if (strlen($text) <= $maxChars) return [$text];
        $words = preg_split('/\s+/u', $text) ?: [$text];
        $lines = [];
        $line = '';
        foreach ($words as $word) {
            if (strlen($line) + strlen($word) + 1 <= $maxChars) {
                $line = $line === '' ? $word : $line . ' ' . $word;
            } else {
                if ($line !== '') $lines[] = $line;
                $line = substr($word, 0, $maxChars);
            }
        }
        if ($line !== '') $lines[] = $line;
        return array_slice($lines, 0, 3);
    }

    public static function trunc(string $text, int $maxChars): string
    {
        return strlen($text) <= $maxChars ? $text : substr($text, 0, max(1, $maxChars - 1)) . '…';
    }

    private function build(): string
    {
        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $pageRefs = [];
        $next = 5;

        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        foreach ($this->pages as $page) {
            $contentId = $next++;
            $pageId = $next++;
            $stream = $page;
            $objects[$contentId] = "<< /Length " . strlen($stream) . " >>\nstream\n{$stream}endstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$this->width} {$this->height}] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
            $pageRefs[] = $pageId . ' 0 R';
        }

        $objects[2] = '<< /Type /Pages /Count ' . count($pageRefs) . ' /Kids [' . implode(' ', $pageRefs) . '] >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];
        $maxId = max(array_keys($objects));
        for ($i = 1; $i <= $maxId; $i++) {
            if (!isset($objects[$i])) continue;
            $offsets[$i] = strlen($pdf);
            $pdf .= $i . " 0 obj\n" . $objects[$i] . "\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
        return $pdf;
    }

    private static function encode(string $text): string
    {
        $text = str_replace(["\r", "\n", "\t"], ' ', $text);
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $text);
        return $converted !== false ? $converted : preg_replace('/[^\x20-\x7E]/', '?', $text);
    }

    private static function escape(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    private static function n(float $number): string
    {
        return number_format($number, 2, '.', '');
    }
}
