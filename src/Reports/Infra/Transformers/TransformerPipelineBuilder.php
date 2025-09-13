<?php

namespace Reports\Infra\Transformers;

use Reports\Adapters\Transformer\TransformerBuilderInterface;
use Reports\Adapters\Transformer\TransformerInterface;
use Reports\Domain\Transformers\WatermarkTransformer;
use Reports\Domain\Transformers\CompressTransformer;
use Reports\Domain\Transformers\EncryptTransformer;
use Reports\Domain\Transformers\HeaderTransformer;
use Reports\Domain\Transformers\Pipeline;

class TransformerPipelineBuilder implements TransformerBuilderInterface
{
    /**
     * @param array $names
     * @param bool $forceEncrypt
     * @return Pipeline
     */
    public function builderTransform(array $names, bool $forceEncrypt = false): TransformerInterface
    {
        $map = [
            'header' => fn() => new HeaderTransformer(),
            'watermark' => fn() => new WatermarkTransformer(),
            'encrypt' => fn() => new EncryptTransformer(),
            'compress' => fn() => new CompressTransformer(),
        ];
        $steps = [];

        foreach ($names as $n) {
            $n = strtolower($n);

            if (isset($map[$n])) $steps[] = $map[$n]();
        }

        if ($forceEncrypt && !in_array('encrypt', array_map('strtolower', $names), true)) {
            $steps[] = new EncryptTransformer();
        }

        return new Pipeline($steps);
    }
}