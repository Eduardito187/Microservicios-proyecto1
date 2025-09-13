<?php

namespace Reports\Adapters\Delivery;

interface DelivererFactoryInterface
{
    /**
     * @param string $channel
     * @return DelivererInterface
     */
    public function create(string $channel): DelivererInterface;
}