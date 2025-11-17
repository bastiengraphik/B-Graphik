<?php
// Configuration
$to = "contact@b-graphik.fr"; // Votre adresse email
$subject_prefix = "Nouvelle demande de contact - B-Graphik";

// Vérifier que le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer et nettoyer les données
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $type = isset($_POST['type']) ? trim($_POST['type']) : '';
    $project = isset($_POST['project']) ? trim($_POST['project']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validation basique
    if (empty($name) || empty($email) || empty($type) || empty($project) || empty($message)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
        exit;
    }
    
    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Adresse email invalide.']);
        exit;
    }
    
    // Préparer l'email
    $subject = $subject_prefix . " - " . $project;
    
    $email_body = "Nouvelle demande de contact depuis le site B-Graphik\n\n";
    $email_body .= "Nom: " . $name . "\n";
    $email_body .= "Email: " . $email . "\n";
    $email_body .= "Type: " . $type . "\n";
    $email_body .= "Projet: " . $project . "\n\n";
    $email_body .= "Message:\n" . $message . "\n";
    
    // En-têtes de l'email
    $headers = "From: " . $name . " <" . $email . ">\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Envoyer l'email
    if (mail($to, $subject, $email_body, $headers)) {
        // Succès
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Message envoyé avec succès !']);
    } else {
        // Erreur
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi. Veuillez réessayer.']);
    }
} else {
    // Méthode non autorisée
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
}
?>

