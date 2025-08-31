<?php
include('../db.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$from = isset($_GET['from']) ? $_GET['from'] : '';

$result = mysqli_query($con, "SELECT * FROM disciples WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $discipler = $_POST['discipler'];
    $status = $_POST['status'];
    $gns = $_POST['gns'];
    $bcl = $_POST['bcl'];
    $evangelism_101 = $_POST['evangelism_101'];
    $disciple_making_101 = $_POST['disciple_making_101'];
    $how_to_share_jca = isset($_POST['how_to_share_jca']) ? 1 : 0;
    $evangelism = $_POST['evangelism'];
    $gender = $_POST['gender'];

    $sql = "UPDATE disciples SET
        name='$name',
        course='$course',
        year_level='$year_level',
        discipler='$discipler',
        status='$status',
        gns='$gns',
        bcl='$bcl',
        evangelism_101='$evangelism_101',
        disciple_making_101='$disciple_making_101',
        how_to_share_jca='$how_to_share_jca',
        evangelism='$evangelism',
        gender='$gender'
        WHERE id=$id";

    $update_success = mysqli_query($con, $sql);

    if ($update_success) {
        if ($from === 'girls') {
            header("Location: disciples-viewgirls.php");
        } else {
            header("Location: disciples-view.php");
        }
        exit();
    }
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- START: Centered form container with box -->
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="max-width: 600px; width: 100%;">
        <h3 class="card-title text-center mb-4">Edit</h3>

        <form method="POST">
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="name">Name</label>
            <input type="text" class="form-control" id="name" name="name" 
                value="<?= htmlspecialchars($row['name']) ?>" required>
        </div>

        <div class="col-md-6">
            <label for="course">Course</label>
            <select class="form-control" id="course" name="course" required>
                <?php
                $courses = ['BSECE','BSME','CHEMTECH','BSICE','MxE','AUTOMOTIVE','ELECTRICAL',
                            'ELECTRONICS','EE','BET','CPE','BSCHEM','HVAC','MxT','COM TECH','COM ENG'];
                foreach ($courses as $c) {
                    $selected = ($row['course'] == $c) ? 'selected' : '';
                    echo "<option value='$c' $selected>$c</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="row mb-3">
    <div class="col-md-6">
        <label for="year_level">Year Level</label>
        <select class="form-control" id="year_level" name="year_level" required>
            <?php
            $year_levels = ['1', '2', '3', '4', 'Graduate'];
            foreach ($year_levels as $level) {
                $selected = ($row['year_level'] == $level) ? 'selected' : '';
                echo "<option value='$level' $selected>$level</option>";
            }
            ?>
        </select>
    </div>

        <div class="col-md-6">
            <label for="discipler">Discipler</label>
            <input type="text" class="form-control" id="discipler" name="discipler" 
                value="<?= htmlspecialchars($row['discipler']) ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status">
                <?php
                $statuses = ['Active', 'Inactive', 'Engaged', 'Involved'];
                foreach ($statuses as $s) {
                    $selected = ($row['status'] == $s) ? 'selected' : '';
                    echo "<option value='$s' $selected>$s</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="gns">Good News Series</label>
            <select class="form-control" id="gns" name="gns">
                <?php
                $gns_options = ['0','1','2','3','4','5.1','5.2','5.3','6','7'];
                foreach ($gns_options as $g) {
                    $selected = ($row['gns'] == $g) ? 'selected' : '';
                    echo "<option value='$g' $selected>$g</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="bcl">Basic Christian Living</label>
            <select class="form-control" id="bcl" name="bcl">
                <?php
                $bcl_options = ['0','1.1','1.2','1.3','2','3.1','3.2','4','5','6','7'];
                foreach ($bcl_options as $b) {
                    $selected = ($row['bcl'] == $b) ? 'selected' : '';
                    echo "<option value='$b' $selected>$b</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="evangelism_101">Evangelism 101</label>
            <select class="form-control" id="evangelism_101" name="evangelism_101">
                <?php
                for ($i = 0; $i <= 7; $i++) {
                    $selected = ($row['evangelism_101'] == $i) ? 'selected' : '';
                    echo "<option value='$i' $selected>$i</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="disciple_making_101">Disciple Making 101</label>
            <select class="form-control" id="disciple_making_101" name="disciple_making_101">
                <?php
                for ($i = 0; $i <= 7; $i++) {
                    $selected = ($row['disciple_making_101'] == $i) ? 'selected' : '';
                    echo "<option value='$i' $selected>$i</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="evangelism">Evangelism</label>
            <select class="form-control" id="evangelism" name="evangelism">
                <?php
                $evangelism_options = ['Not Yet', 'Observation', 'Done'];
                foreach ($evangelism_options as $e) {
                    $selected = ($row['evangelism'] == $e) ? 'selected' : '';
                    echo "<option value='$e' $selected>$e</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="gender">Gender</label>
            <select class="form-control" id="gender" name="gender" required>
                <option value="Male" <?= ($row['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= ($row['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
            </select>
        </div>

        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="how_to_share_jca" name="how_to_share_jca" value="1" <?= $row['how_to_share_jca'] == 1 ? 'checked' : '' ?>>
                <label class="form-check-label" for="how_to_share_jca">How to Share JCA</label>
            </div>
        </div>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>

    </div>
</div>
<!-- END: Form container -->
