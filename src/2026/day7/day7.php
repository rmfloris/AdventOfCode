<?php

namespace day7;

use common\Day;
use common\Queue;

class Day7 extends Day
{
    private array $points = [];

    public function part1(): string
    {
        /**
         * parse the data
         * Each line should be a line in a queue
         * each instruction can be:
         *  1. set a point
         *  2. calculate relative of point and set a point
         *  3. calculate between and set a point
         *  4. is a SHOVEL
         * 
         * For each instruction, check if the needed point(s) are known. 
         *   if SHOVEL, check if known points, 
         *      if not, add to the end of queue
         *   If not, add the instruction towards the end of queue
         *   if known, calculate and add.
         * 
         */

        $this->debug = true;
        // $this->printOut("input", $this->inputData);

        $queue = new Queue;

        foreach ($this->inputData as $instruction) {
            $queue->insert($instruction);
        }
        $this->printOut("queue", $queue->queueSize());

        /**
         * while loop is until empty. Or SHOVEL is a break
         */

        // $i = 0;
        while ($queue->isNotEmpty()) {
            $instruction = $queue->shift();

            ["type" => $type, "matches" => $matches] = $this->getInstruction((string) $instruction);
            // $this->printOut("type", $type);
            // $this->printOut("matches", $matches);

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
            // $i++;
            // if ($i > 20) break;
            /**
             * if point -> setPoint
             * if relative
             *  -> check A if present
             *    -> calculate
             *       -> setPoint
             *  -> not present, back to queue
             * if between
             *  -> check A & B if present
             *    -> calculate
             *       -> setPoint
             *  -> not present, back to queue
             * if pointOfOrigin = SHOVEL -> calcute and break
             */
        }
        $this->printOut("points", $this->points);



        return 1;
    }

    private function calculateBetweenPoints(string $point, string $pointA, string $pointB)
    {
        if (!$this->isKnownPoint($pointA) | !$this->isKnownPoint($pointB)) return false;

        ["x" => $xA, "y" => $yA] = $this->getCoordsFromPoint($pointA);
        ["x" => $xB, "y" => $yB] = $this->getCoordsFromPoint($pointB);

        // $this->printOut("A", $xA . "-" . $yA);
        // $this->printOut("B", $xB . "-" . $yB);

        $newX = min($xA, $xB) + (abs($xA - $xB) / 2);
        $newY = min($yA, $yB) + (abs($yA - $yB) / 2);

        // $this->printOut("newX", $newX);
        // $this->printOut("newY", $newY);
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

    public function part2(): string
    {
        return 1;
    }
}
