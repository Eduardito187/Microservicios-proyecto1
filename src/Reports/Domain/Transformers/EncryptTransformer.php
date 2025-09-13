<?php

namespace Reports\Domain\Transformers;

use Reports\Adapters\Transformer\TransformerInterface;
use Reports\Domain\DTO\ReportContent;

class EncryptTransformer implements TransformerInterface
{
    /**
     * @var string
     */
    protected $key;

    /**
     * Constructor
     * 
     * @param string $key
     */
    public function __construct(string $key = 'secret')
    {
        $this->key = $key;
    }

    /**
     * @param ReportContent $content
     * @return ReportContent
     */
    public function transform(ReportContent $content): ReportContent
    {
        $src = (string)($content->bytes ?? '');
        $key = (string)($options['key'] ?? '');

        if ($key !== '' && function_exists('openssl_encrypt')) {
            $iv  = substr(hash('sha256', $key, true), 0, 16);
            $enc = openssl_encrypt($src, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
            $content->bytes = $enc !== false ? $enc : $src;
            $content->filename .= '.enc';
        } else {
            $content->bytes = $src;
        }

        return $content;
    }
}