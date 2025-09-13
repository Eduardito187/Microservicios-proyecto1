<?php

namespace Reports\Infra\Delivery;

use Reports\Adapters\Delivery\DelivererInterface;
use Reports\Domain\DTO\ReportContent;

class SharedFolderDeliverer implements DelivererInterface
{
    /**
     * @param ReportContent $content
     * @param array $options
     * @return void
     */
    public function deliver(ReportContent $content, array $options = []): void
    {
        $path = rtrim((string)$options['path'] ?? __DIR__, '/\\') . DIRECTORY_SEPARATOR . $content->filename;
        file_put_contents($path, (string)($content->bytes ?? ''));
    }
}