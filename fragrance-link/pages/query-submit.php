<?php 
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;
    
    // Validate
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($subject)) $errors[] = "Subject is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($errors)) {
        // Insert into database
        $sql = "INSERT INTO contact_queries (name, email, subject, message, created_at) 
                VALUES ('$name', '$email', '$subject', '$message', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            // Send email notification (configure your email settings)
            $to = "support@fragrancelink.com";
            $email_subject = "New Contact Query: $subject";
            $email_body = "
                <html>
                <head>
                    <title>New Contact Query</title>
                </head>
                <body>
                    <h2 style='color: #C9A87A;'>New Contact Query Received</h2>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Subject:</strong> $subject</p>
                    <p><strong>Message:</strong></p>
                    <p>$message</p>
                    <hr>
                    <p><small>This message was sent from FragranceLink contact form</small></p>
                </body>
                </html>
            ";
            
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: $email" . "\r\n";
            $headers .= "Reply-To: $email" . "\r\n";
            
            // Uncomment when you configure email
            // mail($to, $email_subject, $email_body, $headers);
            
            // Send auto-reply to user
            $user_subject = "Thank you for contacting FragranceLink";
            $user_body = "
                <html>
                <head>
                    <title>Thank You</title>
                </head>
                <body>
                    <h2 style='color: #C9A87A;'>Thank you for contacting FragranceLink!</h2>
                    <p>Dear $name,</p>
                    <p>We have received your message regarding: <strong>$subject</strong></p>
                    <p>Our team will review your query and get back to you within 24-48 hours.</p>
                    
                    <p><strong>Your Message:</strong></p>
                    <blockquote style='border-left: 3px solid #C9A87A; padding-left: 15px; color: #666;'>
                        $message
                    </blockquote>
                    
                    <p>In the meantime, you might find answers to common questions in our <a href='".SITE_URL."index.php?page=faq'>FAQ section</a>.</p>
                    
                    <hr>
                    <p><small>Best regards,<br>The FragranceLink Team</small></p>
                </body>
                </html>
            ";
            
            $user_headers = "MIME-Version: 1.0" . "\r\n";
            $user_headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $user_headers .= "From: FragranceLink <noreply@fragrancelink.com>" . "\r\n";
            
            // Uncomment when you configure email
            // mail($email, $user_subject, $user_body, $user_headers);
            
            $_SESSION['success'] = "Thank you for your message! We'll get back to you soon.";
        } else {
            $_SESSION['error'] = "Failed to send message. Please try again.";
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
    }
    
    redirect("index.php?page=contact");
} else {
    redirect("index.php?page=contact");
}
?>