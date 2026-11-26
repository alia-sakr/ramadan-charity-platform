<?php
require_once('Order.php');
require_once('CashPayment.php');
require_once('CardPayment.php');
require_once('WalletPayment.php');
require_once('BasicDonation.php');
require_once('WithNotification.php');
require_once('WithReceipt.php');

// =====================================================
// STRATEGY PATTERN — Payment
// =====================================================
echo "=== Strategy Pattern ===<br>";

$order = new Order();

$order->setPayment(new CashPayment());
$order->checkout(100);

$order->setPayment(new CardPayment());
$order->checkout(250);

$order->setPayment(new WalletPayment());
$order->checkout(75);

// =====================================================
// DECORATOR PATTERN — Donation
// =====================================================
echo "<br>=== Decorator Pattern ===<br>";

$donation = new BasicDonation(50);
echo $donation->getDescription() . " - $" . $donation->getAmount() . "<br>";

$donation = new WithNotification($donation);
echo $donation->getDescription() . " - $" . $donation->getAmount() . "<br>";

$donation = new WithReceipt($donation);
echo $donation->getDescription() . " - $" . $donation->getAmount() . "<br>";

?>
