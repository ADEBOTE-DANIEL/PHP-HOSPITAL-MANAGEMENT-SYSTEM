<?php
    session_start();
    include_once 'include/validation.php';
    include_once 'include/config.php';
    if(isset($_POST['register']))
    {
        $show='show';
        $status=true;
        //validation for department
        if (empty($_POST['department'])){
            $error['department']="Department field is required";
            $status=false;
        } else{
            $department=$_POST['department'];
        }
        //validation for name
        if (empty($_POST['name'])){
            $error['name']="Name field is required";
            $status=false;
        } else{
            $name=$_POST['name'];
        }
        //validation for email
        if (empty($_POST['email'])){
            $error['email']="Email field is required";
            $status=false;
        } else{
            $email=$_POST['email'];
        }
        //validation for mobile
        if (empty($_POST['mobile'])){
            $error['mobile']="Mobile field is required";
            $status=false;
        } elseif(strlen($_POST['mobile']) != 11)
        {
            $error['mobile']='Mobile Number Not Valid';
            $status=false;
            $mobile=$_POST['mobile'];
        } else {
            $mobile=$_POST['mobile'];
        }
        //validation for gender
        if (empty($_POST['gender'])){
            $gender="";
            $error['gender']="Gender field is required please select one";
            $status=false;
        } else{
            $gender=$_POST['gender'];
        }
        //validation for address
        if (empty($_POST['address'])){
            $error['address']="address field is required";
            $status=false;
        } else{
            $address=$_POST['address'];
        }
        //validation for city
        if (empty($_POST['city'])){
            $error['city']="city field is required";
            $status=false;
        } else{
            $city=$_POST['city'];
        }
        //validation for pin_code
        if (empty($_POST['pin_code'])){
            $error['pin_code']="pin_code field is required";
            $status=false;
        } elseif(strlen($_POST['pin_code'])!= 4)
        {
            $error['pin_code']='pin_code Number Not Valid';
            $status=false;
            $pin_code=$_POST['pin_code'];
        } else {
            $pin_code=$_POST['pin_code'];
        }
        //validation for idtype
        if (empty($_POST['idtype'])){
            $idtype="";
            $error['idtype']="IDtype field is required please select one";
            $status=false;
        } else{
            $idtype=$_POST['idtype'];
        }
        //validation for idnum
        if (empty($_POST['idnum'])){
            $error['idnum']="ID Number field is required";
            $status=false;
        } else{
            $idnum=$_POST['idnum'];
        }
         //validation for input file
        if (empty($_FILES['file']['name'])){
            $error['file']="Image field is required";
            $status=false;
        } else{
            $image=$_FILES['file']['name'];
            $imgtmp_name=$_FILES['file']['tmp_name'];
            $img_path="image/doctors/$image";
        }
        //password generate
        function randomPassword() {
            $alphabet="abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
            $pass="";
            $alphabetlength=strlen($alphabet);
            for ($i = 0; $i < 8; $i++) {
                $n = rand(0, $alphabetlength-1);
                $pass.= $alphabet[$n];
            }
            return $pass;
        }
        $password=randomPassword();
        if($status==true){
            $insert= "INSERT INTO doctors
            (doctor_name,doctor_email,doctor_department,doctor_mobile,doctor_idtype,doctor_idnum,
            doctor_gender,doctor_address,doctor_city,doctor_pincode,doctor_image,doctor_password)
            VALUES('$name','$email','$department','$mobile','$idtype','$idnum','$gender','$address','$city',
            '$pin_code','$img_path','$password')";
            move_uploaded_file($imgtmp_name,"../$img_path");
            if (mysqli_query($conn,$insert)) {
                header("location:managedoctors.php?success=data inserted");
            }
        }
    }else{
        $show='';
        $gender='';
        $idtype='';
    }
    include_once 'include/header.php';
?>
<!-- <div class="container">
    <div class="accordion pt-3" id="accordionExample">
        <div class="card">
        <div class="card-header" id="headingOne">
                <h2 class="mb-0">
                <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    Add New Doctor
                </button>
                </h2>
        </div>
        <div id="collapseOne" class="collapse<?=$show?>" aria-labelledby="headingOne" data-parent="#accordionExample">
            <div class="row">
                <div class="col-12 col-sm-8 offset-sm-2 col-md-10 offset-md-1 mt-5 py-3 bg-white ">
                    <div class="container pb-5 shadow-lg "></div> -->

                    <!-- extra -->
<!-- <div class="container">
    <div id="accordion">
        <div class="card">
        <div class="card-header">
        <a  class="card-link" href="#collapseOne"  data-toggle="collapse">Add New Doctor</a>
        </div>
        <div id="collapseOne" class="collapse show" data-parent="#accordion">
            <div class="card-body">
                <div class="col-12 col-sm-8 offset-sm-2 col-md-10 offset-md-1 mt-5 py-3 bg-white">

                    <div class="container pb-5 shadow-lg"> -->
                        <h3>Registration for Doctor's</h3>
                        <hr>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="Department">Select Department</label>
                                    <select name="department" id="Department" class="form-control">
                                        <option value="">Choose One</option>
                                        <?php
                                        $sql="SELECT * FROM department";
                                        $run=mysqli_query($conn,$sql);
                                        if (mysqli_num_rows($run)>0) {
                                            while ($depart=mysqli_fetch_assoc($run)){
                                                if (isset($department)&&$department==$depart['depart_id']) {
                                                    echo "<option value='$depart[depart_id]' selected>$depart[depart_name]</option>";
                                                } else {
                                                    echo "<option value='$depart[depart_id]'>$depart[depart_name]</option>";
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['department'])){
                                            echo $error['department'];
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="name">Full Name</label>
                                    <input type="text" name="name" id="name" class="form-control" value="<?=(isset($name))?$name:''?>">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['name'])){
                                            echo $error['name'];
                                        }
                                        ?>
                                    </small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control" value="<?=(isset($email))?$email:''?>">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['email'])){
                                            echo $error['email'];
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="mobile">Mobile</label>
                                    <input type="text" name="mobile" id="mobile" class="form-control" value="<?=(isset($mobile))?$mobile:''?>">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['mobile'])){
                                            echo $error['mobile'];
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="gender">Gender</label>
                                    <select name="gender" id="gender" class="form-control">
                                        <option value="">Choose One</option>
                                        <option value="male" <?=($gender=='male')?'selected':''?>>Male</option>
                                        <option value="female" <?=($gender=='female')?'selected':''?>>Female</option>
                                    </select>
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['gender'])){
                                            echo $error['gender'];
                                        }
                                        ?>
                                    </small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="address">Full Address</label>
                                    <input type="text" name="address" id="address" class="form-control" value="<?=(isset($address))?$address:''?>">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['address'])){
                                            echo $error['address'];
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="city">city</label>
                                    <input type="text" name="city" id="city" class="form-control" value="<?=(isset($city))?$city:''?>">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['city'])){
                                            echo $error['city'];
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="pin_code">pin code</label>
                                    <input type="number" name="pin_code" id="pin_code" class="form-control" value="<?=(isset($pin_code))?$pin_code:''?>">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['pin_code'])){
                                            echo $error['pin_code'];
                                        }
                                        ?>
                                    </small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="idtype">Select GOVT id type</label>
                                    <select name="idtype" id="idtype" class="form-control">
                                        <option value="">Choose One</option>
                                        <option value="nin" <?=($idtype=='nin')?'selected':''?>>Nin</option>
                                        <option value="tin" <?=($idtype=='tin')?'selected':''?>>Tin</option>
                                    </select>
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['idtype'])){
                                            echo $error['idtype'];
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="idnum">Id number</label>
                                    <input type="text" name="idnum" id="idnum" class="form-control" values="<?=(isset($idnum))?$idnum:''?>">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['idnum'])){
                                            echo $error['idnum'];
                                        }
                                        ?>
                                    </small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-5 form-group">
                                    <label for="file">Professional image</label>
                                    <input type="file" name="file" id="file" class="form-control" value="">
                                    <small class="text-danger">
                                        <?php
                                        if(isset($error['file'])){
                                            echo $error['file'];
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="col-md-2 form-group pt-3 mt-3">
                                    <input type="submit" value="register" name="register" class="btn btn-primary">
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    <div class="container">
    <div class="row">
    <div class="table-responsive pt-5">
        <table class="table shadow-lg table-hover table-bordered" style="margin-left:100px;">
        <thead class="thead-dark">
            <tr>
                <th>Doctor Id</th>
                <th>Doctor Name</th>
                <th>Doctor Email</th>
                <th>Doctor Mobile</th>
                <th>Datetime</th>
                <th>Actions</th>
            </tr>
            </thead>
            <!-- <tr> -->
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
                            <td><?=$doctors['doctor_email']?></td>
                            <td><?=$doctors['doctor_mobile']?></td>
                            <td><?=$doctors['datetime']?></td>
                            <td><a href="doctorfulldetail.php"> <button class="btn btn-info"><span data-feather="eye"></span>Edit or View Full Detail</button></a></td>
                            <!-- <td>
                            <a href="manageservices.php?update_id=<?=$doctors['doctor_id']?>"><button class="btn btn-success">Accept</button></a>
                            <a href="manageservices.php?delete_id=<?=$doctors['doctor_id']?>"><button class="btn btn-danger">Reject</button></a>
                            </td> -->
                        </tr>
                        <?php
                            }
                        }
                        }
                        ?>
            <!-- </tr> -->
            <!-- <tr> -->
                <!-- <th scope="row">1</th> -->
                <!-- <td>doctor 1</td>
                <td>Department 1</td> -->
                <!-- </tr> -->
            </tbody>
        </table>
    </div>
    </div>
    </div>

<!-- </div> -->
<?php      include_once 'include/footer.php'; ?>