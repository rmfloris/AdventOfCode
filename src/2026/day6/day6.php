<?php

namespace day6;

use common\Day;
use common\Map;

class Day6 extends Day
{
    private array $connection;
    private Map $map;
    private array $placed = [];
    private int $size = 0;

    public function part1(): int
    {
        /**
         * V load the data
         * V process each line
         * V split each line based on ','  6-9,8
         * V Add to a set to get a unique list of numbers and their neighbours
         * - plot a grid
         */

        $this->debug = true;
        for ($i = 0; $i < count($this->inputData); $i++) {
            [$id, $rest] = explode("-", $this->inputData[$i]);

            foreach (explode(",", $rest) as $other) {
                $this->add($id, $other);
                $this->add($other, $id);
            }
        }

        $this->size = sqrt(count($this->connection));

        $this->map = new Map();
        $this->map->createMapWithValue($this->size, $this->size, 0);


        $this->fillGrid();
        $mid = intdiv($this->size - 1, 2);

        // $this->map->printMap();


        return $this->map->getPointValue($mid, $mid);
    }

    private function fillGrid()
    {
        $corner = array_find_key($this->connection, fn($v) => count($v) === 2);
        $this->placeOnGrid(0, 0, $corner);
        $this->placeOnGrid(0, 1, array_key_first($this->getUnplaced($corner)));
        for ($c = 2; $c < $this->size; $c++) {
            foreach ($this->getUnplaced($this->map->getPointValue(0, $c - 1)) as $candidate => $value) {
                if (count($this->connection[$candidate]) < 4) {
                    $this->placeOnGrid(0, $c, $candidate);
                    break;
                }
            }
        }

        for ($row = 1; $row < $this->size; $row++) {
            // $this->printOut("row", $row);
            for ($c = 0; $c < $this->size; $c++) {
                // $this->printOut("col", $c);
                // $this->printOut("prevRow", $row - 1);
                // $this->printOut("prevPoint", $this->map->getPointValue($row - 1, $c));
                // $this->printOut("nextPoint", array_key_first($this->getUnplaced($this->map->getPointValue($row - 1, $c))));

                $this->placeOnGrid(
                    $row,
                    $c,
                    array_key_first($this->getUnplaced($this->map->getPointValue($row - 1, $c)))
                );
            }
        }
    }


    private function getUnplaced(int $id): array
    {
        return array_filter(
            $this->connection[$id],
            fn($v, $k) => !array_key_exists($k, $this->placed),
            ARRAY_FILTER_USE_BOTH
        );
    }

    private function placeOnGrid(int $y, int $x, mixed $value): void
    {
        $this->map->setPointValue($y, $x, $value);
        $this->placed[$value] = true;
    }



    private function add(int $a, int $b)
    {
        $this->connection[$a] ??= [];
        $this->connection[$a][$b] = true;
    }

    public function part2(): int
    {
        return 1;
    }
}
