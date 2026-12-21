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
use function BrightNucleus\NamespaceBacktracer\Tests\closureCaller;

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

    public function testClosureRetainsItsRuntimeNameAndDeclaringNamespace(): void
    {
        $caller = closureCaller();
        $name = (new \ReflectionFunction($caller))->getName();

        self::assertSame([$name, __NAMESPACE__ . '\\Tests'], $caller());
    }

    public function testNestedClosureUsesTheEnclosingCallableNamespace(): void
    {
        $frames = [['function' => '{closure:{closure:Example\Module\load():12}:13}']];
        self::assertSame('Example\Module', $this->getCallingNamespace($frames));

        $frames = [['function' => '{closure:Example\Module\Loader::load():12}']];
        self::assertSame('Example\Module', $this->getCallingNamespace($frames));
    }

    public function testFileScopedClosureUsesTheGlobalFallback(): void
    {
        $frames = [['function' => '{closure:C:\app\bootstrap.php:12}']];
        self::assertSame('(global)', $this->getCallingNamespace($frames));

        $frames = [['function' => '{closure:C:\app\bootstrap():12}']];
        self::assertSame('(global)', $this->getCallingNamespace($frames));
    }

    public function testAnonymousClassSourcePathIsExcludedFromTheNamespace(): void
    {
        $name = 'Example\Module\Base@anonymous' . "\0" . 'C:\app\bootstrap.php:12$0';
        $frames = [['class' => $name, 'function' => 'run']];

        self::assertSame($name, $this->getCaller($frames));
        self::assertSame('Example\Module', $this->getCallingNamespace($frames));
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
