<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/vendor/autoload.php';
include "conn.php";

\Stripe\Stripe::setApiKey(getenv('STRIPE_SECRET_KEY'));

$paymentSuccess = false;
$donationAmount = 0;

if (isset($_GET['session_id'])) {

    $session_id = $_GET['session_id'];

    try {

        $checkoutSession = \Stripe\Checkout\Session::retrieve($session_id);

        $donation_id = (int) $checkoutSession->metadata->donation_id;
        $User_id = (int) $_SESSION['user_id'];

        if (
            $checkoutSession->payment_status === 'paid' &&
            (int) $checkoutSession->metadata->user_id === $User_id
        ) {

            $sql = "UPDATE Donation
                    SET Status = 'Completed'
                    WHERE Donation_id = '$donation_id'
                    AND User_id = '$User_id'";

            if (mysqli_query($conn, $sql)) {
                $paymentSuccess = true;
                $donationAmount = $checkoutSession->amount_total / 100;
            }
        }

    } catch (\Stripe\Exception\ApiErrorException $e) {
        error_log($e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Donation Status - KumaCare</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f8f4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .success-container {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            padding: 45px 35px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
        }

        .success-icon {
            width: 90px;
            height: 90px;
            background: #e5f4e7;
            color: #2e7d32;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            margin: 0 auto 25px;
        }

        .error-icon {
            background: #fdeaea;
            color: #d32f2f;
        }

        h1 {
            color: #2e7d32;
            font-size: 27px;
            margin-bottom: 12px;
        }

        .error-title {
            color: #d32f2f;
        }

        .description {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .amount-box {
            background: #f0f7f0;
            border: 1px solid #dcebdc;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 25px;
        }

        .amount-box p {
            color: #777;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .amount {
            color: #2e7d32;
            font-size: 26px;
            font-weight: 700;
        }

        .buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn {
            display: block;
            text-decoration: none;
            padding: 13px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary {
            background: #2e7d32;
            color: white;
        }

        .btn-primary:hover {
            background: #256428;
        }

        .btn-secondary {
            border: 1px solid #2e7d32;
            color: #2e7d32;
        }

        .btn-secondary:hover {
            background: #f0f7f0;
        }

        .footer-text {
            color: #999;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .success-container {
                padding: 35px 20px;
            }

            h1 {
                font-size: 23px;
            }
        }

    </style>
</head>

<body>

<div class="success-container">

    <?php if ($paymentSuccess) { ?>

        <div class="success-icon">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1>Thank You for Donating!</h1>

        <p class="description">
            Your donation has been received successfully.
            Your kindness helps us rescue and care for street animals.
        </p>

        <div class="amount-box">
            <p>Donation Amount</p>

            <div class="amount">
                Rs. <?php echo number_format($donationAmount, 2); ?>
            </div>
        </div>

        <div class="buttons">

            <a href="userdashboard.php" class="btn btn-primary">
                <i class="fa-solid fa-house"></i>
                Go to Dashboard
            </a>

            <a href="mydonation.php" class="btn btn-secondary">
                <i class="fa-solid fa-heart"></i>
                View My Donations
            </a>

        </div>

    <?php } else { ?>

        <div class="success-icon error-icon">
            <i class="fa-solid fa-circle-exclamation"></i>
        </div>

        <h1 class="error-title">Payment Not Verified</h1>

        <p class="description">
            We could not verify your donation payment.
            Please check your donation history before trying again.
        </p>

        <div class="buttons">

            <a href="mydonation.php" class="btn btn-primary">
                View My Donations
            </a>

            <a href="donation.php" class="btn btn-secondary">
                Return to Donation Page
            </a>

        </div>

    <?php } ?>

    <p class="footer-text">
        KumaCare - Every street animal deserves a door that opens.
    </p>

</div>

</body>
</html>
