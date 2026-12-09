<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Group;
use Qase\PestReporter\Attributes\Tags;

// Pest compiles ->group() and uses()->group() into these attributes on the generated test class
#[Group('api')]
class GroupsFixture
{
    #[Group('smoke'), Group('__pest_only'), Tags('smoke', 'manual')]
    public function testWithGroupAndTags(): void {}

    public function testWithFileGroupOnly(): void {}
}
