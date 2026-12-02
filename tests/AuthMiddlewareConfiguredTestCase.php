<?php

declare(strict_types=1);

namespace Tests;

use TiborSrc\A2A\Laravel\Http\AuthenticateA2A;

abstract class AuthMiddlewareConfiguredTestCase extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['config']->set('a2a.auth.enabled', true);
        $app['config']->set('a2a.auth.guard', 'web');
        $app['config']->set('a2a.middleware', [AuthenticateA2A::class]);
    }
}
