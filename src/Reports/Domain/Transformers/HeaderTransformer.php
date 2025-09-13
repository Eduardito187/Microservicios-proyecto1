<?php

namespace Reports\Domain\Transformers;

use Reports\Adapters\Transformer\TransformerInterface;
use Reports\Domain\DTO\ReportContent;

class HeaderTransformer implements TransformerInterface
{
    /**
     * @var string
     */
    protected $header;

    /**
     * Constructor
     * 
     * @param string $header
     */
    public function __construct(string $header = 'FinanTech Solutions') {
        $this->header = $header;
    }

    /**
     * @param ReportContent $content
     * @return ReportContent
     */
    public function transform(ReportContent $content): ReportContent
    {
        $bytes = (string)($content->bytes ?? '');
        $header = "REPORTE\r\n";
        $content->bytes = $header . $bytes;

        return $content;
    }
}