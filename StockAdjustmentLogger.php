<?php

declare(strict_types=1);

namespace LaravelExamples\ServiceContainer;

use Psr\Log\LoggerInterface;

final readonly class StockAdjustmentLogger
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function record(int $productId, int $delta): void
    {
        $this->logger->info('Stock adjusted.', [
            'product_id' => $productId,
            'delta' => $delta,
        ]);
    }
}
