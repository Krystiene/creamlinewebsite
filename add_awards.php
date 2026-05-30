<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Award - Creamline Dashboard</title>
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

        $teamid = mysqli_real_escape_string($conn, $_POST['team_id']);
        $awardtitle = mysqli_real_escape_string($conn, $_POST['award_title']);
        $league = mysqli_real_escape_string($conn, $_POST['league']);
        $year = mysqli_real_escape_string($conn, $_POST['year_achieved']);

        mysqli_query($conn, "INSERT INTO tblplayer_awards (team_id, award_title, league, year_achieved) VALUES 
            ('$teamid', '$awardtitle', '$league', '$year')");

        $_SESSION['status'] = "Award added successfully!";
        header('location:dashboard.php?page=awards');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=awards" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fa-solid fa-medal"></i>
                <h1>Add New Award</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="team_id">
                        <i class="fa-solid fa-id-badge"></i> Team ID <span class="required">*</span>
                    </label>
                    <input type="text" id="team_id" name="team_id" placeholder="Enter team member ID..." required>
                </div>

                <div class="form-group">
                    <label for="award_title">
                        <i class="fa-solid fa-medal"></i> Award Title <span class="required">*</span>
                    </label>
                    <input type="text" id="award_title" name="award_title" placeholder="Enter award title..." required>
                </div>

                <div class="form-group">
                    <label for="league">
                        <i class="fa-solid fa-trophy"></i> League <span class="required">*</span>
                    </label>
                    <input type="text" id="league" name="league" placeholder="Enter league name..." required>
                </div>

                <div class="form-group">
                    <label for="year_achieved">
                        <i class="fa-solid fa-calendar"></i> Year Achieved <span class="required">*</span>
                    </label>
                    <input type="text" id="year_achieved" name="year_achieved" placeholder="Enter year..." required>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php?page=awards'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                    <button type="submit" class="btn btn-submit" name="submit">
                        <i class="fa-solid fa-floppy-disk"></i> Save Award
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>