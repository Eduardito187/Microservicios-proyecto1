<?php

require __DIR__ . '/vendor/autoload.php';

use Reports\Infra\Transformers\TransformerPipelineBuilder;
use Reports\Infra\Processing\ProcessingResolver;
use Reports\Infra\Formatters\FormatterFactory;
use Reports\Infra\Data\InMemoryDataProvider;
use Reports\Infra\Delivery\DelivererFactory;
use Reports\Domain\TransformationType;
use Reports\Domain\DTO\ReportRequest;
use Reports\Domain\ReportFormat;
use Reports\App\ReportService;
use Reports\Domain\UserType;

$provider = new InMemoryDataProvider([
    'utility' => 123456,
    'income' => 987654,
    'kpi' => ['roi' => 0.17, 'margin' => 0.22],
    'detail' => [
        ['month' => '2025-08', 'income' => 100],
        ['month' => '2025-09', 'income' => 120]
    ],
]);

$service = new ReportService(
    $provider,
    new ProcessingResolver(),
    new FormatterFactory(),
    new TransformerPipelineBuilder(),
    new DelivererFactory()
);

$outDir = __DIR__ . '/out';

if (!is_dir($outDir)) {
    @mkdir($outDir, 0775, true);
}

$req = new ReportRequest(
    format: ReportFormat::PDF,
    userType: UserType::ANALISTA,
    transformations: TransformationType::TRANSFORMATIONS_ENTITY,
    deliveryChannel: 'api',
    deliveryOptions: ['path' => $outDir]
);

$content = $service->handle($req);
echo "Generado: {$content->filename} ({$content->mime})\n";