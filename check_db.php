<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
require 'vendor/autoload.php';
require 'app/Config/Constants.php';

$db = \Config\Database::connect();
$res = $db->table('pengaturan')->where('kunci', 'TEMA_WARNA')->get()->getRowArray();
echo "TEMA_WARNA Value from DB: " . ($res['nilai'] ?? 'NULL');
