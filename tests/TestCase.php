<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Disable Vite asset manifest lookup so tests run cleanly on a fresh clone.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }
}
