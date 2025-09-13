<?php

namespace Reports\Adapters\Formatter;

use Reports\Domain\ReportFormat;

interface FormatterFactoryInterface
{
    /**
     * @param ReportFormat $format
     * @return FormatterInterface
     */
    public function formatterFactory(ReportFormat $format): FormatterInterface;
}