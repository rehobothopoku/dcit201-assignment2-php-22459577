<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 4- Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            // A bare | would start a new column
            $cells[] = str_replace('|', '\|', (string) $value);
        }
        return '| ' . implode(' | ', $cells) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}