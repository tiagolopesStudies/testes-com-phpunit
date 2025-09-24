<?php

namespace Tiagolopes\Tdd\Model;

class User
{
    public function __construct(private string $name)
    {
    }

    public function getNome(): string
    {
        return $this->name;
    }
}
