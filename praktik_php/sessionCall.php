<?php
    session_start();
?>
<!DOCTYPE html>
<html>
<body>
    <?php 
    echo "favorite color is " . $_SESSION["favcolor"] . ".<br>";
    echo "Favoriter animal is" . $_SESSION["favanimal"] . ".";
    ?>
</body>
</html>