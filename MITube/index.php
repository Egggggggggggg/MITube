<?php
$xml = simplexml_load_file("videos.xml") or die("Error: Cannot load video data");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MITube - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🎬 MITube</h1>
    <div class="video-grid">
        <?php foreach ($xml->video as $vid): ?>
            <div class="video-card" onclick="window.location.href='watch.php?id=<?php echo $vid->id; ?>'">
                <img src="<?php echo $vid->thumbnail; ?>" alt="Thumbnail">
                <h2><?php echo $vid->title; ?></h2>
                <p><?php echo $vid->description; ?></p>
                <span>⭐ <?php echo $vid->rating; ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
