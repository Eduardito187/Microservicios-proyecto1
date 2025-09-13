<?php

namespace Reports\Domain\Transformers;

use Reports\Adapters\Transformer\TransformerInterface;
use Reports\Domain\DTO\ReportContent;

class CompressTransformer implements TransformerInterface
{
    /**
     * @param ReportContent $content
     * @return ReportContent
     */
    public function transform(ReportContent $content): ReportContent
    {
        if (str_starts_with($content->mime, 'application/pdf') || $content->mime === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
            return $content;
        }

        $src = (string)($content->bytes ?? '');
        $gz = gzencode($src, 6);

        if ($gz === false) return $content;

        $content->bytes = $gz;
        $content->filename .= '.gz';
        $content->mime = 'application/gzip';

        return $content;
    }
}