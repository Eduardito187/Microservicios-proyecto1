<?php

namespace Reports\Domain\Processing;

use Reports\Domain\DTO\AggregatedData;
use Reports\Domain\DTO\ProcessedData;

interface ProcessingStrategy
{
    /**
     * @param AggregatedData $input
     * @return ProcessedData
     */
    public function process(AggregatedData $input): ProcessedData;
}