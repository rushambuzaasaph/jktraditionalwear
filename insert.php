<?php

require 'connect.php';

$full_name= $_POST['full_name'];
$email= $_POST['email'];
$message= $_POST['message'];

$sql= "INSERT INTO customers(full_name,email,message) VALUES(' $full_name','$email','$message')";

if($conn->query($sql)===true){
    echo "data has been sent sucessfully";
}   else{
    echo "has failed";
}

?>