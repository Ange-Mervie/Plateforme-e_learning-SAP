(function () {
    'use strict';

    function parseJson(value, fallback) {
        try {
            var parsed = JSON.parse(value || '');
            return Array.isArray(parsed) ? parsed : fallback;
        } catch (error) {
            return fallback;
        }
    }

    function initChatbot() {
        var root = document.getElementById('chatbot-root');
        if (!root) {
            return;
        }

        var fab = document.getElementById('chatbot-fab');
        var panel = document.getElementById('chatbot-panel');
        var messages = document.getElementById('chatbot-messages');
        var suggestions = document.getElementById('chatbot-suggestions');
        var form = document.getElementById('chatbot-form');
        var input = document.getElementById('chatbot-input');
        var closeBtn = document.getElementById('chatbot-close-btn');
        var resetBtn = document.getElementById('chatbot-reset-btn');
        var langBtn = document.getElementById('chatbot-lang-btn');
        if (!fab || !panel || !messages || !suggestions || !form || !input || !closeBtn || !resetBtn || !langBtn) {
            return;
        }

        var lang = root.getAttribute('data-lang') === 'en' ? 'en' : 'fr';
        var langUrlFr = root.getAttribute('data-lang-url-fr') || '/?lang=fr';
        var langUrlEn = root.getAttribute('data-lang-url-en') || '/?lang=en';
        var busy = false;
        var requestSeq = 0;
        var welcomes = {
            fr: root.getAttribute('data-welcome-fr') || '',
            en: root.getAttribute('data-welcome-en') || ''
        };
        var quicks = {
            fr: parseJson(root.getAttribute('data-quick-fr'), []),
            en: parseJson(root.getAttribute('data-quick-en'), [])
        };
        var typingLabels = {
            fr: root.getAttribute('data-typing-fr') || 'EVA est en train d’écrire…',
            en: root.getAttribute('data-typing-en') || 'EVA is typing…'
        };
        var errors = {
            fr: root.getAttribute('data-error-fr') || 'La réponse est momentanément indisponible.',
            en: root.getAttribute('data-error-en') || 'The answer is temporarily unavailable.'
        };
        var labels = {
            fr: { you: 'Vous', eva: 'EVA' },
            en: { you: 'You', eva: 'EVA' }
        };

        function label(key) {
            return labels[lang][key];
        }

        function setBusy(value) {
            busy = value;
            input.disabled = value;
            var submit = form.querySelector('button[type="submit"]');
            if (submit) {
                submit.disabled = value;
            }
        }

        function scrollToBottom(force) {
            var distance = messages.scrollHeight - messages.scrollTop - messages.clientHeight;
            if (force || distance < 120) {
                messages.scrollTop = messages.scrollHeight;
            }
        }

        function addMessage(role, text) {
            var wrapper = document.createElement('div');
            wrapper.className = 'chatbot-message chatbot-message-' + role;

            var author = document.createElement('span');
            author.className = 'chatbot-message-author';
            author.textContent = role === 'user' ? label('you') : label('eva');

            var body = document.createElement('p');
            body.className = 'chatbot-message-text';
            body.textContent = text;

            wrapper.appendChild(author);
            wrapper.appendChild(body);
            messages.appendChild(wrapper);
            scrollToBottom(role === 'user');
            return wrapper;
        }

        function addTyping() {
            var wrapper = document.createElement('div');
            wrapper.className = 'chatbot-message chatbot-message-eva chatbot-typing';
            wrapper.setAttribute('data-chatbot-typing', 'true');

            var author = document.createElement('span');
            author.className = 'chatbot-message-author';
            author.textContent = label('eva');

            var body = document.createElement('p');
            body.className = 'chatbot-message-text';
            body.textContent = typingLabels[lang];

            wrapper.appendChild(author);
            wrapper.appendChild(body);
            messages.appendChild(wrapper);
            scrollToBottom(true);
            return wrapper;
        }

        function clearTyping() {
            var typing = messages.querySelector('[data-chatbot-typing="true"]');
            if (typing) {
                typing.remove();
            }
        }

        function addLinks(links) {
            if (!Array.isArray(links) || !links.length) {
                return;
            }
            var wrapper = document.createElement('div');
            wrapper.className = 'chatbot-links';
            links.slice(0, 4).forEach(function (link) {
                if (!link || typeof link.url !== 'string' || typeof link.label !== 'string') {
                    return;
                }
                var anchor = document.createElement('a');
                anchor.href = link.url;
                anchor.textContent = link.label;
                if (/^https?:\/\//i.test(link.url)) {
                    anchor.target = '_blank';
                    anchor.rel = 'noopener';
                }
                wrapper.appendChild(anchor);
            });
            if (wrapper.children.length) {
                messages.appendChild(wrapper);
                scrollToBottom(true);
            }
        }

        function renderSuggestions(items) {
            suggestions.innerHTML = '';
            if (!Array.isArray(items) || !items.length) {
                suggestions.hidden = true;
                return;
            }
            suggestions.hidden = false;
            items.slice(0, 4).forEach(function (text) {
                if (typeof text !== 'string' || text.trim() === '') {
                    return;
                }
                var button = document.createElement('button');
                button.type = 'button';
                button.className = 'chatbot-suggestion';
                button.textContent = text;
                button.addEventListener('click', function () {
                    send(text);
                });
                suggestions.appendChild(button);
            });
        }

        function resetConversation() {
            requestSeq += 1;
            setBusy(false);
            messages.innerHTML = '';
            suggestions.innerHTML = '';
            var welcome = welcomes[lang] || '';
            if (welcome) {
                addMessage('eva', welcome);
            }
            renderSuggestions(quicks[lang]);

            // Reset status text to default
            var statusText = document.getElementById('chatbot-status-text');
            if (statusText) {
                var configured = root.getAttribute('data-llm-configured') === 'true';
                var providerName = root.getAttribute('data-llm-provider') || 'LLM';
                if (configured) {
                    statusText.textContent = lang === 'fr'
                        ? 'Assistante IA propulsée par ' + providerName
                        : 'AI assistant powered by ' + providerName;
                } else {
                    statusText.textContent = lang === 'fr'
                        ? 'Assistant en mode de secours — configurez une clé API LLM'
                        : 'Assistant in fallback mode — configure an LLM API key';
                    statusText.style.color = '#b36a00';
                }
            }

            if (panel.classList.contains('is-open')) {
                input.focus();
            }
        }

        function setOpen(open) {
            panel.classList.toggle('is-open', open);
            root.classList.toggle('is-open', open);
            fab.setAttribute('aria-expanded', open ? 'true' : 'false');
            panel.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (open) {
                if (!messages.children.length) {
                    resetConversation();
                }
                window.setTimeout(function () {
                    input.focus();
                    scrollToBottom(true);
                }, 80);
            }
        }

        function send(text) {
            var message = String(text || input.value || '').trim();
            if (!message || busy) {
                return;
            }

            addMessage('user', message);
            input.value = '';
            suggestions.innerHTML = '';
            suggestions.hidden = true;
            setBusy(true);
            var sequence = ++requestSeq;
            var typing = addTyping();

            fetch('/api/chatbot', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ message: message, lang: lang })
            }).then(function (response) {
                return response.json().catch(function () {
                    return {};
                }).then(function (data) {
                    if (!response.ok || !data.reply) {
                        throw new Error(data.reply || errors[lang]);
                    }
                    return data;
                });
            }).then(function (data) {
                if (sequence !== requestSeq) {
                    return;
                }
                clearTyping();
                addMessage('eva', data.reply);
                addLinks(data.links);
                renderSuggestions(data.suggestions);

                // Show provider/fallback indicator if available
                if (data.fallback) {
                    var statusText = document.getElementById('chatbot-status-text');
                    if (statusText) {
                        var providerName = root.getAttribute('data-llm-provider') || 'LLM';
                        var msg = lang === 'fr'
                            ? 'Mode de secours — ' + providerName + ' non configuré. Réponses prédéfinies.'
                            : 'Fallback mode — ' + providerName + ' not configured. Predefined responses.';
                        statusText.textContent = msg;
                        statusText.style.color = '#b36a00';
                    }
                } else if (data.provider) {
                    var statusText = document.getElementById('chatbot-status-text');
                    if (statusText) {
                        var modelInfo = data.model ? ' (' + data.model + ')' : '';
                        var msg = lang === 'fr'
                            ? 'Propulsé par ' + data.provider + modelInfo
                            : 'Powered by ' + data.provider + modelInfo;
                        statusText.textContent = msg;
                        statusText.style.color = '';
                    }
                }
            }).catch(function () {
                if (sequence !== requestSeq) {
                    return;
                }
                clearTyping();
                addMessage('eva', errors[lang]);
            }).finally(function () {
                if (sequence !== requestSeq) {
                    return;
                }
                setBusy(false);
                input.focus();
            });
        }

        fab.addEventListener('click', function () {
            setOpen(true);
        });
        closeBtn.addEventListener('click', function () {
            setOpen(false);
            fab.focus();
        });
        resetBtn.addEventListener('click', function () {
            resetConversation();
        });
        langBtn.addEventListener('click', function () {
            var targetLang = lang === 'fr' ? 'en' : 'fr';
            var targetUrl = targetLang === 'en' ? langUrlEn : langUrlFr;
            window.location.href = targetUrl;
        });
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            send();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && panel.classList.contains('is-open')) {
                setOpen(false);
                fab.focus();
            }
        });

        resetConversation();
    }

    function initAutoSubmitFilters() {
        document.querySelectorAll('[data-auto-submit]').forEach(function (element) {
            element.addEventListener('change', function () {
                var form = element.form;
                if (!form) {
                    return;
                }
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            });
        });
    }

    function initContactForm() {
        var form = document.querySelector('[data-contact-form]');
        if (!form) {
            return;
        }

        var feedback = document.getElementById('contact-feedback');
        var submit = document.getElementById('contact-submit');
        var submitLabel = submit ? submit.textContent : '';
        var lang = document.documentElement.lang === 'en' ? 'en' : 'fr';

        function markInvalid(errors) {
            if (!errors || typeof errors !== 'object') {
                return;
            }
            Object.keys(errors).forEach(function (name) {
                var field = form.querySelector('[name="' + name + '"]');
                if (!field) {
                    return;
                }
                field.classList.add('is-invalid');
                field.setAttribute('aria-invalid', 'true');
                field.addEventListener('input', function clear() {
                    field.classList.remove('is-invalid');
                    field.removeAttribute('aria-invalid');
                    field.removeEventListener('input', clear);
                });
            });
        }

        function showSuccess(reference) {
            var card = document.createElement('div');
            card.className = 'success-card';
            card.setAttribute('role', 'status');

            var mark = document.createElement('span');
            mark.className = 'success-mark';
            mark.setAttribute('aria-hidden', 'true');
            mark.textContent = '✓';

            var title = document.createElement('h2');
            title.textContent = form.getAttribute('data-success-title') || (lang === 'en' ? 'Request submitted' : 'Demande enregistrée');

            var message = document.createElement('p');
            message.textContent = form.getAttribute('data-success-message') || '';

            var ref = document.createElement('p');
            ref.className = 'success-reference';
            ref.textContent = (form.getAttribute('data-request-label') || (lang === 'en' ? 'Request number' : 'Numéro de demande')) + ' : ';
            var strong = document.createElement('strong');
            strong.textContent = reference || '';
            ref.appendChild(strong);

            var actions = document.createElement('div');
            actions.className = 'd-flex flex-wrap gap-2';

            var catalog = document.createElement('a');
            catalog.className = 'btn btn-elevate';
            catalog.href = '/catalogue';
            catalog.textContent = form.getAttribute('data-back-label') || (lang === 'en' ? 'Back to catalog' : 'Retour au catalogue');

            var again = document.createElement('a');
            again.className = 'btn btn-elevate-outline';
            again.href = '/contact';
            again.textContent = form.getAttribute('data-again-label') || (lang === 'en' ? 'Send another request' : 'Envoyer une autre demande');

            actions.appendChild(catalog);
            actions.appendChild(again);
            card.appendChild(mark);
            card.appendChild(title);
            card.appendChild(message);
            card.appendChild(ref);
            card.appendChild(actions);
            form.replaceWith(card);
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            var payload = {};
            new FormData(form).forEach(function (value, key) {
                payload[key] = value;
            });

            if (feedback) {
                feedback.hidden = true;
                feedback.textContent = '';
            }
            form.querySelectorAll('.is-invalid').forEach(function (field) {
                field.classList.remove('is-invalid');
                field.removeAttribute('aria-invalid');
            });
            if (submit) {
                submit.disabled = true;
                submit.textContent = lang === 'en' ? 'Sending…' : 'Envoi en cours…';
            }

            fetch('/api/contact', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            }).then(function (response) {
                return response.json().catch(function () {
                    return {};
                }).then(function (data) {
                    if (!response.ok || !data.ok) {
                        var error = new Error(data.message || (lang === 'en' ? 'The request could not be saved.' : 'La demande n’a pas pu être enregistrée.'));
                        error.data = data;
                        throw error;
                    }
                    return data;
                });
            }).then(function (data) {
                showSuccess(data.reference || '');
            }).catch(function (error) {
                if (feedback) {
                    feedback.hidden = false;
                    feedback.textContent = error.data
                        ? error.message
                        : (lang === 'en' ? 'Network error. Please try again.' : 'Erreur réseau. Veuillez réessayer.');
                }
                markInvalid(error.data && error.data.errors);
                if (submit) {
                    submit.disabled = false;
                    submit.textContent = submitLabel;
                }
                if (feedback) {
                    feedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    }

    function initQuizTimer() {
        var timer = document.querySelector('[data-quiz-timer]');
        if (!timer) {
            return;
        }
        var display = timer.querySelector('[data-timer-display]');
        if (!display) {
            return;
        }
        var minutes = parseInt(timer.getAttribute('data-minutes') || '0', 10);
        if (!minutes || minutes < 1) {
            return;
        }
        var remaining = minutes * 60;
        var isEn = document.documentElement.lang === 'en';

        function paint() {
            var safe = Math.max(0, remaining);
            var mins = Math.floor(safe / 60);
            var secs = safe % 60;
            display.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            if (safe <= 60) {
                timer.classList.add('is-ending');
            }
        }

        paint();
        var interval = window.setInterval(function () {
            remaining -= 1;
            paint();
            if (remaining <= 0) {
                window.clearInterval(interval);
                timer.classList.add('is-finished');
                display.textContent = isEn ? 'Time is up' : 'Temps écoulé';
            }
        }, 1000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        initChatbot();
        initAutoSubmitFilters();
        initContactForm();
        initQuizTimer();
    });
})();
