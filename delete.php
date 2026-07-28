<?php
session_start();

if (isset($_GET['IDENTIFIANT'])) {
    $id = intval($_GET['IDENTIFIANT']);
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
    $xpath = new DOMXPath($dom);

    // 2. Trouver et supprimer le candidat
    $candidatNodes = $xpath->query("//CANDIDAT[@IDENTIFIANT='$id']");
    if ($candidatNodes->length === 0) {
        $_SESSION['message'] = 'Candidat introuvable.';
        header('Location: index.php');
        exit;
    }

    $candidat = $candidatNodes->item(0);
    $root->removeChild($candidat);

    // 3. Suppression en cascade des liaisons (Intégrité Référentielle)
    // a. Supprimer les candidatures associées
    $candidatureNodes = $xpath->query("//CONDIDATURE[@IDENTIFIANT='$id']");
    foreach ($candidatureNodes as $node) {
        $root->removeChild($node);
    }

    // b. Supprimer les diplômes BAC associés
    $bacNodes = $xpath->query("//BAC[@IDENTIFIANT='$id']");
    foreach ($bacNodes as $node) {
        $root->removeChild($node);
    }

    // c. Supprimer les diplômes BAC_2 associés
    $bac2Nodes = $xpath->query("//BAC_2[@IDENTIFIANT='$id']");
    foreach ($bac2Nodes as $node) {
        $root->removeChild($node);
    }

    // d. Supprimer les permissions d'utilisateur associées s'il y en a
    $userPermNodes = $xpath->query("//USER_PERM[@IDENTIFIANT='$id']");
    foreach ($userPermNodes as $node) {
        $root->removeChild($node);
    }

    // 4. Trier les nœuds restants selon la séquence du schéma XSD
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

    // 5. Validation XSD du document final
    libxml_use_internal_errors(true);
    if (!$dom->schemaValidate('files/xsdd.xsd')) {
        $errors = libxml_get_errors();
        $errorMsg = "Échec de validation XSD après suppression : ";
        foreach ($errors as $error) {
            $errorMsg .= trim($error->message) . " ";
        }
        libxml_clear_errors();
        $_SESSION['message'] = $errorMsg;
        header('Location: index.php');
        exit;
    }

    // 6. Enregistrer les modifications
    if ($dom->save($xmlFile)) {
        $_SESSION['message'] = 'Candidat et ses données associées (candidatures, diplômes) supprimés avec succès !';
    } else {
        $_SESSION['message'] = 'Erreur lors de la mise à jour de la base de données XML.';
    }

} else {
    $_SESSION['message'] = 'Identifiant du candidat manquant.';
}

header('Location: index.php');
exit;
?>
