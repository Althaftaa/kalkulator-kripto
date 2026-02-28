<?php
// File: algorithms/Hill.php

function getDeterminant3x3($m)
{
    $det = $m[0] * ($m[4] * $m[8] - $m[5] * $m[7])
        - $m[1] * ($m[3] * $m[8] - $m[5] * $m[6])
        + $m[2] * ($m[3] * $m[7] - $m[4] * $m[6]);
    return (($det % 26) + 26) % 26;
}

function getInverseMatrix3x3($m)
{
    $det = getDeterminant3x3($m);

    $detInv = -1;
    for ($i = 1; $i < 26; $i++) {
        if (($det * $i) % 26 == 1) {
            $detInv = $i;
            break;
        }
    }

    if ($detInv == -1) return null; // Matriks tidak punya invers

    // Mencari Kofaktor
    $c00 = $m[4] * $m[8] - $m[5] * $m[7];
    $c01 = - ($m[3] * $m[8] - $m[5] * $m[6]);
    $c02 = $m[3] * $m[7] - $m[4] * $m[6];

    $c10 = - ($m[1] * $m[8] - $m[2] * $m[7]);
    $c11 = $m[0] * $m[8] - $m[2] * $m[6];
    $c12 = - ($m[0] * $m[7] - $m[1] * $m[6]);

    $c20 = $m[1] * $m[5] - $m[2] * $m[4];
    $c21 = - ($m[0] * $m[5] - $m[2] * $m[3]);
    $c22 = $m[0] * $m[4] - $m[1] * $m[3];

    // Matriks Adjoin
    $adj = [$c00, $c10, $c20, $c01, $c11, $c21, $c02, $c12, $c22];

    $invMatrix = [];
    foreach ($adj as $val) {
        $val = (($val % 26) + 26) % 26;
        $invMatrix[] = ($val * $detInv) % 26;
    }
    return $invMatrix;
}

function processHill($text, $keyMatrix, $mode)
{
    // Memastikan 9 kotak matriks terisi semua
    foreach ($keyMatrix as $val) {
        if ($val === '') return "Error: Isi penuh ke-9 kotak matriks Hill.";
    }
    $keyMatrix = array_map('intval', $keyMatrix);

    if ($mode === 'decrypt') {
        $keyMatrix = getInverseMatrix3x3($keyMatrix);
        if (!$keyMatrix) return "Error: Matriks tidak bisa didekripsi (tidak punya invers modulo 26).";
    } else {
        if (!getInverseMatrix3x3($keyMatrix)) return "Peringatan: Matriks ini bisa dienkripsi tapi tidak bisa didekripsi nantinya.";
    }

    $text = preg_replace('/[^A-Z]/', '', strtoupper($text));

    // Padding teks agar berkelipatan 3
    while (strlen($text) % 3 !== 0) {
        $text .= 'X';
    }

    $result = '';
    $len = strlen($text);

    for ($i = 0; $i < $len; $i += 3) {
        $p1 = ord($text[$i]) - 65;
        $p2 = ord($text[$i + 1]) - 65;
        $p3 = ord($text[$i + 2]) - 65;

        $c1 = ($keyMatrix[0] * $p1 + $keyMatrix[1] * $p2 + $keyMatrix[2] * $p3) % 26;
        $c2 = ($keyMatrix[3] * $p1 + $keyMatrix[4] * $p2 + $keyMatrix[5] * $p3) % 26;
        $c3 = ($keyMatrix[6] * $p1 + $keyMatrix[7] * $p2 + $keyMatrix[8] * $p3) % 26;

        $result .= chr($c1 + 65) . chr($c2 + 65) . chr($c3 + 65);
    }
    return $result;
}
