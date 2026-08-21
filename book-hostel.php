<?php
/**
 * Template Name: Book Hostel
 */
hp_require_student();
global $mysqli;
$id = $_SESSION['id'];
$hasBooked = false;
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
$pro_pic = $row['pro_pic'];
$regNo = $row['regNo'];

$result ="SELECT count(*) FROM registration WHERE emailid=?";
$stmt = $mysqli->prepare($result);
$stmt->bind_param('s',$email);
		$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();
if($count>0)
{
$hasBooked = true;
}
if(isset($_POST['submit']))
{
$roomno=$_POST['room'];
$seater=$_POST['seater'];
$feespm=$_POST['fpm'];
$foodstatus=$_POST['foodstatus'];
$stayfrom=$_POST['stayf'];
$duration=$_POST['duration'];
$course=$_POST['course'];
$regno=$_POST['regno'];
$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
$gender=$_POST['gender'];
$contactno=$_POST['contact'];
$emailid=$_POST['email'];
$emcntno=$_POST['econtact'];
$gurname=$_POST['gname'];
$gurrelation=$_POST['grelation'];
$gurcntno=$_POST['gcontact'];
$caddress=$_POST['address'];
$ccity=$_POST['city'];
$cstate=$_POST['state'];
$cpincode=$_POST['pincode'];
$paddress=$_POST['paddress'];
$pcity=$_POST['pcity'];
$pstate=$_POST['pstate'];
$ppincode=$_POST['ppincode'];
$result ="SELECT count(*) FROM registration WHERE emailid=? || regno=?";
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


$query="insert into  registration(roomno,seater,feespm,foodstatus,stayfrom,duration,course,regno,firstName,middleName,lastName,gender,contactno,emailid,egycontactno,guardianName,guardianRelation,guardianContactno,corresAddress,corresCIty,corresState,corresPincode,pmntAddress,pmntCity,pmnatetState,pmntPincode) values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('iiiisisissssisississsisssi',$roomno,$seater,$feespm,$foodstatus,$stayfrom,$duration,$course,$regno,$fname,$mname,$lname,$gender,$contactno,$emailid,$emcntno,$gurname,$gurrelation,$gurcntno,$caddress,$ccity,$cstate,$cpincode,$paddress,$pcity,$pstate,$ppincode);
$stmt->execute();
$stmt->close();

echo"<script>alert('Hostel Booked Successfully');</script>";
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
/* .form-control {
    background-color: #476072;
    height: 45px;
}

input {
    margin-bottom: 10px;
    color: white;
}

input:focus {
    background-color: #476072 !important;
} */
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
                        <div class="col-xl-3 col-md-6 pb-5 ">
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

                    <!-- Project Card Example -->
                    <div class="card shadow mb-4 bg-dark text-white">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Book Room</h6>
                        </div>
                        <div>
                            <div class="container">

                                <h1 class="m-0 font-weight-bold text-primary text-center mt-4 mb-3">
                                    Book Room
                                </h1>
                                <?php 
                                                        if($hasBooked == true){
                                                        echo "<div class='alert alert-danger bg-danger text-white' role='alert'>
                                                        You Already Booked a Room! Please Click Room Details.
                                                        </div>";
                                                        }
                                                        ?>
                                <form method="post" action="" class="" style="margin-left: 0px;">

                                    <div class="row">
                                        <label class="col-sm-4 control-label">
                                            <h4 class="text-success" align="left">Room Related info
                                            </h4>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Room Number</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="room_no">
                                                        <i class="fas fa-door-closed"></i>
                                                    </span>
                                                </div>
                                                <select name="room" id="room" class="form-control"
                                                    onChange="getSeater(this.value);" onBlur="checkAvailability()"
                                                    required>
                                                    <option value="">Select Room</option>
                                                    <?php $query ="SELECT * FROM rooms";
                                                                $stmt2 = $mysqli->prepare($query);
                                                                $stmt2->execute();
                                                                $res=$stmt2->get_result();
                                                                while($row=$res->fetch_object())
                                                                {
                                                                ?>
                                                    <option value="<?php echo $row->room_no;?>">
                                                        <?php echo $row->room_no;?></option>
                                                    <?php } ?>
                                                </select>
                                                <span id="room-availability-status" style="font-size:12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Seater</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-file-signature"></i>
                                                    </span>
                                                </div>
                                                <input type="number" name="seater" id="seater" class="form-control"
                                                    placeholder="Seater">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Fees Per
                                                    Month</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-dollar-sign"></i>
                                                    </span>
                                                </div>
                                                <input type="number" name="fpm" id="fpm" class="form-control"
                                                    placeholder="Fee Per Month">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-10 form-group">
                                            <h4 class="col-sm-2control-label">Food Status</h4>
                                            <div class="col-sm-8">
                                                <input type="radio" value="0" name="foodstatus" checked="checked">
                                                Without Food
                                                <input type="radio" value="1" name="foodstatus"> With
                                                Food(Rs 2000.00 Per Month Extra)
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>Stay From</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-calendar"></i>
                                                    </span>
                                                </div>
                                                <input type="date" name="stayf" id="stayf" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>Duration</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-calendar"></i>
                                                    </span>
                                                </div>
                                                <select name="duration" id="duration" class="form-control">
                                                    <option value="">Select Duration in Month</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                    <option value="11">11</option>
                                                    <option value="12">12</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label class="col-sm-2 col-lg-6 control-label">
                                            <h4 class="text-success" align="left">Personal info </h4>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Course</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fa fa-book-open"></i>
                                                    </span>
                                                </div>
                                                <select name="course" id="course" class="form-control" required>
                                                    <option value="">Select Course</option>
                                                    <?php $query ="SELECT * FROM courses";
                                                            $stmt2 = $mysqli->prepare($query);
                                                            $stmt2->execute();
                                                            $res=$stmt2->get_result();
                                                            while($row=$res->fetch_object())
                                                            {
                                                            ?>
                                                    <option value="<?php echo $row->course_fn;?>">
                                                        <?php echo $row->course_fn;?>&nbsp;&nbsp;(<?php echo $row->course_sn;?>)
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Registration No :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="">@</i>
                                                    </span>
                                                </div>
                                                <input type="text" name="regno" id="regno" class="form-control"
                                                    required="required" value="<?php echo $regNo; ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>First Name : </h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="">@</i>
                                                    </span>
                                                </div>
                                                <input type="text" name="fname" id="fname" class="form-control"
                                                    required="required" placeholder="First Name"
                                                    value="<?php echo $firstname; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Middle Name : </h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fa fa-book-open"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="mname" id="mname" class="form-control"
                                                    placeholder="Middle Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Last Name : </h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="">@</i>
                                                    </span>
                                                </div>
                                                <input type="text" name="lname" id="lname" class="form-control"
                                                    required="required" placeholder="Last Name"
                                                    value="<?php echo $lastname; ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Gender : </h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="">@</i>
                                                    </span>
                                                </div>
                                                <select name="gender" class="form-control" required="required">
                                                    <option value="">Select Gender</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                    <option value="others">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Contact No :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fa fa-phone"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="contact" id="contact" class="form-control"
                                                    required="required" placeholder="Contact No"
                                                    value="<?php echo $cell; ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Email Id :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-envelope"></i>
                                                    </span>
                                                </div>
                                                <input type="email" name="email" id="email" class="form-control"
                                                    onBlur="checkAvailability()" required="required" placeholder="Email"
                                                    value="<?php echo $email; ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Emergency
                                                    Contact:</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-phone"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="econtact" id="econtact" class="form-control"
                                                    required="required" placeholder="Emergency Contact">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Guardian Name :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="">@</i>
                                                    </span>
                                                </div>
                                                <input type="text" name="gname" id="gname" class="form-control"
                                                    required="required" placeholder="Guardian Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Guardian Relation :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-male"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="grelation" id="grelation" class="form-control"
                                                    required="required" placeholder="Guardian Relation">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="mobile">
                                                <h4>Guardian Contact :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-phone"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="gcontact" id="gcontact" class="form-control"
                                                    required="required" placeholder="Guardian Contact">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-3 col-lg-6 control-label">
                                            <h4 class="text-success" align="left">Correspondense Address
                                            </h4>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>Address :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </span>
                                                </div>
                                                <textarea rows="5" name="address" id="address" class="form-control"
                                                    required="required"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>City :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-city"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="city" id="city" class="form-control"
                                                    required="required" placeholder="City">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>State :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </span>
                                                </div>
                                                <select name="state" id="state" class="form-control" required>
                                                    <option value="">Select State</option>
                                                    <?php $query ="SELECT * FROM states";
                                                                $stmt2 = $mysqli->prepare($query);
                                                                $stmt2->execute();
                                                                $res=$stmt2->get_result();
                                                                while($row=$res->fetch_object())
                                                                {
                                                                ?>
                                                    <option value="<?php echo $row->State;?>">
                                                        <?php echo $row->State;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>Pincode :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-thumbtack"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="pincode" id="pincode" class="form-control"
                                                    required="required" placeholder="Pincode">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label class="col-sm-3 col-lg-6 control-label">
                                            <h4 class="text-success" align="left">Permanent Address
                                            </h4>
                                        </label>
                                    </div>


                                    <div class="row">
                                        <div class="col-lg-10">
                                            <label class="col-sm-5 col-lg-6 control-label">Permanent
                                                Address
                                                same as
                                                Correspondense address : </label>
                                            <input type="checkbox" name="adcheck" value="1" />
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>Address :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </span>
                                                </div>
                                                <textarea rows="5" name="paddress" id="paddress" class="form-control"
                                                    required="required"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>City :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-city"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="pcity" id="city" class="form-control"
                                                    required="required" placeholder="City">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>State :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </span>
                                                </div>
                                                <select name="pstate" id="state" class="form-control" required>
                                                    <option value="">Select State</option>
                                                    <?php $query ="SELECT * FROM states";
                                                                $stmt2 = $mysqli->prepare($query);
                                                                $stmt2->execute();
                                                                $res=$stmt2->get_result();
                                                                while($row=$res->fetch_object())
                                                                {
                                                                ?>
                                                    <option value="<?php echo $row->State;?>">
                                                        <?php echo $row->State;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="mobile">
                                                <h4>Pincode :</h4>
                                            </label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" for="seater">
                                                        <i class="fas fa-thumbtack"></i>
                                                    </span>
                                                </div>
                                                <input type="text" name="ppincode" id="pincode" class="form-control"
                                                    required="required" placeholder="Pincode">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4 mt-4">
                                        <div class="col-lg-2 col-xs-12">
                                            <button class="btn btn-danger" type="submit">Cancel</button>
                                        </div>
                                        <div class="col-lg-10">
                                            <input type="submit" name="submit" Value="Register"
                                                class="btn btn-primary btn-block">
                                        </div>
                                    </div>

                                </form>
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