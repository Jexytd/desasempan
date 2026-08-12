<?php

$target = __DIR__ . '/storage/app/public';
$link   = __DIR__ . '/public/storage';

if (!file_exists($link)) {
    symlink($target, $link);
    echo "Symlink berhasil dibuat";
} else {
    echo "Symlink sudah ada";
}
