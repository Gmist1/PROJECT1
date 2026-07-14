<?php
//database connection 
$conn = mysqli_connect("localhost", "root", "", "budakadistrict");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if (isset($_POST['submit'])){
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// check if the email already exists
$check = "SELECT * FROM registration WHERE email=?";
$stmt = mysqli_prepare($conn, $check);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0){
echo"<h3 style='color:red;'>Registration Unsuccessful!, email arleady exists.</h3>;
} else{
//hash the password
$hashedpassword = password_hash($password, PASSWORD_DEFAULT);

//INSERT NEW USER
$insert = "INSERT INTO registration(email, password) VALUES(?, ?)";
$stmt2 = mysqli_prepare($conn, $insert);
mysqli_stmt_bind_param($stmt2, "ss", $email, $hashedpassword);
if (mysqli_stmt_execute($stmt)){
echo"<h3 style='color:green;'> Registration successful!.</h3>";
} else{
echo"<h3 style='color:red;'>Registration Unsuccessful!, please try again.</h3>";}
// close the insert stament 
mysqli_stmt_close($stmt2);
}

// close the prepare stament 
if (isset($stmt2)){
mysqli_stmt_close($stmt);

// close thr database connection
mysqli_close($conn);
}
?>



