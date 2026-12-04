<?php

namespace day3;

use common\Day;
use common\Map;

class Day3 extends Day
{
    private Map $map;
    private string $tree = "#";
    private int $validBoxes = 0;

    public function part1(): int
    {
        $width = strlen($this->inputData[0]);
        $height = count($this->inputData);

        $this->map = new Map();
        $this->map->createMapWithValue(count($this->inputData), strlen($this->inputData[0]), ".");

        foreach ($this->inputData as $row => $rowValues) {
            for ($column = 0; $column < strlen($rowValues); $column++) {
                $this->map->setPointValue($row, $column, $rowValues[$column]);
            }
        }

        for ($boxWidth = 1; $boxWidth < min($width, $height); $boxWidth++) {
            for ($row = 0; $row < count($this->inputData); $row++) {
                for ($column = 0; $column < count($this->inputData); $column++) {

                    if ($this->map->getPointValue($row, $column) !== $this->tree) continue;

                    if ($column > $width - $boxWidth) {
                        continue;
                    }
                    if ($column === false) {
                        continue;
                    }

                    if ($this->validBox($row, $column, $boxWidth)) {
                        $this->validBoxes += 1;
                    }
                }
            }
        }
        return $this->validBoxes;
    }

    public function part2(): int
    {
        $width = strlen($this->inputData[0]);
        $height = count($this->inputData);

        $this->map = new Map();
        $this->map->createMapWithValue(count($this->inputData), strlen($this->inputData[0]), ".");

        foreach ($this->inputData as $row => $rowValues) {
            for ($column = 0; $column < strlen($rowValues); $column++) {
                $this->map->setPointValue($row, $column, $rowValues[$column]);
            }
        }

        for ($row = 0; $row < count($this->inputData); $row++) {
            for ($column = 0; $column < count($this->inputData); $column++) {
                if ($this->map->getPointValue($row, $column) !== $this->tree) continue;
                for ($boxWidth = 1; $boxWidth < min($width, $height); $boxWidth++) {
                    for ($change = $boxWidth - 1; $change > 0; $change--) {
                        if ($this->canMakeBox($column, $row, $boxWidth, $change)) {
                            $this->validBoxes += 1;
                        }
                    }
                    if ($this->canMakeBox($column, $row, $boxWidth, 0)) {
                        $this->validBoxes += 1;
                    }
                }
            }
        }
        return $this->validBoxes;
    }


    private function canMakeBox(int $x, int $y, int $size, int $change)
    {
        $topRightX = $x + ($size - $change);
        $topRightY = $y + $change;
        if (!$this->isTree($topRightX, $topRightY)) return false;

        $bottomRightX = $topRightX - $change;
        $bottomRightY = $topRightY + ($size - $change);
        if (!$this->isTree($bottomRightX, $bottomRightY)) return false;

        $bottomLeftX = $bottomRightX - ($size - $change);
        $bottomLeftY = $bottomRightY - $change;
        if (!$this->isTree($bottomLeftX, $bottomLeftY)) return false;

        return true;
    }

    private function isTree(int $x, int $y)
    {
        if ($this->map->getPointValue($y, $x) != $this->tree) return false;
        return true;
    }

    private function validBox(int $row, int $col, int $size)
    {
        if ($this->map->getPointValue($row + $size, $col) != $this->tree) return false;
        if ($this->map->getPointValue($row + $size, $col + $size) != $this->tree) return false;
        if ($this->map->getPointValue($row, $col + $size) != $this->tree) return false;
        return true;
    }
}
