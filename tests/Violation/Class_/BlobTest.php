<?php

namespace Test\Hal\Violation\Class_;

use Hal\Metric\ClassMetric;
use Hal\Violation\Class_\Blob;
use Hal\Violation\Violations;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @group violation
 */
class BlobTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @dataProvider provideExamples
     */
    #[DataProvider('provideExamples')]
    public function testGlobIsFound($expected, $nbMethodsPublic, $lcom, array $externals): void
    {
        $class = $this->getMockBuilder(ClassMetric::class)->disableOriginalConstructor()->getMock();

        $violations = new Violations();
        $class->method('get')->willReturnCallback(function ($param) use (
            $violations,
            $nbMethodsPublic,
            $lcom,
            $externals
        ) {
            switch ($param) {
                case 'nbMethodsPublic':
                    return $nbMethodsPublic;
                case 'lcom':
                    return $lcom;
                case 'externals':
                    return $externals;
                case 'violations':
                    return $violations;
            }
        });

        $object = new Blob();
        $object->apply($class);
        $this->assertEquals($expected, $class->get('violations')->count());
    }

    public static function provideExamples()
    {
        return [
            [1, 9, 3, range('A', 'J')],
            [0, 9, 3, range('A', 'E')],
            [0, 9, 1.4, range('A', 'J')],
            [0, 3, 3, range('A', 'J')],
            'same class used many times' => [0, 9, 3, array_fill(0, 10, 'A')],
            'repeated classes, 7 distinct' => [0, 9, 3, array_merge(range('A', 'G'), range('A', 'G'))],
            'repeated classes, 8 distinct' => [1, 9, 3, array_merge(range('A', 'H'), range('A', 'H'))],
        ];
    }
}
