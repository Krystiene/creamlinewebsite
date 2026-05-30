<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Player - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="edit_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    
    <?php
    include("session.php");
    include('conn.php');
    
    $id = $_GET['teamId'];
    $query = mysqli_query($conn, "SELECT * FROM tblteam WHERE team_id='$id'");
    $row = mysqli_fetch_array($query);
                                       
    $firstname = $row['firstname'];
    $lastname = $row['lastname'];
    $position = $row['position'];
    $role = $row['role'];
    $height = $row['height'];
    $school = $row['school'];

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
        $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
        $position = mysqli_real_escape_string($conn, $_POST['position']);
        $role = mysqli_real_escape_string($conn, $_POST['role']);
        $height = mysqli_real_escape_string($conn, $_POST['height']);
        $school = mysqli_real_escape_string($conn, $_POST['school']);

        mysqli_query($conn, "UPDATE tblteam SET firstname='$firstname', lastname='$lastname', 
            position='$position', role='$role', height='$height', school='$school' WHERE team_id='$id'");

        $_SESSION['status'] = "Successfully updated!";
        header('location:dashboard.php?page=team');
        exit();
    }
    ?>

    <div class="page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=team" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1>Edit Player</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="firstname">
                        <i class="fas fa-user"></i> First Name <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="firstname" 
                           name="firstname" 
                           value="<?php echo htmlspecialchars($firstname); ?>"
                           placeholder="Enter first name..."
                           required>
                </div>

                <div class="form-group">
                    <label for="lastname">
                        <i class="fas fa-user"></i> Last Name <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="lastname" 
                           name="lastname" 
                           value="<?php echo htmlspecialchars($lastname); ?>"
                           placeholder="Enter last name..."
                           required>
                </div>

                <div class="form-group">
                    <label for="position">
                        <i class="fas fa-shirt"></i> Position <span class="required">*</span>
                    </label>
                    <select id="position" name="position" required>
                        <option value="Opposite Hitter" <?php if ($position == 'Opposite Hitter') { echo 'selected="selected"';} ?>>Opposite Hitter</option>
                        <option value="Outside Hitter" <?php if ($position == 'Outside Hitter') { echo 'selected="selected"';} ?>>Outside Hitter</option>
                        <option value="Setter" <?php if ($position == 'Setter') { echo 'selected="selected"';} ?>>Setter</option>
                        <option value="Middle Blocker" <?php if ($position == 'Middle Blocker') { echo 'selected="selected"';} ?>>Middle Blocker</option>
                        <option value="Libero" <?php if ($position == 'Libero') { echo 'selected="selected"';} ?>>Libero</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-star"></i> Role <span class="required">*</span>
                    </label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="role" value="Team Captain" <?php if($role == 'Team Captain') { echo 'checked'; } ?>>
                            <span class="radio-custom"></span>
                            Team Captain
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="role" value="Player" <?php if($role == 'Player') { echo 'checked'; } ?>>
                            <span class="radio-custom"></span>
                            Player
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="role" value="Coach" <?php if($role == 'Coach') { echo 'checked'; } ?>>
                            <span class="radio-custom"></span>
                            Coach
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="height">
                        <i class="fas fa-ruler-vertical"></i> Height (cm) <span class="required">*</span>
                    </label>
                    <input type="number" 
                           id="height" 
                           name="height" 
                           value="<?php echo htmlspecialchars($height); ?>"
                           placeholder="Enter height in cm..."
                           min="100" max="250"
                           required>
                </div>

                <div class="form-group">
                    <label for="school">
                        <i class="fas fa-school"></i> School <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="school" 
                           name="school" 
                           value="<?php echo htmlspecialchars($school); ?>"
                           placeholder="Enter school name..."
                           required>
                </div>

                <div class="form-actions">
                    <button type="button"
                        class="btn btn-cancel"
                        onclick="window.location.href='dashboard.php?page=team'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                    <button type="submit" class="btn btn-submit" name="submit">
                        <i class="fas fa-save"></i> Update Player
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>