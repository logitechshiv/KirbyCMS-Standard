

// Get total quiz steps dynamically
function getTotalQuizSteps() {
    return document.querySelectorAll('.quiz-step').length || 3;
}

// Initialize progress bar width on page load
function initializeProgressBar() {
    const totalSteps = getTotalQuizSteps();
    const progressBar = document.getElementById('quiz-progress-bar');

    if (progressBar) {
        const initialWidth = (1 / totalSteps) * 100;
        progressBar.style.width = initialWidth + '%';
    }
}

// Run initialization when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeProgressBar);
} else {
    initializeProgressBar();
}

// Simple Quiz Logic for Demo
function nextStep(step) {
    const currentStep = document.querySelector(`.quiz-step[data-step="${step - 1}"]`);
    const nextStepEl = document.querySelector(`.quiz-step[data-step="${step}"]`);

    if (currentStep && nextStepEl) {
        currentStep.classList.add('opacity-0');
        setTimeout(() => {
            currentStep.classList.add('hidden');
            nextStepEl.classList.remove('hidden');
            // Force reflow
            void nextStepEl.offsetWidth;
            nextStepEl.classList.remove('opacity-0');
        }, 500);

        // Update progress bar
        updateProgressBar(step);
    }
}

// Update progress bar based on quiz step
function updateProgressBar(step) {
    const progressBar = document.getElementById('quiz-progress-bar');
    const progressText = document.getElementById('quiz-progress-text');
    const totalSteps = getTotalQuizSteps();
    const percentage = (step / totalSteps) * 100;

    if (progressBar) {
        progressBar.style.width = percentage + '%';
    }
    if (progressText) {
        progressText.textContent = step;
    }
}


function showValidationMessage(fieldId, message, isValid) {
    const field = document.getElementById(fieldId);
    const errorEl = document.getElementById(`${fieldId}-error`);

    if (!field || !errorEl) return;

    if (isValid) {
        errorEl.textContent = '';
        errorEl.classList.add('hidden');
        field.classList.remove('border-red-500');
    } else {
        errorEl.textContent = message;
        errorEl.classList.remove('hidden');
        field.classList.add('border-red-500');
    }
}


function selectQuizOption(button, step) {
    const stepEl = document.querySelector(`.quiz-step[data-step="${step}"]`);
    if (!stepEl) return;

    // Remove previous selection
    stepEl.querySelectorAll('.quiz-option').forEach(opt =>
        opt.classList.remove('selected', 'border-brand-accent')
    );

    // Mark selected
    button.classList.add('selected', 'border-brand-accent');

    // Go to next step
    nextStep(step + 1);
}






// ================================
// FINAL QUIZ SUBMIT
// ================================
let isSubmitting = false;

function submitQuiz(event) {
    event.preventDefault();

    if (isSubmitting) return;

    // Inputs
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const telefonInput = document.getElementById('telefon');
    const policyInput = document.getElementById('policy');

    const submitButton = event.target.querySelector('button[type="submit"]');

    // Values
    const leadName = nameInput?.value.trim() || '';
    const leadEmail = emailInput?.value.trim() || '';
    const leadTelefon = telefonInput?.value.trim() || '';

    let isValid = true;

    // Clear errors
    ['name', 'email', 'telefon', 'policy'].forEach(id =>
        showValidationMessage(id, '', true)
    );

    // Name validation
    if (!leadName) {
        showValidationMessage('name', 'Bitte geben Sie Ihren Namen ein.', false);
        isValid = false;
    }

    // Email validation
    if (!leadEmail) {
        showValidationMessage('email', 'Bitte geben Sie eine E-Mail-Adresse ein.', false);
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(leadEmail)) {
        showValidationMessage('email', 'Bitte geben Sie eine gültige E-Mail-Adresse ein.', false);
        isValid = false;
    }

    // Phone validation
    if (!leadTelefon || !telefonInput.checkValidity()) {
        showValidationMessage('telefon', 'Bitte geben Sie eine gültige Telefonnummer ein.', false);
        isValid = false;
    }

    // Policy validation
    if (!policyInput.checked) {
        showValidationMessage('policy', 'Bitte akzeptieren Sie die Datenschutzbestimmungen.', false);
        isValid = false;
    }

    if (!isValid) return;

    // Set submitting state
    isSubmitting = true;


    // Disable submit button and show loading state
    if (submitButton) {
        const originalText = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.style.opacity = '0.6';
        submitButton.style.cursor = 'not-allowed';
        submitButton.innerHTML = 'Wird gesendet...';

        // Store original text to restore on error
        submitButton.dataset.originalText = originalText;
    }

    const formData = new FormData();

    formData.append('name', leadName);
    formData.append('email', leadEmail);
    formData.append('telefon', leadTelefon);
    formData.append('policy', policyInput.checked ? '1' : '0');

    document
        .querySelectorAll('.quiz-step[data-question="true"]')
        .forEach((step, index) => {
            const question = step.querySelector('p.text-xl.font-serif');
            const answer = step.querySelector('.quiz-option.selected');

            if (question && answer) {
                // Get the option index (A=0, B=1, C=2, etc.)
                const optionIndex = Array.from(step.querySelectorAll('.quiz-option')).indexOf(answer);
                const answerText = answer.textContent.trim();

                formData.append(`question_${index + 1}`, question.textContent.trim());
                formData.append(`answer_${index + 1}`, answerText);
                formData.append(`answer_index_${index + 1}`, optionIndex);
            }
        });



    fetch('/multistep-submit', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(res => {
            if (!res.ok) {
                throw new Error(`HTTP error! status: ${res.status}`);
            }
            return res.json();
        })
        .then(data => {
            if (data.status === 'success') {
                // Success - redirect to thank you page
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    window.location.href = '/thank-you';
                }
            } else {
                // Reset submitting state
                isSubmitting = false;

                // Restore submit button
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.style.opacity = '1';
                    submitButton.style.cursor = 'pointer';
                    submitButton.innerHTML = submitButton.dataset.originalText || 'Kostenloses Gespräch anfragen';
                }

                // Display field-specific errors if available
                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        showValidationMessage(field, data.errors[field], false);
                    });
                }

                // Display general error message
                if (data.message) {
                    alert(data.message);
                } else {
                    alert('Submission failed. Please try again.');
                }
            }
        })
        .catch((error) => {
            // Reset submitting state
            isSubmitting = false;

            // Restore submit button
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.style.opacity = '1';
                submitButton.style.cursor = 'pointer';
                submitButton.innerHTML = submitButton.dataset.originalText || 'Kostenloses Gespräch anfragen';
            }

            console.error('Submission error:', error);
            alert('Ein Fehler ist aufgetreten. Bitte versuchen Sie es später erneut.');
        });
}