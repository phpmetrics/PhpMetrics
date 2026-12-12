<?php
namespace Test\Hal\Metric\System\Changes;

use Hal\Application\Config\Config;
use Hal\Metric\Metrics;
use Hal\Metric\System\Changes\GitChanges;

/**
 * @group git
 */
class GitChangesAnalyzedFilesTest extends \PHPUnit\Framework\TestCase
{
    /** @var string */
    private $repository;

    protected function setUp(): void
    {
        $this->repository = sys_get_temp_dir() . '/phpmetrics-git-' . uniqid();
        mkdir($this->repository . '/src', 0777, true);
        mkdir($this->repository . '/tests', 0777, true);

        $this->git('init -q');
        $this->git('config user.email dev@example.com');
        $this->git('config user.name Dev');
        $this->git('config commit.gpgsign false');

        for ($i = 1; $i <= 3; $i++) {
            file_put_contents($this->repository . '/src/A.php', "<?php // $i\n");
            file_put_contents($this->repository . '/tests/ATest.php', "<?php // $i\n");
            $this->git('add -A');
            $this->git(sprintf('commit -q -m %d', $i));
        }
        // commit touching only an excluded file
        file_put_contents($this->repository . '/tests/ATest.php', "<?php // last\n");
        $this->git('commit -q -am excluded-only');
    }

    protected function tearDown(): void
    {
        shell_exec(sprintf('rm -rf %s', escapeshellarg($this->repository)));
    }


    public function testOnlyAnalyzedFilesAreCounted(): void
    {
        $metrics = $this->calculate($this->config());

        $this->assertTrue($metrics->has('src/A.php'));
        $this->assertEquals(3, $metrics->get('src/A.php')->get('gitChanges'));
        $this->assertFalse($metrics->has('tests/ATest.php'));
        $this->assertEquals(3, $metrics->get('git')->get('authors')['Dev']['commits']);
    }

    private function calculate(Config $config): Metrics
    {
        $metrics = new Metrics();
        (new GitChanges($config, [$this->repository . '/src/A.php']))->calculate($metrics);

        return $metrics;
    }

    private function config(): Config
    {
        $config = new Config();
        $config->set('git', 'git');

        return $config;
    }

    private function git(string $arguments): void
    {
        shell_exec(sprintf('cd %s && git %s 2>&1', escapeshellarg($this->repository), $arguments));
    }
}
