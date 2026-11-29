<?php

namespace Test\Hal\Component\Ast;

use Hal\Metric\ClassMetric;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Test\Hal\PhpUnit\WithAnalyzer;

#[Group('ast')]
class SupportedVersionTest extends TestCase
{
    use WithAnalyzer;

    /**
     * @dataProvider providesCases
     */
    #[DataProvider('providesCases')]
    public function testClassForPhpVersionIsCorrectlyParsed($filename, $classname, array $expected): void
    {
        $metrics = $this->analyze([__DIR__ . '/dataset/' . $filename . '.php']);

        /** @var ClassMetric $class */
        $class = $metrics->get($classname);
        $this->assertInstanceOf(ClassMetric::class, $class);
        foreach ($expected as $key => $value) {
            $this->assertEquals($value, $class->get($key), "[PHP $filename] Class $classname metric $key does not match expected value");
        }
    }

    public static function providesCases()
    {
        // for php < 7.0, the class is not supported
        if (version_compare(PHP_VERSION, '7.0.0', '<')) {
            return [];
        }

        $cases = [];
        if (version_compare(PHP_VERSION, '7.0.0', '>=')) {
            $cases['php7.1.void'] = ['php7.1.void', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 1]];
        }
        if (version_compare(PHP_VERSION, '7.2.0', '>=')) {
            $cases['php7.2.trailcomma'] = ['php7.2.trailcomma', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 2]];
        }
        if (version_compare(PHP_VERSION, '7.3.0', '>=')) {
            $cases['php7.3.heredoc'] = ['php7.3.heredoc', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 2]];
        }
        if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
            $cases['php7.4.typedprop'] = ['php7.4.typedprop', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 1]];
        }
        if (version_compare(PHP_VERSION, '8.0.0', '>=')) {
            $cases['php8.0.uniontype'] = ['php8.0.uniontype', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 1]];
        }
        if (version_compare(PHP_VERSION, '8.1.0', '>=')) {
            $cases['php8.1.readonlyproperty'] = ['php8.1.readonlyproperty', 'Foo', ['nbMethods' => 0, 'number_operands_unique' => 2]];
        }
        if (version_compare(PHP_VERSION, '8.2.0', '>=')) {
            $cases['php8.2.truetype'] = ['php8.2.truetype', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 1]];
        }
        if (version_compare(PHP_VERSION, '8.3.0', '>=')) {
            $cases['php8.3.jsonconst'] = ['php8.3.jsonconst', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 1]];
        }
        if (version_compare(PHP_VERSION, '8.4.0', '>=')) {
            $cases['php8.4.propertyhook'] = ['php8.4.propertyhook', 'Foo', ['nbMethods' => 0, 'number_operands_unique' => 2]];
        }

        // Parsing 8.5 and 8.6 syntax does not require running on 8.5 or 8.6:
        // nikic/php-parser emulates the newer tokens on older runtimes. Only the
        // installed parser version matters, so probe the nodes it introduced
        // rather than PHP_VERSION.
        if (class_exists('PhpParser\Node\Expr\BinaryOp\Pipe')) {
            $cases['php8.5.pipe'] = ['php8.5.pipe', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 1]];
        }
        if (class_exists('PhpParser\Node\ArgPlaceholder')) {
            $cases['php8.6.partialapply'] = ['php8.6.partialapply', 'Foo', ['nbMethods' => 1, 'number_operands_unique' => 1]];
        }

        return $cases;
    }
}
