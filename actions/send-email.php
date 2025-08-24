<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    // Admin email
    $toAdmin = "asdullah99@hotmail.com";
    $adminSubject = "Ny melding fra kontaktskjemaet";
    $adminBody = "Navn: $name\nE-post: $email\nEmne: $subject\nMelding:\n$message";
    $headers = "From: $email";

    // Send til admin
    mail($toAdmin, $adminSubject, $adminBody, $headers);

    // Greeting email til user
    $toUser = $email;
    $userSubject = "Takk for at du tok kontakt!";
    $userBody = "Hei $name,\n\nTakk for at du tok kontakt med oss. Vi svarer deg så snart som mulig.\n\nHilsen teamet :)";
    $userHeaders = "From: no-reply@dittdomene.com";

    mail($toUser, $userSubject, $userBody, $userHeaders);

    echo "success";
} else {
    echo "error";
}
?>
