<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Photo - Creamline Dashboard</title>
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

        $imagelink = mysqli_real_escape_string($conn, $_POST['image_link']);
        $caption = mysqli_real_escape_string($conn, $_POST['caption']);

        mysqli_query($conn, "INSERT INTO tblmedia_photos (image_link, caption) VALUES 
            ('$imagelink', '$caption')");

        $_SESSION['status'] = "Photo added successfully!";
        header('location:dashboard.php?page=photos');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=photos" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fa-solid fa-images"></i>
                <h1>Add New Photo</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="image_link">
                        <i class="fa-solid fa-link"></i> Image Link <span class="required">*</span>
                    </label>
                    <input type="text" id="image_link" name="image_link" placeholder="images/sample.jpg..." required>
                </div>

                <div class="form-group">
                    <label for="caption">
                        <i class="fa-solid fa-pen"></i> Caption <span class="required">*</span>
                    </label>
                    <input type="text" id="caption" name="caption" placeholder="Enter photo caption..." required>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php?page=photos'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                    <button type="submit" class="btn btn-submit" name="submit">
                        <i class="fa-solid fa-floppy-disk"></i> Save Photo
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>