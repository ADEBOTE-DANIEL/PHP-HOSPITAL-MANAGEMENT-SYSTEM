<?php include_once 'include/header.php'; ?>
<?php
    session_start();
    include_once 'include/config.php';
    if(isset($_POST['send']))
    {
        $show='show';
        $status=true;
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
        //validation for message
        if (empty($_POST['message'])){
            $error['message']="Message field is required";
            $status=false;
        } else{
            $message=$_POST['message'];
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
            $insert= "INSERT INTO contact
            (contact_name,contact_email,contact_mobile,contact_message)
            VALUES('$name','$email','$mobile','$message')";
            if (mysqli_query($conn,$insert)) {
                header("location:contact.php?success=data inserted");
            }
        }
    }else{
    }
    include_once 'include/header.php';
?>
<div class="container bg-transparent">
    <div class="row">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 mt-5 py-3 bg-white from-wrapper">
            <div class="container shadow-lg">
            <h3>Contact Us</h3>
            <hr>
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="name">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="">
                            <small class="text-danger">
                                        <?php
                                        if(isset($error['name'])){
                                            echo $error['name'];
                                        }
                                        ?>
                                    </small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="mobile">Mobile</label>
                            <input type="text" name="mobile" id="mobile" class="form-control" value="">
                            <small class="text-danger">
                                        <?php
                                        if(isset($error['mobile'])){
                                            echo $error['mobile'];
                                        }
                                        ?>
                                    </small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" value="">
                        <small class="text-danger">
                                        <?php
                                        if(isset($error['email'])){
                                            echo $error['email'];
                                        }
                                        ?>
                                    </small>
                    </div>
                    <div class="form-group">
                        <label for="message">Message </label>
                        <textarea id="message" name="message" rows="5" cols="10" class="form-control"></textarea>
                        <small class="text-danger">
                                        <?php
                                        if(isset($error['message'])){
                                            echo $error['message'];
                                        }
                                        ?>
                                    </small>
                    </div>

                    <div class="row">
                        <div class="col-12 col-sm-4 pb-3">
                            <input type="submit" value="Send" name="send" class="btn btn-primary">
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<?php include_once 'include/footer.php'; ?>