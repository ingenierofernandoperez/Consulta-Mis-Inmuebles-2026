<?php
$name = $_POST['form-contact-name'];
$email = $_POST['form-contact-email'];
$message = $_POST['form-contact-message'];

$to = 'info@consultamisinmuebles.com';
$subject = 'Consulta Mis Inmuebles S.A.S.';

$body = "";
$body .= "Nombres: ";
$body .= $name;
$body .= "\n\n";

$body .= "";
$body .= "Mensaje: ";
$body .= $message;
$body .= "\n";

$headers = 'De: ' .$email . "\r\n";

//$headers = 'From: noreply@consultamisinmuebles.com' . "\r\n";

//$body .= "";
//$body .= "Email: ";
//$body .= $email;
//$body .= "\n";

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
mail($to, $subject, $body, $headers);
echo '<span id="valid">¡Tu email fue enviado!</span>';
}else{
echo '<span id="invalid">No se puede enviar tu mensaje.</span>';
}
