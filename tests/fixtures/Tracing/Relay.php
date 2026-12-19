<?php

declare(strict_types=1);

namespace BrightNucleus\NamespaceBacktracer\Tests\Tracing;

final class Relay implements Forwarder
{
    public function relay(): array
    {
        return forward();
    }
}
