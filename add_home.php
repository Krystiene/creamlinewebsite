<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add History - Creamline Dashboard</title>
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

        $headline = mysqli_real_escape_string($conn, $_POST['headline']);
        $tagline = mysqli_real_escape_string($conn, $_POST['tagline']);
        $backgroundlink = mysqli_real_escape_string($conn, $_POST['background_link']);

        mysqli_query($conn, "INSERT INTO tblhome (headline, tagline, background_link) VALUES 
            ('$headline', '$tagline', '$backgroundlink')");

        $_SESSION['status'] = "Home content added successfully!";
        header('location:dashboard.php?page=home');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=home" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1>Add New Content</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                
                <div class="form-group">
                    <label for="headline">
                        <i class="fas fa-heading"></i> Headline <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="headline" 
                           name="headline" 
                           placeholder="Enter home title..."
                           required>
                </div>

                <div class="form-group">
                    <label for="tagline">
                        <i class="fas fa-align-left"></i> Tagline <span class="required">*</span>
                    </label>
                    <textarea id="tagline" 
                              name="tagline" 
                              rows="6" 
                              placeholder="Describe the home content..."
                              required></textarea>
                </div>

                <div class="form-group">
                    <label for="background_link">
                        <i class="fas fa-link"></i> Background Link
                    </label>
                    <input type="url" 
                           id="background_link" 
                           name="background_link" 
                           placeholder="Place link here...">
                </div>

                <div class="form-actions">
                    <button type="button"
                        class="btn btn-cancel"
                        onclick="window.location.href='dashboard.php?page=home'">

                        <i class="fas fa-times"></i> Cancel

                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                    <button type="submit" class="btn btn-submit" name="submit">
                        <i class="fas fa-save"></i> Add History
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>