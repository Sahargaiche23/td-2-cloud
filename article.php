<?php
include 'includes/header.php';
include 'includes/db.php';

// Vérifie si un ID est passé dans l'URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sécurité : convertir en entier
    $sql = "SELECT * FROM articles WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $article = $result->fetch_assoc();
        echo "<h2>" . $article['titre'] . "</h2>";
        echo "<p>" . nl2br($article['contenu']) . "</p>";
        echo "<small>Publié le " . $article['date_publication'] . "</small>";
    } else {
        echo "<p>Article introuvable.</p>";
    }
} else {
    echo "<p>Aucun article sélectionné.</p>";
}

include 'includes/footer.php';
?>
