<?php

$postId = $_GET['postId'];
$sql = "SELECT * FROM comments WHERE post_id = " . $postId;
$result = $mysqli->query($sql);
