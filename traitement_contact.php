<?php
// Configuration de la base de données
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "portfolio";

// Créer la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer et nettoyer les données
    $nom = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message_text = trim($_POST['message']);
    
    // Validation des données
    $errors = [];
    
    if (empty($nom)) {
        $errors[] = "Le nom est obligatoire";
    }
    
    if (empty($email)) {
        $errors[] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    }
    
    if (empty($message_text)) {
        $errors[] = "Le message est obligatoire";
    }
    
    // Si pas d'erreurs, insérer dans la base de données
    if (empty($errors)) {
        // Utiliser votre table 'messages' avec les colonnes existantes
        $sql = "INSERT INTO messages (nom, prenom, codepostal, ville, portable, mail, message) 
                VALUES (?, '', 0, '', '', ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("sss", $nom, $email, $message_text);
            
            if ($stmt->execute()) {
                echo "succès";
            } else {
                echo "Erreur: " . $stmt->error;
            }
            
            $stmt->close();
        } else {
            echo "Erreur préparation: " . $conn->error;
        }
    } else {
        echo "Erreurs: " . implode(", ", $errors);
    }
} else {
    echo "Méthode non autorisée";
}

// Fermer la connexion
$conn->close();
?>