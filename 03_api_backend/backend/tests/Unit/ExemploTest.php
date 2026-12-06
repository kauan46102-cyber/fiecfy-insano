<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExemploTest extends TestCase
{
    public function test_a_soma_funciona(): void
    {
        $this->assertSame(4, 2 + 2);
    }
}
