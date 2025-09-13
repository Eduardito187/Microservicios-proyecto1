<?php

namespace Reports\Infra\Data;

use Reports\Adapters\DataProviderInterface;
use Reports\Domain\DTO\AggregatedData;

class InMemoryDataProvider implements DataProviderInterface
{
    /**
     * @var array
     */
    private $source;

    /**
     * Constructor
     * 
     * @param array $source
     */
    public function __construct(array $source = []) {
        $this->source = $source;
    }

    /**
     * @return AggregatedData
     */
    public function getAggregatedData(): AggregatedData
    {
        return  new AggregatedData($this->source);
    }
}