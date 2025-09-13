<?php

namespace Reports\Infra\Formatters;

use Reports\Adapters\Formatter\FormatterInterface;
use Reports\Infra\Formatters\Traits\Tabulate;
use Reports\Domain\DTO\ProcessedData;

class ExcelFormatter implements FormatterInterface
{
    use Tabulate;

    /**
     * @param ProcessedData $data
     * @return string
     */
    public function formatter(ProcessedData $data): string
    {
        [$headers, $rows] = $this->normalize($data->data);

        if (class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            foreach ($headers as $i => $h) {
                $sheet->setCellValueByColumnAndRow($i + 1, 1, $h);
            }

            $r = 2;

            foreach ($rows as $row) {
                foreach ($headers as $i => $h) {
                    $sheet->setCellValueByColumnAndRow($i + 1, $r, $this->stringParser($row[$h] ?? null));
                }

                $r++;
            }

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            ob_start();
            $writer->save('php://output');

            return (string)ob_get_clean();
        }

        return $this->excelXml2003($headers, $rows);
    }

    /**
     * @param array $headers
     * @param array $rows
     * @return string
     */
    private function excelXml2003(array $headers, array $rows): string
    {
        $xml = [];
        $xml[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml[] = '<?mso-application progid="Excel.Sheet"?>';
        $xml[] = '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $xml[] = '<Worksheet ss:Name="Reporte"><Table>';
        $xml[] = '<Row>';

        foreach ($headers as $h) {
            $xml[] = '<Cell><Data ss:Type="String">'.htmlspecialchars((string)$h, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</Data></Cell>';
        }

        $xml[] = '</Row>';

        foreach ($rows as $row) {
            $xml[] = '<Row>';
            foreach ($headers as $h) {
                $val = $this->stringParser($row[$h] ?? null);
                $type = is_numeric($val) ? 'Number' : 'String';
                $xml[] = '<Cell><Data ss:Type="'.$type.'">'.htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</Data></Cell>';
            }
            $xml[] = '</Row>';
        }

        $xml[] = '</Table></Worksheet></Workbook>';
        return implode('', $xml);
    }
}