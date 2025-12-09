<?php
// Charger phpdotenv uniquement si le fichier .env existe (développement local)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    
    if (file_exists(__DIR__ . '/../.env')) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
        $dotenv->load();
    }
}

// Récupérer les variables d'environnement (fonctionne avec Docker et .env)
$db_host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
$db_user = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'bloguser');
$db_pass = getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? 'blogpassword');
$db_name = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'blogdb');

// Connexion à la base
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>
