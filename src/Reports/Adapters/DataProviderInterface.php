<?php

namespace Reports\Adapters;

use Reports\Domain\DTO\AggregatedData;

interface DataProviderInterface
{
    /**
     * @return AggregatedData
     */
    public function getAggregatedData(): AggregatedData;
}