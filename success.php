<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script>
        // Prevent back navigation
        history.pushState(null, null, location.href);
        window.onpopstate = function() {
            history.go(1);
        };
    </script>
</head>

<body>
    <div id="container" style="height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
        <img src="image/download (4).png" alt="" class="success">
        <h2 style="color: green; font-size: 30px; margin-top:-10px ;">Payment Successful</h2>
        <p style="color: black; font-size: 20px; margin-top: -10px;">Thank you for your payment!</p>
        <p style="color: black; font-size: 20px; margin-top: -10px;">successfully</p>
        <a href="mainpage.php">click</a>
    </div>
</body>

</html>