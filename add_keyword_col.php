<?php
$mysqli = new mysqli("localhost", "root", "", "vaigai");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SHOW COLUMNS FROM blog_table LIKE 'meta_keyword'");

if ($result->num_rows == 0) {
    if ($mysqli->query("ALTER TABLE blog_table ADD meta_keyword TEXT AFTER meta_description")) {
        echo "Successfully added meta_keyword column.";
    } else {
        echo "Error adding column: " . $mysqli->error;
    }
} else {
    echo "meta_keyword column already exists.";
}

$mysqli->close();
?>
