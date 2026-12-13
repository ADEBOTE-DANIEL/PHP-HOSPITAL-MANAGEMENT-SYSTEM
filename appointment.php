<?php
    session_start();
    include_once 'include/config.php';
    if(isset($_POST['book']))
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
        if (empty($_POST['doctor'])){
            $error['doctor']="Doctor field is required";
            $status=false;
        } else{
            $doctor=$_POST['doctor'];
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
        if (empty($_POST['age'])){
            $error['age']="age field is required";
            $status=false;
        } else{
            $age=$_POST['age'];
        }
        //validation for city
        if (empty($_POST['date'])){
            $error['date']="date field is required";
            $status=false;
        } else{
            $date=$_POST['date'];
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
        // password generate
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
            $insert= "INSERT INTO appointment
            (patient_name,patient_doctor,patient_department,patient_mobile,patient_idtype,patient_idnum,
            patient_gender,patient_age,patient_date,patient_password)
            VALUES('$name','$doctor','$department','$mobile','$idtype','$idnum','$gender','$age','$date','$password')";
            // move_uploaded_file($imgtmp_name,"../$img_path");
            if (mysqli_query($conn,$insert)) {
                header("location:doctors.php?success=data inserted");
            }
        }
    }else{
        $show='';
        $gender='';
        $idtype='';
    }
    include_once 'include/header.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 mt-5 py-3 bg-white from-wrapper">
            <div class="container shadow-lg py-3">
            <h3>Appointment Form</h3>
            <hr>
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="name">Patient Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="<?=(isset($name))?$name:''?>">
                            <small class="text-danger">
                                        <?php
                                        if(isset($error['name'])){
                                            echo $error['name'];
                                        }
                                        ?>
                                    </small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="mobile">Patient Mobile</label>
                            <input type="text" name="mobile" id="mobile" class="form-control" value="<?=(isset($mobile))?$mobile:''?>">
                            <small class="text-danger">
                                        <?php
                                        if(isset($error['mobile'])){
                                            echo $error['mobile'];
                                        }
                                        ?>
                                    </small>
                        </div>
                    </div>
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
                            <?php
                                        if(isset($error['department'])){
                                            echo $error['department'];
                                        }
                                        ?>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="doctor">Select Doctor</label>
                            <select name="doctor" id="doctor" class="form-control" value="<?=(isset($doctor))?$doctor:''?>">
                                <option value="">Choose One</option>
                                <?php
                                        $sql="SELECT * FROM doctors";
                                        $run=mysqli_query($conn,$sql);
                                        if (mysqli_num_rows($run)>0) {
                                            while ($depart=mysqli_fetch_assoc($run)){
                                                if (isset($doctors)&&$doctors==$depart['doctor_id']) {
                                                    echo "<option value='$depart[doctor_id]' selected>$depart[doctor_name]</option>";
                                                } else {
                                                    echo "<option value='$depart[doctor_id]'>$depart[doctor_name]</option>";
                                                }
                                            }
                                        }
                                        ?>
                                <!-- <option value="Dr Daniel" <?=($gender=='Dr Daniel')?'selected':''?>>Dr Daniel</option>
                                <option value="Dr David" <?=($gender=='Dr David')?'selected':''?>>Dr David</option>
                                <option value="Dr samuel" <?=($gender=='Dr samuel')?'selected':''?>>Dr samuel</option>
                                <option value="Dr fareed" <?=($gender=='Dr fareed')?'selected':''?>>Dr fareed</option> -->
                            </select>
                            <small class="text-danger">
                                        <?php
                                        if(isset($error['doctor'])){
                                            echo $error['doctor'];
                                        }
                                        ?>
                                    </small>
                                </div>
                        </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="idtype">Select id type</label>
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
                        <div class="col-md-6 form-group">
                            <label for="gender">Select Patient Gender</label>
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
                        <div class="col-md-6 form-group">
                            <label for="age">Patient Age</label>
                            <input type="number" name="age" id="age" class="form-control">
                            <small class="text-danger">
                                        <?php
                                        if(isset($error['age'])){
                                            echo $error['age'];
                                        }
                                        ?>
                                    </small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="doctor">Appointment Date</label>
                            <input type="date" name="date" id="date" class="form-control">
                            <small class="text-danger">
                                        <?php
                                        if(isset($error['date'])){
                                            echo $error['date'];
                                        }
                                        ?>
                                    </small>
                        </div>
                        <div class="col-md-6 form-group mt-4 pt-2">
                            <input type="submit" value="book" name="book" class="btn btn-primary">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include_once 'include/footer.php'; ?>