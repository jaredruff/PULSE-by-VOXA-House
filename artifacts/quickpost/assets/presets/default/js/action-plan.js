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
    var overlay         = document.getElementById('ap-overlay');
    var progressBar     = document.getElementById('ap-progress-bar');
    var stepLabel       = document.getElementById('ap-step-label');
    var questionText    = document.getElementById('ap-question-text');
    var hintText        = document.getElementById('ap-hint-text');
    var micBtn          = document.getElementById('ap-mic-btn');
    var micLabel        = document.getElementById('ap-mic-label');
    var micWrap         = document.getElementById('ap-mic-wrap');
    var textarea        = document.getElementById('ap-textarea');
    var platformsWrap   = document.getElementById('ap-platforms');
    var btnBack         = document.getElementById('ap-btn-back');
    var btnNext         = document.getElementById('ap-btn-next');
    var closeBtn        = document.getElementById('ap-close');

    var questionScreen   = document.getElementById('ap-question-screen');
    var processingScreen = document.getElementById('ap-processing-screen');
    var emailScreen      = document.getElementById('ap-email-screen');
    var thankyouScreen   = document.getElementById('ap-thankyou-screen');
    var errorMsg         = document.getElementById('ap-error-msg');

    var emailInput      = document.getElementById('ap-email-input');
    var emailSubmit     = document.getElementById('ap-email-submit');
    var processingMsg   = document.getElementById('ap-processing-msg');

    /* ── Open / close ───────────────────────────────────────────────────── */
    function openOverlay() {
        currentStep = 0;
        answers     = [];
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

        progressBar.style.width = ((idx / questions.length) * 100) + '%';
        stepLabel.textContent   = 'Question ' + (idx + 1) + ' of ' + questions.length;

        questionText.textContent = q.question;
        hintText.textContent     = q.hint;
        textarea.placeholder     = q.placeholder;
        textarea.value           = answers[idx] || '';

        if (q.showPlatforms) {
            platformsWrap.removeAttribute('hidden');
            renderPlatforms(answers[idx] || '');
        } else {
            platformsWrap.setAttribute('hidden', '');
        }

        if (speechEnabled) {
            micWrap.removeAttribute('hidden');
        } else {
            micWrap.setAttribute('hidden', '');
        }

        btnBack.style.visibility = idx === 0 ? 'hidden' : 'visible';

        stopListening();
        showScreen('question');
    }

    function renderPlatforms(savedAnswer) {
        platformsWrap.innerHTML = '';
        PLATFORMS.forEach(function (p) {
            var checked = savedAnswer.indexOf(p) !== -1;
            var label   = document.createElement('label');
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
        var SR    = window.SpeechRecognition || window.webkitSpeechRecognition;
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
        if (micBtn)   micBtn.classList.remove('listening');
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
            /* All 5 questions answered — jump straight to email capture */
            progressBar.style.width = '95%';
            showScreen('email');
            if (emailInput) emailInput.focus();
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
            if (isListening) { stopListening(); } else { startListening(); }
        });
    }

    /* ── Email submit + real AI call ─────────────────────────────────────── */
    var processingMessages = [
        'Analysing your business…',
        'Researching your industry…',
        'Identifying growth opportunities…',
        'Mapping your target audience…',
        'Building your content pillars…',
        'Designing your posting schedule…',
        'Crafting your brand voice guide…',
        'Creating your 90-day roadmap…',
        'Compiling your action plan…',
        'Generating your PDF report…',
        'Almost finished…'
    ];
    var processingInterval = null;

    function startProcessingAnimation() {
        var msgIdx = 0;
        processingMsg.textContent = processingMessages[0];
        processingInterval = setInterval(function () {
            msgIdx = (msgIdx + 1) % processingMessages.length;
            processingMsg.textContent = processingMessages[msgIdx];
        }, 2500);
    }

    function stopProcessingAnimation() {
        if (processingInterval) {
            clearInterval(processingInterval);
            processingInterval = null;
        }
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

        /* Show processing screen immediately while the real API call runs */
        showScreen('processing');
        startProcessingAnimation();
        progressBar.style.width = '97%';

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
        .then(function (res) {
            if (res.status === 429) {
                stopProcessingAnimation();
                showEmailScreenWithError('You\'ve submitted too many requests — please wait a few minutes before trying again.');
                return null;
            }
            return res.json();
        })
        .then(function (data) {
            if (!data) return;
            stopProcessingAnimation();
            if (data.status === 'ok') {
                progressBar.style.width = '100%';
                document.getElementById('ap-thankyou-email').textContent = data.email;

                var dlBtn = document.getElementById('ap-download-btn');
                if (dlBtn && data.download) {
                    dlBtn.href = data.download;
                    dlBtn.removeAttribute('hidden');
                }

                var emailNote = document.getElementById('ap-thankyou-sub');
                if (emailNote) {
                    if (data.email_sent) {
                        emailNote.textContent =
                            'Your personalised Social Media Action Plan has been generated and a copy has been sent to ' +
                            data.email + '. Download it below too.';
                    } else {
                        emailNote.textContent =
                            'Your personalised Social Media Action Plan is ready to download below. ' +
                            '(Email delivery was not available — please use the download button.)';
                    }
                }

                showScreen('thankyou');
            } else {
                showEmailScreenWithError(data.message || 'Something went wrong — please try again.');
            }
        })
        .catch(function () {
            stopProcessingAnimation();
            showEmailScreenWithError('Connection error — please try again.');
        });
    }

    function showEmailScreenWithError(msg) {
        showScreen('email');
        progressBar.style.width = '95%';
        emailSubmit.disabled    = false;
        emailSubmit.textContent = 'Receive My Action Plan →';
        if (errorMsg) {
            errorMsg.textContent = msg;
            errorMsg.removeAttribute('hidden');
        }
    }

    /* ── Bind trigger buttons ───────────────────────────────────────────── */
    document.querySelectorAll('[data-ap-trigger]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            openOverlay();
        });
    });

})();
