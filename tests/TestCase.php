<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure the application treats the environment as 'testing'
        app()->instance('env', 'testing');

        config([
            'session.driver' => 'array',
            'mail.default' => 'array',
            'queue.default' => 'sync',
            'cache.default' => 'array',
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
    }
}
