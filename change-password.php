<?php
/**
 * Template Name: Change Password
 */
hp_require_student();
global $mysqli;
$id = $_SESSION['id'];

$stmt = $mysqli->prepare("SELECT * FROM userregistration WHERE id = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$username = $row['firstName'];
$pro_pic = $row['pro_pic'];
$checkpass = false;
if(isset($_POST['changepwd']))
{
    
    $op=$_POST['oldpassword'];
    $np=$_POST['newpassword'];
    $cpassword = $_POST['cpassword'];
    $udate=date('Y-m-d');
    if($np !== $cpassword){
        $checkpass = true;
    }
    else{
	$sql="SELECT * FROM userregistration where id=?";
	$chngpwd = $mysqli->prepare($sql);
	$chngpwd->bind_param('s',$id);
	$chngpwd->execute();
	$result = $chngpwd->get_result();
    $row = $result->fetch_assoc();
	if(password_verify($op, $row['password']) || $row['password'] == $op)
	{
        $hashed_password = password_hash($np, PASSWORD_DEFAULT);
		$con="update userregistration set password=? where id=?";
        $chngpwd1 = $mysqli->prepare($con);
        $chngpwd1->bind_param('ss',$hashed_password,$id);
        $chngpwd1->execute();
		$_SESSION['msg']="Password Changed Successfully !!";
        echo "<script>alert('Password Changed Successfully')</script>";
	} else {
        echo "<script>alert('Old Password is incorrect')</script>";
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Malik Student - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="<?php echo hp_asset( 'vendor/fontawesome-free/css/all.min.css' ); ?>" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?php echo hp_asset( 'css/sb-admin-2.min.css' ); ?>" rel="stylesheet">
</head>
<style>
.form-control {
    background-color: #476072;
    height: 45px;
}

input {
    margin-bottom: 10px;
    color: white !important;
}

input:focus {
    background-color: #476072 !important;
}
</style>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-danger sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center bg-warning" href="<?php echo home_url( '/' ); ?>">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Malik Student</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active ">
                <a class="nav-link" href="<?php echo hp_url( 'dashboard' ); ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <li class="nav-item">
                <a class="nav-link" href="<?php echo hp_url( 'book-hostel' ); ?>">
                    <i class="fas fa-fw fa-calendar-plus"></i>
                    <span>Book Room</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo hp_url( 'room-details' ); ?>">
                    <i class="fas fa-fw fa-door-open"></i>
                    <span>Room Details</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo hp_url( 'profile' ); ?>">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Profile</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo hp_url( 'change-password' ); ?>">
                    <i class="fas fa-fw fa-key"></i>
                    <span>Change Password</span></a>
            </li>
            <!-- Nav Item - Tables -->
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->
            <div class="sidebar-card d-none d-lg-flex">
                <img class="sidebar-card-illustration mb-2" src="<?php echo hp_asset( 'img/isp.jpg' ); ?>" alt="...">
                <p class="text-center mb-2"><strong>Malik Hostel Management System</strong></p>
                <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">About Us</a>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">

                            <!-- TODO -->

                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">

                            <!-- TODO -->

                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?php 
                                        echo strtoupper($username);
                                    ?>
                                </span>
                                <img class="img-profile rounded-circle" src="<?php echo hp_uploads_url($pro_pic);?>">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="<?php echo hp_url( 'profile' ); ?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Access Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?php echo hp_url( 'logout' ); ?>">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 pb-4 ">
                            <a href="<?php echo hp_url( 'profile' ); ?>" style="text-decoration: none;">
                                <div class="card shadow bg-info text-white">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col">
                                                <div class="text-xs font-weight-bold text-uppercase mb-1">
                                                    <h2 class="">My Profile</h2>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-user-circle fa-3x text-gray-300 text-white"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 pb-5 ">
                            <a href="<?php echo hp_url( 'room-details' ); ?>" style="text-decoration: none;">
                                <div class="card border-left-success shadow bg-success text-white">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col">
                                                <div class="text-xs font-weight-bold text-uppercase mb-1">
                                                    <h2 class="">My Room</h2>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-restroom fa-3x text-gray-300 text-white"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>


                        <!-- Pending Requests Card Example -->
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-10">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Change Password</h6>

                                </div>
                                <!-- Card Body -->
                                <div class="card-body container">

                                    <form action="" method="post">
                                        <div class="form-group">
                                            <div class="col-xs-6">
                                                <label for="last_name">
                                                    <h4>Old Password</h4>
                                                </label>
                                                <input type="password" class="form-control" name="oldpassword"
                                                    id="last_name" title="enter your last name if any." required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-xs-6">
                                                <label for="last_name">
                                                    <h4>New Password</h4>
                                                </label>
                                                <input type="password" class="form-control" name="newpassword"
                                                    id="newpassword" value="" required="required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-xs-6">
                                                <label for="last_name">
                                                    <h4>Confirm Password</h4>
                                                </label>
                                                <input type="password" class="form-control" value="" required="required"
                                                    id="cpassword" name="cpassword">
                                            </div>
                                        </div>
                                        <?php 
                                                        if($checkpass == true){
                                                        echo "<div class='alert alert-danger bg-danger text-white' role='alert'>
                                                        New Password Does'nt Matched With Confirm Password
                                                        </div>";
                                                        }
                                                        ?>
                                        <div class="form-group">

                                            <div class="col-xs-6">
                                                <input type="submit" class="btn btn-primary" name="changepwd"
                                                    value="Update Password">
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-dark">
                <div class="container my-auto text-light">
                    <div class="copyright text-center my-auto">
                        <span>COPYRIGHT &copy; THE ISLAMIA UNIVERSITY OF BAHAWALPUR 2022</span>
                    </div>
                    <div style="text-align: center;margin-top:10px;">
                        <span>PROJECT BY Malik</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo hp_asset( 'vendor/jquery/jquery.min.js' ); ?>"></script>
    <script src="<?php echo hp_asset( 'vendor/bootstrap/js/bootstrap.bundle.min.js' ); ?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo hp_asset( 'vendor/jquery-easing/jquery.easing.min.js' ); ?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo hp_asset( 'js/sb-admin-2.min.js' ); ?>"></script>

    <!-- Page level plugins -->
    <script src="<?php echo hp_asset( 'vendor/chart.js/Chart.min.js' ); ?>"></script>

    <!-- Page level custom scripts -->
    <script src="<?php echo hp_asset( 'js/demo/chart-area-demo.js' ); ?>"></script>
    <script src="<?php echo hp_asset( 'js/demo/chart-pie-demo.js' ); ?>"></script>

</body>

</html>