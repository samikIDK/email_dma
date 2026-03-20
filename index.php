<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$messageStatus = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.seznam.cz';
        $mail->SMTPAuth = true;
        $mail->Username = 'xxxx';
        $mail->Password = 'xxxx';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('xxxxxxxxx', 'Webovy formular');
        $mail->addAddress('samuel.samohyl@seznam.cz');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Formular - zprava';
        $mail->Body = "<h3>Nova zprava z webu</h3>
        <p><b>Jmeno:</b> $name</p>
        <p><b>Email:</b> $email</p>
        <p><b>Zprava:</b><br>$message</p>";

        $mail->AltBody = "Jmeno: $name\nEmail: $email\nZprava:\n$message";

        $mail->send();
        $messageStatus = "Zprava byla odeslana!";
        $messageClass = "alert-success";

    } catch (Exception $e) {
        $messageStatus = "Nepodarilo se odeslat zpravu: " . $mail->ErrorInfo;
        $messageClass = "alert-danger";
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMPT Formular</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f0f0;
        }
        .nadpis {
            color: black;
            font-size: 28px;
        }
        .moje-tlacitko {
            background-color: black;
            color: white;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }
        .moje-tlacitko:hover {
            background-color: grey;
        }
    </style>
</head>
<body>

<br><br>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card" style="padding: 20px; border-radius: 10px; box-shadow: 2px 2px 10px gray;">

                <h3 class="nadpis text-center">Kontaktní formulář</h3>
                <hr>

                <?php if($messageStatus != "") { ?>
                    <div class="alert <?php echo $messageClass; ?>">
                        <?php echo $messageStatus; ?>
                    </div>
                <?php } ?>

                <form method="POST" action="">

                    <div class="mb-3">
                        <label>Vaše jméno:</label><br>
                        <input type="text" name="name" class="form-control" placeholder="Your name" required>
                    </div>

                    <div class="mb-3">
                        <label>Váš email:</label><br>
                        <input type="email" name="email" class="form-control" placeholder="your@email.cz" required>
                    </div>

                    <div class="mb-3">
                        <label>Zpráva:</label><br>
                        <textarea name="message" class="form-control" rows="5" placeholder="Something to say..." required></textarea>
                    </div>

                    <br>
                    <button type="submit" class="moje-tlacitko">Odeslat</button>

                </form>

            </div>

        </div>
    </div>
</div>

<br><br>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>