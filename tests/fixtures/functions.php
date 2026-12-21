<?php

declare(strict_types=1);

namespace BrightNucleus\NamespaceBacktracer\Tests\Tracing {
    function forward(): array
    {
        return (new Probe())->trace();
    }
}

namespace BrightNucleus\NamespaceBacktracer\Tests {
    use function BrightNucleus\NamespaceBacktracer\Tests\Tracing\forward;

    function caller(): array
    {
        return forward();
    }

    function closureCaller(): \Closure
    {
        return static fn(): array => forward();
    }
}

namespace {
    use function BrightNucleus\NamespaceBacktracer\Tests\Tracing\forward;

    function brightNucleusGlobalCaller(): array
    {
        return forward();
    }
}
