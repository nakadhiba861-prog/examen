<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase
{
    public function testCalculRemise(): void
    {
        $remise = new Remise();

        $this->assertEquals(20, $remise->calcul(200));
        $this->assertEquals(5, $remise->calcul(50));
        $this->assertEquals(0, $remise->calcul(0));
    }
}