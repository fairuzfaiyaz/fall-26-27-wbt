<?php
// 1. Customer details in variables
$customerName = "Rahim Uddin";
$phone = "01712345678";
$tableNumber = 7;

// 2. Food items: item name => price (Tk)
$items = [
    "Chicken Burger" => 180,
    "Fried Rice"     => 150,
    "Chicken Roll"   => 90,
    "Tea"            => 25,
    "Coffee"         => 60
];

// 4. Function to calculate the total
function total(array $items): float
{
    $sum = 0;
    foreach ($items as $price) {
        $sum = $sum + $price;
    }
    return $sum;
}

$totalBill = total($items);

// 5. Discount with if / elseif / else
if ($totalBill >= 500) {
    $discountPercent = 10;
} elseif ($totalBill >= 300) {
    $discountPercent = 5;
} else {
    $discountPercent = 0;
}

$discount = $totalBill * $discountPercent / 100;
$amountToPay = $totalBill - $discount;

// Extra: Order class with constructor and getTotal()
class Order
{
    public $customer;
    public $items;

    public function __construct($customer, $items)
    {
        $this->customer = $customer;
        $this->items = $items;
    }

    public function getTotal(): float
    {
        $sum = 0;
        foreach ($this->items as $price) {
            $sum = $sum + $price;
        }
        return $sum;
    }
}

$order = new Order($customerName, $items);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Canteen Bill</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 350px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

    <!-- 1. Heading with customer details -->
    <h2>Customer: <?php echo $customerName; ?> | Phone: <?php echo $phone; ?> | Table: <?php echo $tableNumber; ?></h2>

    <!-- 3. Items table using foreach -->
    <table>
        <tr>
            <th>Item</th>
            <th>Price (Tk)</th>
        </tr>
        <?php foreach ($items as $name => $price) { ?>
        <tr>
            <td><?php echo $name; ?></td>
            <td><?php echo $price; ?></td>
        </tr>
        <?php } ?>
    </table>

    <!-- 4 & 5. Total, discount and amount to pay -->
    <p><strong>Total bill:</strong> <?php echo $totalBill; ?> Tk</p>
    <p><strong>Discount (<?php echo $discountPercent; ?>%):</strong> <?php echo $discount; ?> Tk</p>
    <p><strong>Amount to pay:</strong> <?php echo $amountToPay; ?> Tk</p>

    <hr>

    <!-- Extra: total from the Order class -->
    <p><em>Total from Order class for <?php echo $order->customer; ?>:</em> <?php echo $order->getTotal(); ?> Tk</p>

</body>
</html>
