<?php

include("includes/database.php");
include("includes/config.php");
include("includes/functions.php");

//var_dump($_SESSION["id"]);



//var_dump($_POST);

if (isset($_POST["email"])) {
    if ($stm = $connect->prepare("SELECT * FROM users WHERE email = ? AND password = ? AND active = 1")) {
        $hashed = SHA1($_POST["password"]);
        $stm->bind_param("ss", $_POST["email"], $hashed); // "ss" = "string, string
        $stm->execute();

        $result = $stm->get_result();
        $user = $result->fetch_assoc();

        //var_dump($user["id"]);
        
        if ($user) {
            $_SESSION["id"] = $user["id"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            $id = $user["id"];

            set_message("Přihlášení proběhlo úspěšně " . $_SESSION["username"]);

            switch ($user["role"]) {
                case "admin":
                    header("Location: ./dashboard.php");
                    die();                    
                case "user":
                    header("Location: ./posts_edit.php?id=$id");
                    die();
                default:
                    header("Location: ./");
                    echo "Neplatný uživatel.";
                    die();
            }      
                  
        }
        $stm->close();
    } else {
        echo "Nepodařilo se přihlásit.";
    }
}

if (isset($_SESSION["id"])){
    if ($_SESSION["role"] == "admin") {
        header("Location: ./dashboard.php");
        include("includes/header_admin.php");        
        die();
    }
    else if ($_SESSION["role"] == "user") {
        $id = $_SESSION["id"];
        header("Location: ./posts_edit.php?id=$id");
        include("includes/header.php");
        die();
    }    
} else {
    include("includes/header_login.php");
}


?>



<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="post">
                <!-- Email input -->
                <div class="form-outline mb-4">
                    <input type="email" id="email" name="email" class="form-control" />
                    <label class="form-label" for="email">Email</label>
                </div>

                <!-- Password input -->
                <div class="form-outline mb-4">
                    <input type="password" id="password" name="password" class="form-control" />
                    <label class="form-label" for="password">Heslo</label>
                </div>
                <!-- Submit button -->
                <button type="submit" class="btn btn-primary btn-block">Přihlásit</button>
            </form>
        </div>
    </div>
</div>



<?php
//ahoj
include("includes/footer.php");
?>