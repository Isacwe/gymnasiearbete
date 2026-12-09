<?php
session_start();

require_once '../assets/functions.php';
require_once '../assets/sessioncheck.php';

$channel = 1;

$sql = "
    SELECT Message.Content, Message.Created_at, User.Displayname
    FROM Message
    INNER JOIN User ON Message.Sender_Id = User.user_Id
    WHERE Message.Channel_Id = :channel
    ORDER BY Message.Created_at ASC
";

$stmt = $blewIt->prepare($sql);
$stmt->bindParam(':channel', $channel);
$stmt->execute();

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($messages);
