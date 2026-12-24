<?php
/**
 * Test unitaire et fonctionnel pour le CRUD avec validation XSD en cascade
 */

$xmlFile = __DIR__ . '/files/pxml.xml';

$xsdFile = __DIR__ . '/files/xsdd.xsd';

$failures = 0;

echo "=== Test unitaire du CRUD Production-Ready ===\n";

function validate($dom, $xsdFile) {
    libxml_use_internal_errors(true);
    $valid = $dom->schemaValidate($xsdFile);
    if (!$valid) {
        $errors = libxml_get_errors();
        foreach ($errors as $error) {
            echo "    [!] Erreur XSD : " . trim($error->message) . "\n";
        }
        libxml_clear_errors();
    }
    return $valid;
}

// 1. Charger
$dom = new DOMDocument();
$dom->preserveWhiteSpace = false;
$dom->formatOutput = true;
$dom->load($xmlFile);
$root = $dom->documentElement;
$xpath = new DOMXPath($dom);

echo "[*] Validation de départ : ";
if (validate($dom, $xsdFile)) {
    echo "OK\n";
} else {
    echo "[-] Erreur : La base de départ est invalide.\n";
    exit(1);
}

// 2. Simuler un AJOUT
echo "[*] Test d'AJOUT d'un candidat de test...\n";
$newId = 9999;
$newCandidat = $dom->createElement('CANDIDAT');
$newCandidat->setAttribute('IDENTIFIANT', (string)$newId);
$newCandidat->setAttribute('CIN', 'TEST9999');
$newCandidat->setAttribute('CNE', 'TESTCNE9999');
$newCandidat->setAttribute('APOGEE', '99999');
$newCandidat->setAttribute('IDLANG', '96');

$newCandidat->appendChild($dom->createElement('NOM', 'TEST_NOM'));
$newCandidat->appendChild($dom->createElement('PRENOM', 'TEST_PRENOM'));
$newCandidat->appendChild($dom->createElement('EMAIL', 'test.crud@gmail.com'));
$newCandidat->appendChild($dom->createElement('MDP', 'testpwd'));
$newCandidat->appendChild($dom->createElement('DATE_NAIS', '2000-01-01'));
$newCandidat->appendChild($dom->createElement('ADRESSE', 'Test Address'));
$newCandidat->appendChild($dom->createElement('NUM_TELE', '0600000000'));

$root->appendChild($newCandidat);

// Trier les éléments
$tagOrder = [
    'CONDIDATURE' => 0, 'ANN_UNIV' => 1, 'PARAMETRAGE' => 2, 'SERIE_BAC' => 3, 'TYPEDIPL' => 4,
    'REGION' => 5, 'ETABLISEMENT' => 6, 'PERIODE' => 7, 'ROLE' => 8, 'AUTHORISATION' => 9,
    'PERMISSIONS' => 10, 'USER' => 11, 'CANDIDAT' => 12, 'DEPATEMENT' => 13, 'LP_ANN_UNI' => 14,
    'ACCEPTE' => 15, 'DIVISER' => 16, 'LANGUE' => 17, 'USER_PERM' => 18, 'BAC_2' => 19, 'BAC' => 20
];

$children = [];
foreach ($root->childNodes as $child) {
    if ($child->nodeType === XML_ELEMENT_NODE) {
        $children[] = $child;
    }
}
usort($children, function ($a, $b) use ($tagOrder) {
    return $tagOrder[$a->nodeName] - $tagOrder[$b->nodeName];
});
while ($root->hasChildNodes()) { $root->removeChild($root->firstChild); }
foreach ($children as $child) { $root->appendChild($child); }

echo "[*] Validation après AJOUT : ";
if (validate($dom, $xsdFile)) {
    echo "OK (Candidat inséré et validé par schéma XSD)\n";
} else {
    echo "Échec\n";
    $failures++;
}

// 3. Simuler une MODIFICATION
echo "[*] Test de MODIFICATION du candidat...\n";
$targetNode = $xpath->query("//CANDIDAT[@IDENTIFIANT='$newId']")->item(0);
$emailNode = $targetNode->getElementsByTagName('EMAIL')->item(0);
$emailNode->nodeValue = 'test.modified@gmail.com';

echo "[*] Validation après MODIFICATION : ";
if (validate($dom, $xsdFile)) {
    echo "OK (Candidat modifié et validé par schéma XSD)\n";
} else {
    echo "Échec\n";
    $failures++;
}

// 4. Simuler une SUPPRESSION
echo "[*] Test de SUPPRESSION du candidat...\n";
$targetNode = $xpath->query("//CANDIDAT[@IDENTIFIANT='$newId']")->item(0);
$root->removeChild($targetNode);

echo "[*] Validation après SUPPRESSION : ";
if (validate($dom, $xsdFile)) {
    echo "OK (Candidat supprimé et validé par schéma XSD)\n";
} else {
    echo "Échec\n";
    $failures++;
}

echo $failures === 0 ? "=== Fin des tests CRUD : OK ===\n" : "=== Fin des tests CRUD : $failures échec(s) ===\n";
exit($failures === 0 ? 0 : 1);
?>
