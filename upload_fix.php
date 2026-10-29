<?php
$ftp_server = "148.135.131.123";
$ftp_user_name = "u559013996.ANO2026";
$ftp_user_pass = "1]pDK&9/1Bp9*0SM";

$conn_id = ftp_connect($ftp_server);
if (!$conn_id) {
    die("Couldn't connect to $ftp_server\n");
}

$login_result = ftp_login($conn_id, $ftp_user_name, $ftp_user_pass);
if (!$login_result) {
    die("FTP login failed!\n");
}

ftp_pasv($conn_id, true);

$local_file = 'c:/laragon/www/Consulta-Mis-Inmuebles/resources/views/theme/frontoffice/pages/nosotros/index.blade.php';
$remote_file = '/domains/consultamisinmuebles.com/public_html/resources/views/theme/frontoffice/pages/nosotros/index.blade.php';

echo "Attempting to upload to $remote_file...\n";
if (ftp_put($conn_id, $remote_file, $local_file, FTP_BINARY)) {
    echo "Successfully uploaded!\n";
} else {
    echo "Failed to upload.\n";
}

ftp_close($conn_id);
?>
