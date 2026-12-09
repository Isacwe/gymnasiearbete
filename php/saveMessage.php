<?php
session_start();

require_once '../assets/functions.php';
require_once '../assets/sessioncheck.php';

$msg = $_POST['message'] ?? '';
$channel = 1;
if ($msg != '') {
    if (sendChannelMessage($_SESSION['userId'], $msg, $channel)) {
        echo "Databas: " . $blewIt->query("SELECT DATABASE()")->fetchColumn();

        echo "<br>Antal meddelanden: ";
        echo $blewIt->query("SELECT COUNT(*) FROM Message")->fetchColumn();
        echo "DET FUNGERAR!!!";
    } else {
        echo "Något är fel... :(";
    }
}
