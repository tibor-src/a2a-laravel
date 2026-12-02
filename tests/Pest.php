<?php

declare(strict_types=1);

use Tests\AuthEnabledTestCase;
use Tests\AuthMiddlewareConfiguredTestCase;
use Tests\Doubles\EchoAgent;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');
pest()->extend(AuthEnabledTestCase::class)->in('AuthEnabled');
pest()->extend(AuthMiddlewareConfiguredTestCase::class)->in('AuthConfigured');

afterEach(function (): void {
    EchoAgent::$onStream = null;
});
