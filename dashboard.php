<?php
/**
 * Template Name: Student Dashboard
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
$email = $row['email'];
$firstname = $row['firstName'];
$lastname = $row['lastName'];
$phone = $row['contactNo'];
$cell = $row['cell'];
$location = $row['location'];
$pro_pic  = $row['pro_pic'];
$regNo = $row['regNo'];
$checkUpdate = false;
if(isset($_POST['btn-prof'])){
    $iuser = $_POST['username'];
    $ifirstname = $_POST['firstname'];
    $ilastname = $_POST['lastname'];
    $icell = $_POST['cell'];
    $iphone = $_POST['phone'];
    $ilocation = $_POST['location'];

    $query ="UPDATE userregistration SET firstName=?, lastName=?, contactNo=?, cell=?, location=? WHERE id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssssi', $ifirstname, $ilastname, $iphone, $icell, $ilocation, $id);
    
    if($stmt->execute()){
        $stmt->close();
        $stmt = $mysqli->prepare("SELECT * FROM userregistration WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        $email = $row['email'];
        $firstname = $row['firstName'];
        $lastname = $row['lastName'];
        $phone = $row['contactNo'];
        $cell = $row['cell'];
        $location = $row['location'];
        $checkUpdate = true;
    }
    else{
        echo "Fail";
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
    color: white;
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

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->
            <div class="sidebar-card d-none d-lg-flex">
                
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
                        <div class="col-xl-3 col-md-6 pb-5">
                            <a href="<?php echo hp_url( 'profile' ); ?>" style="text-decoration: none;">
                                <div class="card shadow py-2 bg-info text-white">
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
                        <div class="col-xl-3 col-md-6 pb-5">
                            <a href="<?php echo hp_url( 'room-details' ); ?>" style="text-decoration: none;">
                                <div class="card border-left-success shadow py-2 bg-success text-white">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col ">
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
                                    <h6 class="m-0 font-weight-bold text-primary">Profile</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Dropdown Header:</div>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                    <div class="container bootstrap snippet">
                                        <div class="row">
                                            <div class="col-sm-10">
                                                <h1><?php  echo strtoupper($username);?></h1>
                                            </div>
                                            <div class="col-sm-2"><a href="/users" class="pull-right"><img
                                                        title="profile image" class="img-circle img-responsive"
                                                        src="http://www.gravatar.com/avatar/28fd20ccec6865e2d5f0e1f4446eb7bf?s=100"></a>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4">
                                                <div class="text-center">
                                                    <img src="<?php echo hp_uploads_url($pro_pic);?>"
                                                        class="avatar img-circle img-thumbnail" alt="avatar"
                                                        style="height: 300px; width: 300px;">
                                                    <div>
                                                        <a href="<?php echo hp_url( 'profile' ); ?>" class="btn btn-primary"
                                                            style="width: 220px; margin-top: 30px;">
                                                            Change
                                                            Profile</a>
                                                    </div>
                                                </div>
                                                </hr><br>
                                            </div>
                                            <!--/col-3-->
                                            <div class="col-sm-8">
                                                <div class="tab-content">
                                                    <p class="btn btn-danger"> <i class="fas fa-user-edit"></i>
                                                        <span class="">Edit Profile</span>
                                                    </p>
                                                    <div class="tab-pane active" id="home">
                                                        <hr>
                                                        <form class="form" action="##" method="post"
                                                            id="registrationForm">
                                                            <?php 
                                                            if($checkUpdate == true){
                                                            echo "<div class='alert alert-success bg-success text-white' role='alert'>
                                                            Profile Updated Successfully!
                                                            </div>";
                                                            }
                                                            ?>
                                                            <div class='row'>
                                                                <div class="col-lg-6">
                                                                    <label for="mobile">
                                                                        <h4>First Name</h4>
                                                                    </label>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text"
                                                                                for="first_name">
                                                                                <i class="fas fa-file-signature"></i>
                                                                            </span>
                                                                        </div>
                                                                        <input type="text"
                                                                            class="form-control text-white"
                                                                            name="firstname" id="first_name"
                                                                            placeholder="first name"
                                                                            title="enter your first name if any."
                                                                            value="<?php echo $firstname;?>">
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="mobile">
                                                                        <h4>Last Name</h4>
                                                                    </label>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text"
                                                                                for="last_name">
                                                                                @
                                                                            </span>
                                                                        </div>
                                                                        <input type="text"
                                                                            class="form-control text-white"
                                                                            name="lastname" id="last_name"
                                                                            placeholder="first name"
                                                                            title="enter your first name if any."
                                                                            value="<?php echo $lastname;?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class='row'>
                                                                <div class="col-lg-6">
                                                                    <label for="mobile">
                                                                        <h4>Phone Number</h4>
                                                                    </label>
                                                                    <div class="input-group mb-3">

                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text"
                                                                                for="last_name">
                                                                                <i class="fas fa-phone"></i>
                                                                            </span>
                                                                        </div>
                                                                        <input type="number"
                                                                            class="form-control text-white" name="phone"
                                                                            id="phone" placeholder="phone"
                                                                            title="enter your phoneif any."
                                                                            value="<?php echo $phone;?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="mobile">
                                                                        <h4>Mobile Number</h4>
                                                                    </label>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text"
                                                                                for="last_name">
                                                                                <i class="fas fa-mobile"></i>
                                                                            </span>
                                                                        </div>
                                                                        <input type="number"
                                                                            class="form-control text-white" name="cell"
                                                                            id="phone" placeholder="enter mobile number"
                                                                            title="enter your phoneif any."
                                                                            value="<?php echo $cell;?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    </div>
                                                    <div class="form-group">

                                                        <div class="col-xs-6">
                                                            <label for="username">
                                                                <h4>User Name</h4>
                                                            </label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" for="last_name">
                                                                        <i class="fas fa-user"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control text-white"
                                                                    name="username" id="phone"
                                                                    placeholder="enter username"
                                                                    title="enter your username"
                                                                    value="<?php echo $firstname;?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col-xs-6">
                                                            <label for="email">
                                                                <h4>Email</h4>
                                                            </label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" for="last_name">
                                                                        <i class="fas fa-envelope"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control" name="email"
                                                                    id="phone" placeholder="enter email"
                                                                    title="enter your email any."
                                                                    value="<?php echo $email;?>" disabled>
                                                            </div>
                                                            <span class="text-info">can not
                                                                change
                                                                email</span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col-xs-6">
                                                            <label for="email">
                                                                <h4>Registration Number</h4>
                                                            </label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" for="last_name">
                                                                        <i class="fas fa-envelope"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control" name="regNo"
                                                                    id="regNo" placeholder="enter Reg No"
                                                                    title="enter your email any."
                                                                    value="<?php echo $regNo;?>" disabled>
                                                            </div>
                                                            <span class="text-info">can not
                                                                change
                                                                Registration No</span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">

                                                        <div class="col-xs-6">
                                                            <label for="location">
                                                                <h4>Location</h4>
                                                            </label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" for="last_name">
                                                                        <i class="fas fa-location-arrow"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control text-white"
                                                                    name="location" id="location"
                                                                    title="enter your location any."
                                                                    value="<?php echo $location;?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col-xs-12">
                                                            <br>
                                                            <button class="btn btn-lg btn-primary" type="submit"
                                                                name="btn-prof"><i
                                                                    class="glyphicon glyphicon-ok-sign"></i>
                                                                Save</button>
                                                        </div>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-lg-12 mb-4">

                            <!-- Illustrations -->

                            <!-- Approach -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">About Project</h6>
                                </div>
                                <div class="card-body bg-warning text-white">
                                    <p class="">As the name specifies Hostel Managemnt System
                                        is a software developed for
                                        managing various activities in the hostel.</p>
                                    <p class="">For the past few years the number of
                                        educationalinstitutions are increasing rapidly. Thereby the number of hostels
                                        are also increasing for the accom-modation of the students studying in this
                                        institution. And hence there is a lot of strain on the personwho are running the
                                        hostel and software’s are not usually used in this context.
                                    </p>
                                    <p class="">
                                        This particular
                                        project deals with the problems on managing a hostel and avoids the problems
                                        which occur whencarried manually.Identification of the drawbacks of the existing
                                        system leads to the designing of computerized system that will be compatible to
                                        the existing system with the system Which is more user friendly and more GUI
                                        oriented. We can improve the efficiency of the system, thus overcome the
                                        drawbacks of the existing system.</p>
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
                        <span>COPYRIGHT &copy; Malik Boys Hostel</span>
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