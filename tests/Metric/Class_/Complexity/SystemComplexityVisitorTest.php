<?php
namespace Test\Hal\Metric\Class_\Coupling;

use Hal\Component\Ast\ParserFactoryBridge;
use Hal\Component\Ast\ParserTraverserVisitorsAssigner;
use Hal\Metric\Class_\ClassEnumVisitor;
use Hal\Metric\Class_\Structural\SystemComplexityVisitor;
use Hal\Metric\Metrics;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\ParserFactory;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @group metric
 * @group complexity
 * @group defect
 */
class SystemComplexityVisitorTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @dataProvider provideExamples
     */
    #[DataProvider('provideExamples')]
    public function testLackOfCohesionOfMethodsIsWellCalculated($filename, $class, $rdc, $rsc, $rsysc): void
    {
        $metrics = new Metrics();

        $parser = (new ParserFactoryBridge())->create();
        $traverser = new \PhpParser\NodeTraverser();
        (new ParserTraverserVisitorsAssigner())->assign($traverser, [
            new NameResolver(),
            new ClassEnumVisitor($metrics),
            new SystemComplexityVisitor($metrics),
        ]);

        $code = file_get_contents($filename);
        $stmts = $parser->parse($code);
        $traverser->traverse($stmts);

        $this->assertSame($rdc, $metrics->get($class)->get('relativeDataComplexity'));
        $this->assertSame($rsc, $metrics->get($class)->get('relativeStructuralComplexity'));
        $this->assertSame($rsysc, $metrics->get($class)->get('relativeSystemComplexity'));
    }

    public static function provideExamples()
    {
        return [
            // foo(): fan-out 6, v = 3 params + 2 returns, DC = 5/7, SC = 36.
            // bar(): fan-out 0, v = 0, DC = 0, SC = 0. Averages over 2 methods.
            [ __DIR__ . '/../../examples/systemcomplexity1.php', 'A', 0.36, 18.0, 18.36],
            // one(): fan-out 1, v = 1 return, DC = 1/2, SC = 1.
            // two(): fan-out 1, v = 0, DC = 0, SC = 1. three(): all zero.
            [ __DIR__ . '/../../examples/systemcomplexity2.php', 'A', 0.17, 0.67, 0.83],
        ];
    }
}
