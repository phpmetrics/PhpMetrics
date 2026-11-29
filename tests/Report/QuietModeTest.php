<?php

namespace Test\Hal\Report;

use Hal\Application\Config\Config;
use Hal\Component\Output\TestOutput;
use Hal\Metric\ClassMetric;
use Hal\Metric\Metrics;
use Hal\Metric\ProjectMetric;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * "--quiet" silences the terminal. It must not skip the files the user asked for.
 *
 * @group reporter
 */
#[Group('reporter')]
class QuietModeTest extends TestCase
{
    /**
     * @dataProvider providesFileReporters
     */
    #[DataProvider('providesFileReporters')]
    public function testQuietModeStillWritesTheRequestedFile($reporterClass, $option): void
    {
        $destination = implode(DIRECTORY_SEPARATOR, [
            sys_get_temp_dir(),
            'phpmetrics-quiet' . uniqid('', true)
        ]);

        $config = new Config();
        $config->set('quiet', true);
        $config->set($option, $destination);
        $config->set('groups', []);

        $metrics = new Metrics();
        $class = new ClassMetric('Foo');
        $class->set('ccn', 1);
        $class->set('violations', []);
        $metrics->attach($class);

        // the summary report reads the project-wide inheritance depth
        $tree = new ProjectMetric('tree');
        $tree->set('depthOfInheritanceTree', 0);
        $metrics->attach($tree);

        $output = new TestOutput();
        $reporter = new $reporterClass($config, $output);
        $reporter->generate($metrics);

        $this->assertFileExists($destination);
        $this->assertEmpty($output->output);

        unlink($destination);
    }

    public static function providesFileReporters()
    {
        return [
            'json' => ['Hal\Report\Json\Reporter', 'report-json'],
            'summary json' => ['Hal\Report\Json\SummaryReporter', 'report-summary-json'],
            'csv' => ['Hal\Report\Csv\Reporter', 'report-csv'],
        ];
    }
}
