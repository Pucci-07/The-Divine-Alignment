<?php
// ─── Configuration ───────────────────────────────────────────────────────────
define('USERS_FILE',     '/var/www/html/users.txt');
define('PASSWORDS_FILE', '/var/www/html/passwords.txt');
define('FLAG',           'CTF{1t_W4s_4ll_P4rt_0f_D10_s_Pl4n_Pucc1_W0n}');

// ─── Traitement de la requête POST (JSON) ────────────────────────────────────
$response = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    // Vérifie que le Content-Type est bien application/json
    if (stripos($contentType, 'application/json') === false) {
        http_response_code(415);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => 'Unsupported Media Type',
            'hint'  => 'Ce endpoint n\'accepte que les requêtes JSON. Ajoute le header: Content-Type: application/json'
        ]);
        exit;
    }

    $raw  = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (json_last_error() !== JSON_ERROR_NONE || !isset($data['username'], $data['password'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => 'Requête JSON invalide ou champs manquants.',
            'hint'  => 'Format attendu : {"username": "...", "password": "..."}'
        ]);
        exit;
    }

    $username = trim($data['username']);
    $password = trim($data['password']);

    // Chargement des fichiers
    if (!file_exists(USERS_FILE) || !file_exists(PASSWORDS_FILE)) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Fichiers wordlists introuvables côté serveur.']);
        exit;
    }

    $users     = array_map('trim', file(USERS_FILE,     FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
    $passwords = array_map('trim', file(PASSWORDS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));

    // Cherche la position de l'utilisateur soumis
    $userIndex = array_search($username, $users);

    header('Content-Type: application/json');

    if ($userIndex === false) {
        // Utilisateur introuvable — ne pas révéler si c'est le mdp qui est faux
        http_response_code(401);
        echo json_encode(['error' => 'Identifiants incorrects.']);
        exit;
    }

    $expectedPassword = $passwords[$userIndex] ?? null;

    if ($expectedPassword === null) {
        http_response_code(500);
        echo json_encode(['error' => 'Désalignement des fichiers wordlists.']);
        exit;
    }

    if ($password === $expectedPassword) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => '✝ The souls have been aligned. Heaven is yours.',
            'flag'    => FLAG
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Identifiants incorrects.']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Divine Alignment — Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Share+Tech+Mono&display=swap');

        :root {
            --gold:   #c9a84c;
            --white:  #f0e6d3;
            --dark:   #0a0a0f;
            --purple: #2a0a3a;
            --glow:   rgba(201,168,76,0.35);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--dark);
            color: var(--white);
            font-family: 'Share Tech Mono', monospace;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-image:
                radial-gradient(ellipse at 50% 0%, var(--purple) 0%, transparent 70%),
                repeating-linear-gradient(0deg, transparent, transparent 40px, rgba(201,168,76,0.03) 40px, rgba(201,168,76,0.03) 41px),
                repeating-linear-gradient(90deg, transparent, transparent 40px, rgba(201,168,76,0.03) 40px, rgba(201,168,76,0.03) 41px);
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 2rem;
            text-align: center;
        }

        /* ── Croix ── */
        .cross-symbol {
            font-size: 3.5rem;
            color: var(--gold);
            text-shadow: 0 0 30px var(--glow), 0 0 60px var(--glow);
            margin-bottom: 1rem;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { text-shadow: 0 0 20px var(--glow), 0 0 40px var(--glow); }
            50%       { text-shadow: 0 0 40px var(--glow), 0 0 80px rgba(201,168,76,0.6); }
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.6rem;
            letter-spacing: .12em;
            color: var(--gold);
            margin-bottom: .3rem;
        }

        .subtitle {
            font-size: .75rem;
            color: rgba(240,230,211,0.4);
            letter-spacing: .2em;
            text-transform: uppercase;
            margin-bottom: 2rem;
        }

        /* ── Card ── */
        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(201,168,76,0.25);
            border-radius: 4px;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        /* ── Leak links ── */
        .leaks {
            background: rgba(201,168,76,0.06);
            border: 1px solid rgba(201,168,76,0.3);
            border-left: 3px solid var(--gold);
            padding: 1rem 1.2rem;
            border-radius: 3px;
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .leaks .label {
            font-size: .65rem;
            letter-spacing: .25em;
            color: var(--gold);
            text-transform: uppercase;
            margin-bottom: .6rem;
            opacity: .8;
        }

        .leaks a {
            display: inline-block;
            color: var(--gold);
            text-decoration: none;
            font-size: .85rem;
            margin-right: 1rem;
            border-bottom: 1px dashed rgba(201,168,76,0.4);
            transition: border-color .2s, color .2s;
        }

        .leaks a:hover {
            color: #fff;
            border-color: #fff;
        }

        /* ── Form hint ── */
        .hint-box {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 3px;
            padding: 1rem 1.2rem;
            text-align: left;
            font-size: .78rem;
            line-height: 1.7;
            color: rgba(240,230,211,0.6);
        }

        .hint-box span { color: var(--gold); }

        code {
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(201,168,76,0.2);
            padding: .1rem .4rem;
            border-radius: 3px;
            font-size: .8rem;
            color: #a8d8a8;
        }

        /* ── Demo form (pour faciliter la soumission depuis le navigateur) ── */
        .demo-form {
            margin-top: 1.5rem;
            text-align: left;
        }

        .demo-form .label {
            font-size: .65rem;
            letter-spacing: .25em;
            color: rgba(201,168,76,0.6);
            text-transform: uppercase;
            margin-bottom: .8rem;
        }

        .demo-form input {
            width: 100%;
            background: rgba(0,0,0,0.5);
            border: 1px solid rgba(201,168,76,0.25);
            color: var(--white);
            padding: .65rem .9rem;
            font-family: 'Share Tech Mono', monospace;
            font-size: .9rem;
            border-radius: 3px;
            margin-bottom: .8rem;
            outline: none;
            transition: border-color .2s;
        }

        .demo-form input:focus { border-color: var(--gold); }

        .demo-form button {
            width: 100%;
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            font-family: 'Cinzel', serif;
            font-size: .85rem;
            letter-spacing: .15em;
            padding: .75rem;
            border-radius: 3px;
            cursor: pointer;
            transition: background .2s, color .2s, box-shadow .2s;
        }

        .demo-form button:hover {
            background: var(--gold);
            color: var(--dark);
            box-shadow: 0 0 20px var(--glow);
        }

        #result {
            margin-top: 1rem;
            padding: .8rem 1rem;
            border-radius: 3px;
            font-size: .85rem;
            display: none;
        }

        #result.success {
            background: rgba(0,255,100,0.08);
            border: 1px solid rgba(0,255,100,0.3);
            color: #7effa0;
            display: block;
        }

        #result.error {
            background: rgba(255,50,50,0.08);
            border: 1px solid rgba(255,50,50,0.25);
            color: #ff8888;
            display: block;
        }

        footer {
            margin-top: 2rem;
            font-size: .65rem;
            color: rgba(240,230,211,0.2);
            letter-spacing: .1em;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="cross-symbol">✝</div>
    <h1>The Divine Alignment</h1>
    <p class="subtitle">CTF Web Challenge · Brute Force &amp; JSON Parsing</p>

    <!-- Fichiers de fuite -->
    <div class="leaks">
        <div class="label">⚠ Fichiers de fuite détectés</div>
        <a href="/users.txt" download>📄 users.txt</a>
        <a href="/passwords.txt" download>🔑 passwords.txt</a>
    </div>

    <div class="card">
        <!-- Indice technique -->
        <div class="hint-box">
            <span>Endpoint :</span> <code>POST /</code><br>
            <span>Content-Type :</span> <code>application/json</code><br>
            <span>Body :</span> <code>{"username":"...","password":"..."}</code><br><br>
            Les formulaires HTML classiques ne sont <strong>pas acceptés</strong>.<br>
            Utilise <code>curl</code>, <code>Python requests</code> ou l'outil ci-dessous.
        </div>

        <!-- Mini form JS qui envoie en JSON -->
        <div class="demo-form">
            <div class="label">Interface de test</div>
            <input type="text"     id="u" placeholder="username" autocomplete="off" />
            <input type="password" id="p" placeholder="password" autocomplete="off" />
            <button onclick="submitJSON()">▶ Envoyer en JSON</button>
            <div id="result"></div>
        </div>
    </div>

    <footer>Made In Heaven &nbsp;·&nbsp; Pucci never reached the new universe.</footer>
</div>

<script>
async function submitJSON() {
    const u   = document.getElementById('u').value.trim();
    const p   = document.getElementById('p').value.trim();
    const res = document.getElementById('result');

    if (!u || !p) {
        res.className = 'error';
        res.textContent = 'Remplis les deux champs.';
        return;
    }

    try {
        const r = await fetch('/', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username: u, password: p })
        });

        const data = await r.json();

        if (r.ok && data.flag) {
            res.className = 'success';
            res.innerHTML = `✝ ${data.message}<br><strong>${data.flag}</strong>`;
        } else {
            res.className = 'error';
            res.textContent = data.error || 'Erreur inconnue.';
        }
    } catch(e) {
        res.className = 'error';
        res.textContent = 'Erreur réseau : ' + e.message;
    }
}

document.addEventListener('keydown', e => {
    if (e.key === 'Enter') submitJSON();
});
</script>
</body>
</html>
