<?php
/**
 * Email template for multi-step form submission
 * HTML version
 */

$name = $name ?? '';
$email = $email ?? '';
$telefon = $telefon ?? '';
$quizData = $quizData ?? [];
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'N/A';
$date = date('d.m.Y H:i:s');
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neue Kontaktanfrage</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f5f4f0;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f5f4f0;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="padding: 30px 40px; background-color: #1b3b48; border-radius: 8px 8px 0 0;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 600;">Neue Kontaktanfrage</h1>
                            <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Multi-Step-Formular</p>
                        </td>
                    </tr>
                    
                    <!-- Contact Information -->
                    <tr>
                        <td style="padding: 30px 40px;">
                            <h2 style="margin: 0 0 20px 0; color: #1b3b48; font-size: 18px; font-weight: 600; border-bottom: 2px solid #826a1c; padding-bottom: 10px;">Kontaktinformationen</h2>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="padding: 8px 0; color: #666666; font-size: 14px; width: 120px;"><strong>Name:</strong></td>
                                    <td style="padding: 8px 0; color: #1b3b48; font-size: 14px;"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #666666; font-size: 14px;"><strong>E-Mail:</strong></td>
                                    <td style="padding: 8px 0; color: #1b3b48; font-size: 14px;"><a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" style="color: #826a1c; text-decoration: none;"><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></a></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #666666; font-size: 14px;"><strong>Telefon:</strong></td>
                                    <td style="padding: 8px 0; color: #1b3b48; font-size: 14px;"><a href="tel:<?= htmlspecialchars($telefon, ENT_QUOTES, 'UTF-8') ?>" style="color: #826a1c; text-decoration: none;"><?= htmlspecialchars($telefon, ENT_QUOTES, 'UTF-8') ?></a></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <?php if (!empty($quizData)): ?>
                    <!-- Quiz Answers -->
                    <tr>
                        <td style="padding: 0 40px 30px 40px;">
                            <h2 style="margin: 0 0 20px 0; color: #1b3b48; font-size: 18px; font-weight: 600; border-bottom: 2px solid #826a1c; padding-bottom: 10px;">Quiz-Antworten</h2>
                            <?php foreach ($quizData as $index => $qa): 
                                $question = htmlspecialchars(strip_tags($qa['question']), ENT_QUOTES, 'UTF-8');
                                $answer = htmlspecialchars(strip_tags($qa['answer']), ENT_QUOTES, 'UTF-8');
                            ?>
                            <div style="margin-bottom: 25px; padding: 20px; background-color: #f8f9fa; border-left: 4px solid #826a1c; border-radius: 4px;">
                                <p style="margin: 0 0 10px 0; color: #666666; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Frage <?= $index + 1 ?></p>
                                <p style="margin: 0 0 12px 0; color: #1b3b48; font-size: 15px; line-height: 1.5;"><?= $question ?></p>
                                <p style="margin: 0; color: #826a1c; font-size: 14px; font-weight: 500;">
                                    <span style="display: inline-block; background-color: #826a1c; color: #ffffff; padding: 4px 10px; border-radius: 4px; margin-right: 8px; font-size: 12px;">Antwort</span>
                                    <?= $answer ?>
                                </p>
                            </div>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <!-- Additional Information -->
                    <tr>
                        <td style="padding: 0 40px 30px 40px;">
                            <h2 style="margin: 0 0 20px 0; color: #1b3b48; font-size: 18px; font-weight: 600; border-bottom: 2px solid #826a1c; padding-bottom: 10px;">Weitere Informationen</h2>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="padding: 8px 0; color: #666666; font-size: 14px; width: 120px;"><strong>Datum:</strong></td>
                                    <td style="padding: 8px 0; color: #1b3b48; font-size: 14px;"><?= $date ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #666666; font-size: 14px;"><strong>IP-Adresse:</strong></td>
                                    <td style="padding: 8px 0; color: #1b3b48; font-size: 14px;"><?= htmlspecialchars($ipAddress, ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 20px 40px; background-color: #f8f9fa; border-radius: 0 0 8px 8px; border-top: 1px solid #e9ecef;">
                            <p style="margin: 0; color: #999999; font-size: 12px; text-align: center;">Diese E-Mail wurde automatisch über das Kontaktformular gesendet.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>