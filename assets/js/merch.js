(function () {
  var form = document.querySelector('.merch-form');
  var feedback = document.getElementById('merch-feedback');
  if (!form || !feedback) return;
  document.querySelectorAll('[data-merch-product]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault();
      form.elements.product.value = link.getAttribute('data-merch-product');
      document.getElementById('merch-order').scrollIntoView({ block: 'start' });
      form.elements.name.focus({ preventScroll: true });
    });
  });
  if (!window.fetch || !window.AbortController || !window.FormData) return;
  var busy = false;
  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    if (busy) return;
    busy = true;
    var button = form.querySelector('[type="submit"]');
    var label = button.textContent;
    button.disabled = true;
    button.textContent = 'Sending…';
    form.setAttribute('aria-busy', 'true');
    var controller = new AbortController();
    var timeout = setTimeout(function () { controller.abort(); }, 25000);
    try {
      // The existing WordPress input named "action" shadows form.action.
      var response = await fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), credentials: 'same-origin', cache: 'no-store', signal: controller.signal });
      var destination = new URL(response.url);
      if (!response.ok || destination.origin !== location.origin) throw new Error('Unconfirmed response');
      var status = destination.searchParams.get('merch_status');
      var documentResult = new DOMParser().parseFromString(await response.text(), 'text/html');
      var notice = documentResult.getElementById('merch-feedback');
      if (!notice || !notice.textContent.trim() || !status) throw new Error('No confirmation');
      if (['stored_email_accepted', 'stored_email_failed', 'duplicate'].includes(status)) {
        location.assign(destination.href.split('#')[0] + '#merch-order');
        return;
      }
      // Keep user-entered fields only in the open page, never in local storage/cookies.
      var freshNonce = documentResult.querySelector('[name="holt_merch_nonce"]');
      if (freshNonce) form.elements.holt_merch_nonce.value = freshNonce.value;
      feedback.textContent = status === 'expired' && freshNonce ? 'The form has been refreshed. Your entries are still here; please send your request again.' : notice.textContent;
    } catch (_) {
      feedback.textContent = 'We could not confirm the response. Your request may have arrived. Your entries are still here; try again or use the email link below.';
    } finally {
      clearTimeout(timeout);
      busy = false;
      button.disabled = false;
      button.textContent = label;
      form.removeAttribute('aria-busy');
    }
    feedback.hidden = false;
    feedback.focus();
  });
})();
