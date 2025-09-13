<?php

namespace Reports\Adapters\Processing;

use Reports\Domain\DTO\AggregatedData;
use Reports\Domain\DTO\ProcessedData;

interface ProcessingInterface
{
    /**
     * @param AggregatedData $input
     * @return ProcessedData
     */
    public function processing(AggregatedData $input): ProcessedData;
}