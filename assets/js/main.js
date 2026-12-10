document.addEventListener('DOMContentLoaded', function () {
  const fab = document.getElementById('chatbot-fab');
  const panel = document.getElementById('chatbot-panel');
  const messages = document.getElementById('chatbot-messages');
  const suggestions = document.getElementById('chatbot-suggestions');
  const form = document.getElementById('chatbot-form');
  const input = document.getElementById('chatbot-input');

  function open() { panel.classList.add('open'); fab.style.display = 'none'; }
  function close() { panel.classList.remove('open'); fab.style.display = 'flex'; }
  fab.addEventListener('click', open);

  function addMsg(text) {
    const d = document.createElement('div');
    d.className = 'msg';
    d.textContent = text;
    messages.appendChild(d);
    messages.scrollTop = messages.scrollHeight;
  }

  function send(rawText) {
    const text = (rawText || input.value).trim();
    if (!text) return;
    addMsg('Vous: ' + text);
    input.value = '';
    fetch('/api/chatbot', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message: text })
    }).then(function (r) { return r.json(); }).then(function (d) { addMsg('EVA: ' + d.reply); }).catch(function () { addMsg('EVA: reponse indisponible.'); });
  }

  form.addEventListener('submit', function (e) { e.preventDefault(); send(); });

  function renderSuggestions() {
    suggestions.innerHTML = '';
    ['SAP', 'Odoo', 'Parcours'].forEach(function (label) {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'suggestion';
      b.textContent = label;
      b.addEventListener('click', function () { send(label); suggestions.innerHTML = ''; });
      suggestions.appendChild(b);
    });
  }
  renderSuggestions();
});
