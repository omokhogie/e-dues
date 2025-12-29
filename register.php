<?php
session_start();
$connection = pg_connect("host=localhost dbname=school user=postgres password='velocity 9'");
if (!$connection) {
    // echo "An error occurred while connecting to the database.";
} else {
    // echo "Connected to the database successfully yyyy.";
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $mat_no = $_POST["mat-number"] ?? "";
    $name = $_POST["fullname"] ?? "";
    $add = $_POST["address"] ?? "";
    $email = $_POST["email"] ?? "";
    $dcode = $_POST["dcode"] ?? "";
    $phone = $_POST["phone"] ?? "";
    $department = $_POST["department"] ?? "";
    $password = $_POST["password"] ?? "";
    $cpassword = $_POST["cpassword"] ?? "";
    // print_r($profile_path);
    if (
        empty($mat_no) || empty($name) || empty($email) || empty($phone)
        || empty($add) || empty($dcode) || empty($department) || empty($password) || empty($cpassword)
    ) {
        $error = "require fields cannot be empty";
    } else {
        $query = 'SELECT * FROM listings WHERE dcode=$1 OR matnumber=$2';
        $resul = pg_query_params($connection, $query, array($dcode, $mat_no));

        if (pg_num_rows($resul) > 0) {
            $row = pg_fetch_assoc($resul);
            // $_SESSION['user'] = $row;
            $error = "already created";
        } else {
            if ($password !== $cpassword) {
                $error = "please the password and confirm password must be the same";
            } else {
                $word = 'INSERT INTO listings (dcode, fullname, matnumber, email, phone, address, department, password, cpassword) 
                VALUES ($1, $2, $3, $4, $5, $6, $7, $8,$9)';
                $re1 = pg_query_params($connection, $word, array($dcode, $name, $mat_no,  $email, $phone, $add, $department, $password, $cpassword));
                if ($re1) {
                    header("location:login.php");
                } else {
                    $error = "something went wrong please try again";
                }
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
    <div id="container">
        <!-- the nav bar start -->
        <div id="nav">
            <div class="logoname">
                <h2 class="mainname"><?= $_SESSION['user']["fullname"] ?? "computing" ?></h2>
            </div>
            <div class="link">
                <a href="mainpage.php" id="link1">home</a>
                <a href="about.php" class="navlink">about</a>
                <a href="courses.php" class="navlink">courses</a>
                <a href="register.php" class="navlink">register</a>
                <a href="login.php" class="navlink">login</a>
            </div>
            <div class="toggle">
                <i class="fa fa-align-justify" aria-hidden="true"></i>
                <div class="mlink" style="display:none;">
                    <a href="mainpage.php" id="link1">home</a>
                    <a href="about.php" class="navlink">about</a>
                    <a href="courses.php" class="navlink">courses</a>
                    <a href="register.php" class="navlink">register</a>
                    <a href="login.php" class="navlink">login</a>
                </div>
            </div>
        </div>
        <!-- the nav bar end -->
        <!-- registar start -->
        <div class="reg">
            <?php if (empty($_SESSION['user'])): ?>
                <h2>registration</h2>
                <p><?= $error ?? "" ?></p>
                <form action="register.php" method="post">
                    <input type="text" name="fullname" id="" class="name" placeholder="fullname">
                    <input type="text" name="mat-number" id="" class="name" placeholder="matriculation">
                    <input type="email" name="email" id="" class="name" placeholder="email">
                    <input type="text" name="address" id="" class="name" placeholder="home address">
                    <input type="text" name="dcode" id="" class="name" placeholder="DCODE">
                    <input type="text" name="phone" id="" class="name" placeholder="phone number">
                    <input type="text" name="department" id="" class="name" placeholder="department">
                    <input type="password" name="password" id="" class="name" placeholder="password">
                    <input type="password" name="cpassword" id="" class="name" placeholder="confirm password">
                    <input type="submit" value="submit" id="send">
                </form>
            <?php else: ?>
                <h2>you are already registered</h2>

            <?php endif; ?>
        </div>
        <!-- registar end -->
        <!-- the end  start -->
        <div class="end ">
            <!-- jjhhh -->
            <div class="quick">
                <div class="blogs">
                    <h5 class="title45">Quick Links</h5>
                    <a href="mainpage.php" class="yellow1">Home</a>
                    <a href="about.php" class="quickline">About</a>
                    <a href="register.php" class="quickline">Registration</a>
                    <a href="contact.php" class="quickline">Contact Us
                    </a>

                </div>
                <div class="blogs">
                    <h5 class="title45">Blog</h5>
                    <p class="paragraph30">
                        There are many variations of <br> passages of Lorem Ipsum <br> available, but the majority have <br> suffered
                    </p>
                    <div class="fa">
                        <a href="#"> <i class="fa fa-facebook" aria-hidden="true"></i></a>
                    </div>
                </div>
                <div class="blogs">
                    <h5 class="title45">Newsletter</h5>
                    <form action method="post">
                        <input type="email" name="email1" id="write" placeholder="Enter Your Email">
                        <input type="submit" value="subscribe" id="submi">
                    </form>

                </div>
            </div>
            <!-- yyyyyyy -->
            <div class="copyright">
                <p class="copy1">2024 All Rights Reserved. Design by </p>
                <p class="copy1">Free html Templates Distribution by </p>
                <p class="copy1">ThemeWagon</p>
                <p class="copy">2024 All Rights Reserved. Design by Free html Templates Distribution by <strong>ThemeWagon</strong></p>
            </div>
        </div>
        <!-- the end  -->
        <script src="script1.js"></script>
    </div>
</body>

</html>