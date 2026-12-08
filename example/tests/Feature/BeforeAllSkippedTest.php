<?php

// Pest 2 and 3 still report this file's tests; Pest 4 and later stop the whole run when beforeAll() breaks

use PHPUnit\Framework\TestCase;

beforeAll(function () {
    TestCase::markTestSkipped('Feature flag is off');
});

it('runs only behind the feature flag', function () {
    expect(true)->toBeTrue();
});
