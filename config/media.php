<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Media Disk
    |--------------------------------------------------------------------------
    |
    | Disk yang dipakai untuk menyimpan foto (foto menu dan gambar QRIS).
    | Nilai default "public" menyimpan file di storage/app/public sehingga
    | tetap jalan tanpa kredensial. Set MEDIA_DISK=s3 untuk memakai object
    | storage S3-compatible milik Anda (MinIO, Cloudflare R2, Wasabi,
    | IDCloudHost, dsb) — konfigurasinya lewat variabel STORAGE_* di
    | config/filesystems.php disk "s3", tanpa harus memakai AWS.
    |
    */

    'disk' => env('MEDIA_DISK', 'public'),

];
