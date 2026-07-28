<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gestion d'inscriptions et de candidatures de Licence Professionnelle (LPS)">
    <title>Gestion des Inscriptions - Candidats</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">
    <div class="navbar-brand">
        <img src="files/logo.png" alt="Logo" class="logo-img" onerror="this.style.display='none'">
        <span>LPS Inscriptions</span>
    </div>
    <div class="navbar-links">
        <a href="files/result.xml">Diplômes Candidats</a>
        <a href="files/pxml.xml">Candidatures & Responsables</a>
        <a href="." class="active">Espace Inscription</a>
        <a href="parametrage.php">Paramétrage</a>
        <a href="files/lpdiploma.xml">LP & Options</a>
    </div>
</div>

<div class="container">
    <h1 class="page-title">Les Candidats Enregistrés</h1>
    
    <div class="card-glass">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <p style="color: var(--text-secondary); margin: 0;">Liste de tous les candidats enregistrés dans la base de données principale (pxml.xml).</p>
            <button onclick="openModal('addnew')" class="btn-premium btn-primary-grad">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 4px;">
                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                </svg>
                Nouveau Candidat
            </button>
        </div>

        <?php 
            session_start();
            if (isset($_SESSION['message'])) {
                ?>
                <div class="alert-premium">
                    <?php echo htmlspecialchars($_SESSION['message']); ?>
                </div>
                <?php
                unset($_SESSION['message']);
            }
        ?>

        <?php
        // Load pxml.xml as database source of truth
        $xmlFile = 'files/pxml.xml';
        $file = null;
        $langMap = [];

        if (file_exists($xmlFile)) {
            $file = simplexml_load_file($xmlFile);
            if ($file) {
                // Populate language mapping table
                if (isset($file->LANGUE)) {
                    foreach ($file->LANGUE as $lang) {
                        $langMap[(string)$lang['IDLANG']] = strtoupper((string)$lang['codL']);
                    }
                }
            }
        }
        ?>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Date Nais.</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Langue</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($file && isset($file->CANDIDAT)) {
                        foreach ($file->CANDIDAT as $row) {
                            $idLang = (string)$row['IDLANG'];
                            $langCode = isset($langMap[$idLang]) ? $langMap[$idLang] : 'FR';
                            
                            $dateNais = isset($row->DATE_NAIS) ? (string)$row->DATE_NAIS : '-';
                            $adresse = isset($row->ADRESSE) ? (string)$row->ADRESSE : '-';
                            $numTele = (isset($row->NUM_TELE) && !empty((string)$row->NUM_TELE)) ? (string)$row->NUM_TELE : '-';
                            ?>
                            <tr>
                                <td><strong>#<?php echo htmlspecialchars($row['IDENTIFIANT']); ?></strong></td>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-primary);">
                                        <?php echo htmlspecialchars($row->NOM . ' ' . $row->PRENOM); ?>
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--text-secondary);">
                                        CIN: <?php echo htmlspecialchars($row['CIN']); ?> | CNE: <?php echo htmlspecialchars($row['CNE']); ?>
                                    </div>
                                </td>
                                <td><span style="color: var(--text-secondary);"><?php echo htmlspecialchars($row->EMAIL); ?></span></td>
                                <td><?php echo htmlspecialchars($dateNais); ?></td>
                                <td><span style="font-size: 0.85rem;"><?php echo htmlspecialchars($adresse); ?></span></td>
                                <td><span style="font-family: monospace; font-size: 0.85rem;"><?php echo htmlspecialchars($numTele); ?></span></td>
                                <td>
                                    <span style="font-size: 0.75rem; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); padding: 2px 6px; border-radius: 4px; color: #a5b4fc; font-weight: 600;">
                                        <?php echo htmlspecialchars($langCode); ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div class="actions-cell" style="justify-content: flex-end;">
                                        <button onclick="openModal('edit_<?php echo $row['IDENTIFIANT']; ?>')" class="btn-premium btn-success-grad" style="padding: 6px 12px; font-size: 0.8rem;">
                                            Modifier
                                        </button>
                                        <button onclick="openModal('delete_<?php echo $row['IDENTIFIANT']; ?>')" class="btn-premium btn-danger-grad" style="padding: 6px 12px; font-size: 0.8rem;">
                                            Supprimer
                                        </button>
                                    </div>
                                </td>
                                <?php include('edit_delete_modal.php'); ?>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding: 30px; color: var(--text-secondary);">
                                Aucun candidat enregistré dans pxml.xml ou fichier introuvable.
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('add_modal.php'); ?>

<script>
    // Premium JavaScript Modal Management
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
            // Force redraw for animation transition
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('active');
            // Wait for transitions to finish before hiding
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }
    }

    // Close modal when clicking on overlay background
    window.onclick = function(event) {
        if (event.target.classList.contains('modal-overlay')) {
            closeModal(event.target.id);
        }
    }
</script>
</body>
</html>