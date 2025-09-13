<?php

namespace Reports\Domain\DTO;

class AggregatedData
{
    /**
     * @var array
     */
    public $data;

    /**
     * Constructor
     * 
     * @param array $data
     */
    public function __construct(array $data) {
        $this->data = $data;
    }
}