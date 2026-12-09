<?php

declare(strict_types=1);

namespace Tests\Unit;

use Closure;
use PHPUnit\Event\Code\TestMethod;
use PHPUnit\Event\Code\TestMethodBuilder;
use PHPUnit\Event\Code\ThrowableBuilder;
use PHPUnit\Event\Test\MarkedIncomplete;
use PHPUnit\Framework\IncompleteTestError;
use PHPUnit\Framework\TestCase;
use Qase\PestReporter\Attributes\AttributeParser;
use Qase\PestReporter\Attributes\AttributeReader;
use Qase\PestReporter\Events\TestMarkedIncompleteSubscriber;
use Qase\PestReporter\QaseReporterInterface;
use Qase\PhpCommons\Loggers\Logger;
use ReflectionClass;

class FrameworkOptionsTest extends TestCase
{
    public function testGroupsAreNotTagsByDefault(): void
    {
        $parser = new AttributeParser(new Logger(), new AttributeReader());

        $this->assertSame(['smoke', 'manual'], $parser->parseAttribute(GroupsFixture::class, 'testWithGroupAndTags')->tags);
    }

    public function testGroupsBecomeTagsWithoutPestInternalGroupsOrDuplicates(): void
    {
        $parser = new AttributeParser(new Logger(), new AttributeReader(), true);

        $this->assertEqualsCanonicalizing(['smoke', 'manual', 'api'], $parser->parseAttribute(GroupsFixture::class, 'testWithGroupAndTags')->tags);
        $this->assertSame(['api'], $parser->parseAttribute(GroupsFixture::class, 'testWithFileGroupOnly')->tags);
    }

    public function testIncompleteTestIsFailedByDefault(): void
    {
        $this->assertSame('failed', $this->incompleteStatus(false));
    }

    public function testIncompleteTestIsSkippedWhenTheOptionIsOn(): void
    {
        $this->assertSame('skipped', $this->incompleteStatus(true));
    }

    private function incompleteStatus(bool $incompleteAsSkipped): ?string
    {
        $reporter = new class implements QaseReporterInterface {
            public ?string $status = null;

            public function startTestRun(): void {}

            public function completeTestRun(): void {}

            public function startTest(TestMethod $test): void {}

            public function completeTest(TestMethod $test): void {}

            public function updateStatus(TestMethod $test, string $status, ?string $message = null, ?string $stackTrace = null): void
            {
                $this->status = $status;
            }
        };

        // The event's telemetry is irrelevant here and its constructor differs between PHPUnit versions
        $event = (new ReflectionClass(MarkedIncomplete::class))->newInstanceWithoutConstructor();
        $test = TestMethodBuilder::fromTestCase($this);
        $throwable = ThrowableBuilder::from(new IncompleteTestError('not written yet'));
        Closure::bind(function () use ($test, $throwable): void {
            $this->test = $test;
            $this->throwable = $throwable;
        }, $event, MarkedIncomplete::class)();

        (new TestMarkedIncompleteSubscriber($reporter, $incompleteAsSkipped))->notify($event);

        return $reporter->status;
    }
}
