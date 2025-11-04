<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<h1>Bienvenue sur mon Blog PHP 🎉</h1>

<h2>Liste des articles</h2>

<?php
$sql = "SELECT * FROM articles ORDER BY date_publication DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // sanitize output to avoid accidental XSS
        $id = htmlspecialchars($row['id']);
        $titre = htmlspecialchars($row['titre']);
        $contenu = htmlspecialchars($row['contenu']);
        $date = htmlspecialchars($row['date_publication']);

        echo "<div class='article'>";
        echo "<h3><a href='article.php?id={$id}'>" . $titre . "</a></h3>";
        echo "<p>" . substr($contenu, 0, 150) . "...</p>";
        echo "<small>Publié le " . $date . "</small>";
        echo "</div>";
    }
} else {
    echo "<p>Aucun article trouvé.</p>";
}
?>

<?php include 'includes/footer.php'; ?>
