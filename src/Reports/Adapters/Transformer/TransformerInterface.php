<?php

namespace Reports\Adapters\Transformer;

use Reports\Domain\DTO\ReportContent;

interface TransformerInterface
{
    /**
     * @param ReportContent $content
     * @return ReportContent
     */
    public function transform(ReportContent $content): ReportContent;
}