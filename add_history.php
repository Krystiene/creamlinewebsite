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

        $vlink = mysqli_real_escape_string($conn, $_POST['video_link']);
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $content = mysqli_real_escape_string($conn, $_POST['history_content']);

        mysqli_query($conn, "INSERT INTO tblhistory (video_link, title, history_content) VALUES 
            ('$vlink', '$title', '$content')");

        $_SESSION['status'] = "History record added successfully!";
        header('location:dashboard.php?page=history');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=history" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1>Add New History</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="video_link">
                        <i class="fas fa-link"></i> Video Link
                    </label>
                    <input type="url" 
                           id="video_link" 
                           name="video_link" 
                           placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <div class="form-group">
                    <label for="title">
                        <i class="fas fa-heading"></i> Title <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           placeholder="Enter history title..."
                           required>
                </div>

                <div class="form-group">
                    <label for="history_content">
                        <i class="fas fa-align-left"></i> History Content <span class="required">*</span>
                    </label>
                    <textarea id="history_content" 
                              name="history_content" 
                              rows="6" 
                              placeholder="Describe the historical event..."
                              required></textarea>
                </div>

                <div class="form-actions">
                    <button type="button"
                        class="btn btn-cancel"
                        onclick="window.location.href='dashboard.php?page=history'">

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