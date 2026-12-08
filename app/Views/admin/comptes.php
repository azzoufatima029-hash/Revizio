<?php
// Initiales d'un nom (ex. "Marc Bernard" -> "MB")
$initiales = function (string $nom): string {
    $mots = preg_split('/\s+/', trim($nom));
    return mb_strtoupper(mb_substr($mots[0] ?? '', 0, 1) . (isset($mots[1]) ? mb_substr($mots[1], 0, 1) : ''));
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Révizio - Comptes enseignants</title>
    <style>
        :root { --p:#534AB7; --pl:#EEEDFE; --g:#F1EFE8; --gb:#D3D1C7; --t:#1a1a1a; --ts:#73726c; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:"Segoe UI",Roboto,"DejaVu Sans",Arial,sans-serif; color:var(--t); background:#fff; }

        nav { height:86px; display:flex; align-items:center; justify-content:space-between; padding:0 56px; border-bottom:1px solid var(--gb); }
        .gauche { display:flex; align-items:center; }
        .logo { color:var(--p); font-size:26px; font-weight:700; margin-right:50px; }
        .lien { color:var(--t); font-weight:700; font-size:17px; padding:30px 0; border-bottom:3px solid var(--p); }
        .droite { display:flex; align-items:center; gap:14px; }
        .badge { background:var(--pl); color:var(--p); font-weight:700; font-size:14px; padding:6px 16px; border-radius:16px; }
        .avatar { width:48px; height:48px; border-radius:50%; background:var(--pl); color:var(--p); font-weight:700; display:flex; align-items:center; justify-content:center; }
        .deco { color:var(--ts); font-size:15px; text-decoration:none; }
        .deco:hover { color:var(--p); }

        main { padding:40px 56px; }
        h1 { font-size:28px; margin:0 0 24px; animation:apparition .5s ease both; }
        .grille { display:grid; grid-template-columns:1.7fr 1fr; gap:24px; align-items:start; }

        .carte { border:1.5px solid var(--gb); border-radius:18px; padding:26px; background:#fff; animation:apparition .6s ease both; }
        .formulaire { background:var(--g); border:0; animation-delay:.15s; }
        .carte h2 { margin:0 0 20px; font-size:20px; }
        table { width:100%; border-collapse:collapse; }
        th { text-align:left; font-size:13px; color:var(--ts); letter-spacing:.05em; padding:0 8px 12px; border-bottom:1.5px solid var(--gb); }
        td { padding:16px 8px; border-bottom:1px solid var(--gb); vertical-align:middle; }
        tr.ligne { animation:apparition .5s ease both; transition:background .2s; }
        tr.ligne:hover { background:var(--g); }
        .nom { display:flex; align-items:center; gap:14px; font-weight:700; }
        .ini { width:44px; height:44px; border-radius:50%; background:var(--pl); color:var(--p); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:15px; }
        .mail { color:var(--ts); font-size:15px; }
        .pastille { background:var(--pl); color:var(--p); font-weight:700; font-size:13px; padding:5px 14px; border-radius:14px; }
        .pastille.actif { background:#E1F5EE; color:#1E8A6E; }
        .pastille.invite { background:#FAEEDA; color:#BA7517; }
        .code { font-size:13px; color:var(--ts); margin-top:6px; font-family:monospace; }
        .vide { color:var(--ts); padding:10px 0; }

        label { display:block; color:var(--ts); font-size:15px; margin-bottom:6px; }
        input, select { width:100%; background:#fff; border:1.5px solid var(--gb); border-radius:10px; padding:14px 16px; font-size:16px; margin-bottom:16px; font-family:inherit; transition:border-color .2s, box-shadow .2s; }
        input:focus, select:focus { outline:none; border-color:var(--p); box-shadow:0 0 0 3px rgba(83,74,183,.15); }
        .valider { width:100%; background:var(--p); color:#fff; border:0; border-radius:12px; padding:16px; font-size:18px; font-weight:700; cursor:pointer; font-family:inherit; transition:background .2s, transform .2s, box-shadow .2s; }
        .valider:hover { background:#403890; transform:translateY(-2px); box-shadow:0 8px 18px rgba(83,74,183,.3); }
        .note { color:var(--ts); font-size:14px; text-align:center; margin:14px 0 0; }
        .alerte { border-radius:10px; padding:12px 16px; margin-bottom:16px; font-size:15px; }
        .alerte.rouge { background:#FBE9E7; color:#8a2c1a; }
        .alerte.verte { background:#E1F5EE; color:#0d3d31; }
        .alerte ul { margin:0; padding-left:18px; }

        @keyframes apparition { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:none; } }
        @media (max-width:1000px) { .grille { grid-template-columns:1fr; } nav, main { padding-left:20px; padding-right:20px; } }
    </style>
</head>
<body>
    <nav>
        <div class="gauche">
            <span class="logo">Révizio</span>
            <span class="lien">Comptes enseignants</span>
        </div>
        <div class="droite">
            <span class="badge">Admin</span>
            <div class="avatar"><?= esc($initiales(session()->get('nom') ?? 'Admin')) ?></div>
            <a class="deco" href="<?= site_url('deconnexion') ?>">Se déconnecter</a>
        </div>
    </nav>

    <main>
        <h1>Comptes enseignants</h1>

        <div class="grille">
            <div class="carte">
                <h2>Enseignants</h2>
                <table>
                    <thead>
                        <tr><th>NOM</th><th>EMAIL</th><th>MATIÈRE</th><th>STATUT</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($createurs as $i => $c): ?>
                            <tr class="ligne" style="animation-delay: <?= $i * 0.06 ?>s">
                                <td><div class="nom"><span class="ini"><?= esc($initiales($c['nom'])) ?></span><?= esc($c['nom']) ?></div></td>
                                <td class="mail"><?= esc($c['email']) ?></td>
                                <td><span class="pastille"><?= esc($c['matiere'] ?? '—') ?></span></td>
                                <td>
                                    <?php if ($c['statut'] === 'actif'): ?>
                                        <span class="pastille actif">ACTIF</span>
                                    <?php else: ?>
                                        <span class="pastille invite">INVITÉ</span>
                                        <div class="code">Code : <?= esc($c['code_invitation']) ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (empty($createurs)): ?>
                    <p class="vide">Aucun compte enseignant pour le moment.</p>
                <?php endif; ?>
            </div>

            <div class="carte formulaire">
                <h2>Inviter un enseignant</h2>

                <?php if (session()->getFlashdata('succes')): ?>
                    <div class="alerte verte"><?= esc(session()->getFlashdata('succes')) ?></div>
                <?php endif; ?>
                <?php $erreurs = service('validation')->getErrors(); ?>
                <?php if (! empty($erreurs)): ?>
                    <div class="alerte rouge"><ul><?php foreach ($erreurs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>

                <?= form_open('admin/comptes') ?>
                    <label for="nom">Nom complet</label>
                    <input type="text" name="nom" id="nom" placeholder="Ex. Sophie Martin" value="<?= esc(service('request')->getPost('nom') ?? '') ?>">

                    <label for="email">Email professionnel</label>
                    <input type="email" name="email" id="email" placeholder="Ex. nom@revizio.fr" value="<?= esc(service('request')->getPost('email') ?? '') ?>">

                    <label for="matiere">Matière enseignée</label>
                    <select name="matiere" id="matiere">
                        <option value="">Choisir une matière</option>
                        <?php foreach ($matieres as $m): ?>
                            <option value="<?= esc($m['id']) ?>" <?= (service('request')->getPost('matiere') === $m['id']) ? 'selected' : '' ?>><?= esc($m['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="valider">Inviter l'enseignant</button>
                <?= form_close() ?>
                <p class="note">Le code d'invitation s'affiche après l'envoi : communique-le à l'enseignant.</p>
            </div>
        </div>
    </main>
</body>
</html>