
<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 2: Inheritance
*/

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== FOOD ITEMS =====\n";

$rice = new FoodItem(
    "Jasmine Rice",
    120.00,
    "FOOD001",
    "2025-10-15"
);

$milk = new FoodItem(
    "Milk Powder",
    85.00,
    "FOOD002",
    "2027-08-20"
);

echo $rice->getSummary() . "\n";
echo "Expired: " . ($rice->isExpired() ? "Yes" : "No") . "\n\n";

echo $milk->getSummary() . "\n";
echo "Expired: " . ($milk->isExpired() ? "Yes" : "No") . "\n\n";


echo "===== ELECTRONIC ITEMS =====\n";

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "ELEC001",
    24
);

echo $laptop->getSummary() . "\n\n";


echo "===== SMARTPHONE =====\n";

$phone = new SmartPhone(
    "Samsung Galaxy",
    3200.00,
    "PHONE001",
    12,
    256
);

echo $phone->getSummary() . "\n";

echo "Price before discount: GH₵";
echo number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GH₵";
echo number_format($phone->getPrice(), 2) . "\n\n";


echo "===== INHERITANCE TESTS =====\n";

echo "Is smartphone a Product? ";
echo ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . "\n";

echo "ElectronicItem parent class: ";
echo get_parent_class($laptop) . "\n";

echo "\n===== END OF QUESTION 2 =====\n";
