<?php
declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q2 inheritance
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$food1 = new FoodItem(
    "Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-20"
);

$food2 = new FoodItem(
    "Milk", 35.00, "FD-002", "2027-12-30"
);

$electronic = new ElectronicItem(
    "Headphones", 250.00, "EL-001", 12
);

$phone = new SmartPhone(
    "Samsung Galaxy", 3000.00, "PH-001", 24, 256
);

echo "CAMPUS SHOP PRODUCTS\n\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-12-25";

echo "\nFOOD EXPIRY CHECK\n";

echo "Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk expired: ";
var_dump($food2->isExpired($today));

echo "\nPHONE DISCOUNT\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

echo "\nINHERITANCE CHECK\n";

var_dump($phone instanceof Product);

echo "Parent class: "
    . get_parent_class($phone) . "\n";