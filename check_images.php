<?php
$mysqli = new mysqli("localhost", "root", "", "vaigai");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT id, blog_title, featured_image FROM blog_table ORDER BY id DESC LIMIT 5");

while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Title: " . $row['blog_title'] . " | Path: " . $row['featured_image'] . "\n";
}

$mysqli->close();
?>
