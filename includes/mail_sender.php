<?php
function send_html_mail($to, $subject, $message, $fromAddress = MAILTRAP_FROM_ADDRESS, $fromName = MAILTRAP_FROM_NAME) {
    $headers = [];
    $headers[] = 'From: ' . $fromName . ' <' . $fromAddress . '>';
    $headers[] = 'Reply-To: ' . $fromAddress;
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=UTF-8';
    $headers[] = 'X-Mailer: PHP/' . phpversion();

    $host = MAILTRAP_HOST;
    $port = MAILTRAP_PORT;
    $username = MAILTRAP_USERNAME;
    $password = MAILTRAP_PASSWORD;

    $transport = ($port == 465) ? 'ssl://' : 'tls://';
    $socket = @stream_socket_client($transport . $host . ':' . $port, $errno, $errstr, 30);
    if (!$socket) {
        error_log('Mailtrap connection failed: ' . $errstr);
        return false;
    }

    $response = read_smtp_response($socket);
    if (strpos($response, '220') !== 0) {
        fclose($socket);
        return false;
    }

    if (!send_smtp_command($socket, 'EHLO localhost')) {
        fclose($socket);
        return false;
    }

    if ($port != 465) {
        if (!send_smtp_command($socket, 'STARTTLS')) {
            fclose($socket);
            return false;
        }
        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return false;
        }
        if (!send_smtp_command($socket, 'EHLO localhost')) {
            fclose($socket);
            return false;
        }
    }

    if (!send_smtp_command($socket, 'AUTH LOGIN')) {
        fclose($socket);
        return false;
    }
    if (!send_smtp_command($socket, base64_encode($username))) {
        fclose($socket);
        return false;
    }
    if (!send_smtp_command($socket, base64_encode($password))) {
        fclose($socket);
        return false;
    }
    if (!send_smtp_command($socket, 'MAIL FROM:<'.$fromAddress.'>')) {
        fclose($socket);
        return false;
    }
    if (!send_smtp_command($socket, 'RCPT TO:<'.$to.'>')) {
        fclose($socket);
        return false;
    }

    fwrite($socket, "DATA\r\n");
    $dataResponse = read_smtp_response($socket);
    if (strpos($dataResponse, '354') !== 0) {
        fclose($socket);
        return false;
    }

    $emailData = implode("\r\n", $headers) . "\r\n";
    $emailData .= "To: " . $to . "\r\n";
    $emailData .= "Subject: " . $subject . "\r\n";
    $emailData .= "\r\n" . $message . "\r\n." . "\r\n";

    fwrite($socket, $emailData);
    $finishResponse = read_smtp_response($socket);
    if (strpos($finishResponse, '250') !== 0) {
        fclose($socket);
        return false;
    }

    send_smtp_command($socket, 'QUIT');
    fclose($socket);
    return true;
}

function send_smtp_command($socket, $command) {
    fwrite($socket, $command . "\r\n");
    $response = read_smtp_response($socket);
    return strpos($response, '250') === 0 || strpos($response, '220') === 0 || strpos($response, '235') === 0 || strpos($response, '354') === 0 || strpos($response, '221') === 0 || strpos($response, '334') === 0 || strpos($response, '250') === 0;
}

function read_smtp_response($socket) {
    $response = '';
    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    return $response;
}
