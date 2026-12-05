
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars($_POST["fullname"] ?? "", ENT_QUOTES, "UTF-8");
    $email = htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8");
    $age = htmlspecialchars($_POST["age"] ?? "", ENT_QUOTES, "UTF-8");
    $birthday = htmlspecialchars($_POST["Birthdate"] ?? "", ENT_QUOTES, "UTF-8");
    $gender = htmlspecialchars($_POST["gender"] ?? "Not specified", ENT_QUOTES, "UTF-8");
    $address = htmlspecialchars($_POST["address"] ?? "", ENT_QUOTES, "UTF-8");

} else {
    header("Location: NarutoWebsite.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ichiraku Ramen Homepage</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fff3e0;
            font-family: Arial;
            
            background-image: url("ImagesNaruto/Ramenshop.jpg");
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        }

        .container-box {
            background: white;
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            border-top: 6px solid #ff6d00;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        h2 {
            color: #e65100;
            text-align: center;
        }

        /* Advertisement overlay */
        .ad-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .ad-box {
            position: relative;
            background-color: #fff3e0;
            border: 4px solid #ff6d00;
            border-radius: 15px;
            padding: 40px;
            width: 90%;
            max-width: 450px;
        }

        /* Close button */
        .close-ad {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #333;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .close-ad:hover {
            color: red;
        }

        /* Hide checkbox */
        #closeAd {
            display: none;
        }

        /* Hide advertisement when checkbox is checked */
        #closeAd:checked ~ .ad-overlay {
            display: none;
        }

        /* Countdown animation */
        .countdown::after {
            content: "5";
            font-size: 40px;
            color: #ff6d00;
            font-weight: bold;
            animation: timer 5s steps(1) forwards;
        }

        @keyframes timer {
            0% { content: "5"; }
            20% { content: "4"; }
            40% { content: "3"; }
            60% { content: "2"; }
            80% { content: "1"; }
            100% { content: "0"; }
        }
    </style>
</head>

<body>

<div class="container-box">

    <h2>🍜 Welcome to Ichiraku Ramen!</h2>

    <h4 class="text-center">Registration Successful!</h4>

    <hr>

    <p><b>Full Name:</b> <?php echo $fullname; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Password:</b> ********</p>
    <p><b>Age:</b> <?php echo $age; ?></p>
    <p><b>Birthday:</b> <?php echo $birthday; ?></p>
    <p><b>Gender:</b> <?php echo $gender; ?></p>
    <p><b>Address:</b> <?php echo $address; ?></p>

    <div class="text-center">
        <a href="NarutoWebsite.html" class="btn btn-warning">
            Back to Registration
        </a>

         <a href="NarutoWiki.php" class="btn btn-dark">
        🍥 Explore Naruto Wiki
    </a>

          <a href="NarutoEpisodes.php" class="btn-dark">
        🍥 Watch Naruto here!
</a>
            
    </div>
   



</div>

<!-- Advertisement close checkbox -->
<input type="checkbox" id="closeAd">

<div class="ad-overlay">
    <div class="ad-box text-center">

        <label for="closeAd" class="close-ad">✖</label>

        <h2>🔥 HOT NINJAS! 🔥</h2>
        <h3>Hot Ninjas in your area!</h3>

        <p>Looking for excitement in the Hidden Leaf Village?</p>

        <h4>CLICK NOW!</h4>

        <p>Your advertisement starts in:</p>

        <div class="countdown"></div>
        <p>Seconds remaining...</p>

        <a href="https://www.google.com" class="btn btn-warning">
            CLICK NOW!
        </a>

    </div>
       


</div>

</body>
</html>