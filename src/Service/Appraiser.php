<?php

declare(strict_types=1);

namespace Tiagolopes\Tdd\Service;

use Tiagolopes\Tdd\Model\Auction;
use Tiagolopes\Tdd\Model\Bid;

class Appraiser
{
    private(set) float $greatestValue;

    public function __construct()
    {
        $this->greatestValue = 0;
    }

    public function rate(Auction $auction): void
    {
        $bids = $auction->getBids();
        $lastBid = end($bids);

        if ($lastBid instanceof Bid) {
            $this->greatestValue = $lastBid->getValue();
        }
    }
}
