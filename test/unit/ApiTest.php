<?php

declare(strict_types=1);

namespace Horde\Content\Test\unit;

use Horde\Content\Api;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Api::class)]
class ApiTest extends TestCase
{
    public function testMethodsReturnsEmptyList(): void
    {
        $this->assertSame([], (new Api())->methods());
    }
}
