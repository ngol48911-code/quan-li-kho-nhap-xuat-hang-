<?php
function page_require_level($level){
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }

    if ($_SESSION['user_level'] != $level) {
        header("Location: index.php");
        exit();
    }
}
?>