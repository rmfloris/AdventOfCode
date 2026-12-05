<?php

namespace day5;

use common\Day;
use common\Queue;

class Day5 extends Day
{
    private array $possibleNumbers = [];
    private int $max = 9999;

    public function part1(): int
    {
        $this->debug = true;
        $options = explode(" ", $this->inputData[0]);
        $instructions = [];

        for ($f = 0; $f < count($options); $f++) {
            for ($s = 0; $s < count($options); $s++) {
                for ($t = 0; $t < count($options); $t++) {
                    $instructions[] = array(
                        $options[$f],
                        $options[$s],
                        $options[$t]
                    );
                }
            }
        }
        $currentValue = 0;
        foreach ($instructions as $inputs) {
            foreach ($inputs as $input) {
                $currentValue = $this->calculate($currentValue, $input);
            }
            $this->possibleNumbers[$currentValue] = $currentValue;
            $currentValue = 0;
        }
        return array_sum($this->possibleNumbers);
    }



    public function part2(): int
    {
        $this->debug = true;
        $buttons = explode(" ", $this->inputData[0]);

        $queue = new Queue();
        $queue->insert([0]);
        $seen = [0 => true];

        while ($queue->isNotEmpty()) {
            $value = $queue->shift()[0];
            foreach ($buttons as $button) {
                $next = $this->calculate($value, $button);
                if (!isset($seen[$next])) {
                    $seen[$next] = true;
                    $queue->insert([$next]);
                }
            }
        }

        return array_sum(array_keys($seen));
    }

    private function calculate(int $value, string $button)
    {
        ['action' => $action, 'first' => $first] = $parsed = $this->getActionAndValue($button);
        $second = $parsed['second'] ?? null;

        switch ($action) {
            case 'set':
                if ($value === 0) {
                    return $first;
                } else {
                    $newValue = (int) $value . $first;
                    return $newValue > $this->max ? $value : $newValue;
                }
            case 'bksp':
                return intdiv($value, 10);
            case "/":
                return intdiv($value, $first);
            case "*";
                $newValue = $value * (int) $first;
                return $newValue > $this->max ? $value : $newValue;
            case "replace":
                return (int)str_replace($first, $second, (string)$value);
            case "oct":
                $newValue = $this->convertToOctal($value);
                return $newValue > $this->max ? $value : $newValue;
        }
    }

    private function convertToOctal(int $value)
    {
        /**
         * 123 / 8 = 15R3
         * 15 / 8 =  1R7
         * 1 / 8 =   0R1
         * outcome = 173
         */
        $rest = [];
        if ($value === 0) return 0;

        while ($value > 0) {
            $outcome = floor($value / 8);
            $rest[] = $value - $outcome * 8;
            $value = $outcome;
        }
        return (int) join("", array_reverse($rest));
    }

    private function getActionAndValue(string $input)
    {
        $pattern = '/\[(?:(?<action>[*\/])(?<first>\d+)|(?<first>\d+)(?:->(?<second>\d+))?|(?<action>bksp|oct))\]/J';
        preg_match($pattern, $input, $matches);

        $named = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        if (isset($named['first']) && isset($named['second']) && $named['action'] === "") {
            $named['action'] = "replace";
        }
        if (isset($named['first']) && !isset($named['second']) && $named['action'] === "") {
            $named['action'] = "set";
        }
        return $named;
    }
}
