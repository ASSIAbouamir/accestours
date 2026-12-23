<?php
/** Sends the contact form by e-mail with PHPMailer. */

require 'config.php';
require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

function redirect_to_contact( string $query ): void
{
    header( "Location: contact.php?" . $query );
    exit;
}

if ( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
    redirect_to_contact( "sent=false" );
}

$fields = [];
foreach ( [ 'Name', 'Email', 'Subject', 'Message' ] as $field ) {
    $fields[$field] = trim( (string) ( $_POST[$field] ?? '' ) );
    if ( $fields[$field] === '' ) {
        redirect_to_contact( "sent=false&err={$field}IsRequired" );
    }
}
if ( !filter_var( $fields['Email'], FILTER_VALIDATE_EMAIL ) ) {
    redirect_to_contact( "sent=false&err=EmailIsInvalid" );
}

$user = config( 'SMTP_USER' );
$recipient = config( 'CONTACT_RECIPIENT', $user );
if ( $user === '' || $recipient === '' ) {
    error_log( 'Contact form: SMTP_USER and CONTACT_RECIPIENT are not configured.' );
    redirect_to_contact( "sent=false" );
}

$phone = trim( (string) ( $_POST['Phone'] ?? '' ) );

$mail = new PHPMailer();
$mail->CharSet = PHPMailer::CHARSET_UTF8;
$mail->isSMTP();
$mail->Host = config( 'SMTP_HOST', 'smtp.gmail.com' );
$mail->Port = (int) config( 'SMTP_PORT', '587' );
$mail->SMTPAuth = true;
$mail->SMTPSecure = "tls";
$mail->Username = $user;
$mail->Password = config( 'SMTP_PASSWORD' );
$mail->setFrom( $user, 'Acces Tours' );
$mail->addReplyTo( $fields['Email'], $fields['Name'] );
$mail->addAddress( $recipient );
$mail->isHTML( false );
$mail->Subject = "{$fields['Email']} ({$fields['Subject']})";
$mail->Body = $fields['Message'] . ( $phone === '' ? '' : "\n\nTel: " . $phone );

$sent = $mail->send();
$mail->smtpClose();
redirect_to_contact( $sent ? "sent=true" : "sent=false" );
