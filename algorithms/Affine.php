<?php
// File: algorithms/Affine.php

function modInverse($a, $m)
{
    for ($x = 1; $x < $m; $x++) {
        if (($a * $x) % $m == 1) return $x;
    }
    return -1;
}

function processAffine($text, $a, $b, $mode)
{
    $a = (int)$a;
    $b = (int)$b;
    $text = preg_replace('/[^A-Z]/', '', strtoupper($text));

    $a_inv = modInverse($a, 26);
    if ($mode === 'decrypt' && $a_inv === -1) {
        return "Error: Nilai 'a' tidak koprima dengan 26.";
    }

    $result = '';
    $len = strlen($text);

    for ($i = 0; $i < $len; $i++) {
        $x = ord($text[$i]) - 65;

        if ($mode === 'encrypt') {
            $val = ($a * $x + $b) % 26;
        } else {
            // Memastikan hasil modulo selalu positif di PHP
            $val = ($a_inv * ($x - $b));
            $val = (($val % 26) + 26) % 26;
        }

        $result .= chr($val + 65);
    }
    return $result;
}
