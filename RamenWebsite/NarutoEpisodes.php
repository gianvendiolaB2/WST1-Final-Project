<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naruto Seasons</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fff3e0;
            background-image: url("ImagesNaruto/Interior.webp");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: Arial;
        }

        .header {
            background-color: #ff6d00;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .season-container {
            background: white;
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .season-card {
            background: #fff3e0;
            border: 2px solid #ff6d00;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            text-align: center;
        }

        .season-card h4 {
            color: #e65100;
        }

        .btn-watch {
            background-color: #ff6d00;
            color: white;
        }

        .btn-watch:hover {
            background-color: #e65100;
            color: white;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>🍥 NARUTO SEASONS 🍥</h1>
    <p>Choose a season to explore</p>
</div>

<div class="season-container">

    <h2 class="text-center mb-4">Available Seasons</h2>

    <?php
    for ($season = 1; $season <= 9; $season++) {
    ?>

        <div class="season-card">
            <h4>Season <?php echo $season; ?></h4>

            <?php if ($season == 1) { ?>

                <p>Watch Naruto Season 1 here!</p>

                <!-- Replace this placeholder URL with your authorized video link -->
                <a href="https://youtu.be/RrAP7N-fckY?si=gyLf99GHnwwC4KDX"
                   target="_blank"
                   class="btn btn-watch">
                    ▶ Watch Season 1
                </a>

            <?php } else { ?>

                <p>This season is currently unavailable.</p>

                <a href="Copyright.php?season=<?php echo $season; ?>"
                   class="btn btn-dark">
                    View Season
                </a>

            <?php } ?>
        </div>

    <?php
    }
    ?>

    <div class="text-center mt-4">
        <a href="HomePage.php" class="btn btn-secondary">
            Back to HomePage
        </a>
    </div>

</div>

</body>
</html>