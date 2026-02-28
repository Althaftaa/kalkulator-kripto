<?php
// algorithms/Vigenere.php

function processVigenere($text, $key, $mode)
{
    // Bersihkan input hanya menyisakan huruf A-Z
    $text = preg_replace('/[^A-Z]/', '', strtoupper($text));
    $key = preg_replace('/[^A-Z]/', '', strtoupper($key));

    if (empty($key)) return "Error: Kunci Vigenere tidak boleh kosong.";
    if (empty($text)) return "Error: Teks tidak valid.";

    $result = '';
    $keyLen = strlen($key);
    $j = 0;

    for ($i = 0; $i < strlen($text); $i++) {
        $p = ord($text[$i]) - 65;
        $k = ord($key[$j % $keyLen]) - 65;

        if ($mode === 'encrypt') {
            $c = ($p + $k) % 26;
        } else {
            $c = ($p - $k + 26) % 26;
        }

        $result .= chr($c + 65);
        $j++;
    }

    return $result;
}
