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

if (isset($_POST["title"])) {
    if ($stm = $connect->prepare("INSERT INTO posts (title, content, author, date) VALUES (?,?,?,?)")) {
        $stm->bind_param("ssis", $_POST["title"], $_POST["content"], $_SESSION["id"], $_POST["date"]);
        $stm->execute();

        set_message("Nový článek " . $_GET["username"] . " byl úspěšně přidán.");
        header("Location: posts.php");
        $stm->close();
        die();

        
    } else {
        echo "Nepodařilo se.";
    }
}

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h1 class="display-1">Přidání článku</h1>

            <form method="post">
                <!-- title input -->
                <div class="form-outline mb-4">
                    <input type="text" id="title" name="title" class="form-control" />
                    <label class="form-label" for="title">Nadpis</label>
                </div>
                <!-- content input -->
                <div class="form-outline mb-4">
                    <textarea id="content" name="content" rows="10" cols="30"></textarea>
                </div>
                <!-- content input -->
                <div class="form-outline mb-4">
                    <input type="date" id="date" name="date" class="form-control" />
                    <label class="form-label" for="date">Datum</label>
                </div>
                <!-- Submit button -->
                <button type="submit" class="btn btn-primary btn-block">Přidat příspěvek</button>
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
include("includes/footer.php");
?>