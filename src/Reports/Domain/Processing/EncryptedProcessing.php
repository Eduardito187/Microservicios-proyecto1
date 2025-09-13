<?php

namespace Reports\Domain\Processing;

use Reports\Adapters\Processing\ProcessingInterface;
use Reports\Domain\DTO\AggregatedData;
use Reports\Domain\DTO\ProcessedData;

class EncryptedProcessing implements ProcessingInterface
{
    /**
     * @param AggregatedData $input
     * @return ProcessedData
     */
    public function processing(AggregatedData $input): ProcessedData
    {
        $data = [
            'full' => $input->data,
            'nota' => 'Información sensible para auditoría',
        ];
        return new ProcessedData($data, true);
    }
}