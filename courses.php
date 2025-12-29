<?php
 require "courselist.php"?>
 <?php
 session_start();
 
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
                <h2 class="mainname"><?=$_SESSION['user']["fullname"]??"computing"?></h2>
            </div>
            <div class="link">
                <a href="mainpage.php" id="link1">home</a>
                <a href="about.php" class="navlink">about</a>
                <a href="courses.php" class="navlink">courses</a>
                <!-- <a href="our.php" class="navlink">our team</a> -->
                <a href="register.php" class="navlink">register</a>
            </div>
            <div class="toggle">
                <i class="fa fa-align-justify" aria-hidden="true"></i>
                <div class="mlink" style="display:none;">
                    <a href="mainpage.php" id="link1">home</a>
                    <a href="about.php" class="navlink">about</a>
                    <a href="courses.php" class="navlink">courses</a>
                    <!-- <a href="our.php" class="navlink">our team</a> -->
                    <a href="register.php" class="navlink">register</a>
                </div>
            </div>
        </div>
        <!-- the nav bar end -->
        <!-- Courses Categories start -->
        <div class="courses  ">
            <div class="page1">
                <p class="title12">Categories</p>
                <h2 class="title13">Courses Categories</h2>
            </div>
            <div class="page2">
                <div class="courses1">
                    <div class="big1"></div>
                    <div class="big2">
                        <div class="big3"></div>
                        <div class="big4"></div>
                    </div>


                </div>
                <div class="courses2"></div>
            </div>
        </div>
        <!-- Courses Categories end -->
        <!-- popular courses start -->
        <div class="menufood">
            <div class="mhead">
                <p class="mtitle">courses list</p>
            </div>
            <?php if(!empty($_SESSION['user'])):?>
            <?php foreach($computer as $key =>$list ):?>
            <div class="mbody">
                <!-- ............... -->
                <div class="mfood">
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7" style="display: none;"><img src="menu/course-1.jpg" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?=$key?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price" style="display: none;">₦200k</h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2"></p>
                        </div>
                    </div>
                    <!-- ........end........ -->
                    
                </div>
                <!-- ................ -->
                <div class="mfood">
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7" style="display: none;"><img src="menu/course-2.jpg" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?=$list?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price" style="display: none;" >₦180k</h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2"></p>
                        </div>

                    </div>
                    <!-- ........end........ -->
                   
                </div>
            </div>
        <?php endforeach?>
        <?php else:?>
            <div class="mhead">
                <p class="mtitle">please login or register</p>
            </div>
        <?php endif;?>
        </div>
        <!-- popular courses end -->
        <!-- the end  start -->
        <div class="end space">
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