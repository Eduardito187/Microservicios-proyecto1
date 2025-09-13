<?php

namespace Reports\Domain\Transformers;

use Reports\Adapters\Transformer\TransformerInterface;
use Reports\Domain\DTO\ReportContent;

class Pipeline implements TransformerInterface
{
    /**
     * @var array
     */
    protected $steps;

    /** 
     * @param array $steps
     */
    public function __construct(array $steps)
    {
        $this->steps = $steps;
    }

    /**
     * @param ReportContent $content
     * @return ReportContent
     */
    public function transform(ReportContent $content): ReportContent
    {
        $out = $content;

        foreach ($this->steps as $t) {
            $out = $t->transform($out);
        }

        return $out;
    }
}