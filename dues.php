<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["level"] = $_POST["level"];
    // echo $_SESSION["level"];
    header("Location: paygate.php");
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
    <div id="nav">
            <div class="logoname">
            <h2 class="mainname"><?=$_SESSION['user']["fullname"]??"computing"?></h2>
            </div>
            <div class="link">
                <a href="mainpage.php" id="link1">home</a>
                <a href="history.php" class="navlink">history</a>
            </div>
            <div class="toggle">
                <i class="fa fa-align-justify" aria-hidden="true"></i>
                <div class="mlink"style="display:none;">
                    <a href="mainpage.php" id="link1">home</a>
                    <a href="history.php" class="navlink">history</a>
                </div>
            </div>
        </div>
        <?php if (!empty($_SESSION['user'])): ?>
            <form action="dues.php" method="post" class="heg">
                <div class="name border"><?= $_SESSION['user']["fullname"] ?? "" ?></div>
                <div class="name border"><?= $_SESSION['user']["dcode"] ?? "" ?></div>
                <div class="name border"><?= $_SESSION['user']["matnumber"] ?? "" ?></div>
                <div class="name border"><?= ($_SESSION['user']["department"] ?? "") . "dues" ?></div>
                <div class="name border"><?= "₦2000" ?></div>
                <input type="text" name="level" id="" class="name border" placeholder="level">
                <input type="submit" value="submit" id="send">
            </form>
        <?php else: ?>
            <form action="dues.php" method="post" class="heg">
            <div class="name border">please login for you to pay your department fess </div>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>