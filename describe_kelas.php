<?php
$conn = mysqli_connect('localhost', 'root', '', 'absensi_siswa');
$result = mysqli_query($conn, "DESCRIBE kelas");
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
