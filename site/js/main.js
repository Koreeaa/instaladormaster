/* ZlSide — interações da landing. Sem bibliotecas. */
(function () {
  'use strict';

  var doc = document;

  /* ------------------------- Menu mobile ------------------------- */
  var toggle = doc.querySelector('.menu-toggle');
  var nav = doc.getElementById('menu');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* --------------------- Cabeçalho ao rolar ---------------------- */
  var header = doc.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ------------------ Máscara de telefone (BR) ------------------- */
  var phone = doc.getElementById('f-phone');
  if (phone) {
    phone.addEventListener('input', function () {
      var d = phone.value.replace(/\D/g, '').slice(0, 11);
      var out = d;
      if (d.length > 2) out = '(' + d.slice(0, 2) + ') ' + d.slice(2);
      if (d.length > 6) {
        var split = d.length > 10 ? 7 : 6;
        out = '(' + d.slice(0, 2) + ') ' + d.slice(2, split) + '-' + d.slice(split);
      }
      phone.value = out;
    });
  }

  /* ----------------------- Envio do lead ------------------------- */
  var form = doc.getElementById('lead-form');
  if (form) {
    var feedback = form.querySelector('.form-feedback');
    var button = form.querySelector('button[type="submit"]');
    var buttonLabel = button ? button.textContent : '';

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var data = {};
      new FormData(form).forEach(function (value, key) {
        data[key] = String(value);
      });
      data.source = window.location.href;

      var name = doc.getElementById('f-name');
      var invalid = false;
      if (!data.name || data.name.trim().length < 2) {
        name.setAttribute('aria-invalid', 'true');
        invalid = true;
      } else {
        name.removeAttribute('aria-invalid');
      }
      if (!data.phone || data.phone.replace(/\D/g, '').length < 10) {
        phone.setAttribute('aria-invalid', 'true');
        invalid = true;
      } else {
        phone.removeAttribute('aria-invalid');
      }
      if (invalid) {
        feedback.className = 'form-feedback is-err';
        feedback.textContent = 'Confira o nome e o WhatsApp com DDD.';
        (doc.querySelector('[aria-invalid="true"]') || name).focus();
        return;
      }

      if (button) {
        button.disabled = true;
        button.textContent = 'Enviando...';
      }
      feedback.className = 'form-feedback';
      feedback.textContent = '';

      fetch('/api.php?r=lead', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
        .then(function (res) {
          if (!res.ok || !res.body.ok) throw new Error(res.body.error || 'falha');
          feedback.className = 'form-feedback is-ok';
          feedback.textContent = feedback.getAttribute('data-success');
          form.reset();
          track('lead', { form: 'lead-form' });
        })
        .catch(function () {
          feedback.className = 'form-feedback is-err';
          feedback.textContent = feedback.getAttribute('data-error');
        })
        .finally(function () {
          if (button) {
            button.disabled = false;
            button.textContent = buttonLabel;
          }
        });
    });
  }

  /* ------------- Eventos de conversão para analytics -------------
     Os nomes dos eventos e o ID de conversão do Google Ads vêm do
     painel, via window.ZLS_TRACK. Nada aqui quebra se estiver vazio. */

  function track(kind, params) {
    var cfg = window.ZLS_TRACK || {};
    var nomeMeta = kind === 'lead' ? (cfg.lead || 'Lead') : (cfg.whatsapp || 'Contact');
    var nomeGa = kind === 'lead' ? 'generate_lead' : 'click_whatsapp';

    try {
      if (typeof window.gtag === 'function') {
        window.gtag('event', nomeGa, params || {});
        if (kind === 'lead' && cfg.adsId && cfg.adsLabel) {
          window.gtag('event', 'conversion', { send_to: cfg.adsId + '/' + cfg.adsLabel });
        }
      }
      if (Array.isArray(window.dataLayer)) {
        window.dataLayer.push(Object.assign({ event: nomeGa }, params));
      }
      if (typeof window.fbq === 'function') window.fbq('track', nomeMeta, params || {});
      if (typeof window.ttq === 'object' && window.ttq && typeof window.ttq.track === 'function') {
        window.ttq.track(kind === 'lead' ? 'SubmitForm' : 'Contact', params || {});
      }
      if (typeof window.lintrk === 'function') window.lintrk('track', {});
      if (typeof window.pintrk === 'function') window.pintrk('track', 'lead', params || {});
    } catch (_) { /* rastreamento nunca deve quebrar a página */ }
  }

  doc.addEventListener('click', function (e) {
    var el = e.target.closest ? e.target.closest('[data-cta]') : null;
    if (el) track('whatsapp', { cta: el.getAttribute('data-cta') });
  });

  /* ---------- Só um item do FAQ aberto por vez (mais limpo) ------ */
  var faqItems = doc.querySelectorAll('.faq-item');
  faqItems.forEach(function (item) {
    item.addEventListener('toggle', function () {
      if (!item.open) return;
      faqItems.forEach(function (other) {
        if (other !== item) other.open = false;
      });
    });
  });

  /* --------------------- Ano no rodapé --------------------------- */
  var year = doc.querySelector('[data-year]');
  if (year) year.textContent = String(new Date().getFullYear());
})();
