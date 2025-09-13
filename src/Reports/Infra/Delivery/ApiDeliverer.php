<?php

namespace Reports\Infra\Delivery;

use Reports\Adapters\Delivery\DelivererInterface;
use Reports\Domain\DTO\ReportContent;

class ApiDeliverer implements DelivererInterface
{
    /**
     * @param ReportContent $content
     * @param array $options
     * @return void
     */
    public function deliver(ReportContent $content, array $options = []): void
    {
        //proceso de enviar a API
        echo "enviado a api";
    }
}