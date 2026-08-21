<?php
/**
 * Template Name: Student Registration
 */
global $mysqli;
if(isset($_POST['submit']))
{
$regno=$_POST['regno'];
$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
$gender=$_POST['gender'];
$contactno=$_POST['contact'];
$emailid=$_POST['email'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];
if($password!=$cpassword)
{
echo"<script>alert('Password and Confirm Password do not match');</script>";
}
else{
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
	$result ="SELECT count(*) FROM userRegistration WHERE email=? || regNo=?";
		$stmt = $mysqli->prepare($result);
		$stmt->bind_param('ss',$emailid,$regno);
		$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();
if($count>0)
{
echo"<script>alert('Registration number or email id already registered.');</script>";
}else{
$query="insert into  userRegistration(regNo,firstName,middleName,lastName,gender,contactNo,email,password,cell,location,pro_pic) values(?,?,?,?,?,?,?,?,?,'','')";
$stmt = $mysqli->prepare($query);
$cell = '';
$rc=$stmt->bind_param('sssssisss',$regno,$fname,$mname,$lname,$gender,$contactno,$emailid,$hashed_password,$cell);
if($stmt->execute()){
echo"<script>alert('Student Successfully registered'); window.location = " . json_encode( hp_url( 'student-login' ) ) . ";</script>";
exit;
} else {
echo"<script>alert('Registration failed: " . addslashes($stmt->error) . "');</script>";
}
}
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Malik Boys Hostel</title>
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@200&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo hp_asset( 'css/css/index.css' ); ?>" />
</head>
<style>
body {
    background-color: #d2d6de;
    font-family: "Source Sans Pro", "Helvetica Neue", Helvetica, Arial,
        sans-serif;
}

h1 {
    font-weight: bold;
}
</style>

<body>
    <div class="container" style="margin-top: 20px">
        <h1>Malik Boys Hostel <span>Portal</span></h1>
        <div class="log-option">
            
            <div class="logo">
                <hr />
                <p>Student Signup Portal</p>
                <hr />
            </div>
            <div class="log-input">
                <form action="" method="post">
                    <label for=""><i class="fas fa-user-graduate" style="margin-right:5px;"></i> Registration
                        Number</label>
                    <br>
                    <input type="text" name="regno" required>
                    <br>
                    <label for=""><i class="fas fa-user-check " style="margin-right:5px;"></i> First Name</label>
                    <br>
                    <input type="text" name="fname" required>
                    <br>
                    <label for=""><i class="fas fa-user-graduate" style="margin-right:5px;"></i> Middle Name</label>
                    <br>
                    <input type="text" name="mname">
                    <br>
                    <label for=""><i class="fas fa-user-check" style="margin-right:5px;"></i> Last Name </label>
                    <br>
                    <input type="text" name="lname" required>
                    <br>
                    <i class="fas fa-venus-mars"></i>
                    <select name="gender" class="form-control" style="width:100%; padding:6px; margin-bottom:15px;"
                        required>
                        <option value="">Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="others">Other</option>
                    </select>
                    <br>
                    <label for=""><i class="fas fa-phone" style="margin-right:5px;"></i> Contact Number</label>
                    <br>
                    <input type="number" name="contact" required>
                    <br>
                    <label for=""><i class="fas fa-envelope" style="margin-right:5px;"></i> Email </label>
                    <br>
                    <input type="email" name="email" required>
                    <br>
                    <label for=""><i class="fas fa-key" style="margin-right:5px;"></i> Password</label>
                    <br>
                    <input type="password" name="password" required>
                    <br>
                    <label for=""><i class="fas fa-key" style="margin-right:5px;"></i> Confirm Password</label>
                    <br>
                    <input type="password" name="cpassword" required>
            </div>
            <input type="submit" name="submit" class="log-btn" value="Sign Up">
            <br>
            <a class="back-home" href="<?php echo home_url( '/' ); ?>"><i class="fas fa-arrow-circle-left"></i> Back Home</a>
            <hr />
            </form>
            <div class="log-footer">
                <span>&copy; All Rights Reserved 2022</span>
                <br />
                <span>A Project By Malik</span>
            </div>
        </div>
    </div>

</body>
<script src="https://kit.fontawesome.com/b756042cc2.js" crossorigin="anonymous"></script>

</html>