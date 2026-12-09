/* ============================================================
   AUTH — shared behaviors for login, register, forgot, reset, verify
   No real auth. No form submission. No backend calls.
   ============================================================ */

export function initAuth() {
  initPasswordToggles();
  initPasswordStrength();
  initFormValidation();
  initSocialButtons();
  initResendVerification();
}

/* ---------- Password visibility ---------- */
function initPasswordToggles() {
  document.querySelectorAll("[data-toggle-pw]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const input = document.getElementById(btn.dataset.togglePw);
      if (!input) return;
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.setAttribute("aria-pressed", String(show));
      btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
    });
  });
}

/* ---------- Password strength ---------- */
function initPasswordStrength() {
  document.querySelectorAll("[data-pw-strength-for]").forEach((meter) => {
    const input = document.getElementById(meter.dataset.pwStrengthFor);
    if (!input) return;
    const label = meter.querySelector("[data-pw-label]");
    const labels = ["Enter a password", "Weak", "Fair", "Good", "Strong"];

    const compute = (v) => {
      if (!v) return 0;
      let score = 0;
      if (v.length >= 8) score++;
      if (v.length >= 12) score++;
      if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
      if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) score++;
      return Math.min(4, Math.max(1, score));
    };

    input.addEventListener("input", () => {
      const score = compute(input.value);
      meter.dataset.strength = String(score);
      if (label) label.textContent = labels[score] || labels[0];
    });
  });
}

/* ---------- Form validation ---------- */
function initFormValidation() {
  document.querySelectorAll("[data-auth-form]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      let ok = true;

      form.querySelectorAll(".auth-field, .field").forEach((field) => {
        const input = field.querySelector("input, textarea, select");
        if (!input) return;
        field.classList.remove("has-error");
        const value = (input.type === "checkbox") ? input.checked : input.value.trim();

        if (input.required && !value) {
          field.classList.add("has-error");
          ok = false;
          return;
        }

        if (input.type === "email" && input.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
          field.classList.add("has-error");
          ok = false;
        }

        if (input.dataset.match) {
          const other = form.querySelector(`[name="${input.dataset.match}"]`);
          if (other && other.value !== input.value) {
            field.classList.add("has-error");
            ok = false;
          }
        }
      });

      if (ok) {
        const successMessage = form.dataset.successMessage || "This is a frontend prototype — no data was submitted.";
        window.showToast?.(successMessage, "success");
        // Note: no navigation, no reset — this is a prototype.
      } else {
        window.showToast?.("Please fix the highlighted fields.", "warning");
      }
    });
  });
}

/* ---------- Social buttons ---------- */
function initSocialButtons() {
  document.querySelectorAll("[data-social]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const provider = btn.dataset.social || "Social";
      window.showToast?.(`${provider} sign-in is a frontend prototype — no authentication happens.`, "warning");
    });
  });
}

/* ---------- Resend verification (visual only) ---------- */
function initResendVerification() {
  const btn = document.querySelector("[data-resend]");
  if (!btn) return;
  const cooldownEl = document.querySelector("[data-resend-cooldown]");
  let timer = null;

  btn.addEventListener("click", () => {
    if (btn.disabled) return;
    window.showToast?.("Verification email 'sent' — this is a frontend prototype.", "success");
    btn.disabled = true;
    let remaining = 30;

    const tick = () => {
      if (cooldownEl) {
        cooldownEl.textContent = `You can resend in ${remaining}s.`;
        cooldownEl.classList.add("is-active");
      }
      remaining--;
      if (remaining < 0) {
        clearInterval(timer);
        btn.disabled = false;
        btn.textContent = "Resend verification";
        if (cooldownEl) {
          cooldownEl.textContent = "";
          cooldownEl.classList.remove("is-active");
        }
      } else {
        btn.textContent = `Resend in ${remaining}s`;
      }
    };

    tick();
    timer = setInterval(tick, 1000);
  });
}