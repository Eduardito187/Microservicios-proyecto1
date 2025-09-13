<?php

namespace Reports\Infra\Processing;

use Reports\Adapters\Processing\ProcessingResolverInterface;
use Reports\Domain\Processing\EncryptedProcessing;
use Reports\Domain\Processing\DetailedProcessing;
use Reports\Domain\Processing\BasicProcessing;
use Reports\Domain\UserType;

class ProcessingResolver implements ProcessingResolverInterface
{
    /**
     * @param UserType $user
     * @return BasicProcessing|DetailedProcessing|EncryptedProcessing
     */
    public function processingResolver(UserType $user): BasicProcessing|DetailedProcessing|EncryptedProcessing
    {
        return match ($user) {
            UserType::EJECUTIVO => new BasicProcessing(),
            UserType::ANALISTA => new DetailedProcessing(),
            UserType::AUDITOR => new EncryptedProcessing(),
        };
    }
}