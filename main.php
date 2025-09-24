<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Tiagolopes\Tdd\Model\Auction;
use Tiagolopes\Tdd\Model\Bid;
use Tiagolopes\Tdd\Model\User;
use Tiagolopes\Tdd\Service\Appraiser;

$auction = new Auction('Vintage Car Auction');
$user1 = new User('Alice');
$user2 = new User('Bob');

$bid1 = new Bid($user1, 1200);
$bid2 = new Bid($user2, 1500.0);

$auction->receiveBid($bid1);
$auction->receiveBid($bid2);

$appraiser = new Appraiser();
$appraiser->rate($auction);
echo "The highest bid is: " . $appraiser->greatestValue . "\n";
