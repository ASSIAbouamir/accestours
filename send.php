<?php
if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {

    if ( empty( $_POST["Name"] ) ) {
        header( "Location: contact.php?sent=false&err=NameIsRequired" );
    } else {
        $name = test_input( $_POST["Name"] );
    }

    if ( empty( $_POST["Email"] ) ) {
        header( "Location: contact.php?sent=false&err=EmailIsRequired" );
    } else {
        $email = test_input( $_POST["Email"] );
    }

    if ( empty( $_POST["Subject"] ) ) {
        header( "Location: contact.php?sent=false&err=SubjectIsRequired" );
    } else {
        $subject = test_input( $_POST["Subject"] );
    }

    if ( empty( $_POST["Message"] ) ) {
        header( "Location: contact.php?sent=false&err=MessageIsRequired" );
    } else {
        $message = test_input( $_POST["Message"] );
    }
}

function test_input( $data ) {
    $data = trim( $data );
    $data = stripslashes( $data );
    $data = htmlspecialchars( $data );
    return $data;
}
/*##########Script Information#########
# Purpose: Send mail Using PHPMailer#
#          & Gmail SMTP Server 	  #
# Created: 24-11-2019 			  #
#	Author : Hafiz Haider			  #
# Version: 1.0					  #
# Website: www.BroExperts.com 	  #
#####################################*/

//Include required PHPMailer files
require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';
//Define name spaces
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
//Create instance of PHPMailer
$mail = new PHPMailer();
//Set mailer to use smtp
$mail->isSMTP();
//Define smtp host
$mail->Host = "smtp.gmail.com";
//Enable smtp authentication
$mail->SMTPAuth = true;
//Set smtp encryption type ( ssl/tls )
$mail->SMTPSecure = "tls";
//Port to connect smtp
$mail->Port = "587";
//Set gmail username
$mail->Username = "auclair.anass@gmail.com";
//Set gmail password
$mail->Password = "iggovfbkjmqdczim";
//Email subject
$mail->Subject = "$email ($subject)";
//Set sender email
$mail->setFrom( $email, $name );
//Enable HTML
$mail->isHTML( false );
//Email body
$mail->Body = $message;
//Add recipient
$mail->addAddress( 'azeroual.anass2015@gmail.com' );
//Finally send email
if ( $mail->send() ) {
    header( "Location: contact.php?sent=true" );
} else {
    header( "Location: contact.php?sent=false" );
}
//Closing smtp connection
$mail->smtpClose();
