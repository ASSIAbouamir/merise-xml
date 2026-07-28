<?php
session_start();

if (isset($_POST['edit'])) {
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
    $id = intval($_POST['IDENTIFIANT']);
    $nom = strtoupper(trim($_POST['NOM']));
    $prenom = trim($_POST['PRENOM']);
    $email = strtolower(trim($_POST['EMAIL']));
    $mdp = trim($_POST['MDP']);
    $idLang = isset($_POST['IDLANG']) ? intval($_POST['IDLANG']) : 96;
    $dateNais = isset($_POST['DATE_NAIS']) ? trim($_POST['DATE_NAIS']) : '';
    $adresse = isset($_POST['ADRESSE']) ? trim($_POST['ADRESSE']) : '';
    $numTele = isset($_POST['NUM_TELE']) ? trim($_POST['NUM_TELE']) : '';

    // 3. Validation de base côté serveur
    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
        $_SESSION['message'] = 'Tous les champs requis doivent être remplis.';
        header('Location: index.php');
        exit;
    }

    if (strlen($mdp) < 5 || strlen($mdp) > 8) {
        $_SESSION['message'] = 'Le mot de passe doit comporter entre 5 et 8 caractères.';
        header('Location: index.php');
        exit;
    }

    // 4. Vérifier l'unicité de l'email (en excluant le candidat lui-même)
    $xpath = new DOMXPath($dom);
    $existingEmail = $xpath->query("//CANDIDAT[EMAIL='$email' and @IDENTIFIANT!='$id']");
    if ($existingEmail->length > 0) {
        $_SESSION['message'] = 'Erreur : Cet email est déjà enregistré par un autre candidat.';
        header('Location: index.php');
        exit;
    }

    // 5. Trouver le candidat à mettre à jour
    $candidatNodes = $xpath->query("//CANDIDAT[@IDENTIFIANT='$id']");
    if ($candidatNodes->length === 0) {
        $_SESSION['message'] = 'Erreur : Candidat introuvable.';
        header('Location: index.php');
        exit;
    }

    $candidatNode = $candidatNodes->item(0);

    // Mettre à jour l'attribut de langue
    $candidatNode->setAttribute('IDLANG', (string)$idLang);

    // Extraire l'élément DOSSIER s'il existe déjà
    $dossierNode = null;
    $dossierNodes = $candidatNode->getElementsByTagName('DOSSIER');
    if ($dossierNodes->length > 0) {
        $dossierNode = $dossierNodes->item(0)->cloneNode(true);
    }

    // Vider les anciens éléments enfants
    while ($candidatNode->hasChildNodes()) {
        $candidatNode->removeChild($candidatNode->firstChild);
    }

    // Ré-injecter les enfants dans l'ordre strict requis par la séquence du schéma XSD
    $candidatNode->appendChild($dom->createElement('NOM', $nom));
    $candidatNode->appendChild($dom->createElement('PRENOM', $prenom));
    $candidatNode->appendChild($dom->createElement('EMAIL', $email));
    $candidatNode->appendChild($dom->createElement('MDP', $mdp));

    if (!empty($dateNais)) {
        $candidatNode->appendChild($dom->createElement('DATE_NAIS', $dateNais));
    }
    if (!empty($adresse)) {
        $candidatNode->appendChild($dom->createElement('ADRESSE', $adresse));
    }
    if (!empty($numTele)) {
        $candidatNode->appendChild($dom->createElement('NUM_TELE', $numTele));
    }
    if ($dossierNode) {
        $candidatNode->appendChild($dossierNode);
    }

    // 6. Trier les éléments enfants de la racine par précaution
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

    while ($root->hasChildNodes()) {
        $root->removeChild($root->firstChild);
    }

    foreach ($children as $child) {
        $root->appendChild($child);
    }

    // 7. Validation XSD
    libxml_use_internal_errors(true);
    if (!$dom->schemaValidate('files/xsdd.xsd')) {
        $errors = libxml_get_errors();
        $errorMsg = "Échec de validation XSD lors de la modification : ";
        foreach ($errors as $error) {
            $errorMsg .= trim($error->message) . " ";
        }
        libxml_clear_errors();
        $_SESSION['message'] = $errorMsg;
        header('Location: index.php');
        exit;
    }

    // 8. Enregistrer les modifications
    if ($dom->save($xmlFile)) {
        $_SESSION['message'] = 'Candidat mis à jour et validé par le schéma XSD avec succès !';
    } else {
        $_SESSION['message'] = 'Erreur lors de la sauvegarde du fichier XML.';
    }
    header('Location: index.php');
    exit;

} else {
    $_SESSION['message'] = 'Formulaire de modification non soumis.';
    header('Location: index.php');
    exit;
}
?>
