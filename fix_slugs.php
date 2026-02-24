<?php
$mysqli = new mysqli("localhost", "root", "", "vaigai");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Update empty slugs
$result = $mysqli->query("SELECT id, blog_title FROM blog_table WHERE slug = '' OR slug IS NULL");

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $title = $row['blog_title'];
    // Simple slug generator
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    $mysqli->query("UPDATE blog_table SET slug = '$slug' WHERE id = $id");
    echo "Updated ID $id with slug: $slug\n";
}

$mysqli->close();
?>
