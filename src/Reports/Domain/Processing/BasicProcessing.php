<?php
// src/Reports/Domain/Processing/BasicProcessing.php
namespace Reports\Domain\Processing;

use Reports\Adapters\Processing\ProcessingInterface;
use Reports\Domain\DTO\AggregatedData;
use Reports\Domain\DTO\ProcessedData;

class BasicProcessing implements ProcessingInterface
{
    /**
     * @param AggregatedData $input
     * @return ProcessedData
     */
    public function processing(AggregatedData $input): ProcessedData
    {
        $utility = $input->data['utility'] ?? null;
        $income = $input->data['income']  ?? null;
        $kpi = $input->data['kpi']     ?? [];
        $roi = $kpi['roi']    ?? null;
        $margin = $kpi['margin'] ?? null;
        $data = [
            'headers' => ['utility','income','roi','margin'],
            'rows'    => [[
                'utility' => $utility,
                'income'  => $income,
                'roi'     => $roi,
                'margin'  => $margin,
            ]],
            'meta'    => [
                'utility' => $utility,
                'income'  => $income,
                'roi'     => $roi,
                'margin'  => $margin,
            ],
        ];

        return new ProcessedData($data, false);
    }
}