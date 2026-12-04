<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use day3\Day3;

final class Day3Test extends TestCase
{
    private mixed $day;
    private mixed $sampleDay;

    protected function setUp(): void
    {
        $this->day = new Day3();
        $this->sampleDay = new Day3(true);
    }

    public function testPart1Sample(): void
    {
        $this->assertSame(30, $this->sampleDay->part1());
    }

    public function testPart1(): void
    {
        $this->assertSame(361, $this->day->part1());
    }

    public function testPart2Sample(): void
    {
        $this->assertSame(50, $this->sampleDay->part2());
    }

    public function testPart2(): void
    {
        $this->assertSame(1880, $this->day->part2());
    }
}
