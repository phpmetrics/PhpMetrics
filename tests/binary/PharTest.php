<?php
namespace Test\Binary;

use PHPUnit\Framework\Attributes\Group;
use Polyfill\TestCaseCompatible;

/**
 * @group binary
 */
#[Group('binary')]
class PharTest extends \PHPUnit\Framework\TestCase
{

    use TestCaseCompatible;

    private $phar;

    public function setUp(): void
    {
        parent::setUp();
        $this->phar = __DIR__ . '/../../releases/phpmetrics.phar';
    }

    /**
     * The phar is built against a pinned composer platform (see
     * artifacts/phar/Makefile), so the bundled parser does not depend on the
     * PHP version of the build machine. It must be the same major as a composer
     * install, otherwise the phar reports different metrics (#551).
     *
     * The pin is 7.4, the lowest PHP version branch 5 supports, so it must not
     * hold the phar back to a release predating the syntax we claim to parse:
     * ArgPlaceholder lands in 5.9, the first one covering both PHP 8.5 and 8.6.
     */
    public function testPharBundlesPhpParser5(): void
    {
        $root = 'phar://' . realpath($this->phar);
        $manifest = $root . '/vendor/composer/installed.php';
        $this->assertFileExists($manifest);

        $installed = include $manifest;

        $this->assertArrayHasKey('nikic/php-parser', $installed['versions']);
        $this->assertStringStartsWith('5.', $installed['versions']['nikic/php-parser']['version']);
        $this->assertFileExists($root . '/vendor/nikic/php-parser/lib/PhpParser/Node/Expr/BinaryOp/Pipe.php');
        $this->assertFileExists($root . '/vendor/nikic/php-parser/lib/PhpParser/Node/ArgPlaceholder.php');
    }

    /**
     * End to end counterpart of the assertion above: the syntax fixtures the
     * unit tests parse through ParserFactoryBridge must also go through the
     * phar, whose vendor tree is resolved by a separate composer run.
     */
    public function testPharParsesTheWholeSyntaxDataset(): void
    {
        $command = sprintf(
            '%s --exclude="" %s 2>&1',
            escapeshellarg($this->phar),
            escapeshellarg(__DIR__ . '/../Component/Ast/dataset')
        );

        $output = shell_exec($command);

        $this->assertStringNotContainsString('Cannot parse', $output);
        $this->assertStringContainsString('LOC', $output);
    }

    public function testICanRunPhar(): void
    {
        $command = sprintf('%s --version', $this->phar);
        $r = shell_exec($command);
        $this->assertStringContainsString('PhpMetrics', $r);
    }

    public function testICanProvideOneDirectoryToParse(): void
    {
        $command = sprintf('%s --exclude="" %s 2>&1', $this->phar, __DIR__ . '/examples/1');
        $r = shell_exec($command);
        $this->assertStringContainsString('Object oriented programming', $r);
        $this->assertStringContainsString('LOC', $r);
        $this->assertMatchesRegularExpression('!Classes\s+2!', $r);
    }

    public function testICanProvideMultipleDirectoriesToParse(): void
    {
        $command = sprintf(
            '%s --exclude="" %s,%s  2>&1',
            $this->phar,
            __DIR__ . '/examples/1',
            __DIR__ . '/examples/2'
        );
        $r = shell_exec($command);
        $this->assertStringContainsString('Object oriented programming', $r);
        $this->assertStringContainsString('LOC', $r);
        $this->assertMatchesRegularExpression('!Classes\s+4!', $r);
    }

    public function testHtmlReportIsSelfContainedAndGeneratedWithoutWarnings(): void
    {
        $destination = sys_get_temp_dir() . '/phpmetrics-phar-report-' . uniqid('', true);
        $command = sprintf(
            '%s --exclude="" --report-html=%s %s 2>&1',
            escapeshellarg($this->phar),
            escapeshellarg($destination),
            escapeshellarg(__DIR__ . '/examples/namespaces')
        );

        $output = shell_exec($command);
        $index = file_get_contents($destination . '/index.html');
        $classes = file_get_contents($destination . '/classes.js');

        $this->assertStringNotContainsString('PHP Warning', $output);
        $this->assertStringNotContainsString('Cannot parse', $output);
        $this->assertStringContainsString('Example\\\\One\\\\First', $classes);
        $this->assertStringContainsString('src="images/phpmetrics-maintenability.png"', $index);
        $this->assertStringNotContainsString('src="http://www.phpmetrics.org', $index);
        $this->assertFileExists($destination . '/images/phpmetrics-maintenability.png');
        $this->assertFileExists($destination . '/favicon.ico');
    }
}
