<?php

namespace Reports\Adapters\Delivery;

use Reports\Domain\DTO\ReportContent;

interface DelivererInterface
{
    /**
     * @param ReportContent $content
     * @param array $options
     * @return void
     */
    public function deliver(ReportContent $content, array $options = []): void;
}