<?php

use App\Exceptions\Handler;
use App\Providers\AppServiceProvider;
use Illuminate\Broadcasting\BroadcastServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\ApplicationBuilder;
use Illuminate\Foundation\Configuration\Middleware;


$config = new ApplicationBuilder(new Application(dirname(__DIR__)))
    ->withKernels()
    ->withEvents()
    ->withProviders([
        AppServiceProvider::class,
        BroadcastServiceProvider::class,
    ], false)
    ->withMiddleware(function (Middleware $middleware) {
    })
    ->withCommands();
$app = $config->create();
$app->singleton(\Illuminate\Contracts\Debug\ExceptionHandler::class, Handler::class);

if ($app->runningInConsole()) {
    $app
        ->booted(function () {
            Blueprint::macro('marks', function () {
                $this->dateTime('created_at');
                $this->bigInteger('created_by')->nullable();
                $this->dateTime('updated_at')->nullable();
                $this->bigInteger('updated_by')->nullable();
            });
        });
} else {
    $config
        ->withRouting(
            channels: __DIR__ . '/../routes/channels.php',
            health: '/up',
            then: function () {
            }
        );
}
return $app;
