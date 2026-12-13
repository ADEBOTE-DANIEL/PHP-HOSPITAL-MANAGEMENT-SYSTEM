<!-- <?php
    // session_start();
    // include_once 'include/validation.php';
    include_once 'include/config.php';
    session_start();
if(!isset($_SESSION['doctor_id'])) {
    header('location:index.php');
} else {
    $sql="SELECT * FROM doctors WHERE doctor_email='$_SESSION[doctor_email]'";
    $run=mysqli_query($conn, $sql);
    $doctor_data=mysqli_fetch_assoc($run);
}
?>
<?php include_once 'doctors\include\header.php';?>
<div class="mx-3 shadow-lg p-3 m-2">
    <div class="row">
        <div class="col-12 col-md-12">
            <h1 class="text-center">Doctor Profile Dashboard </h1>
            <!-- <div class="btn-group mr-2">
            <a href="doctors\index.php"><button type="button" class="btn btn-sm btn-outline-secondary">Doctor menu</button></a>
            <a href="admin\index.php"><button type="button" class="btn btn-sm btn-outline-secondary">Admin menu</button></a>
        </div> -->
        </div>
    </div>
</div>
<div class="mx-3 shadow p-3 m-2">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <h3><?=$doctor_data["doctor_name"]?></h3>
                            <p class="card-text"><?=$doctor_data["doctor_email"]?></p>
                            <p class="card-text"><?=$doctor_data["doctor_mobile"]?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <!-- <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">Change Password</button>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-3"></div>
                <div class="mx-5 shadow table-responsive">
                <table class="table  table-bordered table-hover table-primary">
                <thead>
                        <tr>
                            <th>Doctor Id</th>
                            <th>Doctor Name</th>
                            <th>Date Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_depart="SELECT * FROM doctors";
                        $run_depart=mysqli_query($conn, $sql_depart);
                        if (mysqli_num_rows($run_depart))
                        {
                            while($doctors=mysqli_fetch_assoc($run_depart))
                            {
                            if (isset($_GET['update_id']) && $_GET['update_id']==$doctors['doctor_id'])
                            {
                        ?>
                        <?php
                        } else {
                        ?>
                        <tr>
                            <td><?=$doctors['doctor_id']?></td>
                            <td><?=$doctors['doctor_name']?></td>
                            <td><?=$doctors['datetime']?></td>
                            <!-- <td>
                            <a href="manageservices.php?update_id=<?=$doctors['doctor_id']?>"><button class="btn btn-success">Edit</button></a>
                            <a href="manageservices.php?delete_id=<?=$doctors['doctor_id']?>"><button class="btn btn-danger">Delete</button></a>
                            </td> -->
                        </tr>
                        <?php
                            }
                        }
                        }
                        ?> -->
                <!-- <thead>
                        <tr>
                            <th>Appointment Id</th>
                            <th>Patient Name</th>
                            <th>Patient Age</th>
                            <th>Patient Gender</th>
                            <th>Appointment Date</th>
                            <th>Appoint Doctor Name</th>
                            <th>Department</th>
                            <th>Appointment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>101</td>
                            <td>Rohit Kumar</td>
                            <td>30</td>
                            <td>male</td>
                            <td>25/07/2021</td>
                            <td>Dr .Ayush Patel</td>
                            <td>General Surgery</td>
                            <td>Not Completed</td>
                        </tr>
                    </tbody> -->
                </table>

            </div>

            </div>
        </div>
    </div>
</div>
<?php      include_once 'include/footer.php'; ?> -->