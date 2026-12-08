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

        $this->parseData();
        $this->size = sqrt(count($this->connection));
        $this->map = new Map();
        $this->map->createMapWithValue($this->size, $this->size, 0);

        $this->fillGrid();
        $mid = intdiv($this->size - 1, 2);

        return $this->map->getPointValue($mid, $mid);
    }

    public function part2(): int
    {
        $this->debug = true;
        $this->parseData();
        $this->size = sqrt(count($this->connection));
        $this->map = new Map();
        $this->map->createMapWithValue($this->size, $this->size, 0);

        $this->fillGrid();

        $orientations = [
            [[1, 0], [0, 1]], // current
            [[0, -1], [1, 0]], // rotate 90
            [[-1, 0], [0, -1]], // rotate 180
            [[0, 1], [-1, 0]], // rotate 270
            [[-1, 0], [0, 1]], // swap first axis
            [[1, 0], [0, -1]], // swap second axis
            [[0, 1], [1, 0]], // swap axis against diagional
            [[0, -1], [-1, 0]], // swap axis against other diagional
        ];

        $p1p2Vector = [2, -1];
        $p1p3Vector = [0, 1];
        $p2p3Vector = [-2, 2];

        $targetp1p2Vector = [1, -2];
        $targetp1p3Vector = [-1, 0];
        $targetp2p3Vector = [-2, 2];


        // foreach($orientations as $move) {
        //     $newp1 =  
        // }

        // check ID 2026

        $this->printOut("coords 1", $this->map->getPointForValue(1));
        $this->printOut("coords 2", $this->map->getPointForValue(2));
        $this->printOut("coords 3", $this->map->getPointForValue(3));
        $this->printOut("coords 2026", $this->map->getPointForValue(2026));

        return 1;
    }

    private function calc($cur, $move)
    {
        return [
            $cur[0] * $move[0][0] + $cur[1] * $move[0][1],
            $cur[0] * $move[1][0] + $cur[1] * $move[1][1]
        ];
    }



    private function parseData()
    {
        for ($i = 0; $i < count($this->inputData); $i++) {
            [$id, $rest] = explode("-", $this->inputData[$i]);

            foreach (explode(",", $rest) as $other) {
                $this->add($id, $other);
                $this->add($other, $id);
            }
        }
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
            for ($c = 0; $c < $this->size; $c++) {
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
}
