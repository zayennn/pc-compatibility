/* ============================================================
   INTERACTIONS — modal, dropdown, tabs, password UI, toasts, validation
   ============================================================ */

/* ---------- Modal ---------- */
export function initModals() {
  document.querySelectorAll("[data-modal-open]").forEach((trigger) => {
    trigger.addEventListener("click", () => {
      const modal = document.getElementById(trigger.dataset.modalOpen);
      if (!modal) return;
      modal.classList.add("is-open");
      modal.setAttribute("aria-hidden", "false");
      const focusable = modal.querySelector("[data-autofocus], .modal__close, button, a, input");
      if (focusable) focusable.focus();
    });
  });

  document.querySelectorAll(".modal").forEach((modal) => {
    const close = () => {
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
    };
    modal.querySelectorAll("[data-modal-close], .modal__close, .modal__backdrop").forEach((el) => {
      el.addEventListener("click", close);
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && modal.classList.contains("is-open")) close();
    });
  });
}

/* ---------- Dropdown ---------- */
export function initDropdowns() {
  document.querySelectorAll(".dropdown").forEach((dd) => {
    const trigger = dd.querySelector(".dropdown__trigger");
    if (!trigger) return;

    trigger.setAttribute("aria-expanded", "false");

    trigger.addEventListener("click", (e) => {
      e.stopPropagation();
      const open = dd.classList.toggle("is-open");
      trigger.setAttribute("aria-expanded", String(open));
    });
  });

  document.addEventListener("click", () => {
    document.querySelectorAll(".dropdown.is-open").forEach((dd) => {
      dd.classList.remove("is-open");
      dd.querySelector(".dropdown__trigger")?.setAttribute("aria-expanded", "false");
    });
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      document.querySelectorAll(".dropdown.is-open").forEach((dd) => {
        dd.classList.remove("is-open");
        dd.querySelector(".dropdown__trigger")?.setAttribute("aria-expanded", "false");
      });
    }
  });
}

/* ---------- Tabs ---------- */
export function initTabs() {
  document.querySelectorAll("[data-tabs]").forEach((group) => {
    const tabs = [...group.querySelectorAll("[role='tab']")];
    const panels = [...group.querySelectorAll("[role='tabpanel']")];

    const activate = (index) => {
      tabs.forEach((t, i) => t.setAttribute("aria-selected", String(i === index)));
      panels.forEach((p, i) => p.classList.toggle("is-active", i === index));
    };

    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => activate(i));
      tab.addEventListener("keydown", (e) => {
        if (e.key === "ArrowRight") { e.preventDefault(); activate((i + 1) % tabs.length); tabs[(i + 1) % tabs.length].focus(); }
        if (e.key === "ArrowLeft")  { e.preventDefault(); activate((i - 1 + tabs.length) % tabs.length); tabs[(i - 1 + tabs.length) % tabs.length].focus(); }
      });
    });

    const initial = tabs.findIndex((t) => t.getAttribute("aria-selected") === "true");
    activate(initial >= 0 ? initial : 0);
  });
}

/* ---------- Password visibility toggle ---------- */
export function initPasswordToggles() {
  document.querySelectorAll(".input-group__toggle").forEach((btn) => {
    btn.addEventListener("click", () => {
      const input = btn.closest(".input-group")?.querySelector("input");
      if (!input) return;
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
      btn.setAttribute("aria-pressed", String(show));
    });
  });
}

/* ---------- Password strength (visual only) ---------- */
export function initPasswordStrength() {
  document.querySelectorAll("[data-pw-strength]").forEach((input) => {
    const meter = document.querySelector(input.dataset.pwStrength);
    if (!meter) return;

    input.addEventListener("input", () => {
      const v = input.value;
      let score = 0;
      if (v.length >= 8) score++;
      if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
      if (/\d/.test(v)) score++;
      if (/[^A-Za-z0-9]/.test(v)) score++;
      meter.dataset.strength = String(score);
    });
  });
}


/* ---------- Toast Notifications ---------- */
export function initToasts() {
  let stack = document.querySelector(".toast-stack");

  if (!stack) {
    stack = document.createElement("div");
    stack.className = "toast-stack";
    stack.setAttribute("aria-live", "polite");
    stack.setAttribute("aria-atomic", "false");
    document.body.appendChild(stack);
  }

  window.showToast = (message, type = "success", duration = 4000) => {
    if (!message) return;

    const allowedTypes = ["success", "error", "warning", "info"];

    if (!allowedTypes.includes(type)) {
      type = "info";
    }

    const toast = document.createElement("div");
    toast.className = `toast toast--${type}`;
    toast.setAttribute("role", type === "error" ? "alert" : "status");

    const content = document.createElement("span");
    content.className = "toast__message";
    content.textContent = message;

    const closeButton = document.createElement("button");
    closeButton.className = "toast__close";
    closeButton.type = "button";
    closeButton.setAttribute("aria-label", "Dismiss notification");
    closeButton.textContent = "×";

    toast.append(content, closeButton);
    stack.appendChild(toast);

    let timeout;

    const remove = () => {
      clearTimeout(timeout);
      toast.classList.add("is-removing");

      toast.addEventListener("transitionend", () => {
        toast.remove();
      }, { once: true });

      // Fallback kalau transition tidak berjalan.
      setTimeout(() => toast.remove(), 300);
    };

    closeButton.addEventListener("click", remove);

    timeout = setTimeout(remove, duration);

    return toast;
  };

  const flashMessages = window.flashMessages || {};

  ["success", "error", "warning", "info"].forEach((type) => {
    const message = flashMessages[type];
    if (typeof message === "string" && message.trim()) {
      window.showToast(message, type);
    }
  });

  if (Array.isArray(flashMessages.errors) && flashMessages.errors.length) {
    window.showToast(flashMessages.errors.join(" "), "error");
  }
}

/* ---------- Visual-only form validation ---------- */
export function initFormValidation() {
  document.querySelectorAll("form[data-validate]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      let ok = true;

      form.querySelectorAll(".field").forEach((field) => {
        const input = field.querySelector("input, textarea, select");
        if (!input) return;
        field.classList.remove("has-error");

        if (input.required && !input.value.trim()) {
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
        window.showToast && window.showToast("Prototype only — no data was submitted.", "success");
        form.reset();
      }
    });
  });
}