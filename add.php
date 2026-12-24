<?php
session_start();

if (isset($_POST['add'])) {
    $xmlFile = 'files/pxml.xml';
    if (!file_exists($xmlFile)) {
        $_SESSION['message'] = 'Base de données pxml.xml introuvable';
        header('Location: index.php');
        exit;
    }

    // 1. Charger le fichier XML
    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    if (!$dom->load($xmlFile)) {
        $_SESSION['message'] = 'Erreur lors du chargement de la base de données XML.';
        header('Location: index.php');
        exit;
    }

    $root = $dom->documentElement;

    // 2. Extraire et nettoyer les entrées
    $nom = strtoupper(trim($_POST['NOM']));
    $prenom = trim($_POST['PRENOM']);
    $email = strtolower(trim($_POST['EMAIL']));
    $mdp = trim($_POST['MDP']);
    $cin = strtoupper(trim($_POST['CIN']));
    $cne = strtoupper(trim($_POST['CNE']));
    $apogee = intval($_POST['APOGEE']);
    $idLang = isset($_POST['IDLANG']) ? intval($_POST['IDLANG']) : 96; // 96 = FR par défaut
    $dateNais = isset($_POST['DATE_NAIS']) ? trim($_POST['DATE_NAIS']) : '';
    $adresse = isset($_POST['ADRESSE']) ? trim($_POST['ADRESSE']) : '';
    $numTele = isset($_POST['NUM_TELE']) ? trim($_POST['NUM_TELE']) : '';

    // 3. Validation de base côté serveur
    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp) || empty($cin) || empty($cne) || empty($apogee)) {
        $_SESSION['message'] = 'Tous les champs requis doivent être remplis.';
        header('Location: index.php');
        exit;
    }

    if (strlen($mdp) < 5 || strlen($mdp) > 8) {
        $_SESSION['message'] = 'Le mot de passe doit comporter entre 5 et 8 caractères.';
        header('Location: index.php');
        exit;
    }

    // 4. Vérifier l'unicité (Email, CIN, CNE, Apogée)
    $xpath = new DOMXPath($dom);
    
    $existingEmail = $xpath->query("//CANDIDAT[EMAIL='$email']");
    if ($existingEmail->length > 0) {
        $_SESSION['message'] = 'Erreur : Cet email est déjà enregistré.';
        header('Location: index.php');
        exit;
    }

    $existingCin = $xpath->query("//CANDIDAT[@CIN='$cin']");
    if ($existingCin->length > 0) {
        $_SESSION['message'] = 'Erreur : Ce numéro CIN est déjà enregistré.';
        header('Location: index.php');
        exit;
    }

    $existingCne = $xpath->query("//CANDIDAT[@CNE='$cne']");
    if ($existingCne->length > 0) {
        $_SESSION['message'] = 'Erreur : Ce code CNE est déjà enregistré.';
        header('Location: index.php');
        exit;
    }

    // 5. Générer un identifiant unique (IDENTIFIANT max + 1)
    $maxId = 0;
    // Les candidats et les utilisateurs partagent la même numérotation dans le schéma XSD.
    $candidats = $xpath->query('//CANDIDAT | //USER');
    foreach ($candidats as $candidat) {
        $id = intval($candidat->getAttribute('IDENTIFIANT'));
        if ($id > $maxId) {
            $maxId = $id;
        }
    }
    $newId = $maxId + 1;

    // 6. Créer le nouvel élément CANDIDAT
    $newCandidat = $dom->createElement('CANDIDAT');
    $newCandidat->setAttribute('IDENTIFIANT', (string)$newId);
    $newCandidat->setAttribute('CIN', $cin);
    $newCandidat->setAttribute('CNE', $cne);
    $newCandidat->setAttribute('APOGEE', (string)$apogee);
    $newCandidat->setAttribute('IDLANG', (string)$idLang);

    // Ajouter les enfants dans l'ordre strict requis par le schéma XSD
    $newCandidat->appendChild($dom->createElement('NOM', $nom));
    $newCandidat->appendChild($dom->createElement('PRENOM', $prenom));
    $newCandidat->appendChild($dom->createElement('EMAIL', $email));
    $newCandidat->appendChild($dom->createElement('MDP', $mdp));
    
    if (!empty($dateNais)) {
        $newCandidat->appendChild($dom->createElement('DATE_NAIS', $dateNais));
    }
    if (!empty($adresse)) {
        $newCandidat->appendChild($dom->createElement('ADRESSE', $adresse));
    }
    if (!empty($numTele)) {
        $newCandidat->appendChild($dom->createElement('NUM_TELE', $numTele));
    }

    // Ajouter le candidat au document
    $root->appendChild($newCandidat);

    // 7. Trier les éléments enfants de la racine par ordre de schéma XSD
    $tagOrder = [
        'CONDIDATURE' => 0,
        'ANN_UNIV' => 1,
        'PARAMETRAGE' => 2,
        'SERIE_BAC' => 3,
        'TYPEDIPL' => 4,
        'REGION' => 5,
        'ETABLISEMENT' => 6,
        'PERIODE' => 7,
        'ROLE' => 8,
        'AUTHORISATION' => 9,
        'PERMISSIONS' => 10,
        'USER' => 11,
        'CANDIDAT' => 12,
        'DEPATEMENT' => 13,
        'LP_ANN_UNI' => 14,
        'ACCEPTE' => 15,
        'DIVISER' => 16,
        'LANGUE' => 17,
        'USER_PERM' => 18,
        'BAC_2' => 19,
        'BAC' => 20
    ];

    $children = [];
    foreach ($root->childNodes as $child) {
        if ($child->nodeType === XML_ELEMENT_NODE) {
            $children[] = $child;
        }
    }

    usort($children, function ($a, $b) use ($tagOrder) {
        $orderA = isset($tagOrder[$a->nodeName]) ? $tagOrder[$a->nodeName] : 999;
        $orderB = isset($tagOrder[$b->nodeName]) ? $tagOrder[$b->nodeName] : 999;
        return $orderA - $orderB;
    });

    // Vider la racine
    while ($root->hasChildNodes()) {
        $root->removeChild($root->firstChild);
    }

    // Ré-insérer les nœuds triés
    foreach ($children as $child) {
        $root->appendChild($child);
    }

    // 8. Validation XSD stricte
    libxml_use_internal_errors(true);
    if (!$dom->schemaValidate('files/xsdd.xsd')) {
        $errors = libxml_get_errors();
        $errorMsg = "Échec de validation du schéma XSD : ";
        foreach ($errors as $error) {
            $errorMsg .= trim($error->message) . " ";
        }
        libxml_clear_errors();
        $_SESSION['message'] = $errorMsg;
        header('Location: index.php');
        exit;
    }

    // 9. Enregistrer la base de données
    if ($dom->save($xmlFile)) {
        $_SESSION['message'] = 'Candidat enregistré et validé par le schéma XSD avec succès !';
    } else {
        $_SESSION['message'] = 'Erreur lors de la sauvegarde du fichier XML.';
    }
    header('Location: index.php');
    exit;

} else {
    $_SESSION['message'] = 'Formulaire d\'ajout non soumis.';
    header('Location: index.php');
    exit;
}
?>
