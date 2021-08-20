<?php
$LoggedIn = false;
if (isset($_SESSION["LoggedIn"])) {
  $LoggedIn = true;
}
echo '<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="Menu.php">
   <span class="mx-2"><img src="https://www.clipartmax.com/png/middle/361-3617152_typing-icon-clipart-computer-keyboard-computer-icons-data-entry-png.png" width="40px" alt=""></span> <em>Typing Booster</em></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="Menu.php">Home/Menu</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            UserName
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li class="dropdown-item px-4 my-1"><img src="https://cahsi.utep.edu/wp-content/uploads/kisspng-computer-icons-user-clip-art-user-5abf13db5624e4.1771742215224718993529.png" alt="Your Avtaar" width="26" height="24"
                class="d-inline-block align-text-top"><span class="mx-2">UserName</span></li>
            <li class="dropdown-item px-4 my-1">XP Earned : </li>
            <li class="dropdown-item px-4 my-1">Rankings : </li>
            <li><hr class="dropdown-divider"></li>
            <li><a href="Profile.php"><button style="width: 100%;" class="btn btn-outline-warning">Manage Profile</button></a></li>
          </ul>
        </li>
        <li class="nav-item">';
        if($LoggedIn){
          echo '<a class="link" href="Logout.php"><button class="btn btn-outline-light">Log Out</button></a>';
        }
        else {
         echo '<a class="link" href="Login.php"><button class="btn btn-outline-light">Login</button></a>
        <a class="link" href="SignUp.php"><button class="btn btn-outline-light">Sign Up</button></a>';
        }
        echo '</li>
      </ul>
        <!-- <button class="btn btn-outline-success" type="submit">Search</button> -->
    </div>
  </div>
</nav>';


?>