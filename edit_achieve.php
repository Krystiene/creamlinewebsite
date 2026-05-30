<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Achievement - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="add_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <?php
    include("session.php");
    include('conn.php');
    $id = $_GET['achieveId'];
    $query = mysqli_query($conn, "SELECT * FROM tblteam_achievements WHERE teamachieve_id='$id'");
    $row = mysqli_fetch_array($query);

    $vlink = $row['video_link'];
    $achievetitle = $row['achievement_title'];
    $league = $row['league'];
    $year = $row['year_achieved'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $vlink = mysqli_real_escape_string($conn, $_POST['video_link']);
        $achievetitle = mysqli_real_escape_string($conn, $_POST['achievement_title']);
        $league = mysqli_real_escape_string($conn, $_POST['league']);
        $year = mysqli_real_escape_string($conn, $_POST['year_achieved']);

        mysqli_query($conn, "UPDATE tblteam_achievements SET video_link='$vlink', achievement_title='$achievetitle', league='$league', year_achieved='$year' WHERE teamachieve_id='$id'");

        $_SESSION['status'] = "Achievement updated successfully!";
        header('location:dashboard.php?page=achievements');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=achievements" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fa-solid fa-trophy"></i>
                <h1>Edit Achievement</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="video_link">
                        <i class="fa-solid fa-link"></i> Video Link
                    </label>
                    <input type="url" id="video_link" name="video_link" value="<?php echo htmlspecialchars($vlink); ?>" placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <div class="form-group">
                    <label for="achievement_title">
                        <i class="fa-solid fa-trophy"></i> Achievement Title <span class="required">*</span>
                    </label>
                    <input type="text" id="achievement_title" name="achievement_title" value="<?php echo htmlspecialchars($achievetitle); ?>" placeholder="Enter achievement title..." required>
                </div>

                <div class="form-group">
                    <label for="league">
                        <i class="fa-solid fa-medal"></i> League <span class="required">*</span>
                    </label>
                    <input type="text" id="league" name="league" value="<?php echo htmlspecialchars($league); ?>" placeholder="Enter league name..." required>
                </div>

                <div class="form-group">
                    <label for="year_achieved">
                        <i class="fa-solid fa-calendar"></i> Year Achieved <span class="required">*</span>
                    </label>
                    <input type="text" id="year_achieved" name="year_achieved" value="<?php echo htmlspecialchars($year); ?>" placeholder="Enter year..." required>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php?page=achievements'">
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