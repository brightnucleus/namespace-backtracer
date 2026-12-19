<?php

declare(strict_types=1);

namespace BrightNucleus\NamespaceBacktracer\Tests\Tracing;

use BrightNucleus\NamespaceBacktracer\NamespaceBacktracerClass;

final class Probe extends NamespaceBacktracerClass
{
    public function trace(): array
    {
        return [$this->getCaller(), $this->getCallingNamespace()];
    }

    protected function getIgnoredInterfaces(): array
    {
        return [NamespaceBacktracerClass::class, Forwarder::class];
    }

    protected function getIgnoredFunctions(): array
    {
        return [...parent::getIgnoredFunctions(), __NAMESPACE__ . '\\forward'];
    }

    protected function getGlobalNamespace(): string
    {
        return '<global>';
    }
}
