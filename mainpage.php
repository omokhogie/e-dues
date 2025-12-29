<?php require "array1.php" ?>
<?php require "function.php" ?>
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
                <a href="register.php" class="navlink">register</a>
                <a href="dues.php" class="navlink">dues</a>
                <a href="login.php" class="navlink">login</a>
            </div>
            <div class="toggle">
                <i class="fa fa-align-justify" aria-hidden="true"></i>
                <div class="mlink"style="display:none;">
                    <a href="mainpage.php" id="link1">home</a>
                    <a href="about.php" class="navlink">about</a>
                    <a href="courses.php" class="navlink">courses</a>
                    <a href="register.php" class="navlink">register</a>
                    <a href="dues.php" class="navlink">dues</a>
                    <a href="login.php" class="navlink">login</a>
                </div>
            </div>
        </div>
        <!-- the nav bar end -->
        <!-- the banner start -->
        <div class="banner">
            <!-- the text and but -->
            <div class="dark">
                <div class="text1">
                    <div class="text2">
                        <p class="title1">unidel</p>
                        <h1 class="text4">e-registration</h1>
                        <h1 class="text4 t4">e-registration</h1>
                        <p class="text5">unidel e-registration</p>
                        <p class="text5">unidel e-registration</p>
                    </div>

                    <div class="but1">
                        <div class="more"> <a href="about.php" class="read1">read more</a></div>

                    </div>
                </div>
                <!-- the arrow -->
                <div class="arrow">
                    <div class="backi"><i class="fa fa-angle-left" aria-hidden="true"></i></div>
                    <div class="forware"><i class="fa fa-angle-right" aria-hidden="true"></i></div>

                </div>
            </div>
        </div>
        <!-- the banner end -->
        <!-- the mainpage start -->
        <div class="mainpage">
            <div id="box">
                <div class="box">
                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                    <h6 class="title3">Skilled Instructors</h6>
                    <p class="mtext1">Diam elitr kasd sed at elitr <br>sed ipsum justo dolor sed <br>clita amet diam</p>
                </div>
                <div class="box">
                    <i class="fa fa-globe" aria-hidden="true"></i>
                    <h6 class="title3">Online Classes</h6>
                    <p class="mtext1">Diam elitr kasd sed at elitr <br>sed ipsum justo dolor sed <br>clita amet diam</p>
                </div>
                <div class="box">
                    <i class="fa fa-home" aria-hidden="true"></i>
                    <h6 class="title3">Home Projects</h6>
                    <p class="mtext1">Diam elitr kasd sed at elitr <br>sed ipsum justo dolor sed <br>clita amet diam</p>
                </div>
                <div class="box">
                    <i class="fa fa-book-open" aria-hidden="true"></i>
                    <h6 class="title3">Book Library</h6>
                    <p class="mtext1">Diam elitr kasd sed at elitr <br>sed ipsum justo dolor sed <br>clita amet diam</p>
                </div>
            </div>
        </div>
        <!-- the mainpage end  -->
        <!-- the about start -->
        <div class="about">
            <div class="image1">
                <img src="image/about.jpg" alt="" class="image2">
            </div>
            <div class="about1">
                <p class="title4">About Us</p>
                <h3 class="title5">Welcome to eLEARNING</h3>
                <p class="text10">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet <br>diam et eos. Clita erat ipsum et lorem et sit.</p>
                <p class="text10">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet <br>Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo <br>justo magna dolore erat amet</p>
                <div class="more">
                    <a href="" class="read1 ">read more</a>
                </div>
            </div>
        </div>
        <!-- the about start end -->
        <!-- Courses Categories start -->
        <div class="courses">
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
        <div class="popular">
            <div class="page101">
                <p class="title12">COURSES</p>
                <h2 class="title13">Popular Courses</h2>
            </div>
            <div class="page102">
                <div class="pop"></div>
                <div class="pop"></div>
                <div class="pop"></div>
            </div>
        </div>
        <!-- popular courses end -->
        <!-- the Testimonial start
        <div class="testi">
            <div class="page101">
                <p class="title12">TESTIMONIAL</p>
                <h2 class="title13">Our Students Say!</h2>
            </div>
            <div class="page103"></div>
        </div> -->
        <!-- the Testimonial end  -->
        <!-- comment start -->
        <div class="comment">
            <div class="page101">
                <p class="title12">comment</p>
                <h2 class="title13">Our Students Say!</h2>
            </div>
            <div class="page104">
                <form action="datasubmit1.php" method="post">
                    <input type="email" name="email" class="name" placeholder="Email">
                    <input type="text" name="name" class="name" placeholder="Name">
                    <textarea name="comment" class="comment1" placeholder="Comment"></textarea>
                    <input type="submit" value="submit" id="send">
                </form>
            </div>
        </div>
        <!-- the comment end -->
        <!-- the end  start -->
        <div class="end">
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

    </div>
    <script src="script.js"></script>
    <script src="script1.js"></script>
</body>

</html>