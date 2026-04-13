<?php

namespace App\Foundation\Bootstrap;

use Illuminate\Contracts\Foundation\Application;

class HandleExceptions extends \Illuminate\Foundation\Bootstrap\HandleExceptions
{
    /**
     * Bootstrap the exception handling for the application without reporting
     * PHP deprecations from older framework dependencies on PHP 8.4.
     */
    public function bootstrap(Application $app)
    {
        parent::bootstrap($app);

        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }

    /**
     * Ignore deprecation notices so they do not trigger the deprecations logger
     * during local bootstrap on unsupported PHP/runtime combinations.
     *
     * @param  int  $level
     * @param  string  $message
     * @param  string  $file
     * @param  int  $line
     * @param  array  $context
     * @return void
     */
    public function handleError($level, $message, $file = '', $line = 0, $context = [])
    {
        if ($this->isDeprecation($level)) {
            return;
        }

        parent::handleError($level, $message, $file, $line, $context);
    }
}
