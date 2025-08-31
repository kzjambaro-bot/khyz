<?php
include('authentication.php');
include('includes/header.php');
include('../db.php');
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Girls Disciples List</h4>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert alert-success'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>
    <?php
    if (isset($_SESSION['status'])) {
        echo "<h5 class='alert alert-success'>" . $_SESSION['status'] . "</h5>";
        unset($_SESSION['status']);
    }
    ?>

    <div class="card mb-4">
        <div class="card-header">
            <a href="disciples-boys.php" class="btn btn-primary">Add New Disciple</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="disciplesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Discipler</th>
                        <th>Status</th>
                        <th>GNS</th>
                        <th>BCL</th>
                        <th>Evangelism 101</th>
                        <th>Discipleship Making 101</th>
                        <th>How to Share JCA</th>
                        <th>Evangelism</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        $query = "SELECT * FROM disciples 
                                  WHERE gender = 'Female' 
                                  ORDER BY 
                                      FIELD(status, 'Active') DESC, 
                                      name ASC";
                        $query_run = mysqli_query($con, $query);
                        $counter = 1;

                        if (mysqli_num_rows($query_run) > 0) {
                            foreach ($query_run as $row) {
                    ?>
                        <tr>
                            <td><?= $counter++; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= $row['course']; ?></td>
                            <td><?= $row['year_level']; ?></td>
                            <td><?= htmlspecialchars($row['discipler']); ?></td>
                            <td><?= $row['status']; ?></td>
                            <td><?= $row['gns']; ?></td>
                            <td><?= $row['bcl']; ?></td>
                            <td><?= $row['evangelism_101']; ?></td>
                            <td><?= $row['disciple_making_101']; ?></td>
                            <td><?= $row['how_to_share_jca'] == '1' ? '✅' : ''; ?></td>
                            <td><?= $row['evangelism']; ?></td>
                            <td>
                                <a href="disciples-edit.php?id=<?= $row['id'] ?>&from=girls" class="btn btn-success btn-sm" title="Edit">✏️</a>
                            </td>
                            <td>
                                <form action="code.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this disciple?');">
                                    <input type="hidden" name="delete_id" value="<?= $row['id']; ?>">
                                    <button type="submit" name="delete_disciple" class="btn btn-danger btn-sm" title="Delete">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    <?php
                            }
                        } else {
                            echo "<tr><td colspan='14'>No records found.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include('includes/footer.php');
include('includes/scripts.php');
?>
