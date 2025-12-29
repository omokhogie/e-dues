<?php
// print_r($_SERVER);
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    // print_r($_POST["email"]);
    if ($_POST["email"]=="" && $_POST["name"]==""){
        header("location:image\course-3.jpg");
    }
    else{
        print_r($_POST["email"]."<br>");
        print_r($_POST["name"]."<br>");
        print_r($_POST["comment"]);
    }
}
?>