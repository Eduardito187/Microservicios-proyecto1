<?php

namespace Reports\Domain\Transformers;

use Reports\Adapters\Transformer\TransformerInterface;
use Reports\Domain\DTO\ReportContent;

class WatermarkTransformer implements TransformerInterface
{
    /**
     * @var string
     */
    protected $mark;

    /**
     * Constructor
     * 
     * @param string $mark
     */
    public function __construct(string $mark = 'CONFIDENCIAL') {
        $this->mark = $mark;
    }

    /**
     * @param ReportContent $content
     * @return ReportContent
     */
    public function transform(ReportContent $content): ReportContent
    {
        $bytes = (string)($content->bytes ?? '');
        $watermark = "\r\n-- CONFIDENCIAL --";
        $content->bytes = $bytes . $watermark;

        return $content;
    }
}