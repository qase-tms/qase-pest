<?php

declare(strict_types=1);

namespace Qase\PestReporter\Events;

use PHPUnit\Event\Code\TestMethod;
use PHPUnit\Event\Test\MarkedIncomplete;
use PHPUnit\Event\Test\MarkedIncompleteSubscriber;
use Qase\PestReporter\QaseReporterInterface;
use Qase\PestReporter\StatusDetector;

final class TestMarkedIncompleteSubscriber implements MarkedIncompleteSubscriber
{
    private QaseReporterInterface $reporter;
    private bool $incompleteAsSkipped;

    public function __construct(QaseReporterInterface $reporter, bool $incompleteAsSkipped = false)
    {
        $this->reporter = $reporter;
        $this->incompleteAsSkipped = $incompleteAsSkipped;
    }

    public function notify(MarkedIncomplete $event): void
    {
        $test = $event->test();

        if (!($test instanceof TestMethod)) {
            return;
        }

        $throwable = $event->throwable();
        $status = $this->incompleteAsSkipped ? 'skipped' : StatusDetector::getStatusForFailure($throwable);

        $this->reporter->updateStatus($test, $status, $throwable->message(), $throwable->asString());
    }
}
