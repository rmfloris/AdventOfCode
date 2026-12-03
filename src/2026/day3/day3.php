<?php

namespace day3;

use common\Day;
use common\Map;

class Day3 extends Day {
    private Map $map;
    private string $tree = "#";
    private int $validBoxes = 0;

    public function part1(): int {
        /**
         * loop through box sizes
         * find next tree
         * see if the box fits
         */
        $this->debug = true;

        $width = strlen($this->inputData[0]);
        $height = count($this->inputData);

        $this->map = new Map();
        $this->map->createMapWithValue(count($this->inputData), strlen($this->inputData[0]), ".");

        foreach ($this->inputData as $row => $rowValues) {
            for($column=0;$column<strlen($rowValues);$column++) {
                $this->map->setPointValue($row, $column, $rowValues[$column]);
            }
        }

        for($boxWidth=5; $boxWidth<=min($width, $height);$boxWidth++) {
            echo "Count ". $this->validBoxes ." - \n"; 
            echo "-------". $boxWidth ."---------\n";
            for($row=0; $row<count($this->inputData); $row++) {
                for($column=0; $column<count($this->inputData); $column++) {

                    if($this->map->getPointValue($row, $column) !== $this->tree) continue;
                                
                    if($column > $width - $boxWidth) {
                        $this->printOut("width", "too width");
                        continue;
                    }
                    if($column === false) {
                        $this->printOut("no column", "no Column");
                        continue;
                    }
    
                    if($this->validBox($row, $column, $boxWidth)) {
                        $this->validBoxes += 1;
                        $this->printOut("valid", "valid");
                    }
                    // echo $row ." - ". $column ." - ". $this->map->getPointValue($row, $column) ."\n\n";
                }


            }
            

        }
        $this->map->printMap();

        return $this->validBoxes;
    }

    private function validBox(int $row, int $col, int $size) {
        if($this->map->getPointValue($row+$size, $col) != $this->tree) return false;
        if($this->map->getPointValue($row+$size, $col+$size) != $this->tree) return false;
        if($this->map->getPointValue($row, $col+$size) != $this->tree) return false;
        return true;
    }

    public function part2(): int {
        return 1;
    }
    
}
