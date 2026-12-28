<?php

declare(strict_types=1);

// Name: Rosemary Adjei
// Student ID: 22491154
// Question: 4-Abstraction

interface Exportable{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable{
    public function stamp(string $date): string{
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string{
        return PHP_EOL . "Total Records: " . $count . PHP_EOL .
            $this->stamp($this->date);
    }
    final public function export(array $rows): string{
        if (empty($rows)) {
            return $this->title . PHP_EOL . $this->formatFooter(0);
        }
        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        $output .= $this->formatFooter(count($rows));
        return $output;
    }
}

class CsvExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{
        return $this->title . PHP_EOL . implode(",", $columns) . PHP_EOL;
    }
    protected function formatRow(array $row): string{
        return implode(",", array_values($row)) . PHP_EOL;
    }
    public function getFileExtension(): string{
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{
        $output = "# " . $this->title . PHP_EOL . PHP_EOL;
        $output .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |" . PHP_EOL;
        return $output;
    }
    protected function formatRow(array $row): string{
        return "| " . implode(" | ", array_values($row)) . " |" . PHP_EOL;
    }
    public function getFileExtension(): string{
        return "md";
    }
}

function saveReport(Exportable $exporter, array $rows, string $basename): string{
    $directory = __DIR__ . "/output";
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }
    $filename = $directory . "/" . $basename . "." . $exporter->getFileExtension();
    file_put_contents($filename, $exporter->export($rows));
    return $filename;
}


$rows = [
    ["Name" => "Rosemary", "Course" => "DCIT 201", "Score" => 85],
    ["Name" => "Ama", "Course" => "DCIT 203", "Score" => 78],
    ["Name" => "John", "Course" => "DCIT 207", "Score" => 90]
];

$csv = new CsvExporter("Student Report", "2026-12-28");
$markdown = new MarkdownExporter("Student Report", "2026-12-28");

// Display CSV report
echo "CSV REPORT" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL;

// Display Markdown report
echo "MARKDOWN REPORT" . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL;

// Save both reports
echo "Saved CSV: " . saveReport($csv, $rows, "student-report") . PHP_EOL;
echo "Saved Markdown: " . saveReport($markdown, $rows, "student-report") . PHP_EOL;

// Test abstract class
try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $e) {
    echo "Abstract class cannot be instantiated: " . $e->getMessage() . PHP_EOL;
}