<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit History - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="edit_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    
    <?php
    include("session.php");
    include('conn.php');
    
    $id = $_GET['homeId'];
    $query = mysqli_query($conn, "SELECT * FROM tblhome WHERE home_id='$id'");
    $row = mysqli_fetch_array($query);
                                       
    $headline = $row['headline'];
    $tagline = $row['tagline'];
    $backgroundlink = $row['background_link'];

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $headline = mysqli_real_escape_string($conn, $_POST['headline']);
        $tagline = mysqli_real_escape_string($conn, $_POST['tagline']);
        $backgroundlink = mysqli_real_escape_string($conn, $_POST['background_link']);

        mysqli_query($conn, "UPDATE tblhome SET headline='$headline', tagline='$tagline', 
            background_link='$backgroundlink' WHERE home_id='$id'");

        $_SESSION['status'] = "Successfully updated!";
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
                <h1>Edit Home</h1>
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
                           value="<?php echo htmlspecialchars($headline); ?>"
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
                              placeholder="Describe the historical event..."
                              required><?php echo htmlspecialchars($tagline); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="background_link">
                        <i class="fas fa-link"></i> Background Link
                    </label>
                    <input type="url" 
                           id="background_link" 
                           name="background_link"
                           value="<?php echo htmlspecialchars($backgroundlink); ?>" 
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
                        <i class="fas fa-save"></i> Update History
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>