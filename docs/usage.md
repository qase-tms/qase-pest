# Qase Pest Reporter - Usage Guide

This guide covers the fluent API and the static facade for using the Qase Pest Reporter.

## Table of Contents

- [Attributes](#attributes)
- [Fluent API](#fluent-api)
  - [qase()->caseId()](#qase-caseid)
  - [qase()->title()](#qase-title)
  - [qase()->suite()](#qase-suite)
  - [qase()->field()](#qase-field)
  - [qase()->tag()](#qase-tag)
  - [qase()->parameter()](#qase-parameter)
  - [qase()->comment()](#qase-comment)
  - [qase()->attach()](#qase-attach)
  - [qase()->step()](#qase-step)
- [Static Facade](#static-facade)
- [Examples](#examples)
- [Groups and incomplete tests](#groups-and-incomplete-tests)
- [Configuration](#configuration)
- [Running Tests](#running-tests)

## Attributes

Pest tests are closures, so the attribute classes in `Qase\PestReporter\Attributes` cannot be applied to them: an
attribute placed before `it()` or `test()` is a PHP syntax error, and an attribute on the closure is not read. Use the
fluent API or the static facade instead:

| Instead of | Use |
|---|---|
| `#[QaseId(123)]` | `qase()->caseId(123)` |
| `#[QaseIds([1, 2])]` | `qase()->caseId(1, 2)` |
| `#[Title('...')]` | `qase()->title('...')` |
| `#[Suite('...')]` | `qase()->suite('...')` or `describe()` blocks |
| `#[Field('name', 'value')]` | `qase()->field('name', 'value')` |
| `#[Tags('smoke')]` | `qase()->tag('smoke')` |
| `#[Parameter('name', 'value')]` | `qase()->parameter('name', 'value')` |

## Fluent API

The fluent API is the recommended way to add metadata to Pest tests. Import the `qase()` function and chain methods:

```php
use function Qase\PestReporter\qase;
```

### qase()->caseId()

Links the test to one or more Qase test case IDs.

```php
it('logs in successfully', function () {
    qase()->caseId(123);

    expect(true)->toBeTrue();
});

// Multiple IDs
it('covers multiple cases', function () {
    qase()->caseId(1, 2, 3);

    expect(true)->toBeTrue();
});
```

### qase()->title()

Sets a custom title for the test case.

```php
it('test', function () {
    qase()->title('User Login with Valid Credentials');

    expect(true)->toBeTrue();
});
```

### qase()->suite()

Sets the suite hierarchy for the test. Replaces any suites derived from `describe()` blocks or class namespace.

```php
it('test', function () {
    qase()->suite('Authentication', 'Login');

    expect(true)->toBeTrue();
});
```

### qase()->field()

Sets a custom field value for the test case.

```php
it('test', function () {
    qase()->field('severity', 'critical');
    qase()->field('priority', 'P1');

    expect(true)->toBeTrue();
});
```

### qase()->tag()

Adds tags to the current test case. Multiple calls accumulate tags.

```php
it('test', function () {
    qase()->tag('smoke', 'regression');

    expect(true)->toBeTrue();
});

// Tags accumulate across multiple calls
it('test', function () {
    qase()->tag('smoke');
    qase()->tag('regression');

    expect(true)->toBeTrue();
});
```

### qase()->parameter()

Sets a parameter for the test case.

```php
it('test', function () {
    qase()->parameter('browser', 'chrome');
    qase()->parameter('environment', 'staging');

    expect(true)->toBeTrue();
});
```

### qase()->comment()

Adds a comment to the test case.

```php
it('test', function () {
    qase()->comment('Starting login test');

    // Test implementation

    qase()->comment('Login test completed');

    expect(true)->toBeTrue();
});
```

### qase()->attach()

Adds attachments to the test case. Supports file paths, arrays of file paths, and content objects.

```php
// Single file
it('test', function () {
    qase()->attach('/path/to/screenshot.png');

    expect(true)->toBeTrue();
});

// Multiple files
it('test', function () {
    qase()->attach(['/path/to/file1.png', '/path/to/file2.log']);

    expect(true)->toBeTrue();
});

// Content attachment
it('test', function () {
    qase()->attach((object) [
        'title' => 'response.json',
        'content' => json_encode($response),
        'mime' => 'application/json'
    ]);

    expect(true)->toBeTrue();
});
```

### qase()->step()

Adds test steps to structure test execution in Qase TMS.

```php
// Simple step markers
it('test', function () {
    qase()->step('Open login page');
    qase()->step('Enter credentials');
    qase()->step('Click submit');

    expect(true)->toBeTrue();
});

// Steps with callbacks (auto-timed, status tracked)
it('test', function () {
    qase()->step('Fill login form', function () {
        expect(true)->toBeTrue();
    });

    expect(true)->toBeTrue();
});

// Nested steps
it('test', function () {
    qase()->step('Login flow', function () {
        qase()->step('Enter credentials', function () {
            // nested step
        });
        qase()->step('Click submit');
    });

    expect(true)->toBeTrue();
});

// Steps with expected result
it('test', function () {
    qase()->step('Click login', expectedResult: 'Dashboard page loads');

    expect(true)->toBeTrue();
});
```

## Static Facade

The static facade provides the same functionality as the fluent API but using static method calls. Import the `Qase` class:

```php
use Qase\PestReporter\Qase;
```

Available methods:

| Static Method | Equivalent Fluent Method |
|---|---|
| `Qase::caseId(int ...$ids)` | `qase()->caseId(...)` |
| `Qase::title(string $title)` | `qase()->title(...)` |
| `Qase::suite(string ...$suites)` | `qase()->suite(...)` |
| `Qase::field(string $name, string $value)` | `qase()->field(...)` |
| `Qase::tag(string ...$tags)` | `qase()->tag(...)` |
| `Qase::parameter(string $name, string $value)` | `qase()->parameter(...)` |
| `Qase::comment(string $message)` | `qase()->comment(...)` |
| `Qase::attach(mixed $input)` | `qase()->attach(...)` |
| `Qase::step(string $action, ?callable $callback, ?string $expectedResult)` | `qase()->step(...)` |

Example:

```php
use Qase\PestReporter\Qase;

it('logs in successfully', function () {
    Qase::caseId(123);
    Qase::title('Login Test');
    Qase::tag('smoke', 'regression');
    Qase::comment('Testing login functionality');

    expect(true)->toBeTrue();
});
```

## Examples

### Complete Fluent API Example

```php
use function Qase\PestReporter\qase;

it('logs in successfully', function () {
    qase()
        ->caseId(123)
        ->title('Login Test')
        ->suite('Auth', 'Login')
        ->field('priority', 'high')
        ->tag('smoke', 'regression')
        ->parameter('browser', 'chrome')
        ->step('Open login page')
        ->step('Submit credentials', function () {
            expect(true)->toBeTrue();
        })
        ->comment('Testing login functionality')
        ->attach('/path/to/screenshot.png');
});
```

### Data Providers

The reporter automatically extracts parameters from Pest's data providers:

```php
use function Qase\PestReporter\qase;

it('adds numbers', function (int $a, int $b, int $expected) {
    qase()->caseId(100);
    expect($a + $b)->toBe($expected);
})->with([
    'one plus one' => [1, 1, 2],
    'two plus two' => [2, 2, 4],
]);
```

### Suite Hierarchy with Describe Blocks

```php
use function Qase\PestReporter\qase;

describe('Authentication', function () {
    describe('Login', function () {
        it('logs in with valid credentials', function () {
            qase()
                ->caseId(1)
                ->tag('smoke')
                ->comment('Testing login');

            expect(true)->toBeTrue();
        });
    });
});
```

## Groups and incomplete tests

Two options, both off by default, change how Pest's own metadata is reported (see the
[configuration reference](https://github.com/qase-tms/qase-php-commons/blob/main/README.md#framework-options)):

- `framework.tagsFromGroups` (`QASE_FRAMEWORK_TAGS_FROM_GROUPS=true`): the groups from `->group()` and
  `uses()->group()` are sent as Qase tags, merged with `qase()->tag()` without duplicates;
- `framework.incompleteAsSkipped` (`QASE_FRAMEWORK_INCOMPLETE_AS_SKIPPED=true`): a test declared without a body, such as
  `it('exports to CSV');`, is reported as `skipped` instead of `failed`. A `->todo()` test is `skipped` either way.

```php
uses()->group('api');

it('reports health', function () {
    expect(true)->toBeTrue();
})->group('smoke'); // tags: smoke, api
```

## Configuration

### 1. Add PHPUnit Extension

Add the Qase extension to your `phpunit.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit>
    <extensions>
        <bootstrap class="Qase\PestReporter\QaseExtension"/>
    </extensions>
</phpunit>
```

### 2. Create Configuration File

Create `qase.config.json` in your project root:

```json
{
  "mode": "testops",
  "fallback": "report",
  "testops": {
    "api": {
      "token": "YOUR_QASE_API_TOKEN",
      "host": "qase.io"
    },
    "project": "YOUR_PROJECT_CODE",
    "run": {
      "title": "Pest Test Run",
      "complete": true
    }
  },
  "report": {
    "driver": "local",
    "connection": {
      "path": "./build/qase-report"
    }
  }
}
```

If your workspace is on the EU cluster (you open Qase at `app-eu.qase.io`), set `host` to `eu.qase.io`. The default, `qase.io`, is the US cluster.

### 3. Environment Variables

Alternatively, use environment variables:

```bash
QASE_MODE=testops
QASE_TESTOPS_API_TOKEN=your_token
QASE_TESTOPS_API_HOST=qase.io # eu.qase.io for the EU cluster
QASE_TESTOPS_PROJECT=PROJECT_CODE
```

## Running Tests

```bash
# Run with local report (written to ./build/qase-report)
QASE_MODE=report ./vendor/bin/pest

# Run with Qase TMS integration
QASE_MODE=testops ./vendor/bin/pest
```
