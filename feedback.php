<?php
/**
 * Template Name: Feedback
 */
global $mysqli;
$checkValidEmail = false;
$isFeedBackSubmited = false;
if(isset($_POST['submit']))
{
$regemail=$_POST['regemail'];
$text=$_POST['text'];
$result ="SELECT count(*) FROM userregistration WHERE regNo=?";
$stmt = $mysqli->prepare($result);
$stmt->bind_param('s',$regemail);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();
if($count>0)
{
  echo "Yes";
  $query="insert into  feedback(regno,text) values(?,?)";
  $stmt = $mysqli->prepare($query);
  $rc=$stmt->bind_param('ss',$regemail,$text);
  $stmt->execute();
  $isFeedBackSubmited = true;
}else{
$checkValidEmail = true;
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
    <div class="container">
        <h1>Malik Boys Hostel <span>Portal</span></h1>
        <div class="log-option">
           
            <div class="logo">
                <hr />
                <p>Feed Back Page</p>
                <hr />
            </div>
            <div class="log-input">
                <?php 
            if($isFeedBackSubmited == true){
            echo "<div class='alert alert-success bg-success' role='alert'>
            Thank You For Your Feed Back
            </div>";
        }
        ?>
                <form method="post">
                    <label for=""><i class="fas fa-envelope" style="margin-right: 5px"></i>
                        Email/Registration Number</label>
                    <br />
                    <input type="text" placeholder="Enter..." name="regemail" required />
                    <br />
                    <label for="">Your Message</label>
                    <br />
                    <textarea for="" rows="4" class="feedbackstudent" name="text" required></textarea>
            </div>
            <input type="submit" name="submit" class="log-btn" value="Submit" />
            </form>
            <br />
            <?php 
            if($checkValidEmail == true){
            echo "<div class='alert alert-danger' role='alert'>
            Registration Number is Incorrect!
            </div>";
        }
        ?>
            <a class="back-home" href="<?php echo home_url( '/' ); ?>"><i class="fas fa-arrow-circle-left"></i> Back Home</a>
            <hr />
            <div class="log-footer">
                <span>&copy; All Rights Reserved 2022</span>
                <br />
                <span>A Project By Malik</span>
            </div>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/b756042cc2.js" crossorigin="anonymous"></script>
</body>

</html>