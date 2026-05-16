<?php
$conn = mysqli_connect('localhost', 'root', '', 'absensi_siswa');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "--- USERS TABLE ---\n";
$result = mysqli_query($conn, "DESCRIBE users");
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}

echo "\n--- KELAS TABLE ---\n";
$result = mysqli_query($conn, "DESCRIBE kelas");
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
