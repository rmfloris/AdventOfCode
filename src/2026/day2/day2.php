<?php

namespace day2;

use common\Day;

class Day2 extends Day {
    private int $currentPosition = 0;
    private string $waypoints = "roygbv";
    private int $steps = 0;
    private string $instructions;

    public function part1(): int {
        // $this->debug = true;
        /**
         * loop through instructions (each)
         * Find next position
         * 
         */
        $this->instructions = $this->inputData[0];
        $this->printOut("instructions", $this->instructions);
        foreach(str_split($this->instructions) as $next) {
            $this->calculateSteps($next);
        }
        return $this->steps;
    }

    public function part2(): int {
        return 1;
    }

    private function calculateSteps(string $nextPos, bool $loop = false) {
        $this->printOut("------", "-------");
        $this->printOut("nextPos", $nextPos);
        $this->printOut("currentPosition", $this->currentPosition);
        if($nextPos === $this->waypoints[$this->currentPosition] && !$loop) {
            $this->printOut("nextPos", $nextPos);
            $this->printOut("check", $this->waypoints[$this->currentPosition]);
            $this->steps += 6;
            $this->printOut("steps 1", $this->steps);
            return;
        }

        $foundPosition = strpos($this->waypoints, $nextPos, $this->currentPosition);

        $this->printOut("foundPosition", $foundPosition);

        if($foundPosition === false) {
            $this->printOut("calc", strlen($this->waypoints) - $this->currentPosition);
            $this->steps += strlen($this->waypoints) - $this->currentPosition;
            $this->currentPosition = 0;
            $this->calculateSteps($nextPos, true);
        } else {
            $this->steps += $foundPosition - $this->currentPosition;
            $this->currentPosition = $foundPosition;
        }
        $this->printOut("steps", $this->steps);
    }
    
}
