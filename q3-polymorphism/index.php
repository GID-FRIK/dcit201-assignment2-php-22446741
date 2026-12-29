
<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 3: Polymorphism
*/

require_once 'PaymentMethod.php';
require_once 'Network.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

echo "===== QUESTION 3: POLYMORPHISM =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    $totalFees += $payment->getFee(200.00);
    echo "--------------------------\n";
}

echo "Total of all fees: GHS "
    . number_format($totalFees, 2) . "\n\n";


echo "===== INVALID MOBILE MONEY TEST =====\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

    echo checkout($invalidPayment, 200.00);
} catch (InvalidArgumentException $error) {
    echo "Invalid number rejected: "
        . $error->getMessage() . "\n";
}

echo "\n===== END OF QUESTION 3 =====\n";
