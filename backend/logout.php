<?php

    session_start();

    unset($_SESSION["user_id"]); // THIS LINE MEANS REMOVE user_id FROM CURRENT SESSION
    isset($_SESSION["user_id"]); // THIS WILL RETUNR FALSE IN ANOTHER PAGES THE USER WONT BE RECOGNIZE AS A LOG IN
    header("Location: ../index.php");
    exit;

?>