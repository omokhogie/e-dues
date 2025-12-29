<?php
date_default_timezone_set('Africa/Lagos');
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $card = $_POST["card"] ?? "";
    $year = $_POST["year"] ?? "";
    $cvv = $_POST["cvv"] ?? "";

    if (empty($card) || empty($year) || empty($cvv)) {
        $error = "All fields are required.";
    } else {
        // Validate card number, year, and CVV
        if (strlen($card) < 16 || strlen($card) > 19) {
            $error = "mismatched info on the card";
        } elseif (!is_numeric($card)) {
            $error = "mismatched info on the card";
        } elseif (is_numeric($year) || strlen($year)>5) {
            $error = "mismatched info on the card";
        } elseif (!is_numeric($cvv) || strlen($cvv) < 3 || strlen($cvv) > 4) {
            $error = "mismatched info on the card";
        } else {
            $connection = pg_connect("host=localhost dbname=school user=postgres password='velocity 9'");
            if (!$connection) {
                // echo "An error occurred while connecting to the database.";
            } else {
                // echo "Connected to the database successfully yyyy.";
            }

            // Insert payment details into the database
            $query = 'INSERT INTO payment (dcode,  fullname, matnumber, department, amount,level,date) VALUES ($1, $2, $3, $4, $5,$6,$7)';
            $re1 = pg_query_params($connection, $query, array($_SESSION['user']["dcode"], $_SESSION['user']["fullname"], $_SESSION['user']["matnumber"],  $_SESSION['user']["department"], 2000,  $_SESSION["level"], date("Y-m-d H:i:s")));
            if (!$re1) {
                $error = "An error occurred while processing your payment.";
            } else {
                // You can redirect to a success page or display a success message
                header("Location: success.php");
                exit();
            }
            // Close the database connection
        }
        
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="desktop.css">
    <link rel="stylesheet" href="/bootstrap-5.3.1-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome-free-5.15.4-web/css/all.css">
    <link rel="stylesheet" href="mobile.css">
</head>

<body>
    <div id="container">
        <div class="reg">
            <h2>awela pay</h2>
            <p><?= $error ?? "" ?></p>
            <form action="paygate.php" method="post">
                <div class="name">
                    <img src="image\Capture.PNG" alt="">
                </div>
                <input type="text" name="card" id="" class="name" placeholder="card number">
                <input type="text" name="year" id="" class="name" placeholder="year" style="width: 50px;">
                <input type="text" name="cvv" id="" class="name" placeholder="cvv" style="width: 50px;">
                <input type="submit" value="pay" id="send">
            </form>
        </div>
    </div>
</body>

</html>