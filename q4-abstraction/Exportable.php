<?php

declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q4 abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}