<?php
header('Content-Type: application/json');

// Read JSON request
$data = json_decode(file_get_contents("php://input"), true);

$snack = $data['snack'] ?? '';
$price = $data['price'] ?? 0;
$cash = $data['cash'] ?? null;
$quantity = $data['quantity'] ?? null;

// Validation
if (empty($cash) || empty($quantity)) {
    echo json_encode([
        "success" => false,
        "message" => "Please fill in both cash and quantity fields."
    ]);
    exit;
}

if (!is_numeric($cash) || !is_numeric($quantity) || $cash <= 0 || $quantity <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid input. Enter positive numbers only."
    ]);
    exit;
}

$total = $price * $quantity;

if ($cash < $total) {
    echo json_encode([
        "success" => false,
        "message" => "Insufficient cash. Total cost is ₱$total."
    ]);
    exit;
}

$change = $cash - $total;

echo json_encode([
    "success" => true,
    "message" => "Transaction successful! You bought $quantity $snack(s) for ₱$total.",
    "change" => $change
]);
?>
