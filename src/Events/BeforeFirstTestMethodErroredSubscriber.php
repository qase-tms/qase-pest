<?php

declare(strict_types=1);

namespace Qase\PestReporter\Events;

use PHPUnit\Event\Test\BeforeFirstTestMethodErrored;
use PHPUnit\Event\Test\BeforeFirstTestMethodErroredSubscriber as PHPUnitSubscriber;
use Qase\PestReporter\QaseReporter;
use Qase\PestReporter\StatusDetector;

final class BeforeFirstTestMethodErroredSubscriber implements PHPUnitSubscriber
{
    public function __construct(private readonly QaseReporter $reporter)
    {
    }

    public function notify(BeforeFirstTestMethodErrored $event): void
    {
        $throwable = $event->throwable();

        $this->reporter->failTestClass(
            $event->testClassName(),
            $event->calledMethod()->methodName(),
            StatusDetector::getStatusForFailure($throwable),
            $throwable->message(),
            $throwable->asString(),
        );
    }
}
