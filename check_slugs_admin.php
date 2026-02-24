<?php
$mysqli = new mysqli("localhost", "root", "", "vaigai");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT id, blog_title, slug FROM blog_table");

while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Title: " . $row['blog_title'] . " | Slug: " . $row['slug'] . "\n";
}

$mysqli->close();
?>
