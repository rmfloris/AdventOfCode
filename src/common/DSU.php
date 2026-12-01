<?php

namespace common;

/**
 * Disjoint Set Union
 * https://cp-algorithms.com/data_structures/disjoint_set_union.html
 */

class DSU {
    private $parent = [];
    private $size = [];

    public function makeSet(int $id) {
        $this->parent[$id] = $id;
        $this->size[$id] = 1;
    }
    
    public function findSet(int $id) {
        if($id == $this->parent[$id]) return $id;

        $root = $this->findSet($this->parent[$id]);
        $this->parent[$id] = $root; 
        return $root;
    }

    public function unionSets(int $idA, int $idB) {
        $rootA = $this->findSet($idA);
        $rootB = $this->findSet($idB);

        if($rootA != $rootB) {
            if($this->size[$rootA] < $this->size[$rootB]) {
                $this->parent[$rootA] = $rootB;
                $this->size[$rootB] += $this->size[$rootA];
            } else{
                $this->parent[$rootB] = $rootA;
                $this->size[$rootA] += $this->size[$rootB];
            }
            return true;
        }
        return false;
    }

    public function getSetSize(int $id) {
        return $this->size[$this->findSet($id)];
    }

    public function getAllRootSizes(): array {
        $rootSizes = [];
        foreach ($this->parent as $id => $parent) {
            if ($id == $parent) {
                $rootSizes[] = $this->size[$id];
            }
        }
        return $rootSizes;
    }
}