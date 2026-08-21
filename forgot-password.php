<?php
/**
 * Template Name: Forgot Password
 */
global $mysqli;
if(isset($_POST['login']))
{
$email=$_POST['email'];
$contact=$_POST['contact'];
$stmt=$mysqli->prepare("SELECT email,contactNo,password FROM userregistration WHERE (email=? && contactNo=?) ");
				$stmt->bind_param('ss',$email,$contact);
				$stmt->execute();
				$stmt -> bind_result($username,$email,$password);
				$rs=$stmt->fetch();
				if($rs)
				{
				$pwd=$password;				
				}

				else
				{
					echo "<script>alert('Invalid Email/Contact no or password');</script>";
				}
			}
				?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">

	<title>User Forgot Password</title>

	<link rel="stylesheet" href="<?php echo hp_asset( 'css/font-awesome.min.css' ); ?>">
	<link rel="stylesheet" href="<?php echo hp_asset( 'css/bootstrap.min.css' ); ?>">
	<link rel="stylesheet" href="<?php echo hp_asset( 'css/dataTables.bootstrap.min.css' ); ?>">
	<link rel="stylesheet" href="<?php echo hp_asset( 'css/bootstrap-social.css' ); ?>">
	<link rel="stylesheet" href="<?php echo hp_asset( 'css/bootstrap-select.css' ); ?>">
	<link rel="stylesheet" href="<?php echo hp_asset( 'css/fileinput.min.css' ); ?>">
	<link rel="stylesheet" href="<?php echo hp_asset( 'css/awesome-bootstrap-checkbox.css' ); ?>">
	<link rel="stylesheet" href="<?php echo hp_asset( 'css/style.css' ); ?>">
</head
<body>
	
	<div class="login-page bk-img" style="background-image: url('<?php echo hp_asset( 'img/login-bg.jpg' ); ?>');">
		<div class="form-content">
			<div class="container">
				<div class="row">
					<div class="col-md-6 col-md-offset-3">
						<h1 class="text-center text-bold text-light mt-4x">Forgot Password</h1>
						<div class="well row pt-2x pb-3x bk-light">
							<div class="col-md-8 col-md-offset-2">
							<?php if(isset($_POST['login']))
{ ?>
					<p>Your details have been verified. However, passwords are now securely hashed and cannot be displayed. Please contact the administrator to reset your password.</p>
					<?php }  ?>
								<form action="" class="mt" method="post">
									<label for="" class="text-uppercase text-sm">Your Email</label>
									<input type="email" placeholder="Email" name="email" class="form-control mb">
									<label for="" class="text-uppercase text-sm">Your Contact no</label>
									<input type="text" placeholder="Contact no" name="contact" class="form-control mb">
									

									<input type="submit" name="login" class="btn btn-primary btn-block" value="login" >
								</form>
							</div>
						</div>
						<div class="text-center text-light">
							<a href="<?php echo home_url( '/' ); ?>" class="text-light">Sign in?</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="<?php echo hp_asset( 'js/jquery.min.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/bootstrap-select.min.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/bootstrap.min.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/jquery.dataTables.min.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/dataTables.bootstrap.min.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/Chart.min.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/fileinput.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/chartData.js' ); ?>"></script>
	<script src="<?php echo hp_asset( 'js/main.js' ); ?>"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>