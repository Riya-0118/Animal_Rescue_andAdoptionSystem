<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Page</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8faf8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .donation-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            text-align: center;
            box-shadow: 5px 5px 30px 0px #2e7d324a;
        }

        h1 {
            color: #2E7D32;
        }

        p {
            color: #555;
        }

        .amount-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 20px 0;
        }

        .amount-btn {
            padding: 12px;
            border: 1px solid #2E7D32;
            background: white;
            color: #2E7D32;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .amount-btn:hover,
        .amount-btn.active {
            background: #2E7D32;
            color: white;
        }

        .custom-label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
        }

        .custom-amount {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .donate-btn {
            width: 100%;
            padding: 12px;
            background: #2E7D32;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .donate-btn:hover {
            background: white;
            color: #2E7D32;
            border: 1px solid #2E7D32;
        }

        .return-btn {
            display: block;
            margin-top: 15px;
            color: #2E7D32;
            text-decoration: none;
            font-size: 15px;
        }

        .return-btn:hover {
            text-decoration: underline;
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body>

    <div class="donation-container">
        <h1>Donation Page</h1>
        <p>Thank you for your interest in donating!</p>

        <form action="transaction.php" method="POST" id="donationForm">

            <div class="amount-options">
                <button type="button" class="amount-btn active" data-amount="500">
                    Rs. 500
                </button>

                <button type="button" class="amount-btn" data-amount="1000">
                    Rs. 1,000
                </button>

                <button type="button" class="amount-btn" data-amount="2000">
                    Rs. 2,000
                </button>

                <button type="button" class="amount-btn" data-amount="3000">
                    Rs. 3,000
                </button>

                <button type="button" class="amount-btn" data-amount="5000">
                    Rs. 5,000
                </button>

                <button type="button" class="amount-btn" data-amount="10000">
                    Rs. 10,000
                </button>
            </div>

            <label for="customAmount" class="custom-label">
                Or Enter Custom Amount (NPR)
            </label>

            <input
                type="number"
                id="customAmount"
                class="custom-amount"
                placeholder="Enter your amount"
                min="1"
                max="100000"
                step="1"
            >

            <input
                type="hidden"
                name="amount"
                id="selectedAmount"
                value="500"
            >

            <button type="submit" class="donate-btn">
                Donate Now
            </button>

        </form>

        <a href="index.php" class="return-btn">&larr; Return to Home</a>
    </div>

    <script>
        const amountButtons = document.querySelectorAll(".amount-btn");
        const customAmount = document.getElementById("customAmount");
        const selectedAmount = document.getElementById("selectedAmount");
        const donationForm = document.getElementById("donationForm");

        amountButtons.forEach(button => {
            button.addEventListener("click", function () {
                amountButtons.forEach(btn => btn.classList.remove("active"));

                this.classList.add("active");

                selectedAmount.value = this.dataset.amount;
                customAmount.value = "";
            });
        });

        customAmount.addEventListener("input", function () {
            amountButtons.forEach(btn => btn.classList.remove("active"));

            selectedAmount.value = this.value;
        });

        donationForm.addEventListener("submit", function (event) {
            const amount = Number(selectedAmount.value);

            if (
                !Number.isInteger(amount) ||
                amount < 1 ||
                amount > 100000
            ) {
                event.preventDefault();
                alert("Please enter an amount between Rs. 1 and Rs. 100,000.");
            }
        });
    </script>

</body>
</html>