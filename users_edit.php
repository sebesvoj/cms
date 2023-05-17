<?php

include("includes/database.php");
include("includes/config.php");
include("includes/functions.php");
secure();

if (isset($_POST["username"])) {
    if ($stm = $connect->prepare("UPDATE users SET username = ?, email = ?, role = ?, active = ? WHERE id = ?")) {
        $stm->bind_param("ssssi", $_POST["username"], $_POST["email"], $_POST["role"], $_POST["active"], $_GET["id"]); // "ss" = "string, string
        $stm->execute();

        $stm->close();

        if (isset($_POST["password"])) {
            if ($stm = $connect->prepare("UPDATE users SET password = ? WHERE id = ?")) {
                $hashed = SHA1($_POST["password"]);
                $stm->bind_param("si", $hashed, $_GET["id"]); // "ss" = "string, string
                $stm->execute();

                $stm->close();
            } else {
                echo "Nepodařilo se změnit heslo.";
            }
        }

        set_message("Uživatel " . $_GET["id"] . " byl úspěšně aktualizován.");
        header("Location: users.php");
        die();


    } else {
        echo "Nepodařilo se změnit údaje o uživateli.";
    }
}

if ($_SESSION["role"] == "admin") {
    include("includes/header_admin.php");
}
else if ($_SESSION["role"] == "user") {
    include("includes/header.php");
}
else {
    include("includes/header_login.php");
}

if (isset($_GET["id"])) {

    if ($stm = $connect->prepare("SELECT * FROM users WHERE id = ?")) {
        $stm->bind_param("i", $_GET["id"]); // "i" = "nteger
        $stm->execute();


        $result = $stm->get_result();
        $user = $result->fetch_assoc();

        //var_dump($user);

        if ($user) {





            ?>

            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <h1 class="display-1">Úprava uživatele</h1>

                        <form method="post">
                            <!-- Username input -->
                            <div class="form-outline mb-4">
                                <input type="text" id="username" name="username" class="form-control active"
                                    value="<?php echo $user["username"] ?>" />
                                <label class="form-label" for="username">Uživatelské jméno</label>
                            </div>
                            <!-- Email input -->
                            <div class="form-outline mb-4">
                                <input type="email" id="email" name="email" class="form-control active"
                                    value="<?php echo $user["email"] ?>" />
                                <label class="form-label" for="email">Email</label>
                            </div>

                            <!-- Password input -->
                            <div class="form-outline mb-4">
                                <input type="password" id="password" name="password" class="form-control" />
                                <label class="form-label" for="password">Heslo</label>
                            </div>
                            <div class="form-outline mb-4">
                                <select class="form-select" name="role" id="role">
                                    <option <?php echo ($user["role"] == "user") ? "" : "selected"; ?> value="user">user</option>
                                    <option <?php echo ($user["role"] == "admin") ? "selected" : ""; ?> value="admin">admin</option>
                                </select>
                            </div>
                            <!-- Active select -->
                            <div class="form-outline mb-4">
                                <select class="form-select" name="active" id="active">
                                    <option <?php echo ($user["active"]) ? "selected" : ""; ?> value="1">Aktivní</option>
                                    <option <?php echo ($user["active"]) ? "" : "selected"; ?> value="0">Neaktivní</option>
                                </select>
                            </div>                            
                            <!-- Submit button -->
                            <button type="submit" class="btn btn-primary btn-block">Aktualizovat uživatele</button>
                        </form>
                    </div>
                </div>
            </div>



            <?php
        }
        $stm->close();


    } else {
        echo "Nepodařilo se.";
    }

} else {
    echo "Uživatel není vybrán.";
    die();
}
include("includes/footer.php");
?>