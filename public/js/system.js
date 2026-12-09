/* ============================================================
   SYSTEM — retry button on 500. Visual only.
   ============================================================ */

export function initSystem() {
  const retry = document.querySelector('[data-retry]');
  if (!retry) return;

  retry.addEventListener('click', () => {
    const original = retry.textContent;
    retry.disabled = true;
    retry.textContent = 'Retrying…';

    setTimeout(() => {
      retry.disabled = false;
      retry.textContent = original;
      window.showToast?.('Retry is a frontend prototype — nothing happens.', 'warning');
    }, 1400);
  });
}