<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Footer - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="add_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <?php
    include("session.php");
    include('conn.php');
    $id = $_GET['footerId'];
    $query = mysqli_query($conn, "SELECT * FROM tblfooter WHERE footer_id='$id'");
    $row = mysqli_fetch_array($query);

    $caption = $row['caption'];
    $instagram_link = $row['instagram_link'];
    $facebook_link = $row['facebook_link'];
    $twitter_link = $row['twitter_link'];
    $copyright = $row['copyright'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $caption = mysqli_real_escape_string($conn, $_POST['caption']);
        $instagram_link = mysqli_real_escape_string($conn, $_POST['instagram_link']);
        $facebook_link = mysqli_real_escape_string($conn, $_POST['facebook_link']);
        $twitter_link = mysqli_real_escape_string($conn, $_POST['twitter_link']);
        $copyright = mysqli_real_escape_string($conn, $_POST['copyright']);

        mysqli_query($conn, "UPDATE tblfooter SET caption='$caption', instagram_link='$instagram_link', facebook_link='$facebook_link', twitter_link='$twitter_link', copyright='$copyright' WHERE footer_id='$id'");

        $_SESSION['status'] = "Footer updated successfully!";
        header('location:dashboard.php?page=footer');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=footer" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fa-solid fa-paw"></i>
                <h1>Edit Footer</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="caption">
                        <i class="fa-solid fa-pen"></i> Caption <span class="required">*</span>
                    </label>
                    <textarea id="caption" name="caption" rows="4" placeholder="Enter footer caption..." required><?php echo htmlspecialchars($caption); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="instagram_link">
                        <i class="fa-brands fa-instagram"></i> Instagram Link
                    </label>
                    <input type="url" id="instagram_link" name="instagram_link" value="<?php echo htmlspecialchars($instagram_link); ?>" placeholder="https://www.instagram.com/...">
                </div>

                <div class="form-group">
                    <label for="facebook_link">
                        <i class="fa-brands fa-facebook"></i> Facebook Link
                    </label>
                    <input type="url" id="facebook_link" name="facebook_link" value="<?php echo htmlspecialchars($facebook_link); ?>" placeholder="https://www.facebook.com/...">
                </div>

                <div class="form-group">
                    <label for="twitter_link">
                        <i class="fa-brands fa-twitter"></i> Twitter Link
                    </label>
                    <input type="url" id="twitter_link" name="twitter_link" value="<?php echo htmlspecialchars($twitter_link); ?>" placeholder="https://www.twitter.com/...">
                </div>

                <div class="form-group">
                    <label for="copyright">
                        <i class="fa-solid fa-copyright"></i> Copyright <span class="required">*</span>
                    </label>
                    <input type="text" id="copyright" name="copyright" value="<?php echo htmlspecialchars($copyright); ?>" placeholder="Enter copyright text..." required>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php?page=footer'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-eraser"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-submit" name="submit">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>