<?php
if (isset($_GET['action']) && $_GET['action'] == "bonjour") {
    include "./Views/bonjour.php";
}

else if (isset($_GET['action']) && $_GET['action'] == "aurevoir") {
    include "./Views/aurevoir.php";
}

else {
    include "./Views/error404.php";
}

?>