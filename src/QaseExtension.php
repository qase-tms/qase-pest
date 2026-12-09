<?php

declare(strict_types=1);

namespace Qase\PestReporter;

use PHPUnit\Runner\Extension\Extension;
use PHPUnit\Runner\Extension\Facade;
use PHPUnit\Runner\Extension\ParameterCollection;
use PHPUnit\TextUI\Configuration\Configuration;
use Qase\PhpCommons\Reporters\ReporterFactory;
use Qase\PestReporter\Attributes\AttributeParser;
use Qase\PestReporter\Attributes\AttributeReader;

final class QaseExtension implements Extension
{
    public function bootstrap(Configuration $configuration, Facade $facade, ParameterCollection $parameters): void
    {
        $framework = ReporterFactory::loadConfig()->framework;
        $logger = ReporterFactory::createLogger();
        $coreReporter = ReporterFactory::create("pestphp/pest", "qase/pest-reporter");
        $attributeReader = new AttributeReader();
        $attributeParser = new AttributeParser($logger, $attributeReader, $framework->getTagsFromGroups());

        $reporter = QaseReporter::getInstance($attributeParser, $coreReporter);

        $subscribers = [
            new Events\TestRunnerStartedSubscriber($reporter),
            new Events\TestSuiteStartedSubscriber($reporter),
            new Events\TestSuiteFinishedSubscriber($reporter),
            new Events\TestSuiteSkippedSubscriber($reporter),
            new Events\BeforeFirstTestMethodErroredSubscriber($reporter),
            new Events\TestPreparedSubscriber($reporter),
            new Events\TestPassedSubscriber($reporter),
            new Events\TestFailedSubscriber($reporter),
            new Events\TestErroredSubscriber($reporter),
            new Events\TestSkippedSubscriber($reporter),
            new Events\TestMarkedIncompleteSubscriber($reporter, $framework->getIncompleteAsSkipped()),
            new Events\TestConsideredRiskySubscriber($reporter),
            new Events\TestWarningTriggeredSubscriber($reporter),
            new Events\TestFinishedSubscriber($reporter),
            new Events\TestRunnerFinishedSubscriber($reporter),
        ];

        // PHPUnit 12+ reports an assertion failure in beforeAll() as a separate event
        if (interface_exists(\PHPUnit\Event\Test\BeforeFirstTestMethodFailedSubscriber::class)) {
            $subscribers[] = new Events\BeforeFirstTestMethodFailedSubscriber($reporter);
        }

        $facade->registerSubscribers(...$subscribers);
    }
}
