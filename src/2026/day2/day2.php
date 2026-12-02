<?php

namespace day2;

use common\Day;

class Day2 extends Day {
    private int $currentPosition = 0;
    private string $waypoints = "roygbv";
    private int $steps = 0;
    private array $distanceMatrix = [];
    private array $queue = [];

    public function part1(): int {
        foreach(str_split($this->inputData[0]) as $next) {
            $this->steps += $this->calculateSteps($next);
        }
        return $this->steps;
    }

    public function part2(): int {
        $this->queue = str_split($this->inputData[0]);
        $this->calculateDistanceMatrix();

        $this->currentPosition = 0;
        while(count($this->queue) > 0) {
            $this->steps += $this->findBestOption();
        }
        return $this->steps;
    }

    private function calculateSteps(string $nextPos, bool $loop = false) {
        $distance = 0;
        if($nextPos === $this->waypoints[$this->currentPosition] && !$loop) {
            $distance += 6;
            return $distance;
        }

        $foundPosition = strpos($this->waypoints, $nextPos, $this->currentPosition);

        if($foundPosition === false) {
            $distance += strlen($this->waypoints) - $this->currentPosition;
            $this->currentPosition = 0;
            $distance += $this->calculateSteps($nextPos, true);
        } else {
            $distance += $foundPosition - $this->currentPosition;
            $this->currentPosition = $foundPosition;
        }

        return $distance;
    }

    private function calculateDistanceMatrix() {
        foreach(str_split($this->waypoints) as $key => $start) {
            foreach(str_split($this->waypoints) as $destination) {

                $this->currentPosition = $key;
                $distance = $this->calculateSteps($destination);
                $this->distanceMatrix[$start][$destination] = $distance;
            }
        }
    }

    private function findBestOption() {
        $point = $this->waypoints[$this->currentPosition];
        $options = $this->distanceMatrix[$point];
        arsort($options);

        foreach($options as $option => $distance) {
            $key = array_find_key($this->queue, fn(string $v) => $v === $option );
            
            if($key !== null) {
                $this->currentPosition = ($this->currentPosition + $distance) % 6;
                unset($this->queue[$key]);    
                return $distance;
            }
        }
        return 0;
    }
}