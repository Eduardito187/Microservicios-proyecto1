<?php

namespace Reports\Infra\Formatters;

use Reports\Infra\Formatters\Traits\Tabulate;
use Reports\Adapters\Formatter\FormatterInterface;
use Reports\Domain\DTO\ProcessedData;

class CsvFormatter implements FormatterInterface
{
    use Tabulate;

    /**
     * @var string
     */
    private $delimiter = ',';

    /**
     * @var string
     */
    private $enclosure = '"';

    /**
     * @param ProcessedData $data
     * @return string
     */
    public function formatter(ProcessedData $data): string
    {
        [$headers, $rows] = $this->normalize($data->data);

        if (!$headers && !$rows) return '';

        $fh = fopen('php://temp', 'r+');
        fputcsv($fh, $headers, $this->delimiter, $this->enclosure);

        foreach ($rows as $row) {
            $line = [];

            foreach ($headers as $h) {
                $line[] = $this->stringParser($row[$h] ?? null);
            }

            fputcsv($fh, $line, $this->delimiter, $this->enclosure);
        }

        rewind($fh);

        return (string)stream_get_contents($fh);
    }
}