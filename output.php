<?php
include("includes/database.php");
include("includes/config.php");
include("includes/header_out.php");

if (isset($_GET["id"])) {
    if ($stm = $connect->prepare("SELECT * FROM posts WHERE id = ?")) {
        $stm->bind_param("i", $_GET["id"]); // "i" = "nteger
        $stm->execute();

        $result = $stm->get_result();
        $post = $result->fetch_assoc();

        $_SESSION["a_id"] = $post["id"];

        if ($post) {

?>
            <h1><?php echo $post["title"] ?></h1>
            <p><?php echo $post["content"] ?></p>
            <p><?php echo $post["date"] ?></p>

<?php
//podivat se na inherit
//esc vse co se ukalda php fce html_escape_char
        }
        $stm->close();
    } else {
            echo "Článek nebyl nalezen.";
    }
} else {
    echo "Neplatný článek.";
    die();
}
?>

</body>
</html>