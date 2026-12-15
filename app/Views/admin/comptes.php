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
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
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
                            <tr class="ligne">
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