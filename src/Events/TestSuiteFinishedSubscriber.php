<?php

declare(strict_types=1);

namespace Qase\PestReporter\Events;

use PHPUnit\Event\TestSuite\Finished;
use PHPUnit\Event\TestSuite\FinishedSubscriber;
use Qase\PestReporter\QaseReporter;

final class TestSuiteFinishedSubscriber implements FinishedSubscriber
{
    public function __construct(private readonly QaseReporter $reporter)
    {
    }

    public function notify(Finished $event): void
    {
        $suite = $event->testSuite();

        if ($suite->isForTestClass()) {
            $this->reporter->forgetTestClass($suite->name());
        }
    }
}
