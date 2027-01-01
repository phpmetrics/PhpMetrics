<?php

namespace Hal\Report\Json;

use Hal\Component\Json\JsonEncoder;
use Hal\Application\Config\Config;
use Hal\Component\Output\Output;
use Hal\Metric\Consolidated;
use Hal\Metric\Metrics;
use Hal\Report\SummaryProvider;

class SummaryReporter
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @var Output
     */
    private $output;

    /**
     * @param Config $config
     * @param Output $output
     */
    public function __construct(Config $config, Output $output)
    {
        $this->config = $config;
        $this->output = $output;
    }

    public function generate(Metrics $metrics)
    {
        // "--quiet" silences the terminal, which the Output already handles. It must
        // not skip writing the file the user explicitly asked for.
        $logFile = $this->config->get('report-summary-json');
        if (!$logFile) {
            return;
        }
        if (!file_exists(dirname($logFile)) || !is_writable(dirname($logFile))) {
            throw new \RuntimeException('You don\'t have permissions to write JSON report in ' . $logFile);
        }

        $summaryWriter = new SummaryWriter($metrics, new Consolidated($metrics), $this->config);
        file_put_contents($logFile, JsonEncoder::encode($summaryWriter->getReport()));
    }
}
