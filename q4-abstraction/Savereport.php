<?php

declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q4 abstraction
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/../output';

    if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
        throw new RuntimeException("Failed to create output directory: {$outputDir}");
    }

    $content = $e->export($rows);
    $extension = ltrim($e->getFileExtension(), '.');
    $filePath = $outputDir . '/' . $basename . '.' . $extension;

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Failed to write report to: {$filePath}");
    }

    return "output/{$basename}.{$extension}";
}