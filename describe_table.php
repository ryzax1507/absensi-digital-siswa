<?php
$mysqli = new mysqli("localhost", "root", "", "db_absen_siswa");
$result = $mysqli->query("DESC absensi");
while($row = $result->fetch_assoc()) {
    echo "| " . $row['Field'] . " | " . $row['Type'] . " | " . $row['Null'] . " | " . $row['Key'] . " | " . $row['Default'] . " |\n";
}
$mysqli->close();
