<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Players - Creamline Dashboard</title>
    <?php include("css.php"); ?>
    <link rel="stylesheet" href="dashboard_style.css">
    <link rel="stylesheet" href="add_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <?php
    include("session.php");
    require_once "conn.php";
    ?>

    <div class="search-page-container">
        <div class="page-header">
            <div class="page-title">
                <a href="dashboard.php?page=team" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fa-solid fa-users"></i>
                <h1>Search Players</h1>
            </div>
        </div>

        <div class="main-card" style="padding: 25px;">
            <form action="search.php" method="post" class="search-form">
                <div class="form-group" style="margin-bottom: 0;">
                    <div class="search-input-group">
                        <input type="text" name="key" maxlength="80" required placeholder="Search by name...">
                        <button type="submit" name="search" class="btn btn-submit" style="margin: 0;">
                            <i class="fa-solid fa-magnifying-glass"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="main-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-hashtag"></i> Player/Staff ID
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-user"></i> First Name
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-user"></i> Last Name
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-volleyball"></i> Position
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-star"></i> Role
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-ruler-vertical"></i> Height
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-school"></i> School
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-gears"></i> Actions
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(isset($_POST["search"])) {
                            $key = mysqli_real_escape_string($conn, $_POST['key']);
                            $sql = "SELECT * FROM tblteam WHERE firstname LIKE '%$key%' OR lastname LIKE '%$key%'";
                            $results = mysqli_query($conn, $sql);
                            if(mysqli_num_rows($results) > 0) {
                                while($row = mysqli_fetch_array($results)) {
                                    $id = $row['team_id'];
                                    $firstname = $row['firstname'];
                                    $lastname = $row['lastname'];
                                    $position = $row['position'];
                                    $role = $row['role'];
                                    $height = $row['height'];
                                    $school = $row['school'];
                        ?>
                                    <tr>
                                        <td><span class="id-badge"><?php echo $id; ?></span></td>
                                        <td><?php echo htmlspecialchars($firstname); ?></td>
                                        <td><?php echo htmlspecialchars($lastname); ?></td>
                                        <td><?php echo htmlspecialchars($position); ?></td>
                                        <td><?php echo htmlspecialchars($role); ?></td>
                                        <td><?php echo htmlspecialchars($height); ?> cm</td>
                                        <td><?php echo htmlspecialchars($school); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="edit_player.php?playId=<?php echo $id; ?>" class="btn-action btn-edit">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                    <span>Edit</span>
                                                </a>
                                                <a onClick="return confirm('Are you sure you want to delete this record?');" href="delete.php?teamId=<?php echo $id; ?>" class="btn-action btn-delete">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                    <span>Delete</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                        <?php
                                }
                            } else {
                        ?>
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <div class="empty-content">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                            <h3>No Results Found</h3>
                                            <p>Try searching with a different keyword.</p>
                                        </div>
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include("js.php"); ?>
</body>
</html>