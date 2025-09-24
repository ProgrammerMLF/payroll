<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "PHPMailer/src/Exception.php";
require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/SMTP.php";

/**
 * Function to manually load .env file and set environment variables
 */
function loadEnv($filePath)
{
    if (!file_exists($filePath)) {
        throw new Exception("Environment file not found: $filePath");
    }

    $envContent = file_get_contents($filePath);
    $lines = explode("\n", $envContent);

    foreach ($lines as $line) {
        $line = trim($line);

        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }

        // Parse key=value
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Remove quotes around the value (if any)
        $value = trim($value, "'\"");

        // Set the environment variable
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
        putenv("$key=$value");
    }
}

loadEnv('./.env');

define('EMAIL_USERNAME', $_ENV['EMAIL_USERNAME']);
define('EMAIL_PASSWORD', $_ENV['EMAIL_PASSWORD']);

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->SMTPDebug = 0;
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = EMAIL_USERNAME;
$mail->Password = EMAIL_PASSWORD;
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port = 465;

/**
 * Function to send a forgot password email
 */
function forgotPasswordEmail($userId, $name, $email, $subject, $message)
{
    global $mail;

    try {
        $mail->Subject = $subject;
        $mail->clearAddresses();
        $mail->addAddress($email);

        // Improved HTML Email Body with Inline CSS
        $mail->Body = "
        <html>
        <body style='margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;'>
            <div style='max-width: 600px; margin: 30px auto; padding: 20px; background-color: #ffffff; border: 1px solid #dddddd; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>
                <h2 style='color: #0056b3; text-align: center; margin-bottom: 30px;'>$subject</h2>
                <p style='font-size: 16px; color: #333333;'>Hello <strong>$name</strong>,</p>
                <p style='font-size: 16px; line-height: 1.6; color: #555555;'>$message</p>

                <p style='margin-top: 30px; font-size: 14px; color: #888888;'>If you didn’t request a password reset, you can safely ignore this email.</p>

                <div style='text-align: center; margin-top: 40px;'>
                    <a href='mailto:nafiumohammed370@gmail.com' style='font-size: 14px; color: #0056b3; text-decoration: none;'>Developed by nafiumohammed370@gmail.com</a>
                </div>
            </div>
        </body>
        </html>";

        $mail->isHTML(true);
        $mail->send();
        return true;
    } catch (Exception $e) {
        return throw ($e);
    }
}



/**
 * Function to send token and details email to the user
 */
function sendTokenEmail($userId, $name, $email, $token, $details, $subject = "Transaction Token and Details")
{
    global $mail;

    try {
        $mail->Subject = $subject;
        $mail->clearAddresses();
        $mail->addAddress($email);

        // Format the details into an HTML table
        $detailsTable = '<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">';
        foreach ($details as $key => $value) {
            $detailsTable .= "
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; text-transform: capitalize; font-weight: bold;'>$key</td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>$value</td>
                </tr>";
        }
        $detailsTable .= '</table>';

        // Email body
        $mail->Body = "
            <html>
            <body style='font-family: Arial, sans-serif; color: #333;'>
                <div style='max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background-color: #f9f9f9;'>
                    <h2 style='text-align: center; color: #0056b3;'>$subject</h2>
                    <p style='font-size: 16px; line-height: 1.6;'>Hello $name,</p>
                    <p style='font-size: 16px; line-height: 1.6;'>Your transaction token and details are as follows:</p>
                    <p style='font-size: 16px; line-height: 1.6; font-weight: bold;'>Token: $token</p>
                    $detailsTable
                    <footer style='text-align: center; margin-top: 20px; font-size: 12px; color: #999;'>
                        <p>Developed by <a href='mailto:nafiumohammed370@gmail.com' style='color: #0056b3;'>nafiumohammed370@gmail.com</a></p>
                    </footer>
                </div>
            </body>
            </html>";
        $mail->isHTML(true);
        $mail->send();
        return true;
    } catch (Exception $e) {
        return throw ($e);
    }
}
