<?php

$nama = "Anugerah";

$jam = date("H");

if ($jam < 12) {
    $sapaan = "Selamat pagi";
} elseif ($jam < 18) {
    $sapaan = "Selamat siang";
} else {
    $sapaan = "Selamat malam";
}

echo "$sapaan, $nama! Selamat belajar PHP.";
?>