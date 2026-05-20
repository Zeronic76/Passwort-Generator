<?php ob_start();

/**
 * Project: Webbasierter Passwort Generator
 *
 * License: GNU General Public License v3.0
 *
 * Copyright (c) 2026 Jörg Stöhrmann / Zeronic76
 *
 */

$expected_md5 = '65a13e267fd121a5cd6d5866b460c39f';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Sicheres Passwort generieren</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --bg: #0f172a;
            --bg-light: #111827;
            --panel: #020617;
            --accent: #3b82f6;
            --accent-soft: rgba(59,130,246,0.15);
            --border: #1f2937;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --danger: #f97373;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, sans-serif;
            background: radial-gradient(circle at top, #1f2937 0, #020617 55%, #000 100%);
            color: var(--text);
            min-height: 100vh;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .app {
            width: 100%;
            max-width: 960px;
            background: rgba(15,23,42,0.95);
            border-radius: 18px;
            border: 1px solid rgba(148,163,184,0.25);
            padding: 24px 28px 26px;
        }

        .header { margin-bottom: 20px; }
        .title { font-size: 1.6rem; font-weight: 650; margin-bottom: 4px; }
        .subtitle { font-size: 0.9rem; color: var(--muted); }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 800px) {
            .grid { grid-template-columns: 1fr; }
        }

        .card {
            background: rgba(15,23,42,0.95);
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 16px;
        }

        .card-step {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--accent);
            font-weight: 600;
        }

        .card-title {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .label-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .label { font-size: 0.85rem; color: var(--muted); }
        .value { font-size: 0.85rem; }

        .level-tag {
            margin-top: 6px;
            font-size: 0.85rem;
            color: var(--accent);
            font-weight: 600;
        }

        input[type="range"] {
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: rgba(15,23,42,0.9);
            border: 1px solid rgba(55,65,81,0.9);
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--accent);
            border: 2px solid #dbeafe;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.35);
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px 10px;
            margin-top: 10px;
        }

        .option {
            display: flex;
            gap: 6px;
            font-size: 0.8rem;
            color: var(--muted);
        }

        .special-input {
            width: 100%;
            padding: 6px 8px;
            border-radius: 8px;
            border: 1px solid rgba(55,65,81,0.9);
            background: rgba(15,23,42,0.9);
            color: var(--text);
            margin-top: 6px;
        }

        .btn-primary {
            margin-top: 12px;
            padding: 8px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        /* Neuer breiter Output-Container */
        .output-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 28px;
        }

        .output-card {
            width: 140%; /* 40% breiter */
            max-width: 1400px;
            background: rgba(15,23,42,0.95);
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.45);
        }

        .password-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 400px;
            overflow-y: auto;
            margin-top: 12px;
        }

        .password-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15,23,42,0.9);
            border: 1px solid rgba(55,65,81,0.9);
            padding: 10px 14px;
            border-radius: 8px;
            font-family: ui-monospace, monospace;
            font-size: 1rem;
        }

        .copy-btn {
            cursor: pointer;
            color: #9ca3af;
            padding: 4px 6px;
            border-radius: 6px;
        }

        .copy-btn:hover {
            background: rgba(59,130,246,0.15);
            color: #3b82f6;
        }

        .error {
            margin-top: 6px;
            color: var(--danger);
            font-size: 0.8rem;
        }

        .tooltip {
            position: absolute;
            top: 32px;
            left: 10px;
            background: rgba(15,23,42,0.95);
            border: 1px solid rgba(55,65,81,0.9);
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.75rem;
            color: var(--text);
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-4px);
            transition: opacity 0.15s ease, transform 0.15s ease;
            z-index: 20;
            box-shadow: 0 6px 20px rgba(0,0,0,0.45);
        }

        .copy-btn:hover .tooltip {
            opacity: 1;
            transform: translateY(0);
        }

        .invisible-credit {
            position: absolute;
            top: 5px;
            right: 100px;
            font-size: 0.75rem;
            color: #0d0d0d;
            user-select: all;
            cursor: default;
            z-index: 9999;
        }

    </style>
</head>
<body>
<div class="invisible-credit">©Terantur/Zeronic76</div>
<div class="app">
    <div class="header">
        <div class="title">Jetzt sicheres Passwort generieren</div>
        <div class="subtitle">Wähle dein Sicherheitslevel und erzeuge bis zu 200 Passwörter.</div>
    </div>

    <div class="grid">
        <!-- Sicherheitslevel -->
        <div class="card">
            <div class="card-step">1. Sicherheitslevel</div>
            <div class="card-title">Passwortlänge</div>

            <div class="label-row">
                <div class="label">Länge</div>
                <div class="value"><span id="lengthLabel">32</span> Zeichen</div>
            </div>

            <input id="lengthRange" type="range" min="8" max="128" value="64">

            <div id="levelText" class="level-tag">Bigbang-Level</div>
        </div>

        <!-- Einstellungen -->
        <div class="card">
            <div class="card-step">2. Einstellungen</div>
            <div class="card-title">Zeichentypen & Anzahl</div>

            <div class="label-row">
                <div class="label">Anzahl</div>
                <div class="value"><span id="countLabel">10</span> Stück</div>
            </div>

            <input id="countRange" type="range" min="1" max="200" value="10">

            <div class="options-grid">
                <label class="option"><input id="optUpper" type="checkbox" checked> Großbuchstaben</label>
                <label class="option"><input id="optLower" type="checkbox" checked> Kleinbuchstaben</label>
                <label class="option"><input id="optDigits" type="checkbox" checked> Zahlen</label>
                <label class="option"><input id="optSpecial" type="checkbox" checked> Sonderzeichen</label>
                <label class="option"><input id="optUmlauts" type="checkbox"> Umlaute</label>
                <label class="option"><input id="optNoZero" type="checkbox"> Null ausschließen</label>
            </div>

            <input id="specialChars" class="special-input" type="text"
                   placeholder=",.:-_#+~<>!§$%&(){}=?@" value=",.:-_#+~<>!§$%&(){}=?@">

            <button id="generateBtn" class="btn-primary">Passwörter generieren</button>

            <div id="error" class="error" style="display:none;"></div>
        </div>
    </div>
</div>

<!-- Neuer breiter Output-Container -->
<div class="output-wrapper">
    <div class="output-card">
        <div class="card-title">Generierte Passwörter (<span id="outputCount">0</span>)</div>
        <div id="passwordList" class="password-list"></div>
    </div>
</div>

<script>
    const lengthRange = document.getElementById("lengthRange");
    const lengthLabel = document.getElementById("lengthLabel");
    const levelText = document.getElementById("levelText");

    const countRange = document.getElementById("countRange");
    const countLabel = document.getElementById("countLabel");

    const optUpper = document.getElementById("optUpper");
    const optLower = document.getElementById("optLower");
    const optDigits = document.getElementById("optDigits");
    const optSpecial = document.getElementById("optSpecial");
    const optUmlauts = document.getElementById("optUmlauts");
    const optNoZero = document.getElementById("optNoZero");
    const specialCharsInput = document.getElementById("specialChars");

    const errorBox = document.getElementById("error");

    function updateLevel() {
        const len = parseInt(lengthRange.value);

        let level =
            len < 12 ? "Unsicher" :
            len < 16 ? "Eher schwach" :
            len < 24 ? "Solide Basis" :
            len < 40 ? "Stark" :
            len < 64 ? "Sehr stark" :
            len < 82 ? "Bigbang-Level" :
            len < 101 ? "root-Level" :
            "Terantur-Level";

        levelText.textContent = level;
    }

    lengthRange.oninput = () => {
        lengthLabel.textContent = lengthRange.value;
        updateLevel();
    };

    countRange.oninput = () => countLabel.textContent = countRange.value;

    updateLevel();

    function buildCharset() {
        let charset = "";
        const upper = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        const lower = "abcdefghijklmnopqrstuvwxyz";
        let digits = "0123456789";
        const umlauts = "äöüÄÖÜß";

        if (optNoZero.checked) digits = digits.replace("0", "");

        if (optUpper.checked) charset += upper;
        if (optLower.checked) charset += lower;
        if (optDigits.checked) charset += digits;
        if (optUmlauts.checked) charset += umlauts;
        if (optSpecial.checked) charset += (specialCharsInput.value || specialCharsInput.placeholder);

        return [...new Set(charset.split(""))].join("");
    }

    function generatePassword(length, charset) {
        const arr = new Uint32Array(length);
        crypto.getRandomValues(arr);

        let pw = "";
        for (let i = 0; i < length; i++) {
            pw += charset[arr[i] % charset.length];
        }
        return pw;
    }

    function renderPasswords(list) {
        const container = document.getElementById("passwordList");
        container.innerHTML = "";

        list.forEach(pw => {
            const row = document.createElement("div");
            row.className = "password-item";

            const text = document.createElement("span");
            text.textContent = pw;

            const btn = document.createElement("span");
            btn.className = "copy-btn";
            btn.innerHTML = `📋
                <div class="tooltip">Klicke um das Passwort zu kopieren.</div>
            `;

            btn.onclick = async () => {
                await navigator.clipboard.writeText(pw);
                btn.textContent = "✔";
                btn.style.color = "#4ade80";
                setTimeout(() => {
                    btn.textContent = "📋";
                    btn.style.color = "";
                }, 1000);
            };

            row.appendChild(text);
            row.appendChild(btn);
            container.appendChild(row);
        });

        document.getElementById("outputCount").textContent = list.length;
    }

    document.getElementById("generateBtn").onclick = () => {
        errorBox.style.display = "none";

        const length = parseInt(lengthRange.value);
        const count = parseInt(countRange.value);
        const charset = buildCharset();

        if (!charset) {
            errorBox.textContent = "Bitte mindestens einen Zeichentyp auswählen.";
            errorBox.style.display = "block";
            return;
        }

        const list = [];
        for (let i = 0; i < count; i++) {
            list.push(generatePassword(length, charset));
        }

        renderPasswords(list);
    };
</script>

</body>
</html>

<?php
$expected = '<div class="invisible-credit">©Terantur/Zeronic76</div>';
$html = ob_get_clean();
$pos = strpos($html, $expected);
if ($pos === false) {
    echo 'So nicht mein Freund!';
    exit;
}
$found = substr($html, $pos, strlen($expected));
if (md5($found) !== $expected_md5) {
    echo 'So nicht mein Freund!';
    exit;
}
// Alles gut: Ausgabe
echo $html;
?>
