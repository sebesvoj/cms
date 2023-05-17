<?php

include("includes/database.php");
include("includes/config.php");
include("includes/functions.php");
secure();

if (isset($_GET["delete"])) {
    if ($stm = $connect->prepare("DELETE FROM posts WHERE id = ?")) {
        $stm->bind_param("i", $_GET["delete"]);
        $stm->execute();

        set_message("Příspěvek " . $_GET["delete"] . " byl smazán.");
        header("Location: posts.php");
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

if ($stm = $connect->prepare("SELECT * FROM posts")) {
    $stm->execute();

    $result = $stm->get_result();

    //var_dump($result->num_rows);


    if ($result->num_rows > 0) {




        ?>



        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <h1 class="display-1">Správa pčíspěvků</h1>
                    <table class="table table-striped table-hover">
                        <tr>
                            <th>ID</th>
                            <th>Nadpis</th>
                            <th>Autorovo ID</th>
                            <th>Obsah</th>
                            <th></th>
                        </tr>

                        <?php while ($record = mysqli_fetch_assoc($result)) { ?>

                            <tr>
                                <td>
                                    <?php echo $record["id"]; ?>
                                </td>
                                <td>
                                    <?php echo $record["title"]; ?>
                                </td>
                                <td>
                                    <?php echo $record["author"]; ?>
                                </td>
                                <td>
                                    <?php echo $record["content"]; ?>
                                </td>
                                <td><a href="posts_edit.php?id=<?php echo $record["id"]; ?>">Upravit</a><br>&nbsp;-------<br>
                                    <a href="posts.php?delete=<?php echo $record["id"]; ?>">Smazat</a><br>&nbsp;-------<br>
                                    <a href="output.php?id=<?php echo $record["id"]; ?>">Náhled</a>
                                </td>
                            </tr>

                        <?php } ?>

                    </table>

                    <a href="posts_add.php">Přidej článek</a>

                </div>
            </div>
        </div>



        <?php
    } else {
        echo "Nenalezeny žádné články.";
    }


    $stm->close();
} else {
    echo "Nepodařilo se přihlásit.";
}
include("includes/footer.php");
?>