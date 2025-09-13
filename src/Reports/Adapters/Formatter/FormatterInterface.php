<?php

namespace Reports\Adapters\Formatter;

use Reports\Domain\DTO\ProcessedData;

interface FormatterInterface
{
    /**
     * @param ProcessedData $data
     * @return string
     */
    public function formatter(ProcessedData $data): string;
}