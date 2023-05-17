<?php

function secure() {
    //var_dump($_SESSION["role"]);
    if ($_SESSION["role"] != "admin") {
        set_message("Nejdříve se musíte přihlásit jako administrátor.");
        header("Location: ./index.php");
        die();
    }
}

function secure_user() {
    //var_dump($_SESSION["role"]);
    if (($_SESSION["role"] != "admin") && ($_SESSION["role"] != "user")) {
        set_message("Nejdříve se musíte přihlásit.");
        header("Location: ./");
        die();
    }    
}

function secure_edit() {
    $id = $_SESSION["id"];
    if ($_SESSION["a_id"] != $_SESSION["id"]) {
        set_message("Nemáte oprávnění k úpravě tohoto článku.");
        header("Location: ./posts_edit.php?id=$id");
        die();
    }
}

function set_message($message) {
    $_SESSION["message"] = $message;
}

function get_message() {
    if (isset($_SESSION["message"])) {
        echo "<p>" . $_SESSION["message"] . "</p> <hr>";
        unset($_SESSION["message"]);
    }
}