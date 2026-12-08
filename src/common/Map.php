<?php

namespace common;

use InvalidArgumentException;

class Map
{
    private array $map = [];

    public function createMap(int $rows, int $columns): void
    {
        $this->map = array_fill(0, $rows, array_fill(0, $columns, null));
    }

    public function createMapWithValue(int $rows, int $columns, int|string $value): void
    {
        $this->map = array_fill(0, $rows, array_fill(0, $columns, $value));
    }

    public function setPointValue(int $row, int $column, mixed $value)
    {
        if ($this->isInvalidCoordinate($row, $column)) throw new InvalidArgumentException("Invalid map coordinates");

        $this->map[$row][$column] = $value;
    }

    public function addRowWithValue(int $row, array $value)
    {
        if (!$this->isValidRow($row)) throw new InvalidArgumentException("Invalid row");

        $this->map[$row] = $value;
    }

    public function getPointValue(int $row, int $column)
    {
        // if($this->isInvalidCoordinate($row, $column)) throw new InvalidArgumentException("Invalid map coordinates");
        if ($this->isInvalidCoordinate($row, $column)) return null;
        return $this->map[$row][$column];
    }

    public function isInvalidCoordinate(int $row, int $column): bool
    {
        return !$this->isValidCoordinate($row, $column);
    }

    public function isValidCoordinate(int $row, int $column): bool
    {
        return isset($this->map[$row]) && array_key_exists($column, $this->map[$row]);
    }

    public function isValidRow(int $row)
    {
        return isset($this->map[$row]);
    }

    public function isInValidRow(int $row)
    {
        return !isset($this->map[$row]);
    }

    public function getRow(int $row)
    {
        if (!$this->isValidRow($row)) {
            throw new InvalidArgumentException("Row index out of bounds");
        }
        return $this->map[$row];
    }

    public function getColumn(int $inputColumn)
    {
        $column = [];
        foreach ($this->map as $y => $row) {
            if (!isset($row[$inputColumn])) {
                throw new InvalidArgumentException("Column index out of bounds");
            }
            $column[] = $row[$inputColumn];
        }
        return $column;
    }

    public function getMap()
    {
        return $this->map;
    }

    public function printMap()
    {
        foreach ($this->map as $row) {
            echo implode("\t", array_map(function ($value) {
                return $value === null ? '.' : $value;
            }, $row)) . "\n";
        }
    }

    public function getPointForValue(int|string $value): ?array
    {
        foreach ($this->map as $y => $row) {
            $x = array_search($value, $row, true);

            if ($x !== false) {
                return ['x' => $x, 'y' => $y];
            }
        }

        return null;
    }
}
