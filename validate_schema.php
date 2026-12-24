<?php
/**
 * Outil de validation de schéma XSD pour la base de données XML principale (pxml.xml)
 */

$xmlFile = __DIR__ . '/files/pxml.xml';
$xsdFile = __DIR__ . '/files/xsdd.xsd';

echo "=== Validation du Schéma XSD ===\n";
echo "Fichier XML : " . $xmlFile . "\n";
echo "Schéma XSD  : " . $xsdFile . "\n";

if (!file_exists($xmlFile)) {
    echo "[-] Erreur: Le fichier XML est introuvable.\n";
    exit(1);
}
if (!file_exists($xsdFile)) {
    echo "[-] Erreur: Le fichier XSD est introuvable.\n";
    exit(1);
}

$dom = new DOMDocument();
$dom->preserveWhiteSpace = false;
$dom->formatOutput = true;

if (!$dom->load($xmlFile)) {
    echo "[-] Erreur: Impossible de charger le fichier XML.\n";
    exit(1);
}

libxml_use_internal_errors(true);

if ($dom->schemaValidate($xsdFile)) {
    echo "[+] SUCCESS: La base de données pxml.xml est 100% valide par rapport au schéma xsdd.xsd.\n";
} else {
    echo "[-] FAILURE: Des erreurs de validation ont été détectées :\n";
    $errors = libxml_get_errors();
    foreach ($errors as $error) {
        echo "    * Ligne {$error->line} : " . trim($error->message) . "\n";
    }
    libxml_clear_errors();
    exit(1);
}
echo "=================================\n";
?>
