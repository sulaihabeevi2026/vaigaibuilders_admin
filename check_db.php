<?php
$db = mysqli_connect('localhost', 'root', '', 'vaigai');
$result = mysqli_query($db, "DESCRIBE Ongoing_table");
$columns = [];
while($row = mysqli_fetch_assoc($result)) {
    $columns[] = $row;
}
echo json_encode($columns);
?>
