<?php

// to do prirazovani clanku uzavateli, to same v add.

include("includes/database.php");
include("includes/config.php");
include("includes/functions.php");
secure_user();

if (isset($_POST["title"])) {
    if ($stm = $connect->prepare("UPDATE posts SET title = ?, content = ?, date = ? WHERE id = ?")) {
        $stm->bind_param("sssi", $_POST["title"], $_POST["content"], $_POST["date"], $_GET["id"]); // "ss" = "string, string
        $stm->execute();

        $stm->close();

        set_message("Článek " . $_GET["id"] . " byl úspěšně aktualizován.");
        header("Location: posts.php");
        die();


    } else {
        echo "Nepodařilo se změnit údaje o článku.";
    }
}

if (isset($_GET["id"])) {

    if ($stm = $connect->prepare("SELECT * FROM posts WHERE id = ?")) {
        $stm->bind_param("i", $_GET["id"]); // "i" = "nteger
        $stm->execute();


        $result = $stm->get_result();
        $post = $result->fetch_assoc();

        $_SESSION["a_id"] = $post["id"];

        if ($_SESSION["role"] != "admin") {
            secure_edit();
        }        

        //var_dump($_SESSION["a_id"]);

        if ($_SESSION["role"] == "admin") {
            include("includes/header_admin.php");
        }
        else if ($_SESSION["role"] == "user") {
            include("includes/header.php");
        }
        else {
            include("includes/header_login.php");
        }



        if ($post) {





            ?>

            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <h1 class="display-1">Úprava článku</h1>

                        <form method="post">
                            <!-- title input -->
                            <div class="form-outline mb-4">
                                <input type="text" id="title" name="title" class="form-control"
                                    value="<?php echo $post["title"] ?>" />
                                <label class="form-label" for="title">Nadpis</label>
                            </div>
                            <!-- content input -->
                            <div class="form-outline mb-4">
                                <textarea id="content" name="content" rows="10"
                                    cols="100"><?php echo $post["content"] ?></textarea>
                            </div>
                            <!-- date input -->
                            <div class="form-outline mb-4">
                                <input type="date" id="date" name="date" class="form-control" value="<?php echo $post["date"] ?>" />
                                <label class="form-label" for="date">Datum</label>
                            </div>
                            <!-- Submit button -->
                            <button type="submit" class="btn btn-primary btn-block">Aktualizovat článek</button>
                        </form>
                    </div>
                </div>
            </div>
            <script src="js/tinymce/tinymce.min.js"></script>
            <script>
                tinymce.init({
                    selector: '#content',
                    language: 'cs'
                });
            </script>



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