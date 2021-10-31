<?php
$LoggedIn = false;
if (!isset($_SESSION["loggedIn"])) {
   echo "<script> location.href = 'login.php'; </script>";
}

  $LoggedIn = true;
  $UserName = $_SESSION["UserName"];
  $AvatarSrc = $_SESSION["AvatarSrc"];


  $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";

  $Result = mysqli_query($Connection,$sql);
  $Record = mysqli_fetch_assoc($Result);
  // echo var_dump($Record);
  $XP = $Record["XP"];
  $UserID = $Record["UserID"];
  $pass = $Record["pass"];

  # Changing string to int 
  $XP = (int)$XP;

echo '<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
   <span class="mx-2"><img style="border-radius: 50%;" class="LogoTitle" src="Img/logo.jpg" width="40px" alt=""></span> <em>Typing Booster</em></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home/Menu</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           '.$UserName.'
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li class="dropdown-item px-4 my-1"><img style="border-radius: 50%;" class="DP" src="'.$AvatarSrc.'" alt="Your Avatar" width="60" height="60"
                class="d-inline-block align-text-top"><span> '.$UserName.'</span></li>
            <li class="dropdown-item px-4 my-1">XP Earned : <strong> '.$XP.' </strong> </li>
            <li class="dropdown-item px-4 my-1">My UID : '.$UserID.' <small> (for account recovery) </small> </li>';
            if($XP < 1500) {echo '<li class="dropdown-item px-4 my-1">Speical passes : '.$pass.' left </li>';}
            echo '<li><hr class="dropdown-divider"></li>
            <li><a href="profile.php"><button style="width: 100%;" class="btn btn-outline-warning">Manage Profile</button></a></li>
          </ul>
        </li>
         <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="contactus.php">Report/Contact Us</a>
        </li>
        <li class="nav-item">
        <a class="link" href="logout.php"><button class="btn btn-outline-light">Log Out</button></a>
        </li>
      </ul>
        <!-- <button class="btn btn-outline-success" type="submit">Search</button> -->
    </div>
  </div>
</nav>';

?>