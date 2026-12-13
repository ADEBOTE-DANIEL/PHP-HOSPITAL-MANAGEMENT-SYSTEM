<?php
if(empty($_SESSION['admin_username'])){
    header("location:index.php");
}