<?php
// Initialize variables
$receipt = "";
$total = 0;
$change = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve customer info
    $fname = $_POST["firstName"];
    $lname = $_POST["lastName"];
    $email = $_POST["email"];
    $contact = $_POST["contactNumber"];
    $deliveryDate = $_POST["deliveryDate"];
    $size = $_POST["size"] ?? "Not selected";

    // Pizza quantities
    $pepQty = isset($_POST["pepperoni"]) ? intval($_POST["pepperoniQty"]) : 0;
    $cheQty = isset($_POST["cheezy"]) ? intval($_POST["cheezyQty"]) : 0;
    $hawQty = isset($_POST["hawaiian"]) ? intval($_POST["hawaiianQty"]) : 0;

    // Prices
    $pricePep = 150;
    $priceChe = 170;
    $priceHaw = 160;

    // Calculate total
    $total = ($pepQty * $pricePep) + ($cheQty * $priceChe) + ($hawQty * $priceHaw);

    // Money given
    $money = $_POST["moneyGiven"] ?? 0;
    $change = $money - $total;

    // Build receipt
    $receipt .= "===== ANGEL'S PIZZA RECEIPT =====\n\n";
    $receipt .= "Customer Name: $fname $lname\n";
    $receipt .= "Email: $email\n";
    $receipt .= "Contact: $contact\n";
    $receipt .= "Delivery Date: $deliveryDate\n";
    $receipt .= "Size: $size\n\n";

    $receipt .= "Order Summary:\n";
    if ($pepQty > 0) $receipt .= "• Pepperoni x $pepQty\n";
    if ($cheQty > 0) $receipt .= "• Cheezy x $cheQty\n";
    if ($hawQty > 0) $receipt .= "• Hawaiian x $hawQty\n";

    $receipt .= "\n----------------------------------\n";
    $receipt .= "TOTAL: ₱$total\n";
    $receipt .= "MONEY GIVEN: ₱$money\n";
    $receipt .= "CHANGE: ₱$change\n";
    $receipt .= "----------------------------------\n\n";
    $receipt .= "Thank you for ordering at Angel's Pizza!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Angel's Pizza Order Form (PHP)</title>

    <style>
        body {
            background-image: url('th.jpg');
            background-size: cover;
            padding: 20px;
            font-family: Arial;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 350px;
        }
        textarea {
            width: 100%;
        }
        .receipt-box {
            white-space: pre-wrap;
            background: #fff;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
            width: 350px;
        }
    </style>
</head>

<body>

<h1>Angel's Pizza Order Form</h1>

<form method="POST" action="">

    <label>First Name:</label><br>
    <input type="text" name="firstName" required><br>

    <label>Last Name:</label><br>
    <input type="text" name="lastName" required><br>

    <label>Email Address:</label><br>
    <input type="email" name="email"><br>

    <label>Contact Number:</label><br>
    <input type="tel" name="contactNumber"><br>

    <label>Preferred Delivery Date:</label><br>
    <input type="text" name="deliveryDate" placeholder="mm/dd/yyyy"><br><br>

    <p><b>Size:</b></p>
    <input type="radio" name="size" value="Small"> Small
    <input type="radio" name="size" value="Medium"> Medium
    <input type="radio" name="size" value="Large"> Large
    <br><br>

    <p><b>Flavors:</b></p>

    <input type="checkbox" name="pepperoni">
    <label>Pepperoni (₱150)</label>
    <input type="number" name="pepperoniQty" min="0" value="0"><br>

    <input type="checkbox" name="cheezy">
    <label>Cheezy (₱170)</label>
    <input type="number" name="cheezyQty" min="0" value="0"><br>

    <input type="checkbox" name="hawaiian">
    <label>Hawaiian (₱160)</label>
    <input type="number" name="hawaiianQty" min="0" value="0"><br><br>

    <label>Money Given by Buyer:</label><br>
    <input type="number" name="moneyGiven"><br><br>

    <label>GCash/PayMaya Number:</label><br>
    <input type="text" name="gcash"><br>

    <label>PIN (hidden):</label><br>
    <input type="password" name="pin"><br><br>

    <textarea name="notes" rows="2" placeholder="Any special instructions?"></textarea><br><br>

    <input type="submit" value="Submit Order">

</form>

<?php if ($receipt): ?>
    <div class="receipt-box">
        <h3>Receipt</h3>
        <pre><?= $receipt ?></pre>
    </div>
<?php endif; ?>

</body>
</html>


