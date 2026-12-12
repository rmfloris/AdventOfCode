<?php

namespace day7;

use common\Day;
use common\Queue;

class Day7 extends Day
{
    private array $points = [];

    public function part1(): string
    {
        $queue = new Queue;

        foreach ($this->inputData as $instruction) {
            $queue->insert($instruction);
        }

        while ($queue->isNotEmpty()) {
            $instruction = $queue->shift();

            ["type" => $type, "matches" => $matches] = $this->getInstruction((string) $instruction);

            $success = match ($type) {

                'point' => $this->setPoint($matches["point1"], $matches["x"], $matches["y"]),
                'relative' => $this->calculatePoint($matches["point1"], $matches["dx"], $matches["dy"], $matches["point2"]),
                'between' => $this->calculateBetweenPoints($matches["point1"], $matches["point2"], $matches["point3"]),
            };
            if (!$success) {
                $queue->insert($instruction);
                continue;
            }


            if ($matches["point1"] === "SHOVEL") {
                return implode(",", $this->points["SHOVEL"]);
            }
        }
        return 1;
    }

    public function part2(): string
    {
        $constraints = [];
        foreach ($this->inputData as $instruction) {
            $constraints[] = $this->getInstruction((string) $instruction);
        }
        $this->points = [];

        do {
            $progress = false;

            foreach ($constraints as $constraint) {
                foreach ($this->deduce($constraint) as $label => [$x, $y]) {
                    $this->setPoint($label, $x, $y);
                    $progress = true;
                }
            }
        } while ($progress && !$this->isKnownPoint('X'));

        if (!$this->isKnownPoint('X')) {
            return 'X not resolved';
        }

        return implode(',', $this->points['X']);
    }

    private function deduce(array $instruction)
    {
        ["type" => $type, "matches" => $matches] = $instruction;

        switch ($type) {
            case "point":
                if ($this->isKnownPoint($matches['point1'])) return [];
                return [$matches['point1'] => [(int) $matches["x"], (int) $matches["y"]]];
            case "relative":
                $pointA = $this->getCoordsFromPoint($matches["point1"]);
                $pointB = $this->getCoordsFromPoint($matches["point2"]);

                if ($pointA === [] && $pointB !== []) return [$matches['point1'] => [(int) $pointB["x"] + $matches["dx"], (int) $pointB["y"] + $matches["dy"]]];
                if ($pointA !== [] && $pointB === []) return [$matches['point2'] => [(int) $pointA["x"] - $matches["dx"], (int) $pointA["y"] - $matches["dy"]]];
                return [];
            case "between":
                $pA = $this->getCoordsFromPoint($matches["point1"]);
                $pB = $this->getCoordsFromPoint($matches["point2"]);
                $pC = $this->getCoordsFromPoint($matches["point3"]);

                if ($pA === [] && $pB !== [] && $pC !== []) return [$matches["point1"] => [(int) intdiv($pB["x"] + $pC["x"], 2), (int) intdiv($pB["y"] + $pC["y"], 2)]];
                if ($pA !== [] && $pB === [] && $pC !== []) return [$matches["point2"] => [2 * $pA['x'] - $pC['x'], 2 * $pA['y'] - $pC['y']]];
                if ($pA !== [] && $pB !== [] && $pC === []) return [$matches["point3"] => [2 * $pA['x'] - $pB['x'], 2 * $pA['y'] - $pB['y']]];

                return [];
        }
    }

    private function calculateBetweenPoints(string $point, string $pointA, string $pointB)
    {
        if (!$this->isKnownPoint($pointA) || !$this->isKnownPoint($pointB)) return false;

        ["x" => $xA, "y" => $yA] = $this->getCoordsFromPoint($pointA);
        ["x" => $xB, "y" => $yB] = $this->getCoordsFromPoint($pointB);

        $newX = min($xA, $xB) + (abs($xA - $xB) / 2);
        $newY = min($yA, $yB) + (abs($yA - $yB) / 2);

        return $this->setPoint($point, $newX, $newY);
    }

    private function calculatePoint(string $point, string $dx, string $dy, string $fromPoint)
    {
        if (!$this->isKnownPoint($fromPoint)) return false;
        ["x" => $x, "y" => $y] = $this->getCoordsFromPoint($fromPoint);

        $newX = (substr($dx, 0, 1) === "+") ? $x + substr($dx, 1) : $x - substr($dx, 1);
        $newY = (substr($dy, 0, 1) === "+") ? $y + substr($dy, 1) : $y - substr($dy, 1);

        return $this->setPoint($point, $newX, $newY);
    }

    private function setPoint(string $point, int $x, int $y)
    {
        $this->points[$point] = [
            "x" => $x,
            "y" => $y
        ];
        return true;
    }

    private function isKnownPoint(string $point)
    {
        return array_key_exists($point, $this->points);
    }

    private function getCoordsFromPoint(string $point)
    {
        if (!$this->isKnownPoint($point)) return [];
        return $this->points[$point];
    }

    private function getInstruction(string $instruction)
    {
        $patterns = [
            "point" => '/(?<point1>[A-Z]+) is at (?<x>\d+),(?<y>\d+)/J',
            "relative" => '/(?<point1>[A-Z]+) is (?<dx>[+-]\d+),(?<dy>[+-]\d+) from (?<point2>[A-Z]+)/J',
            "between" => '/(?<point1>[A-Z]+) is between (?<point2>[A-Z]+) and (?<point3>[A-Z]+)/J'
        ];

        foreach ($patterns as $type => $pattern) {
            preg_match($pattern, $instruction, $matches);
            if ($matches) {
                return [
                    "type" => $type,
                    "matches" => $matches
                ];
            }
        }
    }
}
