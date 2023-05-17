<?php

include("includes/database.php");
include("includes/config.php");
include("includes/functions.php");
secure();

if (isset($_GET["delete"])) {
    if ($stm = $connect->prepare("DELETE FROM users WHERE id = ?")) {
        $stm->bind_param("i", $_GET["delete"]);
        $stm->execute();

        set_message("Uživatel " . $_GET["delete"] . " byl smazán.");
        header("Location: users.php");
        $stm->close();
        die();


    } else {
        echo "Nepodařilo se.";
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

if ($stm = $connect->prepare("SELECT * FROM users")) {
    $stm->execute();

    $result = $stm->get_result();

    //var_dump($result->num_rows);


    if ($result->num_rows > 0) {




        ?>



        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h1 class="display-1">Správa uživatelů</h1>
                    <table class="table table-striped table-hover">
                        <tr>
                            <th>ID</th>
                            <th>username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Role</th>
                            <th>Upravit | Smazat</th>
                        </tr>

                        <?php while ($record = mysqli_fetch_assoc($result)) { ?>

                            <tr>
                                <td>
                                    <?php echo $record["id"]; ?>
                                </td>
                                <td>
                                    <?php echo $record["username"]; ?>
                                </td>
                                <td>
                                    <?php echo $record["email"]; ?>
                                </td>
                                <td>
                                    <?php echo $record["active"]; ?>
                                </td>
                                <td>
                                    <?php echo $record["role"]; ?>
                                </td>
                                <td><a href="users_edit.php?id=<?php echo $record["id"]; ?>">Upravit</a> |
                                    <a href="users.php?delete=<?php echo $record["id"]; ?>">Smazat</a>
                                </td>
                            </tr>

                        <?php } ?>

                    </table>

                    <a href="users_add.php">Přidej uživatele</a>

                </div>
            </div>
        </div>



        <?php
    } else {
        echo "Nenalezeni žádní uživatelé.";
    }


    $stm->close();
} else {
    echo "Nepodařilo se přihlásit.";
}
include("includes/footer.php");
?>