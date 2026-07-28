<?php
// Charger le contenu du fichier XML
$xmlString = file_get_contents('files/pxml.xml');
$xml = new SimpleXMLElement($xmlString);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Paramétrage des coefficients et pourcentages pour le calcul des scores d'admission">
    <title>Paramétrage des Scores - Inscriptions</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        .or-divider {
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin: 10px 0;
            position: relative;
        }
        .or-divider::before, .or-divider::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: var(--card-border);
        }
        .or-divider::before { left: 0; }
        .or-divider::after { right: 0; }
    </style>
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
        <a href="index.php">Espace Inscription</a>
        <a href="parametrage.php" class="active">Paramétrage</a>
        <a href="files/lpdiploma.xml">LP & Options</a>
    </div>
</div>

<div class="container">
    <h1 class="page-title">Configuration des Coefficients</h1>

    <div class="card-glass" style="max-width: 800px; margin: 0 auto;">
        <h2 style="font-size: 1.5rem; margin-top: 0; margin-bottom: 24px; font-weight: 700; background: linear-gradient(135deg, #ffffff 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Formulaire de Paramétrage</h2>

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

        <form action="traitement.php" method="post">
            <div class="form-row">
                <!-- Select Existing -->
                <div class="card-glass" style="background: rgba(255,255,255,0.02); padding: 20px;">
                    <h3 style="font-size: 1.1rem; margin-top: 0; color: #a855f7;">Sélectionner existant</h3>
                    
                    <div class="form-group">
                        <label class="form-label" for="typeDiplomeSelect">Type de Diplôme :</label>
                        <select name="typeDiplomeSelect" id="typeDiplomeSelect" class="form-control-premium">
                            <option value="">-- Choisir un type --</option>
                            <?php
                            $optionsTypeDipl = $xml->xpath('//TYPEDIPL');
                            foreach ($optionsTypeDipl as $typeDipl) {
                                $valeur = (string)$typeDipl['ID_TYPEDP'];
                                $libelle = (string)$typeDipl->LIBELLE;
                                echo '<option value="' . htmlspecialchars($valeur) . '">' . htmlspecialchars($libelle) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="optionDiplomeSelect">Option :</label>
                        <select name="optionDiplomeSelect" id="optionDiplomeSelect" class="form-control-premium">
                            <option value="">-- Choisir une option --</option>
                            <?php
                            $optionsOptions = $xml->xpath('//TYPEDIPL/OPTION');
                            foreach ($optionsOptions as $option) {
                                $valeur = (string)$option['ID_OPTION'];
                                $libelle = (string)$option->LIBELLEOPTION;
                                $idType = (string)$option['ID_TYPEDP'];
                                echo '<option value="' . htmlspecialchars($valeur) . '" class="optionType' . htmlspecialchars($idType) . '">' . htmlspecialchars($libelle) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Create New -->
                <div class="card-glass" style="background: rgba(255,255,255,0.02); padding: 20px;">
                    <h3 style="font-size: 1.1rem; margin-top: 0; color: #6366f1;">Saisir un nouveau (Optionnel)</h3>
                    
                    <div class="form-group">
                        <label class="form-label" for="newTypeDiplome">Nouveau Type de Diplôme :</label>
                        <input type="text" id="newTypeDiplome" name="newTypeDiplome" class="form-control-premium" placeholder="ex: MST, Licence">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="newOption">Nouvelle Option :</label>
                        <input type="text" id="newOption" name="newOption" class="form-control-premium" placeholder="ex: Génie Logiciel">
                    </div>
                </div>
            </div>

            <!-- Parameters -->
            <div class="card-glass" style="background: rgba(255,255,255,0.02); padding: 20px; margin-bottom: 24px;">
                <h3 style="font-size: 1.1rem; margin-top: 0; color: var(--text-primary);">Valeurs de Paramétrage</h3>
                
                <div class="form-row" style="margin-bottom: 0;">
                    <div class="form-group">
                        <label class="form-label" for="coefficient">Coefficient :</label>
                        <input type="number" step="0.01" id="coefficient" name="coefficient" class="form-control-premium" required placeholder="ex: 1.50">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="pourcentage">Pourcentage :</label>
                        <input type="number" step="0.01" min="0" max="1" id="pourcentage" name="pourcentage" class="form-control-premium" required placeholder="ex: 0.60">
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 15px;">
                <a href="index.php" class="btn-premium" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border);">Retour</a>
                <button type="submit" class="btn-premium btn-primary-grad">
                    Enregistrer la Configuration
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('typeDiplomeSelect').addEventListener('change', function() {
    var selectedType = this.value;
    var allOptions = document.querySelectorAll('#optionDiplomeSelect option');
    
    // Hide/show option elements depending on chosen type
    allOptions.forEach(function(option) {
        if (option.value === "") {
            option.style.display = '';
            return;
        }
        if (option.classList.contains('optionType' + selectedType)) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
        }
    });
    
    // Reset option select
    document.getElementById('optionDiplomeSelect').value = "";
});
</script>

</body>
</html>
