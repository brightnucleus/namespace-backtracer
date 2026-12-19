<?php

declare(strict_types=1);

namespace BrightNucleus\NamespaceBacktracer\Tests\Tracing;

interface Forwarder
{
    public function relay(): array;
}
