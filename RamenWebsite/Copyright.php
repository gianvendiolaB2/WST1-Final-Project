<?php
$company = "VIZ Media";
$season = isset($_GET['season']) ? (int) $_GET['season'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copyright Notice</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fff3e0;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;

            background-image: url("ImagesNaruto/Sasuke-art.jpg");
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        }

        .notice-box {
            background: white;
            border-top: 6px solid #ff6d00;
            border-radius: 15px;
            padding: 40px;
            max-width: 550px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        h2 {
            color: #e65100;
        }
    </style>
</head>

<body>

<div class="notice-box">

    <h2>⚠️ Copyright Notice</h2>

    <p class="mt-4">
        Sorry! This page has been copyrighted by
        <strong><?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?></strong>.
    </p>

    <?php if ($season >= 2 && $season <= 9) { ?>
        <p>Season <?php echo $season; ?> is not available on this website.</p>
    <?php } ?>

    <a href="NarutoEpisodes.php" class="btn btn-warning mt-3">
        Back to Seasons
    </a>

</div>

</body>
</html>