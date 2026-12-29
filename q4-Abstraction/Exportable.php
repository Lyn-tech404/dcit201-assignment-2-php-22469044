//Name: Aillyn Obeng Ansong - ID: 22469044
<?php

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
