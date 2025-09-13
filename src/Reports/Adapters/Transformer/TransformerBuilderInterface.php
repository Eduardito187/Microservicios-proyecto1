<?php

namespace Reports\Adapters\Transformer;

use Reports\Adapters\Transformer\TransformerInterface;

interface TransformerBuilderInterface
{
    /**
     * @param array $names
     * @param bool $forceEncrypt
     * @return TransformerInterface
     */
    public function builderTransform(array $names, bool $forceEncrypt = false): TransformerInterface;
}