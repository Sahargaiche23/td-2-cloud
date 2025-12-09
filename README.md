# Blog PHP - TD Cloud & Docker

Application web PHP conteneurisée avec Docker, déployée sur Microsoft Azure.

**Docker Hub**: sahargaiche11  
**GitHub**: sahargaiche23

---

## 📁 Structure du projet

```
blog-php/
├── Dockerfile              # Image Docker PHP/Apache
├── docker-compose.yml      # Orchestration PHP + MySQL
├── cloud-init.yaml         # Script automatisation Azure VM
├── init.sql                # Initialisation base de données
├── .env.example            # Template variables d'environnement
├── index.php               # Page d'accueil
├── article.php             # Affichage d'un article
├── ajouter_article.php     # Formulaire ajout article
├── config.php              # Configuration (legacy)
├── includes/
│   ├── db.php              # Connexion BDD
│   ├── header.php          # En-tête HTML
│   └── footer.php          # Pied de page HTML
└── assets/
    └── style.css           # Styles CSS
```

---

## 🚀 Partie 1 : Déploiement Local avec Docker

### Prérequis
- Docker Desktop installé
- Docker Compose installé

### Étapes

1. **Créer le fichier .env**
```bash
cp .env.example .env
```

2. **Construire et lancer les conteneurs**
```bash
docker-compose up -d --build
```

3. **Vérifier les conteneurs**
```bash
docker ps
```

4. **Accéder à l'application**
- URL: http://localhost:8080

5. **Arrêter les conteneurs**
```bash
docker-compose down
```

---

## ☁️ Partie 2 : Déploiement sur Azure

### Étape 1 : Créer le groupe de ressources
```bash
az group create --name rg-blog-php --location francecentral
```

### Étape 2 : Créer la VM avec cloud-init
```bash
az vm create \
  --resource-group rg-blog-php \
  --name vm-blog-php \
  --image Ubuntu2204 \
  --size Standard_B1s \
  --admin-username azureuser \
  --generate-ssh-keys \
  --custom-data cloud-init.yaml \
  --public-ip-sku Standard
```

### Étape 3 : Ouvrir les ports
```bash
# Port 80 pour HTTP
az vm open-port --resource-group rg-blog-php --name vm-blog-php --port 80 --priority 1001

# Port 8080 pour l'application
az vm open-port --resource-group rg-blog-php --name vm-blog-php --port 8080 --priority 1002
```

### Étape 4 : Se connecter à la VM
```bash
ssh azureuser@<IP_PUBLIQUE_VM>
```

### Étape 5 : Cloner et déployer
```bash
cd /home/azureuser
git clone https://github.com/sahargaiche23/blog-php.git
cd blog-php
cp .env.example .env
docker compose up -d --build
```

---

## 🐳 Partie 3 : Publication sur Docker Hub

### Connexion à Docker Hub
```bash
docker login -u sahargaiche11
```

### Construire l'image avec tag
```bash
docker build -t sahargaiche11/blog-php:v1.0 .
```

### Pousser l'image
```bash
docker push sahargaiche11/blog-php:v1.0
```

### Utiliser l'image publiée
```bash
docker pull sahargaiche11/blog-php:v1.0
docker run -d -p 8080:80 --name blog sahargaiche11/blog-php:v1.0
```

---

## 📦 Partie 4 : Versioning sur GitHub

### Configuration initiale
```bash
git config --global user.name "sahargaiche23"
git config --global user.email "votre-email@example.com"
```

### Initialiser le dépôt
```bash
git init
git add .
git commit -m "Initial commit: Blog PHP conteneurisé"
```

### Créer le dépôt distant et pousser
```bash
git remote add origin https://github.com/sahargaiche23/blog-php.git
git branch -M main
git push -u origin main
```

### Bonnes pratiques de sécurité
- Ne jamais commiter le fichier `.env`
- Utiliser des secrets GitHub pour les variables sensibles
- Le `.gitignore` est déjà configuré pour exclure `.env`

---

## 🔧 Commandes Docker utiles

| Commande | Description |
|----------|-------------|
| `docker ps` | Lister les conteneurs actifs |
| `docker logs blog-php-app` | Voir les logs PHP |
| `docker logs blog-mysql-db` | Voir les logs MySQL |
| `docker exec -it blog-php-app bash` | Accéder au shell PHP |
| `docker exec -it blog-mysql-db mysql -u bloguser -p` | Accéder à MySQL |
| `docker network ls` | Lister les réseaux |
| `docker volume ls` | Lister les volumes |
| `docker-compose down -v` | Supprimer conteneurs + volumes |

---

## 🌐 Réseau Docker

Le fichier `docker-compose.yml` crée un réseau bridge `blog-network` permettant:
- Communication entre `php-app` et `mysql-db`
- Isolation des conteneurs du reste du système
- Résolution DNS automatique (le conteneur PHP peut atteindre MySQL via `mysql-db`)

---

## 📝 Notes importantes

1. **Variables d'environnement**: L'application utilise `phpdotenv` pour charger les variables depuis `.env`
2. **Healthcheck**: Le conteneur PHP attend que MySQL soit prêt avant de démarrer
3. **Persistance**: Les données MySQL sont stockées dans un volume Docker
4. **Sécurité**: Changez les mots de passe par défaut en production!

---

## 🧹 Nettoyage Azure

Pour supprimer toutes les ressources:
```bash
az group delete --name rg-blog-php --yes --no-wait
```
