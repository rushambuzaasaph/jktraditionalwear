<?php

// variables
$servername='localhost';
$username='root';
$password='';
$dbname='jktraditionaldb';

$conn=new mysqli($servername,$username,$password,$dbname);
   if($conn==true){
    echo 'has succefully connected';
   } else {
   echo 'has failed';
   }
   
   




?>