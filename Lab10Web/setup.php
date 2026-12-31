<?php
// Jalankan: php setup.php <password-admin> <password-user>   (menghapus lalu membuat ulang tabel)
if (PHP_SAPI !== 'cli' || $argc < 3) exit("Pakai: php setup.php <password-admin> <password-user>\n");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$c = new mysqli(getenv('DB_HOST') ?: 'localhost', getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '');
$c->query('CREATE DATABASE IF NOT EXISTS lab10web CHARACTER SET utf8mb4');
$c->select_db('lab10web');
$c->query('DROP TABLE IF EXISTS users'); $c->query('DROP TABLE IF EXISTS artikel');
$c->query('CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE, password VARCHAR(255), role VARCHAR(10))');
$c->query('CREATE TABLE artikel (id INT AUTO_INCREMENT PRIMARY KEY, judul VARCHAR(200) NOT NULL, isi TEXT NOT NULL)');
$s = $c->prepare('INSERT INTO users (username,password,role) VALUES (?,?,?)');
foreach ([['admin',$argv[1],'admin'],['user',$argv[2],'user']] as [$u,$p,$r]) { $h = password_hash($p, PASSWORD_DEFAULT); $s->bind_param('sss',$u,$h,$r); $s->execute(); }
$s = $c->prepare('INSERT INTO artikel (judul,isi) VALUES (?,?)');
for ($i = 1; $i <= 35; $i++) {
    $j = "Artikel contoh $i"; $isi = trim(str_repeat("Ini isi artikel contoh nomor $i untuk pengujian aplikasi. ", 40));
    $s->bind_param('ss',$j,$isi); $s->execute();
}
echo "Selesai: 2 akun dan 35 artikel.\n";
