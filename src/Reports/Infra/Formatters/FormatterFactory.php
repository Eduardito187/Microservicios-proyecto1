<?php

namespace Reports\Infra\Formatters;

use Reports\Adapters\Formatter\FormatterFactoryInterface;
use Reports\Adapters\Formatter\FormatterInterface;
use Reports\Domain\ReportFormat;

class FormatterFactory implements FormatterFactoryInterface
{
    /**
     * @param ReportFormat $format
     * @return CsvFormatter|ExcelFormatter|PdfFormatter
     */
    public function formatterFactory(ReportFormat $format): FormatterInterface
    {
        return match ($format) {
            ReportFormat::CSV => new CsvFormatter(),
            ReportFormat::PDF => new PdfFormatter(),
            ReportFormat::EXCEL => new ExcelFormatter(),
            default => throw new \InvalidArgumentException('Formato no valido.'),
        };
    }
}