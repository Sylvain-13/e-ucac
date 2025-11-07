<?php

    include ("db.php");

    session_start();
    $_SESSION=[];
    session_unset();
    session_destroy();

    // if(ini_get("session.use_cookies")){
    //     $param = session_get_cookie_params();
    //     setcookie(session_name(),'',time()-42000,$params["path"],$params["domain"],$params["secure"],$params["httponly"])
    // }

    header('location:connexion.php');
    exit();
?>