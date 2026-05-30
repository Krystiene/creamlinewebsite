<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Player - Creamline Dashboard</title>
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

        $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
        $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
        $position = mysqli_real_escape_string($conn, $_POST['position']);
        $role = mysqli_real_escape_string($conn, $_POST['role']);
        $height = mysqli_real_escape_string($conn, $_POST['height']);
        $school = mysqli_real_escape_string($conn, $_POST['school']);

        mysqli_query($conn, "INSERT INTO tblteam (firstname, lastname, position, role, height, school) VALUES 
            ('$firstname', '$lastname', '$position', '$role', '$height', '$school')");

        $_SESSION['status'] = "Player added successfully!";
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
                <i class="fa-solid fa-user-plus"></i>
                <h1>Add New Player</h1>
            </div>
        </div>

        <div class="form-card">
            <form name="frmInfo" action="" method="POST" class="simple-form">
                
                <div class="form-group">
                    <label for="firstname">
                        <i class="fa-solid fa-user"></i> First Name <span class="required">*</span>
                    </label>
                    <input type="text" id="firstname" name="firstname" placeholder="Enter first name..." required>
                </div>

                <div class="form-group">
                    <label for="lastname">
                        <i class="fa-solid fa-user"></i> Last Name <span class="required">*</span>
                    </label>
                    <input type="text" id="lastname" name="lastname" placeholder="Enter last name..." required>
                </div>

                <div class="form-group">
                    <label for="position">
                        <i class="fa-solid fa-volleyball"></i> Position <span class="required">*</span>
                    </label>
                    <select id="position" name="position" required>
                        <option value="">--- Select Position ---</option>
                        <option value="Opposite Hitter">Opposite Hitter</option>
                        <option value="Outside Hitter">Outside Hitter</option>
                        <option value="Setter">Setter</option>
                        <option value="Middle Blocker">Middle Blocker</option>
                        <option value="Libero">Libero</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fa-solid fa-star"></i> Role <span class="required">*</span>
                    </label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="role" value="Team Captain" required>
                            Team Captain
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="role" value="Player" required>
                            Player
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="role" value="Coach" required>
                            Coach
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="height">
                        <i class="fa-solid fa-ruler-vertical"></i> Height (cm) <span class="required">*</span>
                    </label>
                    <input type="number" id="height" name="height" placeholder="Enter height in cm..." required>
                </div>

                <div class="form-group">
                    <label for="school">
                        <i class="fa-solid fa-school"></i> School <span class="required">*</span>
                    </label>
                    <input type="text" id="school" name="school" placeholder="Enter school..." required>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php?page=team'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                    <button type="submit" class="btn btn-submit" name="submit">
                        <i class="fa-solid fa-floppy-disk"></i> Save Player
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>