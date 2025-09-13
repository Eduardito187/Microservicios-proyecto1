<?php

namespace Reports\Domain\DTO;

use Reports\Domain\ReportFormat;
use Reports\Domain\UserType;

class ReportRequest
{
    /**
     * @var ReportFormat
     */
    public $format;

    /**
     * @var UserType
     */
    public $userType;

    /**
     * @var array
     */
    public $transformations;

    /**
     * @var string
     */
    public $deliveryChannel;

    /**
     * @var array
     */
    public $deliveryOptions;

    /**
     * Constructor
     * 
     * @param ReportFormat $format
     * @param UserType $userType
     * @param array $transformations
     * @param string $deliveryChannel
     * @param array $deliveryOptions
     */
    public function __construct(
        ReportFormat $format,
        UserType $userType,
        array $transformations,
        string $deliveryChannel,
        array $deliveryOptions = []
    ) {
        $this->format = $format;
        $this->userType = $userType;
        $this->transformations = $transformations;
        $this->deliveryChannel = $deliveryChannel;
        $this->deliveryOptions = $deliveryOptions;
    }
}