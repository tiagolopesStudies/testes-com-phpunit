<?php

namespace Tiagolopes\Tdd\Model;

class Bid
{
    public function __construct(
        private User $user,
        private float $value
    ) {
    }

    public function getUsuario(): User
    {
        return $this->user;
    }

    public function getValor(): float
    {
        return $this->value;
    }
}
