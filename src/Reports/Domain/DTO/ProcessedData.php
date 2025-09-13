<?php

namespace Reports\Domain\DTO;

class ProcessedData
{
    /**
     * @var array
     */
    public $data;

    /**
     * @var bool
     */
    public $confidential;

    /**
     * Constructor
     * 
     * @param array $data
     * @param bool $confidential
     */
    public function __construct(
        array $data,
        bool $confidential = false
    ) {
        $this->data = $data;
        $this->confidential = $confidential;
    }
}