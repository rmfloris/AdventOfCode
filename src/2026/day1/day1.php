<?php

namespace day1;

use common\Day;

class Day1 extends Day {
    private array $frequency = [];

    public function part1(): int {
        $this->createFrequency();
        arsort($this->frequency);
        $ids = $this->getNumberOfCommon(3);

        return $this->getProduct($ids);
    }   

    public function part2(): int {
        $this->createFrequency();
        asort($this->frequency);
        $ids = $this->getNumberOfCommon(3);

        return $this->getProduct($ids);
    }

    private function createFrequency() {
        foreach($this->inputData as $id) {
             $this->frequency[$id] = ($this->frequency[$id] ?? 0) + 1;
        }
    }

    private function getNumberOfCommon(int $number) {
        return array_slice($this->frequency, 0, $number, true);        
    }

    private function getProduct(array $ids) {
        $result = 1;
        // print_r($ids);
        foreach($ids as $key => $id) {
            $result = $result * (int) $key;
        }
        return $result;
    }
    
}
