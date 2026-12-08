<?php

declare(strict_types=1);

use PHPUnit\Event\Code\TestCollection;
use PHPUnit\Event\Code\TestMethodBuilder;
use Qase\PestReporter\Attributes\AttributeParserInterface;
use Qase\PestReporter\Models\Metadata;
use Qase\PestReporter\QaseReporter;
use Qase\PhpCommons\Interfaces\ReporterInterface;
use Qase\PhpCommons\Models\Result;
use Tests\Unit\LifecycleFixture;

function lifecycleReporter(ReporterInterface $core): QaseReporter
{
    $class = new ReflectionClass(QaseReporter::class);
    $reporter = $class->newInstanceWithoutConstructor();
    $parser = new class implements AttributeParserInterface {
        public function parseAttribute(string $className, string $methodName): Metadata
        {
            return new Metadata();
        }
    };
    $class->getConstructor()->invoke($reporter, $parser, $core);

    return $reporter;
}

function recordingCore(): ReporterInterface
{
    return new class implements ReporterInterface {
        /** @var list<Result> */
        public array $results = [];

        public function startRun(): void {}
        public function completeRun(): void {}
        public function sendResults(): void {}
        public function addResult(Result $result): void
        {
            $this->results[] = $result;
        }
    };
}

function lifecycleTest(string $name)
{
    return TestMethodBuilder::fromTestCase(new LifecycleFixture($name));
}

describe('QaseReporter lifecycle', function () {
    it('keeps the stack trace of a test that errors before it is prepared', function () {
        $core = recordingCore();
        $reporter = lifecycleReporter($core);
        $test = lifecycleTest('testA');

        $reporter->updateStatus($test, 'invalid', 'setup broke', 'trace');
        $reporter->completeTestRun();

        expect($core->results)->toHaveCount(1)
            ->and($core->results[0]->execution->getStackTrace())->toBe('trace');
    });

    it('reports a test once when it errors and then finishes', function () {
        $core = recordingCore();
        $reporter = lifecycleReporter($core);
        $test = lifecycleTest('testA');

        $reporter->updateStatus($test, 'failed', 'setup broke', 'trace');
        $reporter->completeTest($test);
        $reporter->completeTestRun();

        expect($core->results)->toHaveCount(1);
    });

    it('reports every test of a file whose beforeAll failed', function () {
        $core = recordingCore();
        $reporter = lifecycleReporter($core);
        $reporter->registerTestClass(LifecycleFixture::class, TestCollection::fromArray([
            lifecycleTest('testA'),
            lifecycleTest('testB'),
        ]));

        $reporter->failTestClass(LifecycleFixture::class, 'setUpBeforeClass', 'invalid', 'db is down', 'trace');

        expect($core->results)->toHaveCount(2)
            ->and($core->results[0]->execution->getStatus())->toBe('invalid')
            ->and($core->results[0]->message)->toContain('beforeAll() failed: db is down');
    });

    it('reports the tests of a skipped file as skipped', function () {
        $core = recordingCore();
        $reporter = lifecycleReporter($core);

        $reporter->skipTests(TestCollection::fromArray([lifecycleTest('testA')]), 'flag is off');

        expect($core->results)->toHaveCount(1)
            ->and($core->results[0]->execution->getStatus())->toBe('skipped');
    });

    it('takes the thread name from the TEST_TOKEN environment variable', function () {
        $previous = getenv('TEST_TOKEN');
        putenv('TEST_TOKEN=7');

        try {
            $core = recordingCore();
            $reporter = lifecycleReporter($core);
            $test = lifecycleTest('testA');
            $reporter->startTest($test);
            $reporter->completeTest($test);
        } finally {
            putenv($previous === false ? 'TEST_TOKEN' : "TEST_TOKEN=$previous");
        }

        expect($core->results[0]->execution->getThread())->toBe('7');
    });
});
