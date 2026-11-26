<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/functions.php';

$buku = [
    'id_buku' => '',
    'judul_buku' => '',
    'penulis' => '',
    'penerbit' => '',
    'tahun_terbit' => '',
    'stok' => '1',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buku = ambil_input_buku($_POST);
    $errors = validasi_buku($buku);

    if (!$errors) {
        $sql = "INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit, stok)
                VALUES (:judul_buku, :penulis, :penerbit, :tahun_terbit, :stok)";
        $pdo->prepare($sql)->execute(param_buku($buku));
        set_flash('success', 'Buku berhasil ditambahkan.');
        redirect('index.php');
    }
}

$title = 'Tambah Buku';
$mode = 'tambah';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../includes/footer.php';