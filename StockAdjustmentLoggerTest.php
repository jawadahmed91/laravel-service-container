<?php

declare(strict_types=1);

use Illuminate\Container\Container;
use LaravelExamples\ServiceContainer\StockAdjustmentLogger;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class StockAdjustmentLoggerTest extends TestCase
{
    public function test_only_the_selected_consumer_receives_the_specialized_channel(): void
    {
        $container = new Container();
        $default = $this->createMock(LoggerInterface::class);
        $inventory = $this->createMock(LoggerInterface::class);
        $default->expects(self::never())->method('info');
        $inventory->expects(self::once())->method('info')
            ->with('Stock adjusted.', ['product_id' => 42, 'delta' => -3]);

        $container->instance(LoggerInterface::class, $default);
        $container->when(StockAdjustmentLogger::class)
            ->needs(LoggerInterface::class)
            ->give(static fn () => $inventory);

        $container->make(StockAdjustmentLogger::class)->record(42, -3);
        self::assertSame($default, $container->make(LoggerInterface::class));
    }
}
