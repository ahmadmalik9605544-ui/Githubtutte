<?php
/**
 * Template Name: Student Login
 */
global $mysqli;
$logincheck = false;
if(isset($_POST['login']))
{
$emailreg=$_POST['emailreg'];
$password=$_POST['password'];
$stmt=$mysqli->prepare("SELECT email,password,id FROM userregistration WHERE (email=? || regNo=?)");
				$stmt->bind_param('ss',$emailreg,$emailreg);
				$stmt->execute();
				$stmt -> bind_result($email,$db_password,$id);
				$rs=$stmt->fetch();
				$stmt->close();

				if($rs && password_verify($password, $db_password))
				{
					$_SESSION['id']=$id;
					$_SESSION['login']=$email;
					$_SESSION['role']='student';
					$uid=$_SESSION['id'];
					$uemail=$_SESSION['login'];
$ip=isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
$city='';
$country='';
$geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip;
$geoRaw = @file_get_contents($geopluginURL);
if ($geoRaw !== false) {
    $addrDetailsArr = @unserialize($geoRaw);
    if (is_array($addrDetailsArr)) {
        $city = isset($addrDetailsArr['geoplugin_city']) ? (string)$addrDetailsArr['geoplugin_city'] : '';
        $country = isset($addrDetailsArr['geoplugin_countryName']) ? (string)$addrDetailsArr['geoplugin_countryName'] : '';
    }
}
$log="insert into userLog(userId,userEmail,userIp,city,country) values('$uid','$uemail','$ip','$city','$country')";
$mysqli->query($log);
hp_redirect( 'dashboard' ); exit;
				}
				else
				{
					$logincheck = true;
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
<script type="text/javascript">
function valid() {
    if (document.registration.password.value != document.registration.cpassword.value) {
        alert("Password and Re-Type Password Field do not match  !!");
        document.registration.cpassword.focus();
        return false;
    }
    return true;
}
</script>

<body>
    <div class="container">
        <h1>Malik Boys Hostel <span>Portal</span></h1>
        <div class="log-option">
            <div class="logo">
                <hr />
                <p>Student Login Portal</p>
                <hr />
            </div>
            <div class="log-input">
                <form action="" method="post">
                    <label for=""><i class="fas fa-envelope" style="margin-right:5px;"></i> Email / Registration
                        Number</label>
                    <br>
                    <input type="text" placeholder="Enter..." name="emailreg">
                    <br>
                    <label for=""><i class="fas fa-key" style="margin-right:5px;"></i> Password</label>
                    <br>
                    <input type="password" placeholder="Enter..." name="password">

            </div>
            <input type="submit" name="login" class="log-btn" value="Login">
            <?php 
        if($logincheck == true){
          echo "<div class='alert alert-danger' role='alert'>
          Invalid User Name or Password
          </div>";
        }
        ?>
            <div class="links">
                <a class="back-home" href="<?php echo home_url( '/' ); ?>"><i class="fas fa-arrow-circle-left"></i> Back Home</a>
                <!-- <a class="forgot-pass" href="<?php echo hp_url( 'forgot-password' ); ?>">Forgot Password</a> -->
            </div>

            <hr />
            </form>
            <div class="log-footer">
                <span>&copy; All Rights Reserved 2022</span>
                <br />
                <span>A Project By Malik</span>
            </div>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/b756042cc2.js" crossorigin="anonymous"></script>
    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script>
    $(document).ready(function() {
        // show the alert
        $(".alert").first().hide().slideDown(500).delay(4000).slideUp(500, function() {
            $(this).remove();
        });
    });
    </script>

</body>

</html>