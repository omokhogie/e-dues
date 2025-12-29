<?php
session_start();
$connetion = pg_connect("host=localhost dbname=school user=postgres password='velocity 9'");
if ($connetion) {
    // echo "uuu";
};
if (empty($_SESSION['user']["dcode"])) {
    header("Location: login.php");
    exit();
} else {
    $vin4 = "SELECT * FROM payment WHERE dcode=$1";
    $limit = pg_query_params($connetion, $vin4, array($_SESSION['user']["dcode"]));
    $list1 = [];
    $list2 = [];
    $list3 = [];
    $list4 = [];
    $list5 = [];
    $list6 = [];

    while ($row = pg_fetch_assoc($limit)) {
        $mat = $row["matnumber"];
        $name = $row["fullname"];
        $dep = $row["department"];
        $level = $row["level"];
        $time = $row["date"];
        $amount = $row["amount"];
        array_push($list1, $mat);
        array_push($list2, $name);
        array_push($list3, $dep);
        array_push($list4, $level);
        array_push($list5, $time);
        array_push($list6, $amount);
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
        <div class="flex">
            <div class="vlist">
                <?php foreach ($list1 as $key => $list): ?>
                    <a href="history.php?s=<?= $key ?>" class="flexlist">
                        <div class="flexlist1">
                            <div class="acc1"><?= $_SESSION['user']["dcode"] ?></div>
                            <div class="status"><?= $list ?></div>
                            <div class="time"><?= $list5[$key] ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>


            <div class="view">
                <?php if (isset($_GET["s"]) && $_GET["s"] === "0"): ?>
                    <?php
                    echo "D-CODE: " . htmlspecialchars($_SESSION['user']["dcode"]) . "<br>";
                    echo "Mat-NO: " . htmlspecialchars($list1[0] ?? "") . "<br>";
                    echo "Name: " . htmlspecialchars($list2[0] ?? "") . "<br>";
                    echo "Department: " . htmlspecialchars($list3[0] ?? "") . "<br>";
                    echo "Level: " . htmlspecialchars($list4[0] ?? "") . "<br>";
                    echo "Amount: " . htmlspecialchars($list6[0] ?? "") . "<br>";
                    echo "Time/Date: " . htmlspecialchars($list5[0] ?? "") . "<br>";
                    ?>
                <?php elseif (isset($_GET["s"]) && $_GET["s"] !== ""): ?>
                    <div class="view1">
                        <?php
                        echo "D-CODE: " . htmlspecialchars($_SESSION['user']["dcode"]) . "<br>";
                        echo "Mat-NO: " . htmlspecialchars($list1[$_GET["s"]] ?? "") . "<br>";
                        echo "Name: " . htmlspecialchars($list2[$_GET["s"]] ?? "") . "<br>";
                        echo "Department: " . htmlspecialchars($list3[$_GET["s"]] ?? "") . "<br>";
                        echo "Level: " . htmlspecialchars($list4[$_GET["s"]] ?? "") . "<br>";
                        echo "Amount: " . htmlspecialchars($list6[$_GET["s"]] ?? "") . "<br>";
                        echo "Time/Date: " . htmlspecialchars($list5[$_GET["s"]] ?? "") . "<br>";
                        ?>
                    </div>
                <?php else: ?>
                    <?= "view history" ?>
                <?php endif; ?>


            </div>
        </div>


    </div>
</body>

</html>