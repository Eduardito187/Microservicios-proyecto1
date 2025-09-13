<?php

namespace Reports\Adapters\Processing;

use Reports\Domain\UserType;

interface ProcessingResolverInterface
{
    /**
     * @param UserType $user
     * @return ProcessingInterface
     */
    public function processingResolver(UserType $user): ProcessingInterface;
}