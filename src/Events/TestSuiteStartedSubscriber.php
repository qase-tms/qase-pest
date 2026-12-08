<?php

declare(strict_types=1);

namespace Qase\PestReporter\Events;

use PHPUnit\Event\TestSuite\Started;
use PHPUnit\Event\TestSuite\StartedSubscriber;
use Qase\PestReporter\QaseReporter;

final class TestSuiteStartedSubscriber implements StartedSubscriber
{
    public function __construct(private readonly QaseReporter $reporter)
    {
    }

    public function notify(Started $event): void
    {
        $suite = $event->testSuite();

        if ($suite->isForTestClass()) {
            $this->reporter->registerTestClass($suite->name(), $suite->tests());
        }
    }
}
