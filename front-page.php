<?php
/**
 * Front page: choose Admin / Student portal.
 * Self-contained document (legacy portal layout).
 */
?><!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Malik Boys Hostel</title>
    <!-- CSS only -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@200&display=swap"
      rel="stylesheet"
    />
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
    .hp-logo {
      display: block;
      width: 150px;
      max-width: 100%;
      height: auto;
      margin: 0 auto 10px;
    }
  </style>
  <body class="hp-landing">
    <div class="container">
      <h1>Malik Boys Hostel <span>Portal</span></h1>
      <div class="log-option">
        <div class="logo">
          <img src="<?php echo hp_asset( 'img/logo.jpeg' ); ?>" alt="Malik Boys Hostel Logo" class="hp-logo">
          <hr />
          <p>Please Make a Choice</p>
          <hr />
        </div>
        <div class="log-buttons">
          <a href="<?php echo hp_url( 'admin-login' ); ?>" class="log-admin">Login As Admin</a>
          <a href="<?php echo hp_url( 'student-login' ); ?>" class="log-student">Login As Student</a>
          <a href="<?php echo hp_url( 'student-registration' ); ?>" class="log-new-student"
            >Signup Student</a
          >
        </div>
        <hr />
        <div class="log-footer">
          <span>&copy; All Rights Reserved 2022</span>
          <br />
          <span>A Project By Malik</span>
        </div>
      </div>
    </div>
  </body>
</html>
