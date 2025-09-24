<?php

declare(strict_types=1);

namespace Tests\Service;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tiagolopes\Tdd\Model\Auction;
use Tiagolopes\Tdd\Model\Bid;
use Tiagolopes\Tdd\Model\User;
use Tiagolopes\Tdd\Service\Appraiser;

class AppraiserTest extends TestCase
{
    #[Test]
    public function appraiserShouldFindTheGreatestValue(): void
    {
        $auction = new Auction('Vintage Car Auction');
        $user1 = new User('Alice');
        $user2 = new User('Bob');

        $bid1 = new Bid($user1, 1800.0);
        $bid2 = new Bid($user2, 1500.0);

        $auction->receiveBid($bid1);
        $auction->receiveBid($bid2);

        $appraiser = new Appraiser();
        $appraiser->rate($auction);

        $this->assertEquals(1800.00, $appraiser->greatestValue);
    }

    #[Test]
    public function appraiserShouldFindTheLowestValue(): void
    {
        $auction = new Auction('Vintage Car Auction');
        $user1 = new User('Alice');
        $user2 = new User('Bob');

        $bid1 = new Bid($user1, 1800.0);
        $bid2 = new Bid($user2, 1500.0);

        $auction->receiveBid($bid1);
        $auction->receiveBid($bid2);

        $appraiser = new Appraiser();
        $appraiser->rate($auction);

        $this->assertEquals(1500.00, $appraiser->lowestValue);
    }
}
