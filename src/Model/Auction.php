<?php

namespace Tiagolopes\Tdd\Model;

class Auction
{
    /** @var Bid[] */
    private array $bids;

    public function __construct(private(set) string $description)
    {
        $this->description = $description;
        $this->bids = [];
    }

    public function receiveBid(Bid $lance): void
    {
        $this->bids[] = $lance;
    }

    /**
     * @return Bid[]
     */
    public function getLances(): array
    {
        return $this->bids;
    }
}
