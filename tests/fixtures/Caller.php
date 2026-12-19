<?php

declare(strict_types=1);

namespace BrightNucleus\NamespaceBacktracer\Tests;

use BrightNucleus\NamespaceBacktracer\Tests\Tracing\Relay;

final class Caller
{
    public function run(): array
    {
        return (new Relay())->relay();
    }
}
