<?php
$mysqli = new mysqli("localhost", "root", "", "vaigai");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT * FROM blog_table ORDER BY id DESC LIMIT 1");

if ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . "\n";
    echo "Title: " . $row['blog_title'] . "\n";
    echo "Meta Title: " . $row['meta_title'] . "\n";
    echo "Meta Description: " . $row['meta_description'] . "\n";
} else {
    echo "No data found.";
}

$mysqli->close();
?>
