<?php
    session_start();
    include_once 'include/validation.php';
    include_once 'include/config.php';
    date_default_timezone_set('Africa/lagos');
    $date= date('d/m/Y h:i:s A');
    if (isset($_POST['add_doctors']))
    {
        $depart=$_POST['doctors'];
        $date=$_POST['date'];
        if (!empty($_POST['doctors']))
        {
            $sql_insert="INSERT INTO doctors(doctor_name,datetime) VALUES('$depart','$date')";
            $run_sql=mysqli_query($conn, $sql_insert);
            if($run_sql==true)
            {
                header("location:doctorfulldetail.php");
            }
        }
    }
    if (isset($_POST['update_doctors']))
    {
        $id=$_POST['doctor_id'];
        $depart=$_POST['doctors'];
        $date=$_POST['date'];
        if (!empty($depart) && !empty($id))
        {
            $sql_update="UPDATE doctors SET doctor_name='$depart',datetime='$date' WHERE  doctor_id='$id'";
            $run_sql=mysqli_query($conn, $sql_update);
            if($run_sql==true)
            {
                header("location:doctorfulldetail.php");
            }
        }
    }
    if(isset($_GET['delete_id']))
    {
        $sql_delete = "DELETE FROM doctors WHERE doctor_id='$_GET[delete_id]'";
        $run_sql=mysqli_query($conn, $sql_delete);
        if($run_sql==true)
        {
            header("location:doctorfulldetail.php");
        }
    }
    include_once 'include/header.php';?>
    <div class="container">
    <div class="row">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-10 offset-md-1 mt-5 py-3 bg-white from-wrapper">
            <div class="container shadow-lg py-3">
            <h3>Manage Department</h3><hr>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Doctor Id</th>
                            <th>Doctor Name</th>
                            <th>Date Time</th>
                            <th>Action</th>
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
                        <tr>
                        <form action="" method="post">
                            <td><?=$doctors['doctor_id']?><input type="hidden" name="doctor_id" value="<?=$doctors['doctor_id']?>"></td>
                            <td class="align-middle">
                            <input type="text" class="form-control mt-0" placeholder="Enter Doctors Name" name="doctors" value="<?=$doctors['doctor_name']?>">
                            </td>
                            <td>
                            <input type="text" class="form-control mt-0" placeholder="Date" name="date" value="<?=$date?>" readonly>
                            </td>
                            <td class="align-middle text-center">

                                <button class="btn btn-success"  type="submit" name="update_doctors" value="update_doctors">Save</button>
                                <button class="btn btn-danger" type="button" onclick="javascript:window.location='doctorfulldetail.php';">Cancel</button>
                            </td>
                        </form>
                        </tr>
                        <?php
                        } else {
                        ?>
                        <tr>
                            <td><?=$doctors['doctor_id']?></td>
                            <td><?=$doctors['doctor_name']?></td>
                            <td><?=$doctors['datetime']?></td>
                            <td>
                            <a href="doctorfulldetail.php?update_id=<?=$doctors['doctor_id']?>"><button class="btn btn-success">Edit</button></a>
                            <a href="doctorfulldetail.php?delete_id=<?=$doctors['doctor_id']?>"><button class="btn btn-danger">Delete</button></a>
                            </td>
                        </tr>
                        <?php
                            }
                        }
                        }
                        ?>

                        <?php
                        if(isset($_GET['action'])&& $_GET['action']=='add_doctors')
                        {
                        ?>
                        <tr>
                        <form action="" method="post">

                            <td>#</td>
                            <td class="align-middle">
                            <input type="text" class="form-control mt-0" placeholder="Enter Doctors Name" name="doctors">
                            </td>
                            <td>
                            <input type="text" class="form-control mt-0" placeholder="Date" name="date" value="<?=$date?>" readonly>
                            </td>
                            <td class="align-middle text-center">

                                <button class="btn btn-success"  type="submit" name="add_doctors" value="add_doctors">Add</button>
                                <button class="btn btn-danger" type="button" onclick="javascript:window.location='doctorfulldetail.php';">Back</button>
                            </td>
                        </form>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
                <a href="managedoctors.php?action=add_doctors"><button class="btn btn-primary">Add Doctors</button></a>
            </div>

        </div>
    </div>
</div>

<?php include_once 'include/footer.php'; ?>


                            <!-- <h3>Name :-<span class="text-info p-2">Doctor 1</span></h3>
                            <h3>Email :-<span class="text-info p-2">Doctor 1</span></h3>
                            <h3>Gender :-<span class="text-info p-2">Doctor 1</span></h3>
                            <h3>Mobile :-<span class="text-info p-2">Doctor 1</span></h3>
                            <h3>Address :-<span class="text-info p-2">Doctor 1</span></h3>
                            <h3>ID type :-<span class="text-info p-2">Doctor 1</span></h3>
                            <h3>ID Number :-<span class="text-info p-2">Doctor 1</span></h3>
                            <h3>Department :-<span class="text-info p-2">Doctor 1</span></h3>
                            <div >
                                <div class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary">Update</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">Delete</button>
                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="col-md-4 ">
                        <div class="card mb-4 shadow-sm">
                            <h3 class="text-muted text-center">Professional Image</h3>
                            <img class="card-img-top" src="../image/doctors/1.jpg"alt="Card image cap">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row p-4">
                                <input type="file" name="image" class="form-control col-md-8">
                                <input type="submit" name="change" value="change" class="btn btn-info col-md-4">
                                </div>
                            </form> -->
                            <!-- <h3 class="text-muted text-center">Profile Image</h3> -->
                            <!-- <img class="card-img-top" src="../image/doctors/1.jpg"alt="Card image cap"> -->
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php      include_once 'include/footer.php'; ?>