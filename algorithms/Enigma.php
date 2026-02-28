<?php
// File: algorithms/Enigma.php (Rotor Cipher Dinamis)

function processEnigma($text, $keys, $rotorLength, $startPos, $mode)
{
    $text = preg_replace('/[^A-Z]/', '', strtoupper($text));

    // Validasi input
    if (empty($keys) || count($keys) < 1) {
        return "Error: Minimal harus ada 1 kunci rotor.";
    }

    $result = '';
    $numKeys = count($keys);
    $cleanKeys = [];

    // Membersihkan dan memvalidasi setiap kunci rotor
    foreach ($keys as $index => $k) {
        $cleaned = preg_replace('/[^A-Z]/', '', strtoupper($k));
        if (strlen($cleaned) !== $rotorLength) {
            return "Error: Kunci K{$index} ('{$cleaned}') tidak sesuai. Panjangnya harus {$rotorLength} huruf.";
        }
        $cleanKeys[] = $cleaned;
    }

    // Alfabet dasar sesuai panjang yang diinputkan (Misal: 5 jadi A-E)
    $baseAlpha = substr("ABCDEFGHIJKLMNOPQRSTUVWXYZ", 0, $rotorLength);

    for ($i = 0; $i < strlen($text); $i++) {
        $pChar = $text[$i];

        // Menentukan indeks rotor saat ini: (Posisi Awal + i) mod Jumlah Rotor
        $currentRotorIndex = ($startPos + $i) % $numKeys;
        $currentKey = $cleanKeys[$currentRotorIndex];

        if ($mode === 'encrypt') {
            $idx = strpos($baseAlpha, $pChar);
            if ($idx !== false) {
                $result .= $currentKey[$idx];
            } else {
                $result .= $pChar; // Jika huruf di luar jangkauan (misal F pada rentang A-E)
            }
        } else { // Dekripsi
            $idx = strpos($currentKey, $pChar);
            if ($idx !== false) {
                $result .= $baseAlpha[$idx];
            } else {
                $result .= $pChar;
            }
        }
    }
    return $result;
}
