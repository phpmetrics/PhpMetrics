<?php

namespace Test\Hal\Component\Ast;

use Hal\Component\Ast\ParserFactoryBridge;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * Guards the parser resolution itself, upstream of any metric.
 *
 * SupportedVersionTest checks what the analyzer computes for each syntax, but
 * it guards its newest cases behind the node classes the parser ships, so an
 * outdated nikic/php-parser makes them vanish instead of fail. Here a parser
 * too old for the syntax we claim to support fails out loud.
 *
 * @group ast
 */
#[Group('ast')]
class ParserFactoryBridgeTest extends TestCase
{
    /**
     * @dataProvider providesDatasetFiles
     */
    #[DataProvider('providesDatasetFiles')]
    public function testDatasetIsParsedWithoutError($filename): void
    {
        $this->skipUnlessParser5IsInstalled();

        $parser = (new ParserFactoryBridge())->create();
        $statements = null;
        $error = null;

        try {
            $statements = $parser->parse(file_get_contents(__DIR__ . '/dataset/' . $filename));
        } catch (\PhpParser\Error $e) {
            $error = $e->getMessage();
        }

        $this->assertNull($error, sprintf(
            '%s is not parsed by the installed nikic/php-parser (%s). Its version is probably'
            . ' below the floor declared in composer.json.',
            $filename,
            (string) $error
        ));
        $this->assertNotEmpty($statements, sprintf('%s parsed to an empty statement list', $filename));
    }

    /**
     * The bridge asks for the newest version the installed library supports.
     * Below 8.5 that resolution silently downgrades every analysis of modern
     * code, which is what the composer.json floor prevents.
     */
    public function testResolvedTargetVersionCoversPhp85(): void
    {
        $this->skipUnlessParser5IsInstalled();

        $newest = \PhpParser\PhpVersion::getNewestSupported();

        $this->assertTrue(
            $newest->newerOrEqual(\PhpParser\PhpVersion::fromString('8.5')),
            'The installed nikic/php-parser supports no PHP version newer than 8.4'
        );
    }

    public static function providesDatasetFiles()
    {
        $cases = [];
        foreach (glob(__DIR__ . '/dataset/*.php') as $file) {
            $name = basename($file);
            $cases[$name] = [$name];
        }

        return $cases;
    }

    /**
     * Branches 3 and 4 are the only ones installable on a PHP 5.6 to 7.3 host,
     * and they know nothing about this syntax. Only branch 5 is held to it.
     *
     * Branch 4 backported createForNewestSupportedVersion() as a migration
     * shim, so only PhpParser\PhpVersion marks branch 5 apart.
     */
    private function skipUnlessParser5IsInstalled()
    {
        if (!class_exists('PhpParser\PhpVersion')) {
            $this->markTestSkipped('nikic/php-parser branch 3 or 4 is installed: modern syntax is out of its reach');
        }
    }
}
