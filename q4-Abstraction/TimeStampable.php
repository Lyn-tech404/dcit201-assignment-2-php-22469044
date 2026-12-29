<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}
