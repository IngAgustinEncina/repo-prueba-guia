<?php

require __DIR__ . '/../vendor/autoload.php';

use App\CommentsQuery;

$postId = $_GET['postId'];
$value = CommentsQuery::parameter($postId);
$stmt = $mysqli->prepare(CommentsQuery::sql());
$stmt->bind_param('s', $value);
$stmt->execute();
$result = $stmt->get_result();
