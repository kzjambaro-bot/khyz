<?php
include('authentication.php');
include('includes/header.php');
include('../db.php');
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Add Disciple</h4>

    <?php include('message.php'); ?>

    <div class="card mt-4">
        <div class="card-header">
            <h4>Disciple Form
                <a href="disciples-view.php" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <div class="card-body">
<form method="POST" action="code.php"> <!-- Replace with actual script -->

    <!-- Row 1: Full Name | Gender | Status Legend -->
    <div class="row mb-3">
        <div class="col-md-5">
            <label class="form-label fw-bold">Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">--</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

        <div class="col-md-4">
            <div class="alert" style="background-color: #f0f0f0; color: #333; border-color: #ccc;">
                <label class="form-label fw-bold">Status Legend:</label>
                <div class="small">
                    <p class="mb-1"><strong>Active:</strong> Attends fellowship and discipleship</p>
                    <p class="mb-1"><strong>Inactive:</strong> Absent from both fellowship and discipleship for 2 weeks</p>
                    <p class="mb-1"><strong>Engaged:</strong> Attends discipleship but has missed fellowship for 2 weeks</p>
                    <p class="mb-0"><strong>Involved:</strong> Attends fellowship but has not attend discipleship for 2 weeks</p>
                </div>
            </div>
        </div>
    </div>

            <!-- Row 2: Discipler | Status -->
            <div class="row mb-12">
            <div class="col-md-6">
                <label class="form-label fw-bold">Discipler's Name</label>
                <input type="text" name="discipler" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select" required>
                <option value="">--</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
                <option value="Engaged">Engaged</option>
                <option value="Involved">Involved</option>
                </select>
            </div>
            </div>

            <!-- Row 3: Course | Year -->
            <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Course</label>
                <select name="course" class="form-select" required>
                <option value="">--</option>
                <option value="BSECE">BSECE</option>
                <option value="BSME">BSME</option>
                <option value="CHEMTECH">CHEMTECH</option>
                <option value="BSICE">BSICE</option>
                <option value="MxE">MxE</option>
                <option value="AUTOMOTIVE">AUTOMOTIVE</option>
                <option value="ELECTRICAL">ELECTRICAL</option>
                <option value="ELECTRONICS">ELECTRONICS</option>
                <option value="EE">EE</option>
                <option value="BET">BET</option>
                <option value="CPE">CPE</option>
                <option value="BSCHEM">BSCHEM</option>
                <option value="HVAC">HVAC</option>
                <option value="MxT">MxT</option>
                <option value="COM TECH">COM TECH</option>
                <option value="COM ENG">COM ENG</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Year</label>
                <select name="year" class="form-select" required>
                <option value="">--</option>
                <option value="1st">1st</option>
                <option value="2nd">2nd</option>
                <option value="3rd">3rd</option>
                <option value="4th">4th</option>
                <option value="Graduate">Graduate</option>
                </select>
            </div>
            </div>

            <!-- Row 4: GNS | BCL | How to Share JCA -->
            <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Good News Series</label>
                <select name="gns" class="form-select">
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5.1">5.1</option>
                <option value="5.2">5.2</option>
                <option value="5.3">5.3</option>
                <option value="6">6</option>
                <option value="7">7</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Basic Christian Living</label>
                <select name="bcl" class="form-select">
                <option value="0">0</option>
                <option value="1.1">1.1</option>
                <option value="1.2">1.2</option>
                <option value="1.3">1.3</option>
                <option value="2">2</option>
                <option value="3.1">3.1</option>
                <option value="3.2">3.2</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">How to Share JCA</label><br>
                <div class="form-check">
                <input type="checkbox" name="how_to_share_jca" class="form-check-input" id="jca">
                <label class="form-check-label" for="jca">Done</label>
                </div>
            </div>
            </div>

            <!-- Row 5: Evangelism | Evangelism 101 | Discipleship Making -->
            <div class="row mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Evangelism</label>
                <select name="evangelism" class="form-select">
                <option value="">--</option>
                <option value="Not Yet">Not Yet</option>
                <option value="Observation">Observation</option>
                <option value="Done">Done</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Evangelism 101</label>
                <select name="evangelism_101" class="form-select">
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Discipleship Making 101</label>
                <select name="disciple_making_101" class="form-select">
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                </select>
            </div>
            </div>

    <div class="text-end">
            <button type="submit" name="save_disciple" class="btn btn-primary">Done</button>
            </div>
        </div>
        </div>
    </form>
</div>

<?php
include('includes/footer.php');
include('includes/scripts.php');
?>
