<?php

// Pest 2 and 3 still report this file's tests; Pest 4 and later stop the whole run when beforeAll() breaks

beforeAll(function () {
    throw new RuntimeException('Fixture database is unavailable');
});

it('reads the first fixture', function () {
    expect(true)->toBeTrue();
});

it('reads the second fixture', function () {
    expect(true)->toBeTrue();
});
