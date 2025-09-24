<?php

declare(strict_types=1);

namespace Tiagolopes\Tdd\Service;

use Tiagolopes\Tdd\Model\Auction;
use Tiagolopes\Tdd\Model\Bid;

class Appraiser
{
    private(set) float $greatestValue;
    private(set) float $lowestValue;

    public function __construct()
    {
        $this->greatestValue = $this->lowestValue = 0.0;
    }

    public function rate(Auction $auction): void
    {
        $bids = $auction->getBids();
        if (!empty($bids)) {
            $this->greatestValue = $this->getGreatestValue($bids);
            $this->lowestValue = $this->getLowestValue($bids);
        }
    }

    private function getGreatestValue(array $bids): float
    {
        return max(array_map(fn (Bid $bid) => $bid->getValue(), $bids));
    }

    private function getLowestValue(array $bids): float
    {
        return min(array_map(fn (Bid $bid) => $bid->getValue(), $bids));
    }
}
