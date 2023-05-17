<?php

include("includes/database.php");
include("includes/config.php");
include("includes/functions.php");
secure();

if ($_SESSION["role"] == "admin") {
    include("includes/header_admin.php");
}
else if ($_SESSION["role"] == "user") {
    include("includes/header.php");
}
else {
    include("includes/header_login.php");
}

if (isset($_POST["username"])) {
    if ($stm = $connect->prepare("INSERT INTO users (username, email, password, active) VALUES (?,?,?,?)")) {
        $hashed = SHA1($_POST["password"]);
        $stm->bind_param("ssss", $_POST["username"], $_POST["email"], $hashed, $_POST["active"]); // "ss" = "string, string
        $stm->execute();

        set_message("Nový uživatel " . $_GET["username"] . " byl úspěšně přidán.");
        header("Location: users.php");
        $stm->close();
        die();

        
    } else {
        echo "Nepodařilo se.";
    }
}

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="display-1">Přidání uživatele</h1>

            <form method="post">
                <!-- Username input -->
                <div class="form-outline mb-4">
                    <input type="text" id="username" name="username" class="form-control" />
                    <label class="form-label" for="username">Uživatelské jméno</label>
                </div>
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
                <!-- Active select -->
                <div class="form-outline mb-4">
                    <select class="form-select" name="active" id="active">
                        <option value="1">Aktivní</option>
                        <option value="0">Neaktivní</option>
                    </select>
                </div>
                <!-- Submit button -->
                <button type="submit" class="btn btn-primary btn-block">Přidat uživatele</button>
            </form>
        </div>
    </div>
</div>



<?php
include("includes/footer.php");
?>