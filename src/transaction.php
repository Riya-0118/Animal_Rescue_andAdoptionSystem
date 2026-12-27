<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/vendor/autoload.php';
include "conn.php";

$stripeSecretKey = getenv('STRIPE_SECRET_KEY');

if (!$stripeSecretKey) {
    exit("Stripe secret key is not configured.");
}

\Stripe\Stripe::setApiKey($stripeSecretKey);

$User_id = (int) $_SESSION['user_id'];

$amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_INT);
$message = mysqli_real_escape_string(
    $conn,
    trim($_POST['message'] ?? '')
);

if (
    $amount === false ||
    $amount === null ||
    $amount < 1 ||
    $amount > 100000
) {
    exit("Please enter a valid donation amount.");
}

$sql = "INSERT INTO Donation
        (User_id, Amount, Method, Donation_date, Message, Status)
        VALUES
        ('$User_id', '$amount', 'Stripe', CURDATE(), '$message', 'Pending')";

if (!mysqli_query($conn, $sql)) {
    exit("Unable to save donation details.");
}

$donation_id = mysqli_insert_id($conn);

try {

    $session = \Stripe\Checkout\Session::create([
        'line_items' => [[
            'price_data' => [
                'currency' => 'npr',
                'product_data' => [
                    'name' => 'KumaCare Donation',
                ],
                'unit_amount' => $amount * 100,
            ],
            'quantity' => 1,
        ]],

        'mode' => 'payment',

        'metadata' => [
            'donation_id' => $donation_id,
            'user_id' => $User_id
        ],

        'success_url' => 'http://localhost:8080/success.php?session_id={CHECKOUT_SESSION_ID}',

        'cancel_url' => 'http://localhost:8080/donation.php',
    ]);

    header("Location: " . $session->url);
    exit();

} catch (\Stripe\Exception\ApiErrorException $e) {

    error_log($e->getMessage());

    mysqli_query(
        $conn,
        "UPDATE Donation
         SET Status = 'Failed'
         WHERE Donation_id = '$donation_id'"
    );

    exit("Unable to process your donation. Please try again.");
}