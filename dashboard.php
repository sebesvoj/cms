<?php

include("includes/database.php");
include("includes/config.php");
include("includes/functions.php");
secure();

//include("includes/header.php");

if ($_SESSION["role"] == "admin") {
    include("includes/header_admin.php");
}
else if ($_SESSION["role"] == "user") {
    include("includes/header.php");
}
else {
    include("includes/header_login.php");
}

//var_dump($_SESSION);


?>



<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="display-1">Přehled</h1>
            <a href="users.php">Správa uživatelů</a> |
            <a href="posts.php">Správa příspěvků</a>

        </div>
    </div>
</div>



<?php
include("includes/footer.php");
?>