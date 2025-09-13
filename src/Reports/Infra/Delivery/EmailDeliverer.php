<?php

namespace Reports\Infra\Delivery;

use Reports\Adapters\Delivery\DelivererInterface;
use Reports\Domain\DTO\ReportContent;
use InvalidArgumentException;

class EmailDeliverer implements DelivererInterface
{
    /**
     * @param ReportContent $content
     * @param array $options
     * @return void
     */
    public function deliver(ReportContent $content, array $options = []): void
    {
        //proceso de enviar a EMAIL
        echo "enviado a email";
    }
}