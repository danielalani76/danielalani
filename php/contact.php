<?php
$responseArray = array(
    "status" => "error",
    "msg" => "Something went wrong!"
);
$errors = array();

function smtp_read($socket) {
    $data = '';
    while ($line = fgets($socket, 515)) {
        $data .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    return $data;
}

function smtp_command($socket, $command, $expectedCode) {
    if ($command !== null) {
        fwrite($socket, $command . "\r\n");
    }

    $response = smtp_read($socket);
    if (substr($response, 0, 3) !== (string) $expectedCode) {
        throw new Exception('SMTP error: ' . trim($response));
    }

    return $response;
}

function clean_mail_header($value) {
    return trim(str_replace(array("\r", "\n"), '', $value));
}

function smtp_send_mail($to, $subject, $body, $replyToName, $replyToEmail) {
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 587;
    $smtpUser = 'franco.maggi@gmail.com';
    $smtpPass = 'ppnsrvcfghptrgsz';
    $fromName = 'Daniela Lani';
    $fromEmail = $smtpUser;
    $replyToName = clean_mail_header($replyToName);
    $replyToEmail = clean_mail_header($replyToEmail);
    $subject = clean_mail_header($subject);

    $socket = stream_socket_client('tcp://' . $smtpHost . ':' . $smtpPort, $errno, $errstr, 20);
    if (!$socket) {
        throw new Exception('SMTP connection failed: ' . $errstr);
    }

    stream_set_timeout($socket, 20);

    smtp_command($socket, null, 220);
    smtp_command($socket, 'EHLO danielalani.com', 250);
    smtp_command($socket, 'STARTTLS', 220);

    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($socket);
        throw new Exception('SMTP TLS failed');
    }

    smtp_command($socket, 'EHLO danielalani.com', 250);
    smtp_command($socket, 'AUTH LOGIN', 334);
    smtp_command($socket, base64_encode($smtpUser), 334);
    smtp_command($socket, base64_encode($smtpPass), 235);
    smtp_command($socket, 'MAIL FROM:<' . $fromEmail . '>', 250);
    smtp_command($socket, 'RCPT TO:<' . $to . '>', 250);
    smtp_command($socket, 'DATA', 354);

    $headers = array(
        'Date: ' . date('r'),
        'From: ' . $fromName . ' <' . $fromEmail . '>',
        'Reply-To: ' . $replyToName . ' <' . $replyToEmail . '>',
        'To: ' . $to,
        'Subject: ' . $subject,
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8'
    );

    $message = implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.";
    smtp_command($socket, $message, 250);
    smtp_command($socket, 'QUIT', 221);
    fclose($socket);

    return true;
}

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$messageText = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($name === '' || $email === '') {
    $errors[] = "Per favore, compila tutti i campi obbligatori";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Per favore, inserisci un indirizzo email valido";
} else {
    $to = 'daniela.lani@gmail.com';
    $subject = "Messaggio di contatto da danielalani.com";

    $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $safeMessage = nl2br(htmlspecialchars($messageText, ENT_QUOTES, 'UTF-8'));

    $body = '';
    $body .= $safeName . ' (contatto),<br><br>';
    $body .= $safeEmail . ' (email)<br><br>';
    $body .= $safePhone !== '' ? $safePhone . ' (telefono)<br><br>' : '';
    $body .= $safeMessage;
    $body .= "<br><br>Questa e-mail e stata spedita dal modulo contatti del sito di Daniela Lani\r\n";

    try {
        if (smtp_send_mail($to, $subject, $body, $safeName, $email)) {
            $responseArray = array(
                "status" => "success",
                "msg" => '<div class="alert alert-success">Grazie per avermi inviato un messaggio, ti rispondero il prima possibile!</div>'
            );
        }
    } catch (Exception $e) {
        error_log($e->getMessage());
        $errors[] = "Si e verificato un errore durante l'invio del messaggio. Ti preghiamo di riprovare piu tardi o, in alternativa, di contattarmi direttamente attraverso gli altri canali disponibili.";
    }
}

if (!empty($errors)) {
    $err = "";
    foreach ($errors as $error) {
        $err .= "<p>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    $responseArray = array(
        "status" => "error",
        "msg" => '<div class="alert alert-danger">' . $err . '</div>'
    );
}

header('Content-Type: application/json');
echo json_encode($responseArray);
exit();
?>