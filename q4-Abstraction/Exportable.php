<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
