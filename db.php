<?php 

$conn = mysqli_connect('localhost','root','root','e_ucac');

if(!$conn){
    die("Connection failed :" .mysqli_connect_error());
}
?>