(function () {
    'use strict';

    /* ── Questions ──────────────────────────────────────────────────────── */
    var questions = [
        {
            question: 'Tell us about your business.',
            hint: 'e.g. "I\'m a restaurant in Sacramento." or "I\'m a real estate broker in London."',
            placeholder: 'Describe your business...',
            showPlatforms: false
        },
        {
            question: 'Who is your ideal customer?',
            hint: 'Describe the type of person you most want to reach.',
            placeholder: 'Describe your ideal customer...',
            showPlatforms: false
        },
        {
            question: 'What are your biggest marketing goals?',
            hint: 'e.g. More customers, brand awareness, sales, followers, website traffic',
            placeholder: 'Describe your goals...',
            showPlatforms: false
        },
        {
            question: 'What social platforms are you currently using?',
            hint: 'Select all that apply and tell us about your current presence.',
            placeholder: 'Describe your current social media use...',
            showPlatforms: true
        },
        {
            question: 'If social media was working perfectly, what would success look like one year from now?',
            hint: 'Paint a picture of your ideal outcome.',
            placeholder: 'Describe your vision of success...',
            showPlatforms: false
        }
    ];

    var PLATFORMS = ['Instagram', 'Facebook', 'TikTok', 'LinkedIn', 'Pinterest', 'YouTube', 'Threads', 'X / Twitter'];

    /* ── State ──────────────────────────────────────────────────────────── */
    var currentStep   = 0;
    var answers       = [];
    var recognition   = null;
    var isListening   = false;
    var speechEnabled = !!(window.SpeechRecognition || window.webkitSpeechRecognition);

    /* ── DOM refs ───────────────────────────────────────────────────────── */
    var overlay      = document.getElementById('ap-overlay');
    var progressBar  = document.getElementById('ap-progress-bar');
    var stepLabel    = document.getElementById('ap-step-label');
    var questionText = document.getElementById('ap-question-text');
    var hintText     = document.getElementById('ap-hint-text');
    var micBtn       = document.getElementById('ap-mic-btn');
    var micLabel     = document.getElementById('ap-mic-label');
    var micWrap      = document.getElementById('ap-mic-wrap');
    var textarea     = document.getElementById('ap-textarea');
    var platformsWrap= document.getElementById('ap-platforms');
    var btnBack      = document.getElementById('ap-btn-back');
    var btnNext      = document.getElementById('ap-btn-next');
    var closeBtn     = document.getElementById('ap-close');

    var questionScreen   = document.getElementById('ap-question-screen');
    var processingScreen = document.getElementById('ap-processing-screen');
    var emailScreen      = document.getElementById('ap-email-screen');
    var thankyouScreen   = document.getElementById('ap-thankyou-screen');
    var errorMsg         = document.getElementById('ap-error-msg');

    var emailInput  = document.getElementById('ap-email-input');
    var emailSubmit = document.getElementById('ap-email-submit');
    var processingMsg = document.getElementById('ap-processing-msg');

    /* ── Open / close ───────────────────────────────────────────────────── */
    function openOverlay() {
        currentStep = 0;
        answers = [];
        overlay.removeAttribute('hidden');
        document.body.style.overflow = 'hidden';
        showStep(0);
    }

    function closeOverlay() {
        overlay.setAttribute('hidden', '');
        document.body.style.overflow = '';
        stopListening();
    }

    /* ── Render step ────────────────────────────────────────────────────── */
    function showStep(idx) {
        var q = questions[idx];

        /* progress */
        progressBar.style.width = ((idx / questions.length) * 100) + '%';
        stepLabel.textContent   = 'Question ' + (idx + 1) + ' of ' + questions.length;

        /* content */
        questionText.textContent = q.question;
        hintText.textContent     = q.hint;
        textarea.placeholder     = q.placeholder;
        textarea.value           = answers[idx] || '';

        /* platforms */
        if (q.showPlatforms) {
            platformsWrap.removeAttribute('hidden');
            renderPlatforms(answers[idx] || '');
        } else {
            platformsWrap.setAttribute('hidden', '');
        }

        /* mic availability */
        if (speechEnabled) {
            micWrap.removeAttribute('hidden');
        } else {
            micWrap.setAttribute('hidden', '');
        }

        /* back button */
        btnBack.style.visibility = idx === 0 ? 'hidden' : 'visible';

        stopListening();
        showScreen('question');
    }

    function renderPlatforms(savedAnswer) {
        platformsWrap.innerHTML = '';
        PLATFORMS.forEach(function (p) {
            var checked = savedAnswer.indexOf(p) !== -1;
            var label = document.createElement('label');
            label.className = 'ap-platform-item' + (checked ? ' checked' : '');
            label.innerHTML =
                '<input type="checkbox" value="' + p + '"' + (checked ? ' checked' : '') + '>' +
                '<span>' + p + '</span>';
            label.querySelector('input').addEventListener('change', function () {
                label.classList.toggle('checked', this.checked);
            });
            platformsWrap.appendChild(label);
        });
    }

    function getCheckedPlatforms() {
        var checked = [];
        platformsWrap.querySelectorAll('input[type=checkbox]:checked').forEach(function (cb) {
            checked.push(cb.value);
        });
        return checked;
    }

    function collectAnswer() {
        var base = textarea.value.trim();
        if (questions[currentStep].showPlatforms) {
            var platforms = getCheckedPlatforms();
            if (platforms.length) {
                base = platforms.join(', ') + (base ? '. ' + base : '');
            }
        }
        return base;
    }

    /* ── Screen switching ───────────────────────────────────────────────── */
    function showScreen(name) {
        [questionScreen, processingScreen, emailScreen, thankyouScreen].forEach(function (s) {
            if (s) s.setAttribute('hidden', '');
        });
        var map = {
            question:   questionScreen,
            processing: processingScreen,
            email:      emailScreen,
            thankyou:   thankyouScreen
        };
        if (map[name]) map[name].removeAttribute('hidden');
    }

    /* ── Voice recognition ──────────────────────────────────────────────── */
    function startListening() {
        if (!speechEnabled || isListening) return;
        var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SR();
        recognition.continuous    = false;
        recognition.interimResults = true;
        recognition.lang          = 'en-US';

        recognition.onstart = function () {
            isListening = true;
            micBtn.classList.add('listening');
            micLabel.textContent = 'Listening…';
        };

        recognition.onresult = function (e) {
            var transcript = '';
            for (var i = e.resultIndex; i < e.results.length; i++) {
                transcript += e.results[i][0].transcript;
            }
            textarea.value = transcript;
        };

        recognition.onend = function () {
            isListening = false;
            micBtn.classList.remove('listening');
            micLabel.textContent = 'Tap to speak';
        };

        recognition.onerror = function () {
            isListening = false;
            micBtn.classList.remove('listening');
            micLabel.textContent = 'Tap to speak';
        };

        recognition.start();
    }

    function stopListening() {
        if (recognition && isListening) {
            recognition.stop();
        }
        isListening = false;
        if (micBtn) micBtn.classList.remove('listening');
        if (micLabel) micLabel.textContent = 'Tap to speak';
    }

    /* ── Navigation ─────────────────────────────────────────────────────── */
    btnNext.addEventListener('click', function () {
        var answer = collectAnswer();
        if (!answer) {
            textarea.focus();
            textarea.classList.add('ap-textarea--error');
            setTimeout(function () { textarea.classList.remove('ap-textarea--error'); }, 600);
            return;
        }
        stopListening();
        answers[currentStep] = answer;

        if (currentStep < questions.length - 1) {
            currentStep++;
            showStep(currentStep);
        } else {
            startProcessing();
        }
    });

    btnBack.addEventListener('click', function () {
        if (currentStep > 0) {
            answers[currentStep] = collectAnswer();
            stopListening();
            currentStep--;
            showStep(currentStep);
        }
    });

    closeBtn.addEventListener('click', closeOverlay);

    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closeOverlay();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !overlay.hasAttribute('hidden')) closeOverlay();
    });

    if (micBtn) {
        micBtn.addEventListener('click', function () {
            if (isListening) {
                stopListening();
            } else {
                startListening();
            }
        });
    }

    /* ── Processing screen ──────────────────────────────────────────────── */
    var processingMessages = [
        'Analysing your business…',
        'Researching your industry…',
        'Identifying growth opportunities…',
        'Building your content roadmap…',
        'Almost finished…'
    ];

    function startProcessing() {
        showScreen('processing');
        progressBar.style.width = '90%';
        var msgIdx = 0;
        processingMsg.textContent = processingMessages[0];
        var interval = setInterval(function () {
            msgIdx = (msgIdx + 1) % processingMessages.length;
            processingMsg.textContent = processingMessages[msgIdx];
        }, 1200);
        setTimeout(function () {
            clearInterval(interval);
            showEmailScreen();
        }, 5000);
    }

    /* ── Email screen ───────────────────────────────────────────────────── */
    function showEmailScreen() {
        showScreen('email');
        progressBar.style.width = '95%';
        if (emailInput) emailInput.focus();
    }

    emailSubmit.addEventListener('click', submitForm);

    emailInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') submitForm();
    });

    function submitForm() {
        var email = emailInput.value.trim();
        if (!email || !email.includes('@')) {
            emailInput.classList.add('ap-textarea--error');
            setTimeout(function () { emailInput.classList.remove('ap-textarea--error'); }, 600);
            return;
        }

        emailSubmit.disabled = true;
        emailSubmit.textContent = 'Sending…';
        if (errorMsg) errorMsg.setAttribute('hidden', '');

        var csrfToken = document.querySelector('meta[name="csrf-token"]');

        fetch('/action-plan/submit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept':       'application/json',
                'X-CSRF-TOKEN': csrfToken ? csrfToken.content : ''
            },
            body: JSON.stringify({
                email: email,
                q1:    answers[0] || '',
                q2:    answers[1] || '',
                q3:    answers[2] || '',
                q4:    answers[3] || '',
                q5:    answers[4] || ''
            })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.status === 'ok') {
                progressBar.style.width = '100%';
                document.getElementById('ap-thankyou-email').textContent = data.email;
                showScreen('thankyou');
            } else {
                showError('Something went wrong. Please try again.');
            }
        })
        .catch(function () {
            showError('Connection error. Please try again.');
        })
        .finally(function () {
            emailSubmit.disabled = false;
            emailSubmit.textContent = 'Receive My Action Plan →';
        });
    }

    function showError(msg) {
        if (errorMsg) {
            errorMsg.textContent = msg;
            errorMsg.removeAttribute('hidden');
        }
        emailSubmit.disabled = false;
        emailSubmit.textContent = 'Receive My Action Plan →';
    }

    /* ── Bind trigger buttons ───────────────────────────────────────────── */
    document.querySelectorAll('[data-ap-trigger]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            openOverlay();
        });
    });

})();
