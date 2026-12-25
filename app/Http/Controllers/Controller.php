<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Rapikan nomor WhatsApp, contoh: "+62 838-4636-5641" menjadi "083846365641".
     */
    protected function rapikanHp(?string $nomor): string
    {
        $angka = preg_replace('/[^0-9]/', '', (string) $nomor);

        if (str_starts_with($angka, '62')) {
            $angka = '0'.substr($angka, 2);
        }

        return $angka;
    }
}
