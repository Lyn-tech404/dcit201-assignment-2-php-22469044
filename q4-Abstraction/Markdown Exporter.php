//Name: Aillyn Obeng Ansong - ID: 22469044
<?php

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}\n\n";
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separatorRow = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . $headerRow . "\n" . $separatorRow;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . "*";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
