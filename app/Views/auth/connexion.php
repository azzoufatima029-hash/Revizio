<?php
$profil = $profil ?? 'createur';          // 'createur' ou 'admin' (fixé par l'adresse)
$actionForm = $actionForm ?? 'connexion';
$emailSaisi = service('request')->getPost('email') ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Révizio - Connexion</title>
    <style>
        :root { --p:#534AB7; --pl:#EEEDFE; --g:#F1EFE8; --gb:#D3D1C7; --t:#1a1a1a; --ts:#73726c; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:"Segoe UI",Roboto,"DejaVu Sans",Arial,sans-serif; color:var(--t); }
        .page { display:grid; grid-template-columns:43% 57%; min-height:100vh; }

        /* Panneau violet */
        .gauche { background:var(--p); position:relative; overflow:hidden; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:40px; }
        .logo { position:absolute; top:34px; left:56px; color:#fff; font-size:34px; font-weight:700; text-decoration:none; }
        .retour { position:absolute; top:18px; left:20px; color:#fff; font-size:24px; text-decoration:none; }
        .symbole { position:absolute; color:#fff; opacity:.2; font-weight:700; font-family:Georgia,serif; animation:flotte 6s ease-in-out infinite; }
        .s1 { top:22%; left:9%; font-size:64px; }
        .s2 { bottom:24%; right:10%; font-size:76px; font-style:italic; animation-delay:1.5s; }
        .s3 { bottom:6%; left:12%; font-size:84px; font-style:italic; animation-delay:3s; }
        .mascotte { width:min(380px,70%); animation:flotte 4s ease-in-out infinite; }
        .bulle { background:#fff; border-radius:18px; padding:20px 26px; margin-top:30px; max-width:480px; width:100%; position:relative; animation:apparition .7s ease .3s both; }
        .bulle::before { content:""; position:absolute; top:-9px; left:50%; width:18px; height:18px; background:#fff; transform:translateX(-50%) rotate(45deg); }
        .bulle b { display:block; color:var(--p); margin-bottom:4px; }
        .bulle span { color:#3d3d3a; font-size:19px; line-height:1.4; }

        /* Formulaire */
        .droite { display:flex; align-items:center; justify-content:center; padding:40px; background:#fff; }
        .form { width:100%; max-width:600px; animation:apparition .6s ease both; }
        h1 { text-align:center; font-size:40px; margin:0 0 6px; }
        .sous { text-align:center; color:var(--ts); font-size:19px; margin:0 0 22px; }

        .onglets { display:flex; background:var(--g); border-radius:10px; padding:5px; gap:4px; margin-bottom:20px; }
        .onglet { flex:1; border:0; background:transparent; padding:11px 0; border-radius:8px; font-size:16px; color:var(--ts); cursor:pointer; transition:background .2s, color .2s, box-shadow .2s; font-family:inherit; }
        .onglet:hover:not(:disabled):not(.actif) { color:var(--t); }
        .onglet.actif { background:#fff; color:var(--t); font-weight:700; box-shadow:0 1px 4px rgba(0,0,0,.12); }
        .onglet:disabled { cursor:not-allowed; opacity:.55; }

        .sociaux { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:18px; }
        .social { border:1.5px solid var(--gb); background:#fff; border-radius:12px; padding:16px 0; font-size:16px; color:var(--ts); font-family:inherit; opacity:.7; cursor:not-allowed; }
        .ou { display:flex; align-items:center; gap:14px; color:#888780; font-size:15px; margin-bottom:20px; }
        .ou::before, .ou::after { content:""; flex:1; border-top:1.5px solid var(--gb); }

        label { display:block; color:var(--ts); font-size:16px; margin-bottom:6px; }
        .ligne-mdp { display:flex; justify-content:space-between; align-items:baseline; }
        .ligne-mdp a { color:var(--p); font-size:15px; text-decoration:none; }
        input[type=email], input[type=password] { width:100%; background:var(--g); border:1.5px solid var(--gb); border-radius:10px; padding:16px 18px; font-size:17px; margin-bottom:18px; font-family:inherit; transition:border-color .2s, box-shadow .2s; }
        input:focus { outline:none; border-color:var(--p); box-shadow:0 0 0 3px rgba(83,74,183,.15); }
        .valider { width:100%; background:var(--p); color:#fff; border:0; border-radius:12px; padding:18px; font-size:19px; font-weight:700; cursor:pointer; margin-top:8px; transition:background .2s, transform .2s, box-shadow .2s; font-family:inherit; }
        .valider:hover { background:#403890; transform:translateY(-2px); box-shadow:0 8px 18px rgba(83,74,183,.3); }
        .alerte { border-radius:10px; padding:12px 16px; margin-bottom:16px; font-size:15px; }
        .alerte.rouge { background:#FBE9E7; color:#8a2c1a; }
        .alerte.verte { background:#E1F5EE; color:#0d3d31; }

        @keyframes flotte { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-12px); } }
        @keyframes apparition { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }
        @media (max-width:900px) { .page { grid-template-columns:1fr; } .gauche { display:none; } }
    </style>
</head>
<body>
<div class="page">
    <div class="gauche">
        <a class="retour" href="<?= site_url('cours') ?>" title="Retour aux cours">&#8592;</a>
        <a class="logo" href="<?= site_url('cours') ?>">Révizio</a>
        <span class="symbole s1">x²</span>
        <span class="symbole s2">π</span>
        <span class="symbole s3">&#8747;</span>

        <svg class="mascotte" viewBox="0 0 200 190" aria-hidden="true">
            <ellipse cx="100" cy="110" rx="78" ry="70" fill="#FAC775"/>
            <path d="M40 70 Q55 20 85 55 Z" fill="#EF9F27"/>
            <path d="M160 70 Q145 20 115 55 Z" fill="#EF9F27"/>
            <circle cx="68" cy="100" r="30" fill="#fff"/>
            <circle cx="132" cy="100" r="30" fill="#fff"/>
            <circle cx="72" cy="104" r="13" fill="#26215C"/>
            <circle cx="128" cy="104" r="13" fill="#26215C"/>
            <circle cx="76" cy="99" r="4" fill="#fff"/>
            <circle cx="132" cy="99" r="4" fill="#fff"/>
            <path d="M94 118 L106 118 L100 130 Z" fill="#854F0B"/>
            <path d="M80 148 Q100 160 120 148" fill="none" stroke="#633806" stroke-width="3" stroke-linecap="round"/>
        </svg>

        <div class="bulle">
            <b>Révizio</b>
            <span>Content de te revoir. Ta prochaine séance t'attend.</span>
        </div>
    </div>

    <div class="droite">
        <div class="form">
            <h1>Connexion</h1>
            <p class="sous"><?= $profil === 'admin' ? 'Espace administration' : 'Content de te revoir !' ?></p>

            <?php if (session()->getFlashdata('succes')): ?>
                <div class="alerte verte"><?= esc(session()->getFlashdata('succes')) ?></div>
            <?php endif; ?>
            <?php if (isset($validation)): ?>
                <div class="alerte rouge"><?= $validation->listErrors() ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alerte rouge"><?= esc($error) ?></div>
            <?php endif; ?>

            <?= form_open($actionForm) ?>
                <?php if ($profil !== 'admin'): ?>
                    <div class="onglets">
                        <button type="button" class="onglet" disabled title="Bientôt disponible">Élève</button>
                        <button type="button" class="onglet actif">Prof</button>
                    </div>

                    <div class="sociaux">
                        <button type="button" class="social" disabled>Google</button>
                        <button type="button" class="social" disabled>Facebook</button>
                        <button type="button" class="social" disabled>Apple</button>
                    </div>
                    <div class="ou">ou</div>
                <?php endif; ?>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Ex. vous@exemple.com" value="<?= esc($emailSaisi) ?>" required>

                <div class="ligne-mdp">
                    <label for="mot_de_passe">Mot de passe</label>
                    <a href="#">Mot de passe oublié ?</a>
                </div>
                <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Votre mot de passe" required>

                <button type="submit" class="valider">Se connecter</button>
            <?= form_close() ?>
        </div>
    </div>
</div>

</body>
</html>