<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use day5\Day5;

final class Day5Test extends TestCase
{
    private mixed $day;
    private mixed $sampleDay;

    protected function setUp(): void
    {
        $this->day = new Day5();
        $this->sampleDay = new Day5(true);
    }

    public function testPart1Sample(): void
    {
        $this->assertSame(4268, $this->sampleDay->part1());
    }

    public function testPart1(): void
    {
        $this->assertSame(18798, $this->day->part1());
    }

    public function testPart2Sample(): void
    {
        $this->assertSame(35332647, $this->sampleDay->part2());
    }

    public function testPart2(): void
    {
        $this->assertSame(41088027, $this->day->part2());
    }
}
