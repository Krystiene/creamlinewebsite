<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Award - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="add_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <?php
    include("session.php");
    include('conn.php');
    $id = $_GET['awardId'];
    $query = mysqli_query($conn, "SELECT * FROM tblplayer_awards WHERE playeraward_id='$id'");
    $row = mysqli_fetch_array($query);

    $teamid = $row['team_id'];
    $awardtitle = $row['award_title'];
    $league = $row['league'];
    $year = $row['year_achieved'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $teamid = mysqli_real_escape_string($conn, $_POST['team_id']);
        $awardtitle = mysqli_real_escape_string($conn, $_POST['award_title']);
        $league = mysqli_real_escape_string($conn, $_POST['league']);
        $year = mysqli_real_escape_string($conn, $_POST['year_achieved']);

        mysqli_query($conn, "UPDATE tblplayer_awards SET team_id='$teamid', award_title='$awardtitle', league='$league', year_achieved='$year' WHERE playeraward_id='$id'");

        $_SESSION['status'] = "Award updated successfully!";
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
                <h1>Edit Award</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="team_id">
                        <i class="fa-solid fa-id-badge"></i> Team ID <span class="required">*</span>
                    </label>
                    <input type="text" id="team_id" name="team_id" value="<?php echo htmlspecialchars($teamid); ?>" placeholder="Enter team member ID..." required>
                </div>

                <div class="form-group">
                    <label for="award_title">
                        <i class="fa-solid fa-medal"></i> Award Title <span class="required">*</span>
                    </label>
                    <input type="text" id="award_title" name="award_title" value="<?php echo htmlspecialchars($awardtitle); ?>" placeholder="Enter award title..." required>
                </div>

                <div class="form-group">
                    <label for="league">
                        <i class="fa-solid fa-trophy"></i> League <span class="required">*</span>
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
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php?page=awards'">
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