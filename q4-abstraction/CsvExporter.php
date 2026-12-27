<?php

declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q4 abstraction

final class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        $timestamp = $this->stamp($this->date);
        return $this->toCsvLine(["Total records: {$count}", $timestamp]);
    }

    private function toCsvLine(array $fields): string
    {
        $escaped = array_map(static function ($value): string {
            $str = (string) $value;
            $str = str_replace('"', '""', $str);
            return '"' . $str . '"';
        }, $fields);

        return implode(',', $escaped);
    }
}