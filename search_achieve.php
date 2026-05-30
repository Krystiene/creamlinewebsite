<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Achievements - Creamline Dashboard</title>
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
                <a href="dashboard.php?page=achievements" class="back-btn" title="Go Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fa-solid fa-trophy"></i>
                <h1>Search Achievements</h1>
            </div>
        </div>

        <div class="main-card" style="padding: 25px;">
            <form action="search_achieve.php" method="post" class="search-form">
                <div class="form-group" style="margin-bottom: 0;">
                    <div class="search-input-group">
                        <input type="text" name="key" maxlength="60" required placeholder="Search by title or league...">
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
                                    <i class="fa-solid fa-hashtag"></i> Team Achievements ID
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-link"></i> Video Link
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-trophy"></i> Achievement Title
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-medal"></i> League
                                </span>
                            </th>
                            <th>
                                <span class="th-content">
                                    <i class="fa-solid fa-calendar"></i> Year Achieved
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
                            $sql = "SELECT * FROM tblteam_achievements WHERE achievement_title LIKE '%$key%' OR league LIKE '%$key%'";
                            $results = mysqli_query($conn, $sql);
                            if(mysqli_num_rows($results) > 0) {
                                while($row = mysqli_fetch_array($results)) {
                                    $id = $row['teamachieve_id'];
                                    $vlink = $row['video_link'];
                                    $achievetitle = $row['achievement_title'];
                                    $league = $row['league'];
                                    $year = $row['year_achieved'];
                        ?>
                                    <tr>
                                        <td><span class="id-badge"><?php echo $id; ?></span></td>
                                        <td>
                                            <?php if ($vlink): ?>
                                                <a href="<?php echo htmlspecialchars($vlink); ?>" target="_blank" class="video-link">
                                                    <i class="fa-solid fa-external-link-alt"></i> View Video
                                                </a>
                                            <?php else: ?>
                                                <span class="content-text">No link</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="title-text"><?php echo htmlspecialchars($achievetitle); ?></span></td>
                                        <td><?php echo htmlspecialchars($league); ?></td>
                                        <td><?php echo htmlspecialchars($year); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="edit_achieve.php?achieveId=<?php echo $id; ?>" class="btn-action btn-edit">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                    <span>Edit</span>
                                                </a>
                                                <a onClick="return confirm('Are you sure you want to delete this record?');" href="delete.php?achieveId=<?php echo $id; ?>" class="btn-action btn-delete">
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
                                    <td colspan="6" class="empty-state">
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