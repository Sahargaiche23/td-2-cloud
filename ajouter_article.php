<?php
include 'includes/header.php';
include 'includes/db.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = $_POST["titre"];
    $contenu = $_POST["contenu"];

    // Sécurisation basique
    $titre = htmlspecialchars($titre);
    $contenu = htmlspecialchars($contenu);

    $sql = "INSERT INTO articles (titre, contenu, date_publication) VALUES ('$titre', '$contenu', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Article ajouté avec succès !</p>";
    } else {
        echo "<p style='color:red;'>Erreur : " . $conn->error . "</p>";
    }
}
?>

<h2>Ajouter un nouvel article</h2>

<form method="POST" action="">
    <label for="titre">Titre :</label><br>
    <input type="text" id="titre" name="titre" required><br><br>

    <label for="contenu">Contenu :</label><br>
    <textarea id="contenu" name="contenu" rows="8" cols="60" required></textarea><br><br>

    <input type="submit" value="Publier">
</form>

<?php include 'includes/footer.php'; ?>
