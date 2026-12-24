<?php

if ( isset( $_POST['login'] ) ) {
    require "doa.php";
    $dao = new DAO();

    $target = $dao->isUser( $_POST['email'] ?? '', $_POST['password'] ?? '' ) ? "index.php" : "login.php";
    header( "location:" . $target );
    exit;
}
