<?php

use Illuminate\Foundation\Application;
use App\Console\Kernel;
use App\Exceptions\Handler;
use App\Http\Kernel as HttpKernel;

$app = new Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    Handler::class
);

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    HttpKernel::class
);

return $app;