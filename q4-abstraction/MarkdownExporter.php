<?php

declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q4 abstraction

final class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";

        if ($columns === []) {
            return $heading;
        }

        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . "\n\n" . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(static fn($v): string => (string) $v, array_values($row));
        return '| ' . implode(' | ', $values) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        $timestamp = $this->stamp($this->date);
        return "\n_Records: {$count} — {$timestamp}_";
    }
}