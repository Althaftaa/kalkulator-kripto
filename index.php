<?php
require_once 'algorithms/Vigenere.php';
require_once 'algorithms/Affine.php';
require_once 'algorithms/Playfair.php';
require_once 'algorithms/Hill.php';
require_once 'algorithms/Enigma.php';

$hasilOutput = '';
$inputText = '';
$cipherType = 'vigenere';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputText = $_POST['inputText'] ?? '';
    $cipherType = $_POST['cipherType'] ?? 'vigenere';
    $mode = isset($_POST['encrypt']) ? 'encrypt' : 'decrypt';

    if ($cipherType === 'vigenere') {
        $key = $_POST['vigenereKey'] ?? '';
        $hasilOutput = processVigenere($inputText, $key, $mode);
    } else if ($cipherType === 'affine') {
        $a = $_POST['affineA'] ?? 1;
        $b = $_POST['affineB'] ?? 0;
        $hasilOutput = processAffine($inputText, $a, $b, $mode);
    } else if ($cipherType === 'playfair') {
        $key = $_POST['playfairKey'] ?? '';
        $hasilOutput = processPlayfair($inputText, $key, $mode);
    } else if ($cipherType === 'hill') {
        $keyMatrix = $_POST['hill'] ?? array_fill(0, 9, '');
        $hasilOutput = processHill($inputText, $keyMatrix, $mode);
    } else if ($cipherType === 'enigma') {
        $keys = $_POST['rotorKeys'] ?? [];
        $rotorLength = (int)($_POST['rotorLength'] ?? 5);
        $startPos = (int)($_POST['rotorStart'] ?? 0);
        $hasilOutput = processEnigma($inputText, $keys, $rotorLength, $startPos, $mode);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Kriptografi</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* CSS Grid untuk membatasi kotak maksimal 3 per baris */
        .matrix-3x3,
        .rotor-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 15px;
        }

        .matrix-3x3 input {
            margin-bottom: 0;
            text-align: center;
        }

        .rotor-item {
            display: flex;
            flex-direction: column;
        }

        .rotor-item input {
            margin-bottom: 0;
        }

        .action-btn {
            background-color: var(--color-light-teal);
            color: #fff;
            padding: 8px 12px;
            font-size: 0.8rem;
            border-radius: 6px;
            margin-right: 5px;
            margin-bottom: 15px;
            display: inline-block;
            flex: none;
            width: auto;
            border: none;
            cursor: pointer;
        }

        .action-btn.btn-red {
            background-color: #e74c3c;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Kalkulator Kriptografi</h2>

        <form method="POST" action="index.php">
            <label for="cipherType">Pilih Algoritma</label>
            <select id="cipherType" name="cipherType" onchange="updateKeyInputs()">
                <option value="vigenere" <?= $cipherType == 'vigenere' ? 'selected' : '' ?>>Vigenere Cipher</option>
                <option value="affine" <?= $cipherType == 'affine' ? 'selected' : '' ?>>Affine Cipher</option>
                <option value="playfair" <?= $cipherType == 'playfair' ? 'selected' : '' ?>>Playfair Cipher</option>
                <option value="hill" <?= $cipherType == 'hill' ? 'selected' : '' ?>>Hill Cipher</option>
                <option value="enigma" <?= $cipherType == 'enigma' ? 'selected' : '' ?>>Enigma / Rotor Cipher</option>
            </select>

            <div id="key-vigenere" class="key-group <?= $cipherType == 'vigenere' ? 'active' : '' ?>">
                <label>Kunci Vigenere</label>
                <input type="text" name="vigenereKey" placeholder="Misal: VARIO" value="<?= htmlspecialchars($_POST['vigenereKey'] ?? '') ?>">
            </div>

            <div id="key-affine" class="key-group <?= $cipherType == 'affine' ? 'active' : '' ?>">
                <div class="input-row">
                    <div>
                        <label>Nilai 'a'</label>
                        <input type="number" name="affineA" value="<?= htmlspecialchars($_POST['affineA'] ?? '7') ?>">
                    </div>
                    <div>
                        <label>Nilai 'b'</label>
                        <input type="number" name="affineB" value="<?= htmlspecialchars($_POST['affineB'] ?? '5') ?>">
                    </div>
                </div>
            </div>

            <div id="key-playfair" class="key-group <?= $cipherType == 'playfair' ? 'active' : '' ?>">
                <label>Kunci Playfair</label>
                <input type="text" name="playfairKey" placeholder="Misal: KARTU" value="<?= htmlspecialchars($_POST['playfairKey'] ?? '') ?>">
            </div>

            <div id="key-hill" class="key-group <?= $cipherType == 'hill' ? 'active' : '' ?>">
                <label>Kunci Matriks 3x3</label>
                <div class="matrix-3x3">
                    <input type="number" name="hill[0]" value="<?= $_POST['hill'][0] ?? '0' ?>">
                    <input type="number" name="hill[1]" value="<?= $_POST['hill'][1] ?? '0' ?>">
                    <input type="number" name="hill[2]" value="<?= $_POST['hill'][2] ?? '0' ?>">
                    <input type="number" name="hill[3]" value="<?= $_POST['hill'][3] ?? '0' ?>">
                    <input type="number" name="hill[4]" value="<?= $_POST['hill'][4] ?? '0' ?>">
                    <input type="number" name="hill[5]" value="<?= $_POST['hill'][5] ?? '0' ?>">
                    <input type="number" name="hill[6]" value="<?= $_POST['hill'][6] ?? '0' ?>">
                    <input type="number" name="hill[7]" value="<?= $_POST['hill'][7] ?? '0' ?>">
                    <input type="number" name="hill[8]" value="<?= $_POST['hill'][8] ?? '0' ?>">
                </div>
            </div>

            <div id="key-enigma" class="key-group <?= $cipherType == 'enigma' ? 'active' : '' ?>">
                <div class="input-row">
                    <div>
                        <label>Panjang Karakter Tiap Rotor</label>
                        <input type="number" id="rotorLengthInput" name="rotorLength" value="<?= htmlspecialchars($_POST['rotorLength'] ?? '5') ?>" min="1" max="26" oninput="enforceRotorMaxLength()">
                    </div>
                    <div>
                        <label>Posisi Awal Rotor</label>
                        <input type="number" name="rotorStart" placeholder="Misal: 0" value="<?= htmlspecialchars($_POST['rotorStart'] ?? '0') ?>">
                    </div>
                </div>

                <div id="rotor-container" class="rotor-grid">
                    <?php
                    $postedKeys = $_POST['rotorKeys'] ?? ['CDEAB', 'BEACD', 'EADBC'];
                    $rLen = $_POST['rotorLength'] ?? '5';
                    foreach ($postedKeys as $index => $val) {
                        echo '<div class="rotor-item">';
                        echo '<label style="margin-top: 0; margin-bottom: 5px;">K' . $index . '</label>';
                        // Memasukkan atribut maxlength sesuai dengan panjang rotor saat ini
                        echo '<input type="text" name="rotorKeys[]" value="' . htmlspecialchars($val) . '" maxlength="' . $rLen . '">';
                        echo '</div>';
                    }
                    ?>
                </div>

                <button type="button" class="action-btn" onclick="addRotor()">+ Tambah Rotor</button>
                <button type="button" class="action-btn btn-red" onclick="removeRotor()">- Hapus Rotor</button>
            </div>

            <label for="inputText">Teks Input</label>
            <textarea id="inputText" name="inputText" rows="3" placeholder="Ketik pesan..."><?= htmlspecialchars($inputText) ?></textarea>

            <div class="button-group">
                <button type="submit" name="encrypt" value="1">Enkripsi</button>
                <button type="submit" name="decrypt" value="1" class="decrypt">Dekripsi</button>
            </div>
        </form>

        <label for="outputText">Hasil</label>
        <textarea id="outputText" rows="3" readonly><?= htmlspecialchars($hasilOutput) ?></textarea>
    </div>

    <script>
        function updateKeyInputs() {
            document.querySelectorAll('.key-group').forEach(el => el.classList.remove('active'));
            const selected = document.getElementById('cipherType').value;
            const targetGroup = document.getElementById(`key-${selected}`);
            if (targetGroup) targetGroup.classList.add('active');
        }
        updateKeyInputs();

        // Fungsi baru untuk membatasi panjang input karakter secara real-time
        function enforceRotorMaxLength() {
            const lenInput = document.getElementById('rotorLengthInput');
            let maxLen = parseInt(lenInput.value);
            if (isNaN(maxLen) || maxLen < 1) maxLen = 1;

            const rotorInputs = document.querySelectorAll('input[name="rotorKeys[]"]');
            rotorInputs.forEach(input => {
                input.maxLength = maxLen;
                // Jika isi kotak saat ini lebih panjang dari batas baru, otomatis potong
                if (input.value.length > maxLen) {
                    input.value = input.value.substring(0, maxLen);
                }
            });
        }

        function addRotor() {
            const container = document.getElementById('rotor-container');
            const count = container.querySelectorAll('.rotor-item').length;

            // Ambil batasan panjang karakter saat ini
            const lenInput = document.getElementById('rotorLengthInput');
            let maxLen = parseInt(lenInput.value) || 5;

            const div = document.createElement('div');
            div.className = 'rotor-item';

            const label = document.createElement('label');
            label.style.marginTop = '0';
            label.style.marginBottom = '5px';
            label.textContent = 'K' + count;

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'rotorKeys[]';
            input.placeholder = 'Kunci Baru';
            input.maxLength = maxLen; // Terapkan batasan pada kotak yang baru dibuat

            div.appendChild(label);
            div.appendChild(input);
            container.appendChild(div);
        }

        function removeRotor() {
            const container = document.getElementById('rotor-container');
            const items = container.querySelectorAll('.rotor-item');
            if (items.length > 1) {
                container.removeChild(items[items.length - 1]);
            } else {
                alert("Minimal harus ada 1 kunci rotor (K0)!");
            }
        }

        // Jalankan sekali saat halaman dimuat untuk memastikan batasan aktif
        window.onload = function() {
            enforceRotorMaxLength();
        };
    </script>
    <div style="position: fixed; bottom: 25px; right: 25px; background: rgba(255, 255, 255, 0.95); padding: 12px 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(22, 105, 122, 0.15); font-size: 0.85rem; font-weight: 600; color: #16697A; border-left: 4px solid #FFA62B; z-index: 9999; text-align: right; line-height: 1.4; font-family: 'Poppins', sans-serif;">
        Althaf Muhammad Taftazani<br>
        21120123120014
    </div>
</body>

</html>