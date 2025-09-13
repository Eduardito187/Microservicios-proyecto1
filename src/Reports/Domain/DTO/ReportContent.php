<?php
namespace Reports\Domain\DTO;

class ReportContent
{
    /**
     * @var string
     */
    public $bytes;

    /**
     * @var string
     */
    public $mime;

    /**
     * @var string
     */
    public $filename;

    /**
     * @var bool
     */
    public $confidential;

    /**
     * @var array
     */
    public $meta;

    /**
     * Constructor
     * 
     * @param string $bytes
     * @param string $mime
     * @param string $filename
     * @param bool $confidential
     * @param array $meta
     */
    public function __construct(
        string $bytes,
        string $mime,
        string $filename,
        bool $confidential = false,
        array $meta = []
    ) {
        $this->bytes       = $bytes;
        $this->mime        = $mime;
        $this->filename    = $filename;
        $this->confidential= $confidential;
        $this->meta        = $meta;
    }

    /**
     * @param string $name
     * @return string|null
     */
    public function __get(string $name)
    {
        if ($name === 'body') return $this->bytes;
        trigger_error('Undefined property: '. __CLASS__ .'::$'. $name, E_USER_WARNING);

        return null;
    }

    /**
     * @param string $name
     * @param mixed $value
     * @return void
     */
    public function __set(string $name, $value): void
    {
        if ($name === 'body') {
            $this->bytes = (string)$value;
            return;
        }

        $this->$name = $value;
    }

    /**
     * @param string $bytes
     * @return ReportContent
     */
    public function withBytes(string $bytes): self
    {
        $c = clone $this;
        $c->bytes = $bytes;

        return $c;
    }
}