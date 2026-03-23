<?php
session_start();
$errors = [];
$servername = "localhost";
$username = "root";
$password = "";
$db = "vuln";
//connect
$conn = mysqli_connect($servername,$username, $password, $db);
if(!$conn){
    die("Connection failed");
}
if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = trim($_POST['usrname'] ?? '');
    $password = $_POST['psw'] ?? '';
}

if (empty($password)){
    $errors[] = "you need password";
}
if (strlen($password)<8){
    $errors[] = "password must be at least 8 chars";
}
if(!filter_var($username, FILTER_VALIDATE_EMAIL)){
    $errors[] = "enter valid email!";
}

if(empty($errors)){
    $user = $_POST['usrname'] ?? '';
    $pass = $_POST['password'] ?? '';
    $sql ="SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
    //directly inserts user input into string 
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result)>0){
        echo "<h2 style='color:green'> LOGIN WORKED</h2>";    
    } else{
        echo "<h2 style='color:red'> LOGIN FAILED</h2>";  
    }
    mysqli_close($conn);
}
?>

