<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Video - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="add_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <?php
    include("session.php");

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once "conn.php";

        $videourl = mysqli_real_escape_string($conn, $_POST['video_url']);
        $title = mysqli_real_escape_string($conn, $_POST['video_title']);

        mysqli_query($conn, "INSERT INTO tblmedia_videos (video_url, video_title) VALUES 
            ('$videourl', '$title')");

        $_SESSION['status'] = "Video added successfully!";
        header('location:dashboard.php?page=videos');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=videos" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fa-solid fa-video"></i>
                <h1>Add New Video</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="video_url">
                        <i class="fa-solid fa-link"></i> Video Link <span class="required">*</span>
                    </label>
                    <input type="url" id="video_url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required>
                </div>

                <div class="form-group">
                    <label for="video_title">
                        <i class="fa-solid fa-heading"></i> Title <span class="required">*</span>
                    </label>
                    <input type="text" id="video_title" name="video_title" placeholder="Enter video title..." required>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php?page=videos'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                    <button type="submit" class="btn btn-submit" name="submit">
                        <i class="fa-solid fa-floppy-disk"></i> Save Video
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>