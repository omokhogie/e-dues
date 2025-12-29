<?php
session_start();
if (!empty($_SESSION['user'])) {
    session_unset();
    session_destroy();
    header("Location: mainpage.php");
} else {
    $connection = pg_connect("host=localhost dbname=school user=postgres password='velocity 9'");
    if (!$connection) {
        // echo "An error occurred while connecting to the database.";
    } else {
        // echo "Connected to the database successfully yyyy.";
    }
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $dcode = $_POST["dcode"] ?? "";
        $password = $_POST["password"] ?? "";

        if (empty($dcode) || empty($password)) {
            $error = "require fields cannot be empty";
        } else {
            $query = 'SELECT * FROM listings WHERE dcode=$1 AND password=$2';
            $result = pg_query_params($connection, $query, array($dcode, $password));

            if (pg_num_rows($result) > 0) {
                $row = pg_fetch_assoc($result);
                $_SESSION['user'] = $row;
                header("Location: mainpage.php");
                // exit();
            } else {
                $error = "Invalid DCODE or password";
            }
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
    <div id="contianer" style="height: 100vh; width: 100vw; display: flex; flex-direction:column; justify-content: center; align-items: center;">
        <h2>login</h2>
        <p><?= $error ?? "" ?></p>
        <form action="login.php" method="post">
            <input type="text" name="dcode" id="" class="name" placeholder="DCODE">
            <input type="password" name="password" id="" class="name" placeholder="password">
            <input type="submit" value="submit" id="send">
        </form>
    </div>
</body>

</html>