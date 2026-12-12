<?php

namespace day8;

use common\Day;

class Day8 extends Day
{

    public function part1(): string
    {
        /**
         * parse seed, start and lengte
         * get seed
         *  - substr value
         *  - reverse data
         *  - concat
         * 
         */
        // $this->debug = true;
        $split = ": ";

        $seed = explode($split, $this->inputData[0])[1];
        $pwdStart = explode($split, $this->inputData[1])[1];
        $pwdLength = explode($split, $this->inputData[2])[1];

        $this->printOut("Seed", $seed);
        $this->printOut("pwdStart", $pwdStart);
        $this->printOut("pwdLength", $pwdLength);

        $i = 1;
        while (strlen($seed) < ($pwdStart + $pwdLength)) {
            $add = substr($seed, $i - 1, $i);
            $this->printOut("Add", $add);
            $seed = $seed . strrev($add);
            $this->printOut("seedNew", $seed);
            $i++;
        }

        $this->printOut("Seed", $seed);
        return substr($seed, $pwdStart - 1, $pwdLength);
    }

    public function part2(): int
    {
        return 1;
    }
}
