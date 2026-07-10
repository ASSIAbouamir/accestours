<?php

if ( isset( $_POST['login'] ) ) {
    $login = $_POST['email'];
    $password = $_POST['password'];

    require "doa.php";
    $dao = new DAO();

    if ( $dao->isUser( $login, $password ) ) {
        header( "location:index.php" );
    } else {
        header( "location:login.php" );
    }

}

?>