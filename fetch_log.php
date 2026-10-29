<?php
$ftp_server = "148.135.131.123";
$ftp_username = "u559013996.Fernando_P";
$ftp_userpass = "CEOfapa2021.*-/+.";

$ftp_conn = ftp_connect($ftp_server) or die("Could not connect to $ftp_server");
$login = ftp_login($ftp_conn, $ftp_username, $ftp_userpass);
ftp_pasv($ftp_conn, true);

if (ftp_get($ftp_conn, "c:/laragon/www/Consulta-Mis-Inmuebles/remote_laravel.log", "/storage/logs/laravel.log", FTP_BINARY)) {
    echo "Successfully written to remote_laravel.log\n";
    echo "Tail of log:\n";
    $lines = file("c:/laragon/www/Consulta-Mis-Inmuebles/remote_laravel.log");
    echo implode("", array_slice($lines, -50));
} else {
    echo "Error downloading file\n";
}
ftp_close($ftp_conn);
