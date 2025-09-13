<?php

namespace Reports\Domain\Processing;

use Reports\Adapters\Processing\ProcessingInterface;
use Reports\Domain\DTO\AggregatedData;
use Reports\Domain\DTO\ProcessedData;

class DetailedProcessing implements ProcessingInterface
{
    public function processing(AggregatedData $input): ProcessedData
    {
        $detail = $input->data['detail'] ?? [];
        $kpi = $input->data['kpi'] ?? [];

        if (is_array($detail) && !empty($detail)) {
            $data = [
                'headers' => ['month','income'],
                'rows' => array_map(
                    fn($r) => [
                        'month' => (string)($r['month']  ?? ''),
                        'income' => $r['income'] ?? null,
                    ],
                    $detail
                ),
                'meta' => [
                    'roi' => $kpi['roi']    ?? null,
                    'margin' => $kpi['margin'] ?? null,
                ],
            ];

            return new ProcessedData($data, false);
        }

        return new ProcessedData(['kpi' => $kpi], false);
    }
}