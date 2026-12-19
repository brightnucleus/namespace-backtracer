<?php

/**
 * Bright Nucleus Namespace Backtracer.
 *
 * Get the namespace of the calling object.
 *
 * @package   BrightNucleus\NamespaceBacktracer
 * @author    Alain Schlesser <alain.schlesser@gmail.com>
 * @license   MIT
 * @link      https://www.brightnucleus.com/
 * @copyright 2016 Alain Schlesser, Bright Nucleus
 */

namespace BrightNucleus\NamespaceBacktracer;

use BrightNucleus\NamespaceBacktracer\Tests\Caller;
use PHPUnit\Framework\TestCase;

use function BrightNucleus\NamespaceBacktracer\Tests\caller;

final class NamespaceBacktracerTraitTest extends TestCase
{
    use NamespaceBacktracerTrait;

    public function testNestedCallSkipsIgnoredClassesFunctionsAndInterfaces(): void
    {
        self::assertSame([Caller::class, __NAMESPACE__ . '\\Tests'], (new Caller())->run());
    }

    public function testNamespacedFunctionIsTheFirstVisibleCaller(): void
    {
        self::assertSame([__NAMESPACE__ . '\\Tests\\caller', __NAMESPACE__ . '\\Tests'], caller());
    }

    public function testGlobalFunctionUsesTheOverriddenFallback(): void
    {
        self::assertSame(['brightNucleusGlobalCaller', '<global>'], \brightNucleusGlobalCaller());
    }

    public function testSuppliedTraceUsesTheFirstClassAndIgnoresCallUserFuncByDefault(): void
    {
        $frames = [
            ['function' => 'call_user_func'],
            ['class' => 'Example\Module\First', 'function' => 'run'],
            ['class' => 'Example\Second', 'function' => 'run'],
        ];

        self::assertSame('Example\Module\First', $this->getCaller($frames));
        self::assertSame('Example\Module', $this->getCallingNamespace($frames));
    }

    public function testGlobalFunctionInASuppliedTraceUsesTheDefaultFallback(): void
    {
        $frames = [['function' => 'strlen']];

        self::assertSame('strlen', $this->getCaller($frames));
        self::assertSame('(global)', $this->getCallingNamespace($frames));
    }

    public function testEmptyAndFullyIgnoredTracesHaveNoCaller(): void
    {
        foreach ([[], [['function' => 'call_user_func']]] as $frames) {
            self::assertSame('', $this->getCaller($frames));
            self::assertSame('(global)', $this->getCallingNamespace($frames));
        }
    }
}
