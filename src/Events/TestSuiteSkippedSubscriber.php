<?php

declare(strict_types=1);

namespace Qase\PestReporter\Events;

use PHPUnit\Event\TestSuite\Skipped;
use PHPUnit\Event\TestSuite\SkippedSubscriber;
use Qase\PestReporter\QaseReporter;

final class TestSuiteSkippedSubscriber implements SkippedSubscriber
{
    public function __construct(private readonly QaseReporter $reporter)
    {
    }

    public function notify(Skipped $event): void
    {
        $this->reporter->skipTests($event->testSuite()->tests(), $event->message());
    }
}
