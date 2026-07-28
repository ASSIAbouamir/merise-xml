<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Load pxml.xml
    $xmlFile = 'files/pxml.xml';
    if (!file_exists($xmlFile)) {
        $_SESSION['message'] = 'Fichier pxml.xml introuvable';
        header('Location: parametrage.php');
        exit;
    }

    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    if (!$dom->load($xmlFile)) {
        $_SESSION['message'] = 'Erreur lors du chargement de pxml.xml';
        header('Location: parametrage.php');
        exit;
    }

    $root = $dom->documentElement;

    // Get input values
    $coeff = isset($_POST['coefficient']) ? floatval($_POST['coefficient']) : 1.0;
    $pourcentage = isset($_POST['pourcentage']) ? floatval($_POST['pourcentage']) : 0.5;

    // Determine typeDiplome and option
    $idTypeDipl = '';
    $idOption = '';

    // If new type/option are provided, we can add them to XML, otherwise use select values
    if (!empty($_POST['newTypeDiplome'])) {
        // Generate new ID_TYPEDP
        $maxTypeDiplId = 100; // default start
        $typeDiplNodes = $dom->getElementsByTagName('TYPEDIPL');
        foreach ($typeDiplNodes as $node) {
            $id = intval($node->getAttribute('ID_TYPEDP'));
            if ($id > $maxTypeDiplId) {
                $maxTypeDiplId = $id;
            }
        }
        $idTypeDipl = (string)($maxTypeDiplId + 1);

        // Create new TYPEDIPL element
        $newTypeNode = $dom->createElement('TYPEDIPL');
        $newTypeNode->setAttribute('ID_TYPEDP', $idTypeDipl);
        $newTypeNode->appendChild($dom->createElement('LIBELLE', $_POST['newTypeDiplome']));
        $root->appendChild($newTypeNode);
    } else {
        $idTypeDipl = isset($_POST['typeDiplomeSelect']) ? $_POST['typeDiplomeSelect'] : '';
    }

    if (!empty($_POST['newOption'])) {
        // Generate new ID_OPTION
        $maxOptionId = 800; // default start
        $optionNodes = $dom->getElementsByTagName('OPTION');
        foreach ($optionNodes as $node) {
            $id = intval($node->getAttribute('ID_OPTION'));
            if ($id > $maxOptionId) {
                $maxOptionId = $id;
            }
        }
        $idOption = (string)($maxOptionId + 1);

        // Add option to the selected/new TYPEDIPL
        $typeDiplNode = null;
        $typeDiplNodes = $dom->getElementsByTagName('TYPEDIPL');
        foreach ($typeDiplNodes as $node) {
            if ($node->getAttribute('ID_TYPEDP') === $idTypeDipl) {
                $typeDiplNode = $node;
                break;
            }
        }

        if ($typeDiplNode) {
            $newOptionNode = $dom->createElement('OPTION');
            $newOptionNode->setAttribute('ID_OPTION', $idOption);
            $newOptionNode->setAttribute('ID_TYPEDP', $idTypeDipl);
            $newOptionNode->appendChild($dom->createElement('LIBELLEOPTION', $_POST['newOption']));
            
            // Insert option inside TYPEDIPL (usually before LIBELLE or just append)
            $typeDiplNode->insertBefore($newOptionNode, $typeDiplNode->firstChild);
        }
    } else {
        $idOption = isset($_POST['optionDiplomeSelect']) ? $_POST['optionDiplomeSelect'] : '';
    }

    // Generate new ID_PARAM
    $maxParamId = 0;
    $paramNodes = $dom->getElementsByTagName('PARAMETRAGE');
    foreach ($paramNodes as $node) {
        $id = intval($node->getAttribute('ID_PARAM'));
        if ($id > $maxParamId) {
            $maxParamId = $id;
        }
    }
    $newParamId = (string)($maxParamId + 1);

    // Create PARAMETRAGE
    $newParamNode = $dom->createElement('PARAMETRAGE');
    $newParamNode->setAttribute('ID_PARAM', $newParamId);
    $newParamNode->appendChild($dom->createElement('POURCENTAGE', sprintf("%.2f", $pourcentage)));
    $newParamNode->appendChild($dom->createElement('COEFF', sprintf("%.2f", $coeff)));
    $root->appendChild($newParamNode);

    // Create ACCEPTE entry if we have valid dipl/option mapping
    if ($idTypeDipl && $idOption) {
        // check if ACCEPTE already exists
        $exists = false;
        $accepteNodes = $dom->getElementsByTagName('ACCEPTE');
        foreach ($accepteNodes as $node) {
            if ($node->getAttribute('ID_TYPEDP') === $idTypeDipl && $node->getAttribute('ID_OPTION') === $idOption) {
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $newAccepte = $dom->createElement('ACCEPTE');
            $newAccepte->setAttribute('IDLP', '16'); // Default to Informatique LP
            $newAccepte->setAttribute('ID_OPTION', $idOption);
            $newAccepte->setAttribute('ID_TYPEDP', $idTypeDipl);
            $root->appendChild($newAccepte);
        }
    }

    // Schema order sorting logic to ensure valid XML Schema validation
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

    // Collect all child elements
    $children = [];
    foreach ($root->childNodes as $child) {
        if ($child->nodeType === XML_ELEMENT_NODE) {
            $children[] = $child;
        }
    }

    // Sort elements based on the tag order
    usort($children, function ($a, $b) use ($tagOrder) {
        $orderA = isset($tagOrder[$a->nodeName]) ? $tagOrder[$a->nodeName] : 999;
        $orderB = isset($tagOrder[$b->nodeName]) ? $tagOrder[$b->nodeName] : 999;
        return $orderA - $orderB;
    });

    // Remove all children
    while ($root->hasChildNodes()) {
        $root->removeChild($root->firstChild);
    }

    // Re-append in sorted order
    foreach ($children as $child) {
        $root->appendChild($child);
    }

    // Save back to pxml.xml
    $dom->save($xmlFile);

    // Also update files/param.xml if it exists to keep in sync
    $paramFile = 'files/param.xml';
    if (file_exists($paramFile)) {
        $paramDom = new DOMDocument();
        $paramDom->preserveWhiteSpace = false;
        $paramDom->formatOutput = true;
        if ($paramDom->load($paramFile)) {
            $pRoot = $paramDom->documentElement;
            
            // Add PARAMETRAGE to param.xml
            $pParam = $paramDom->createElement('PARAMETRAGE');
            $pParam->setAttribute('ID_PARAM', $newParamId);
            $pParam->appendChild($paramDom->createElement('POURCENTAGE', sprintf("%.2f", $pourcentage)));
            $pParam->appendChild($paramDom->createElement('COEFF', sprintf("%.2f", $coeff)));
            $pRoot->appendChild($pParam);

            // Add TYPEDIPL if it's new
            if (!empty($_POST['newTypeDiplome'])) {
                $pType = $paramDom->createElement('TYPEDIPL');
                $pType->setAttribute('ID_TYPEDP', $idTypeDipl);
                $pType->appendChild($paramDom->createElement('LIBELLE', $_POST['newTypeDiplome']));
                if (!empty($_POST['newOption'])) {
                    $pOpt = $paramDom->createElement('OPTION');
                    $pOpt->setAttribute('ID_OPTION', $idOption);
                    $pOpt->setAttribute('ID_TYPEDP', $idTypeDipl);
                    $pOpt->appendChild($paramDom->createElement('LIBELLEOPTION', $_POST['newOption']));
                    $pType->insertBefore($pOpt, $pType->firstChild);
                }
                $pRoot->appendChild($pType);
            } else if (!empty($_POST['newOption']) && $idTypeDipl) {
                // Find existing TYPEDIPL in param.xml
                $pTypeNodes = $pRoot->getElementsByTagName('TYPEDIPL');
                $targetNode = null;
                foreach ($pTypeNodes as $node) {
                    if ($node->getAttribute('ID_TYPEDP') === $idTypeDipl) {
                        $targetNode = $node;
                        break;
                    }
                }
                if ($targetNode) {
                    $pOpt = $paramDom->createElement('OPTION');
                    $pOpt->setAttribute('ID_OPTION', $idOption);
                    $pOpt->setAttribute('ID_TYPEDP', $idTypeDipl);
                    $pOpt->appendChild($paramDom->createElement('LIBELLEOPTION', $_POST['newOption']));
                    $targetNode->insertBefore($pOpt, $targetNode->firstChild);
                }
            }

            // Add ACCEPTE
            if ($idTypeDipl && $idOption) {
                $pAccepte = $paramDom->createElement('ACCEPTE');
                $pAccepte->setAttribute('IDLP', '16');
                $pAccepte->setAttribute('ID_OPTION', $idOption);
                $pAccepte->setAttribute('ID_TYPEDP', $idTypeDipl);
                $pRoot->appendChild($pAccepte);
            }

            // Sort param.xml elements too
            $pChildren = [];
            foreach ($pRoot->childNodes as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE) {
                    $pChildren[] = $child;
                }
            }
            usort($pChildren, function ($a, $b) use ($tagOrder) {
                $orderA = isset($tagOrder[$a->nodeName]) ? $tagOrder[$a->nodeName] : 999;
                $orderB = isset($tagOrder[$b->nodeName]) ? $tagOrder[$b->nodeName] : 999;
                return $orderA - $orderB;
            });
            while ($pRoot->hasChildNodes()) {
                $pRoot->removeChild($pRoot->firstChild);
            }
            foreach ($pChildren as $child) {
                $pRoot->appendChild($child);
            }

            $paramDom->save($paramFile);
        }
    }

    $_SESSION['message'] = 'Paramétrage enregistré avec succès !';
    header('Location: parametrage.php');
    exit;
} else {
    $_SESSION['message'] = 'Requête invalide';
    header('Location: parametrage.php');
    exit;
}
