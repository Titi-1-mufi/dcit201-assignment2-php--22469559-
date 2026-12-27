<?php

declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q4 abstraction
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}