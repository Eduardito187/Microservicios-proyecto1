<?php

namespace Reports\App;

use Reports\Adapters\Transformer\TransformerBuilderInterface;
use Reports\Adapters\Processing\ProcessingResolverInterface;
use Reports\Adapters\Formatter\FormatterFactoryInterface;
use Reports\Adapters\Delivery\DelivererFactoryInterface;
use Reports\Adapters\DataProviderInterface;
use Reports\Domain\DTO\AggregatedData;
use Reports\Domain\TransformationType;
use Reports\Domain\DTO\ReportContent;
use Reports\Domain\DTO\ReportRequest;

class ReportService
{
    const MIME_EXCEL = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'];

    /**
     * @var DataProviderInterface
     */
    private $dataProvider;

    /**
     * @var ProcessingResolverInterface
     */
    private $processingResolver;

    /**
     * @var FormatterFactoryInterface
     */
    private $formatterFactory;

    /**
     * @var TransformerBuilderInterface
     */
    private $transformBuilder;

    /**
     * @var DelivererFactoryInterface
     */
    private $delivererFactory;

    /**
     * Constructor
     * 
     * @param DataProviderInterface $dataProvider
     * @param ProcessingResolverInterface $processingResolver
     * @param FormatterFactoryInterface $formatterFactory
     * @param TransformerBuilderInterface $transformBuilder
     * @param DelivererFactoryInterface $delivererFactory
     */
    public function __construct(
        DataProviderInterface $dataProvider,
        ProcessingResolverInterface $processingResolver,
        FormatterFactoryInterface $formatterFactory,
        TransformerBuilderInterface $transformBuilder,
        DelivererFactoryInterface $delivererFactory
    ) {
        $this->dataProvider = $dataProvider;
        $this->processingResolver = $processingResolver;
        $this->formatterFactory = $formatterFactory;
        $this->transformBuilder = $transformBuilder;
        $this->delivererFactory = $delivererFactory;
    }

    /**
     * @param ReportRequest $req
     * @return ReportContent
     */
    public function handle(ReportRequest $req): ReportContent
    {
        $aggregatedData = $this->dataProvider->getAggregatedData();
        $aggregated = $aggregatedData instanceof AggregatedData ? $aggregatedData : new AggregatedData($aggregatedData);
        $strategy  = $this->processingResolver->processingResolver($req->userType);
        $processed = $strategy->processing($aggregated);
        $formatter = $this->formatterFactory->formatterFactory($req->format);
        $body = $formatter->formatter($processed);
        [$mime, $extension] = $this->guessMimeAndExt($req->format);
        $filename = $this->buildFilename('reporte', $extension);
        $content = new ReportContent(
            bytes: $body,
            mime: $mime,
            filename: $filename,
            confidential: $processed->confidential ?? false,
            meta: ['format' => $this->formatLabel($req->format),'generated_at' => date('c')]
        );

        $tx = $req->transformations;

        if (in_array($content->mime, self::MIME_EXCEL, true)) {
            $tx = array_values(array_diff($tx, TransformationType::TRANSFORMATIONS_COMPRESS));
        }

        $transformBuilder = $this->transformBuilder->builderTransform($tx, $content->confidential);
        $content = $transformBuilder->transform($content);
        $deliverer = $this->delivererFactory->create($req->deliveryChannel);
        $deliverer->deliver($content, $req->deliveryOptions);

        return $content;
    }

    /**
     * @param mixed $format
     * @return bool|string
     */
    private function formatLabel(mixed $format): string|bool
    {
        if ($format instanceof \UnitEnum) {
            return $format->name;
        }

        if ($format instanceof \BackedEnum) {
            return (string)$format->value;
        }

        if (is_string($format)) {
            return $format;
        }

        if (is_object($format) && method_exists($format, 'value')) {
            $value = $format->value();

            return is_scalar($value) ? (string)$value : json_encode($value);
        }

        return get_debug_type($format);
    }

    /**
     * @param mixed $format
     * @return string[]
     */
    private function guessMimeAndExt(mixed $format): array
    {
        $key = ($format instanceof \BackedEnum) ? strtolower((string)$format->value)
            : (($format instanceof \UnitEnum) ? strtolower($format->name)
            : (is_string($format) ? strtolower($format) : ''));

        $xlsxAvailable = class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class);

        return match ($key) {
            'csv' => ['text/csv; charset=UTF-8', 'csv'],
            'pdf' => ['application/pdf', 'pdf'],
            'excel' => $xlsxAvailable ? ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'xlsx'] : ['application/vnd.ms-excel', 'xls'],
            default => ['application/octet-stream', 'bin']
        };
    }

    /**
     * @param string $base
     * @param string $extension
     * @return string
     */
    private function buildFilename(string $base, string $extension): string
    {
        return sprintf('%s-%s.%s', $base, date('Ymd-His'), $extension);
    }
}