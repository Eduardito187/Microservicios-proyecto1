<?php

namespace Reports\Infra\Delivery;

use Reports\Adapters\Delivery\DelivererFactoryInterface;
use Reports\Adapters\Delivery\DelivererInterface;

class DelivererFactory implements DelivererFactoryInterface
{
    /**
     * @param string $channel
     * @return ApiDeliverer|EmailDeliverer|SharedFolderDeliverer
     */
    public function create(string $channel): DelivererInterface
    {
        return match (strtolower($channel)) {
            'email' => new EmailDeliverer(),
            'shared_folder' => new SharedFolderDeliverer(),
            'api' => new ApiDeliverer(),
            default => throw new \InvalidArgumentException("Canal no soportado: $channel"),
        };
    }
}