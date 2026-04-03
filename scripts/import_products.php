<?php
// Chemin vers ton fichier XML
$xmlFile = __DIR__ . '/../var/import/products/produits.xml'; // adapte le nom exact
$csvFile = __DIR__ . '/../var/import/products/produits.csv'; // fichier CSV généré

if (!file_exists($xmlFile)) {
    die("Fichier XML introuvable : $xmlFile\n");
}

// Charge le XML
$xml = simplexml_load_file($xmlFile);

// Ouvre le CSV en écriture
$fp = fopen($csvFile, 'w');
if (!$fp) die("Impossible de créer le fichier CSV.\n");

// Écrit l'en-tête CSV
fputcsv($fp, [
    'ID', 'Réf', 'Titre FR', 'Description FR', 'Prix TTC', 
    'Disponible', 'Poids (g)', 'Dimensions (L x H x P mm)', 
    'URL', 'Catégories'
]);

// Parcours tous les produits
foreach ($xml->product as $p) {
    $id = (string)$p->id;
    $ref = (string)$p->public_id;
    $title = (string)$p->title->value['lang="fr-FR"'] ?? (string)$p->title;
    $desc = (string)$p->description->value['lang="fr-FR"'] ?? (string)$p->description;
    $price = (string)$p->price_with_taxes;
    $available = (int)$p->available;
    $weight = (string)$p->shipping_weight;
    $dims = (string)$p->size->width . ' x ' . (string)$p->size->height . ' x ' . (string)$p->size->depth;
    $url = (string)$p->product_url;

    $categories = [];
    foreach ($p->categories->category as $cat) {
        $categories[] = (string)$cat;
    }
    $categoriesStr = implode(', ', $categories);

    fputcsv($fp, [
        $id, $ref, $title, $desc, $price, $available, $weight, $dims, $url, $categoriesStr
    ]);
}

fclose($fp);

echo "CSV généré avec succès : $csvFile\n";