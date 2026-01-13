<?php

use Kirby\Toolkit\V;

return function () {
    $kirby = kirby();
    $request = $kirby->request();
    $data = $request->data();
    
    // Get form data
    $name = trim($data['name'] ?? '');
    $userEmail = trim($data['email'] ?? '');
    $telefon = trim($data['telefon'] ?? '');
    $policy = $data['policy'] ?? false;
    
    // Collect quiz answers and calculate points
    $quizData = [];
    $totalPoints = 0;
    $quizSteps = $kirby->site()->quiz_steps()->toStructure();
    $i = 1;
    
    while (isset($data["question_$i"])) {
        $question = trim($data["question_$i"] ?? '');
        $answer = trim($data["answer_$i"] ?? '');
        $answerIndex = isset($data["answer_index_$i"]) ? (int)$data["answer_index_$i"] : null;
        
        if ($question && $answer) {
            // Find matching quiz step and option to get points
            $points = 0;
            foreach ($quizSteps as $stepIndex => $step) {
                $stepQuestion = strip_tags($step->question()->value());
                if ($stepQuestion === $question || $stepQuestion === strip_tags($question)) {
                    // Get options as structure
                    $options = $step->options()->toStructure();
                    
                    // Use option index if available (more reliable), otherwise match by text
                    if ($answerIndex !== null) {
                        // Convert structure to array to access by index
                        $optionsArray = $options->toArray();
                        if (isset($optionsArray[$answerIndex])) {
                            // Get the option from structure using nth() or iterate
                            $optionIndex = 0;
                            foreach ($options as $option) {
                                if ($optionIndex === $answerIndex) {
                                    $points = (int)($option->points()->value() ?? 0);
                                    break;
                                }
                                $optionIndex++;
                            }
                        }
                    }
                    
                    // If points still 0, fallback to match by text
                    if ($points === 0) {
                        foreach ($options as $option) {
                            $optionText = strip_tags($option->option_text()->value());
                            if ($optionText === $answer || $optionText === strip_tags($answer)) {
                                $points = (int)($option->points()->value() ?? 0);
                                break;
                            }
                        }
                    }
                    break;
                }
            }
            
            $totalPoints += $points;
            $quizData[] = [
                'question' => $question,
                'answer' => $answer,
                'points' => $points
            ];
        }
        $i++;
    }
    
    // Validation errors array
    $errors = [];
    
    // Validate name
    if (empty($name)) {
        $errors['name'] = 'Bitte geben Sie Ihren Namen ein.';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Der Name muss mindestens 2 Zeichen lang sein.';
    } elseif (strlen($name) > 100) {
        $errors['name'] = 'Der Name darf maximal 100 Zeichen lang sein.';
    }
    
    // Validate email
    if (empty($userEmail)) {
        $errors['email'] = 'Bitte geben Sie eine E-Mail-Adresse ein.';
    } elseif (!V::email($userEmail)) {
        $errors['email'] = 'Bitte geben Sie eine gültige E-Mail-Adresse ein.';
    }
    
    // Validate phone
    if (empty($telefon)) {
        $errors['telefon'] = 'Bitte geben Sie eine Telefonnummer ein.';
    } elseif (strlen($telefon) < 5) {
        $errors['telefon'] = 'Die Telefonnummer muss mindestens 5 Zeichen lang sein.';
    } elseif (strlen($telefon) > 50) {
        $errors['telefon'] = 'Die Telefonnummer darf maximal 50 Zeichen lang sein.';
    }
    
    // Validate policy checkbox
    if (!$policy) {
        $errors['policy'] = 'Bitte akzeptieren Sie die Datenschutzbestimmungen.';
    }
    
    // If there are validation errors, return them
    if (!empty($errors)) {
        return $kirby->response()->json([
            'status' => 'error',
            'message' => 'Bitte korrigieren Sie die Fehler im Formular.',
            'errors' => $errors
        ], 400);
    }
    
    // Sanitize inputs
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $userEmail = filter_var($userEmail, FILTER_SANITIZE_EMAIL);
    $telefon = htmlspecialchars($telefon, ENT_QUOTES, 'UTF-8');
    
    // Get recipient email from site settings
    $recipientEmail = $kirby->site()->contactemail()->value();
    
    // Validate recipient email
    if (empty($recipientEmail) || !V::email($recipientEmail)) {
        return $kirby->response()->json([
            'status' => 'error',
            'message' => 'E-Mail-Konfiguration fehlt. Bitte kontaktieren Sie den Administrator.'
        ], 500);
    }
    
    try {
        // Send email using Kirby's standard email template system
        $kirby->email([
            'to' => $recipientEmail,
            'from' => $userEmail,
            'replyTo' => $userEmail,
            'replyToName' => $name,
            'subject' => 'Neue Kontaktanfrage: ' . $name,
            'template' => 'multistep-form',
            'data' => [
                'name' => $name,
                'email' => $userEmail,
                'telefon' => $telefon,
                'quizData' => $quizData
            ]
        ]);
        
        // -----------------------------
        // Store session data
        // -----------------------------
        $session = $kirby->session();
        $session->set('quiz_points', $totalPoints);
        $session->set('quiz_submitted', true);
        $session->set('quiz_timestamp', time());

        // -----------------------------
        // NEW: Redirect logic via structure
        // -----------------------------
        $redirectUrl = null;
        $rules = $kirby->site()->quiz_redirects()->toStructure()
            ->sortBy('min_points', 'desc');

        foreach ($rules as $rule) {
            if ($totalPoints >= (int)$rule->min_points()->value()) {
                if ($page = $rule->redirect_page()->toPage()) {
                    $redirectUrl = $page->url();
                }
                break;
            }
        }

        // Fallback if no rule matched
        if (!$redirectUrl) {
            $redirectUrl = page('thank-you')->url();
        }

        return $kirby->response()->json([
            'status'   => 'success',
            'message'  => 'Ihre Anfrage wurde erfolgreich übermittelt.',
            'redirect' => $redirectUrl,
            'points'   => $totalPoints
        ]);
        
    } catch (Exception $e) {
        // Log error (in production, you might want to log this properly)
        if ($kirby->option('debug') === true) {
            error_log('Email sending failed: ' . $e->getMessage());
        }
        
        return $kirby->response()->json([
            'status' => 'error',
            'message' => 'Es ist ein Fehler beim Senden der E-Mail aufgetreten. Bitte versuchen Sie es später erneut.'
        ], 500);
    }
};