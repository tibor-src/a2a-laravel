<?php

declare(strict_types=1);

namespace Tests;

abstract class AuthEnabledTestCase extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['config']->set('a2a.auth.enabled', true);
        $app['config']->set('a2a.auth.guard', 'web');
    }
}
