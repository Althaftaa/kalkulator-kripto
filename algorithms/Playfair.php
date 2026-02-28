<?php
// File: algorithms/Playfair.php

function generatePlayfairMatrix($key)
{
    // Mengganti J menjadi I sesuai aturan standar Playfair
    $key = str_replace('J', 'I', preg_replace('/[^A-Z]/', '', strtoupper($key)));
    $matrix = [];
    $usedChars = [];

    foreach (str_split($key) as $char) {
        if (!isset($usedChars[$char])) {
            $matrix[] = $char;
            $usedChars[$char] = true;
        }
    }

    for ($i = 65; $i <= 90; $i++) {
        $char = chr($i);
        if ($char !== 'J' && !isset($usedChars[$char])) {
            $matrix[] = $char;
            $usedChars[$char] = true;
        }
    }

    $grid = [];
    for ($i = 0; $i < 5; $i++) {
        $grid[] = array_slice($matrix, $i * 5, 5);
    }
    return $grid;
}

function findPosition($grid, $char)
{
    for ($r = 0; $r < 5; $r++) {
        for ($c = 0; $c < 5; $c++) {
            if ($grid[$r][$c] === $char) return ['r' => $r, 'c' => $c];
        }
    }
    return null;
}

function processPlayfair($text, $key, $mode)
{
    $grid = generatePlayfairMatrix($key);
    $text = str_replace('J', 'I', preg_replace('/[^A-Z]/', '', strtoupper($text)));
    $digraphs = [];
    $len = strlen($text);

    for ($i = 0; $i < $len; $i++) {
        $char1 = $text[$i];
        $char2 = ($i + 1 < $len) ? $text[$i + 1] : null;

        if ($mode === 'encrypt' && $char1 === $char2) {
            // Sesuai materi: gunakan 'Q' jika ada huruf ganda
            $digraphs[] = [$char1, 'Q'];
        } else {
            if ($char2) {
                $digraphs[] = [$char1, $char2];
                $i++;
            } else {
                // Sesuai materi: gunakan 'Q' jika huruf terakhir ganjil
                $digraphs[] = [$char1, 'Q'];
            }
        }
    }

    $result = '';
    $shift = ($mode === 'encrypt') ? 1 : 4;

    foreach ($digraphs as $pair) {
        $pos1 = findPosition($grid, $pair[0]);
        $pos2 = findPosition($grid, $pair[1]);

        if (!$pos1 || !$pos2) continue;

        if ($pos1['r'] === $pos2['r']) {
            $result .= $grid[$pos1['r']][($pos1['c'] + $shift) % 5];
            $result .= $grid[$pos2['r']][($pos2['c'] + $shift) % 5];
        } elseif ($pos1['c'] === $pos2['c']) {
            $result .= $grid[($pos1['r'] + $shift) % 5][$pos1['c']];
            $result .= $grid[($pos2['r'] + $shift) % 5][$pos2['c']];
        } else {
            $result .= $grid[$pos1['r']][$pos2['c']];
            $result .= $grid[$pos2['r']][$pos1['c']];
        }
    }
    return $result;
}
