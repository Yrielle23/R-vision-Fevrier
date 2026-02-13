<?php
// Script pour renommer les images rapidement

$upload_dir = __DIR__ . '/uploads/';

// Mapping des anciens noms → nouveaux noms
$rename_map = [
    '51U8WCTTmCL._AC_UF894,1000_QL80_.jpg' => 'harrypotter.jpg',
    '71nj3JM-igL._AC_UF1000,1000_QL80_.jpg' => 'matrix.jpg',
    '71oLG-+1EcS._AC_UF894,1000_QL80_.jpg' => 'cleancode.jpg',
    '91aPNRpWiNL._AC_UF1000,1000_QL80_.jpg' => 'raquette.jpg',
    'images.jpg' => 'iphone.jpg'
];

echo "<h2>Renommage des images...</h2>";

foreach ($rename_map as $old_name => $new_name) {
    $old_path = $upload_dir . $old_name;
    $new_path = $upload_dir . $new_name;
    
    if (file_exists($old_path)) {
        if (rename($old_path, $new_path)) {
            echo "✅ <strong>$old_name</strong> → <strong>$new_name</strong><br>";
        } else {
            echo "❌ Erreur: impossible de renommer <strong>$old_name</strong><br>";
        }
    } else {
        echo "⚠️ Fichier non trouvé: <strong>$old_name</strong><br>";
    }
}

echo "<h3>Fait ! ✅</h3>";
echo "<p><a href='javascript:history.back()'>Retour</a></p>";
?>
