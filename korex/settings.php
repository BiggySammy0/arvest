<?php

    session_start();

    if (
        !isset($_SESSION['login']) ||
        !$_SESSION['login']
    ) {
        die(header("Location: ./login.php"));
    }

    $settings = parse_ini_file("../ChangeMe.ini");

?>
<!DOCTYPE html>
<html>
  <head> 
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Astute Admin Page </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <!-- Custom Font Icons CSS-->
    <link rel="stylesheet" href="css/font.css">
    <!-- Google fonts - Muli-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="css/style.default.css" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="css/custom.css">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/favicon.ico">
    <!-- Tweaks for older IEs--><!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
  </head>
  <body>
    <header class="header">   
      <nav class="navbar navbar-expand-lg">
        <div class="search-panel">
          <div class="search-inner d-flex align-items-center justify-content-center">
            <div class="close-btn">Close <i class="fa fa-close"></i></div>
            <form id="searchForm" action="#">
              <div class="form-group">
                <input type="search" name="search" placeholder="Are you looking for your brain or what?...">
                <button type="submit" class="submit">Search</button>
              </div>
            </form>
          </div>
        </div>
        <div class="container-fluid d-flex align-items-center justify-content-between">
          <div class="navbar-header">
            <!-- Navbar Header--><a href="index.html" class="navbar-brand">
              <div class="brand-text brand-big visible text-uppercase"><strong class="text-primary">Astute</strong><strong>AdminPage</strong></div>
              <div class="brand-text brand-sm"><strong class="text-primary">AA-</strong><strong>P</strong></div></a>
            <!-- Sidebar Toggle Btn-->
            <button class="sidebar-toggle"><i class="fa fa-long-arrow-left"></i></button>
          </div>
          <div class="right-menu list-inline no-margin-bottom">    
            <div class="list-inline-item"><a href="#" class="search-open nav-link"><i class="icon-magnifying-glass-browser"></i></a></div>
            <div class="list-inline-item dropdown"><a id="navbarDropdownMenuLink1" href="http://example.com" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link messages-toggle"><i class="icon-email"></i><span class="badge dashbg-1">2</span></a>
              <div aria-labelledby="navbarDropdownMenuLink1" class="dropdown-menu messages"><a href="#" class="dropdown-item message d-flex align-items-center">
                  <div class="profile"><img src="img/avatar-3.jpg" alt="..." class="img-fluid">
                    <div class="status online"></div>
                  </div>
                  <div class="content">   <strong class="d-block">Astute Bot</strong><span class="d-block">Make sure you change your telegram info</span><small class="date d-block">9:30am</small></div></a><a href="#" class="dropdown-item message d-flex align-items-center">
                  <div class="profile"><img src="img/avatar-2.jpg" alt="..." class="img-fluid">
                    <div class="status away"></div>
                  </div>
                  <div class="content">   <strong class="d-block">Astute Prof</strong><span class="d-block">Change the email result box</span><small class="date d-block">9:23am</small></div></a><a href="#" class="dropdown-item message d-flex align-items-center">
                  
                  <a href="#" class="dropdown-item text-center message"> <strong>See All Messages <i class="fa fa-angle-right"></i></strong></a></div>
            </div>
            <!-- Tasks-->
           
            <!-- Megamenu end     -->
            <!-- Languages dropdown    -->
            <div class="list-inline-item dropdown"><a id="languages" rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link language dropdown-toggle"><img src="img/flags/16/GB.png" alt="English"><span class="d-none d-sm-inline-block">English</span></a>
              <div aria-labelledby="languages" class="dropdown-menu"><a rel="nofollow" href="#" class="dropdown-item"> <img src="img/flags/16/DE.png" alt="English" class="mr-2"><span>German</span></a><a rel="nofollow" href="#" class="dropdown-item"> <img src="img/flags/16/FR.png" alt="English" class="mr-2"><span>French  </span></a></div>
            </div>
            <!-- Log out               -->
            <div class="list-inline-item logout">                   <a id="logout" href="login.html" class="nav-link">Logout <i class="icon-logout"></i></a></div>
          </div>
        </div>
      </nav>
    </header>
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Korex</h1>
            <p>Spammer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
        <ul class="list-unstyled">
                <li><a href="./"> <i class="icon-home"></i>Home </a></li> <li class="active"><a href="./settings.php"> <i class="icon-settings"></i>Settings </a></li>
                <li><a href="./jobs/logout.php"> <i class="icon-logout"></i>Logout</a></li>
        </ul>
      </nav>
      <?php

      if (isset($_SESSION['success'])) {
          echo '<div class="alert alert-danger shadow-sm fade show"><span>' . $_SESSION['success'] . '</span><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
          unset($_SESSION['success']);
      }

  ?>
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <!-- Page Header-->
        <div class="page-header no-margin-bottom">
          <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Edit Your page</h2>
          </div>
        </div>
        <!-- Breadcrumb-->
        <div class="container-fluid">
          <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Page Setting          </li>
          </ul>
        </div>
        <section class="no-padding-top">
          <div class="container-fluid">
       
              <!-- Form Elements -->
              <div class="col-lg-12">
                <div class="block">
                  <div class="title"><strong>Page Settings</strong></div>
                  <div class="block-body">
                    <form class="form-horizontal" action="./jobs/settings.php" method="POST">
                      <div class="form-group row">
                        <label class="col-sm-3 form-control-label">Admin Panel Username</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control"placeholder="Admin Panel Username" name="username" <?php if (isset($settings['Username'])) { echo 'value="' . $settings['Username'] . '"' ; } ?>>
                        </div>
                      </div>
                      <div class="line"></div>
                      <div class="form-group row">
                        <label class="col-sm-3 form-control-label">Admin Panel Password</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control"placeholder="Admin Panel Password" name="password" <?php if (isset($settings['Password'])) { echo 'value="' . $settings['Password'] . '"' ; } ?>>
                          <small class="help-block-none">These are the info you will use to login next time.</small>
                        </div>
                      </div>
                      <div class="line"></div>
                      <div class="form-group row">
                        <label class="col-sm-3 form-control-label">Result Email</label>
                        <div class="col-sm-9">
                          <input type="email" class="form-control" placeholder="Results Email" name="email" <?php if (isset($settings['Email'])) { echo 'value="' . $settings['Email'] . '"' ; } ?>>
                        </div>
                      </div>
                      <div class="line"></div>
                      <div class="form-group row">
                        <label class="col-sm-3 form-control-label">Chat id for telegram</label>
                        <div class="col-sm-9">
                          <input type="tel" class="form-control" placeholder="Chat Id" name="chatid" <?php if (isset($settings['chat_id'])) { echo 'value="' . $settings['chat_id'] . '"' ; } ?>>
                        </div>
                      </div>
                      <div class="line"></div>
                      <div class="form-group row">
                        <label class="col-sm-3 form-control-label">telegram token</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" placeholder="token to access" name="token" <?php if (isset($settings['bot_url'])) { echo 'value="' . $settings['bot_url'] . '"' ; } ?>>
                        </div>
                      </div>
                   
                      <div class="line"></div>
                      <div class="form-group row">
                        <label class="col-sm-3 form-control-label">Page Setting <br><small class="text-primary">Double Login is checked by default</small></label>
                        <div class="col-sm-9">
                          <div class="i-checks">
                            <input id="checkboxCustom1" type="checkbox" class="checkbox-template" name="telegram" <?php if (isset($settings['telegram']) && $settings['telegram'] == "on") { echo 'checked' ; } ?>>
                            <label for="checkboxCustom1">Enable Telegram</label>
                          </div>
                          <div class="i-checks">
                            <input id="checkboxCustom2" type="checkbox" class="checkbox-template" name="doubleLogin" <?php if (isset($settings['LoginTwice']) && $settings['LoginTwice'] == "on") { echo 'checked' ; } ?>>
                            <label for="checkboxCustom2">Double Login</label>
                          </div>
                          <div class="i-checks">
                            <input id="checkboxCustom" type="checkbox" class="checkbox-template" name="vpn" <?php if (isset($settings['VPN']) && $settings['VPN'] == "on") { echo 'checked' ; } ?>>
                            <label for="checkboxCustom">VPN Blocking</label>
                          </div>
                          <div class="i-checks">
                            <input id="checkboxCustom3" class="checkbox-template" name="heuristicvpn" <?php if (isset($settings['HeuristicVPN']) && $settings['HeuristicVPN'] == "on") { echo 'checked' ; } ?>>
                            <label for="checkboxCustom3">CFProtection</label>
                          </div>
                          <div class="i-checks">
                            <input id="checkboxCustom" type="checkbox" class="checkbox-template" name="cfp" <?php if (isset($settings['CFProtection']) && $settings['CFProtection'] == "on") { echo 'checked' ; } ?>>
                            <label for="checkboxCustom">Heuristic VPN Blocking</label>
                          </div>
                          <div class="i-checks">
                            <input id="checkboxCustom3" type="checkbox" class="checkbox-template" name="doubleLogin" <?php if (isset($settings['showCode']) && $settings['showCode'] == "on") { echo 'checked' ; } ?>>
                            <label for="checkboxCustom3">OTP Page</label>
                       
                          </div>
                        </div>
                      </div>
                      <div class="line"></div>
                      <div class="form-group row has-success">
                        <label class="col-sm-3 form-control-label">Whitelist IP</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control is-valid" placeholder="Whitelist IP" name="ip" <?php if (isset($settings['MyIP'])) { echo 'value="' . $settings['MyIP'] . '"' ; } ?>>
                        </div>
                      </div>
                      <div class="line"></div>
                      <div class="form-group row has-danger">
                        <label class="col-sm-3 form-control-label">Country Lock</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control is-invalid" placeholder="Country Lock" name="country" <?php if (isset($settings['CountryLock'])) { echo 'value="' . $settings['CountryLock'] . '"' ; } ?>>
                          <div class="invalid-feedback">Don't change if you don't understand it.</div>
                        </div>
                      </div>
                      </div>
                      <div class="line"></div>
                      <div class="form-group row">
                        <div class="col-sm-9 ml-auto">
                          <button href="index.php" class="btn btn-secondary">Cancel</button>
                          <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <footer class="footer">
          <div class="footer__block block no-margin-bottom">
            <div class="container-fluid text-center">
              <p class="no-margin-bottom">Code written by ASTUTE 4 Korex, &copy; not for redistribution.
                Support is not guaranteed if my work is resold.
                Sincerely  <a target="_blank" href="https://t.me/astute_prof">Astute_prof</a>.</p>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <!-- JavaScript files-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/popper.js/umd/popper.min.js"> </script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/jquery.cookie/jquery.cookie.js"> </script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/jquery-validation/jquery.validate.min.js"></script>
    <script src="js/front.js"></script>
  </body>
</html>