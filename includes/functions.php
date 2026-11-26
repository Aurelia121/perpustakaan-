<?php
session_start();

function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

function tampil_errors(array $errors): void
{
    if (!$errors) {
        return;
    }
    echo '<div class="alert alert-danger"><ul class="mb-0">';
    foreach ($errors as $err) {
        echo '<li>' . e($err) . '</li>';
    }
    echo '</ul></div>';
}

function ambil_input_buku(array $src): array
{
    return [
        'id_buku' => trim($src['id_buku'] ?? ''),
        'judul_buku' => trim($src['judul_buku'] ?? ''),
        'penulis' => trim($src['penulis'] ?? ''),
        'penerbit' => trim($src['penerbit'] ?? ''),
        'tahun_terbit' => trim($src['tahun_terbit'] ?? ''),
        'stok' => trim($src['stok'] ?? '1'),
    ];
}

function validasi_buku(array $b): array
{
    $err = [];
    if ($b['id_buku'] !== '' && !ctype_digit($b['id_buku'])) {
        $err[] = 'ID buku harus berupa angka.';
    }
    if ($b['judul_buku'] === '') {
        $err[] = 'Judul buku wajib diisi.';
    }
    if ($b['penulis'] === '') {
        $err[] = 'Penulis wajib diisi.';
    }
    if ($b['tahun_terbit'] !== '' && !ctype_digit($b['tahun_terbit'])) {
        $err[] = 'Tahun terbit harus berupa angka.';
    }
    if (!ctype_digit($b['stok'])) {
        $err[] = 'Stok harus bilangan bulat >= 0.';
    }
    return $err;
}

function param_buku(array $b): array
{
    return [
        ':judul_buku' => $b['judul_buku'],
        ':penulis' => $b['penulis'],
        ':penerbit' => $b['penerbit'] !== '' ? $b['penerbit'] : null,
        ':tahun_terbit' => $b['tahun_terbit'] !== '' ? (int) $b['tahun_terbit'] : null,
        ':stok' => (int) $b['stok'],
    ];
}