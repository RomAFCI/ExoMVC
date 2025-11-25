<?php
if (isset($_GET['action']) && $_GET['action'] == "bonjour") {
    include "./Models/DataUser.php";
    include "./Views/bonjour.php";
}

else if (isset($_GET['action']) && $_GET['action'] == "aurevoir") {
    include "./Models/DataUser.php";
    include "./Views/aurevoir.php";
}

else {
    include "./Views/error404.php";
}

?>