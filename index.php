  <?php
require_once "./Models/BDDConnect.php";
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <li><a href="?action=bonjour">Bonjour</a></li>
        <li><a href="?action=aurevoir">Aurevoir</a></li>
    </ul>

    <?php
include "./Controllers/Controller.php";
    ?>

</body>
</html>