<?php

namespace day4;

use common\Day;

class Day4 extends Day
{
    private int $totalCost = 0;

    public function part1(): int
    {
        foreach ($this->inputData as $row) {

            for ($i = 1; $i <= strlen($row); $i++) {
                if ($this->isShortesSequence($row, $i)) {
                    $this->totalCost += $i;
                    break;
                }
            }
        }
        return $this->totalCost;
    }

    private function isShortesSequence(string $string, int $length)
    {
        $options = array_fill(0, $length, ".");
        foreach (str_split($string) as $index => $char) {
            $pos = $index % $length;
            if ($char === "?") continue;

            if ($options[$pos] !== $char && $options[$pos] !== ".") return false;
            $options[$pos] = $char;
        }
        return true;
    }

    public function part2(): int
    {
        $full = implode($this->inputData);

        for ($i = 1; $i <= strlen($full); $i++) {
            if ($this->isShortesSequence($full, $i)) {
                $this->totalCost += $i;
                break;
            }
        }
        return $this->totalCost;
    }
}
