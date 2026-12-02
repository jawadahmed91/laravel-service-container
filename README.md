# Laravel Service Container

Use contextual binding to give one Laravel service an inventory log channel while the rest of the application keeps its default logger.

## Run the example tests

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use Laravel 13 on PHP 8.3+ with an existing inventory update action. Add this entry to the `channels` array in `config/logging.php`. Give the application permission to write to its log directory.

   ~~~php
   'inventory' => [
       'driver' => 'daily',
       'path' => storage_path('logs/inventory.log'),
       'level' => 'info',
       'days' => 14,
   ],
   ~~~

2. Copy `StockAdjustmentLogger.php` to `app/Services/StockAdjustmentLogger.php` and change its namespace to `App\Services`. Laravel includes the PSR logger interface through its dependencies.
3. In `app/Providers/AppServiceProvider.php`, import `App\Services\StockAdjustmentLogger`, `Illuminate\Log\LogManager`, and `Psr\Log\LoggerInterface`. Add the contextual binding to the existing `register()` method.

   ~~~php
   $this->app->when(StockAdjustmentLogger::class)
       ->needs(LoggerInterface::class)
       ->give(fn ($app) => $app->make(LogManager::class)->channel('inventory'));
   ~~~

4. Inject `StockAdjustmentLogger $stockLog` into the controller that handles your existing authenticated inventory route. After authorizing and successfully committing the stock update, call `$stockLog->record($product->id, $appliedDelta);`. Use the delta from the committed update rather than the raw request.
5. Run `php artisan config:clear` locally and perform a test adjustment. Check the dated `storage/logs/inventory-*.log` file for the product ID and applied delta. Confirm a normal `Log::info()` entry still goes to the default channel.
6. Copy `StockAdjustmentLoggerTest.php` into `tests/Unit/StockAdjustmentLoggerTest.php`, update the service import, and run `php artisan test --filter=StockAdjustmentLoggerTest`.

[Laravel contextual binding documentation](https://laravel.com/docs/13.x/container#contextual-binding)
