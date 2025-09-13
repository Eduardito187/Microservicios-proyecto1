<?php
// src/Reports/Infra/Formatters/PdfFormatter.php
namespace Reports\Infra\Formatters;

use Reports\Adapters\Formatter\FormatterInterface;
use Reports\Domain\DTO\ProcessedData;
use Dompdf\Options;
use Dompdf\Dompdf;

class PdfFormatter implements FormatterInterface
{
    /**
     * @var string
     */
    private $title = "";

    /**
     * Constructor
     * 
     * @param mixed $title
     */
    public function __construct(?string $title = 'Reporte')
    {
        $this->title = $title;
    }

    /**
     * @param ProcessedData $data
     * @return string|null
     */
    public function formatter(ProcessedData $data): string
    {
        $payload = $data->data ?? [];
        $meta    = $payload['meta']    ?? [];
        $headers = $payload['headers'] ?? [];
        $rows    = $payload['rows']    ?? [];

        $html = $this->renderHtml($this->title, $meta, $headers, $rows);

        $opts = new Options();
        $opts->set('isRemoteEnabled', false);
        $opts->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($opts);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /**
     * @param string $title
     * @param array $meta
     * @param array $headers
     * @param array $rows
     * @return string
     */
    private function renderHtml(string $title, array $meta, array $headers, array $rows): string
    {
        $kpiHtml = $this->renderKpis($meta);
        $tableHtml = $this->renderTable($headers, $rows);

        return <<<HTML
            <!doctype html>
            <html lang="es">
                <head>
                    <meta charset="utf-8">
                    <title>{$this->escapeFormat($title)}</title>
                    <style>
                    @page { margin: 24mm 18mm; }
                    body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 12px; color: #222; }
                    h1 { font-size: 20px; margin: 0 0 12px 0; }
                    .muted { color: #666; font-size: 10px; }
                    .kpis { display: block; margin: 8px 0 14px; }
                    .kpi { display: inline-block; border: 1px solid #ddd; border-radius: 6px; padding: 8px 10px; margin: 4px 6px 0 0; }
                    .kpi .label { display:block; font-size:10px; color:#666; }
                    .kpi .val { font-size:14px; font-weight:600; }
                    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                    th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
                    th { background: #f6f6f6; font-weight: 600; }
                    tr:nth-child(even) td { background: #fbfbfb; }
                    .empty { border: 1px dashed #ccc; padding: 14px; margin-top: 12px; }
                    </style>
                </head>
                <body>
                    <h1>{$this->escapeFormat($title)}</h1>
                    <div class="muted">Generado automáticamente</div>
                    {$kpiHtml}
                    {$tableHtml}
                </body>
            </html>
        HTML;
    }

    /**
     * @param array $meta
     * @return string
     */
    private function renderKpis(array $meta): string
    {
        if (empty($meta)) return '';

        $items = [];

        $map = [
            'utility' => 'Utility',
            'income'  => 'Income',
            'roi'     => 'ROI',
            'margin'  => 'Margin',
        ];

        foreach ($map as $key => $label) {
            if (!array_key_exists($key, $meta)) continue;
            $val = $this->formatField($meta[$key], $key);
            $items[] = "<div class=\"kpi\"><span class=\"label\">{$this->escapeFormat($label)}</span><span class=\"val\">{$this->escapeFormat($val)}</span></div>";
        }

        foreach ($meta as $k => $v) {
            if (isset($map[$k])) continue;

            $val = is_scalar($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $items[] = "<div class=\"kpi\"><span class=\"label\">{$this->escapeFormat((string)$k)}</span><span class=\"val\">{$this->escapeFormat((string)$val)}</span></div>";
        }

        if (!$items) return '';
        return '<div class="kpis">'.implode('', $items).'</div>';
    }

    /**
     * @param array $headers
     * @param array $rows
     * @return string
     */
    private function renderTable(array $headers, array $rows): string
    {
        if (empty($headers)) {
            return '<div class="empty">No hay datos tabulares para mostrar.</div>';
        }

        $thead = '<tr>'.implode('', array_map(fn($h) => '<th>'.$this->escapeFormat((string)$h).'</th>', $headers)).'</tr>';

        $tbodyRows = [];
        foreach ($rows as $r) {
            $line = [];

            foreach ($headers as $h) {
                $line[] = '<td>'.$this->escapeFormat($this->cellVal($r, $h)).'</td>';
            }

            $tbodyRows[] = '<tr>'.implode('', $line).'</tr>';
        }
        $tbody = implode('', $tbodyRows);

        return "<table><thead>{$thead}</thead><tbody>{$tbody}</tbody></table>";
    }

    private function cellVal(array $row, string $header): string
    {
        if (array_key_exists($header, $row)) {
            return $this->formatField($row[$header], $header);
        }

        return (string)($row[$header] ?? '');
    }

    /**
     * @param mixed $val
     * @param string $key
     * @return bool|string
     */
    private function formatField(mixed $val, string $key): string
    {
        if ($val === null) return '';

        if (in_array($key, ['roi','margin'], true)) {
            if (is_numeric($val)) return number_format((float)$val * 100, 2, '.', ',').' %';
        }

        if (in_array($key, ['income','utility'], true)) {
            if (is_numeric($val)) return number_format((float)$val, 2, '.', ',');
        }

        return is_scalar($val) ? (string)$val : json_encode($val, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @param string $string
     * @return string
     */
    private function escapeFormat(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}