<?php

namespace App\Dto;

abstract class Dto
{
    public function has(string $key): bool {
        return isset($this->toArray()[$key]);
    }
    abstract public function toArray(): array;
}
