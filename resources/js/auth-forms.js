/**
 * Melhorias dos formulários de auth: toggle de senha e cadastro em etapas.
 */

let passwordToggleBound = false;

const PASSWORD_CHECKS = {
  length: (value) => value.length >= 6,
  upper: (value) => /[A-Z]/.test(value),
  lower: (value) => /[a-z]/.test(value),
  special: (value) => /[^A-Za-z0-9]/.test(value),
};

export function isPasswordStrong(value) {
  return Object.values(PASSWORD_CHECKS).every((check) => check(value));
}

export function initAuthForms(root = document.getElementById("auth-form-body")) {
  if (!root) return;
  bindPasswordToggles();
  initPasswordRules(root);
  initRegisterWizard(root);
}

function bindPasswordToggles() {
  if (passwordToggleBound) return;
  passwordToggleBound = true;

  document.addEventListener("click", (event) => {
    const btn = event.target.closest("[data-password-toggle]");
    if (!btn) return;

    const wrap = btn.closest(".input-wrap--password");
    const input = wrap?.querySelector("input");
    if (!input) return;

    const show = input.type === "password";
    input.type = show ? "text" : "password";
    btn.setAttribute("aria-pressed", show ? "true" : "false");
    btn.setAttribute("aria-label", show ? "Ocultar senha" : "Mostrar senha");

    const icon = btn.querySelector("i");
    if (icon) {
      icon.classList.toggle("fa-eye", !show);
      icon.classList.toggle("fa-eye-slash", show);
    }
  });
}

function initPasswordRules(root) {
  const passwordInput = root.querySelector("[data-password-rules-input]");
  const rulesList = root.querySelector("[data-password-rules]");
  if (!passwordInput || !rulesList) return;

  const confirmInput = root.querySelector("[data-password-confirm]");
  const matchHint = root.querySelector("[data-password-match]");

  function updateRuleItem(item, valid) {
    item.classList.toggle("is-valid", valid);
    item.classList.toggle("is-invalid", !valid);
    const icon = item.querySelector("i");
    if (icon) {
      icon.classList.toggle("fa-circle-check", valid);
      icon.classList.toggle("fa-circle-xmark", !valid);
    }
  }

  function updateRules() {
    const value = passwordInput.value;
    rulesList.querySelectorAll("[data-rule]").forEach((item) => {
      const rule = item.dataset.rule;
      const check = PASSWORD_CHECKS[rule];
      updateRuleItem(item, check ? check(value) : false);
    });
  }

  function updateMatch() {
    if (!confirmInput || !matchHint) return;
    const confirm = confirmInput.value;
    if (!confirm) {
      matchHint.hidden = true;
      matchHint.classList.remove("is-valid");
      return;
    }
    const matches = passwordInput.value === confirm;
    matchHint.hidden = false;
    matchHint.classList.toggle("is-valid", matches);
    matchHint.classList.toggle("is-invalid", !matches);
    const icon = matchHint.querySelector("i");
    if (icon) {
      icon.classList.toggle("fa-circle-check", matches);
      icon.classList.toggle("fa-circle-xmark", !matches);
    }
    matchHint.querySelector("span").textContent = matches
      ? "As senhas coincidem"
      : "As senhas não coincidem";
  }

  passwordInput.addEventListener("input", () => {
    updateRules();
    updateMatch();
  });

  confirmInput?.addEventListener("input", updateMatch);

  updateRules();
}

function initRegisterWizard(root) {
  const form = root.querySelector("#register-wizard");
  if (!form || form.dataset.wizardReady === "true") return;

  form.dataset.wizardReady = "true";

  const totalSteps = 3;
  let currentStep = parseInt(form.dataset.initialStep || "1", 10);
  if (Number.isNaN(currentStep) || currentStep < 1 || currentStep > totalSteps) {
    currentStep = 1;
  }

  const panels = [...form.querySelectorAll("[data-wizard-step]")];
  const indicators = [...form.querySelectorAll("[data-step-indicator]")];
  const btnBack = form.querySelector("[data-wizard-back]");
  const btnNext = form.querySelector("[data-wizard-next]");
  const btnSubmit = form.querySelector("[data-wizard-submit]");
  const progressBar = form.querySelector("[data-wizard-progress]");

  function panelFor(step) {
    return panels.find((p) => parseInt(p.dataset.wizardStep, 10) === step);
  }

  function fieldsFor(step) {
    const panel = panelFor(step);
    if (!panel) return [];
    return [...panel.querySelectorAll("input, select, textarea")].filter(
      (el) => !el.disabled && el.type !== "hidden"
    );
  }

  function validateStep(step) {
    if (step === 3) {
      const password = form.querySelector("#password");
      const confirm = form.querySelector("#password_confirmation");

      if (!password || !isPasswordStrong(password.value)) {
        password?.focus({ preventScroll: true });
        password?.setCustomValidity(
          "A senha precisa atender todos os critérios abaixo."
        );
        password?.reportValidity();
        password?.setCustomValidity("");
        return false;
      }

      if (!confirm || password.value !== confirm.value) {
        confirm?.focus({ preventScroll: true });
        confirm?.setCustomValidity("As senhas precisam ser iguais.");
        confirm?.reportValidity();
        confirm?.setCustomValidity("");
        return false;
      }
    }

    const fields = fieldsFor(step);
    let valid = true;

    fields.forEach((field) => {
      if (!field.checkValidity()) {
        valid = false;
        field.reportValidity();
      }
    });

    return valid;
  }

  function updateUi() {
    panels.forEach((panel) => {
      const step = parseInt(panel.dataset.wizardStep, 10);
      const active = step === currentStep;
      panel.hidden = !active;
      panel.classList.toggle("auth-wizard-panel--active", active);
    });

    indicators.forEach((item) => {
      const step = parseInt(item.dataset.stepIndicator, 10);
      item.classList.toggle("is-active", step === currentStep);
      item.classList.toggle("is-done", step < currentStep);
    });

    if (progressBar) {
      const pct = ((currentStep - 1) / (totalSteps - 1)) * 100;
      progressBar.style.setProperty("--wizard-progress", `${pct}%`);
    }

    if (btnBack) btnBack.hidden = currentStep === 1;
    if (btnNext) btnNext.hidden = currentStep === totalSteps;
    if (btnSubmit) btnSubmit.hidden = currentStep !== totalSteps;

    const activePanel = panelFor(currentStep);
    const focusTarget =
      activePanel?.querySelector("[autofocus]") ||
      activePanel?.querySelector(".input--auth, .input");
    focusTarget?.focus({ preventScroll: true });
  }

  function goTo(step) {
    currentStep = Math.max(1, Math.min(totalSteps, step));
    updateUi();
  }

  btnBack?.addEventListener("click", () => goTo(currentStep - 1));

  btnNext?.addEventListener("click", () => {
    if (!validateStep(currentStep)) return;
    goTo(currentStep + 1);
  });

  form.addEventListener("keydown", (event) => {
    if (event.key !== "Enter") return;
    if (event.target.tagName === "TEXTAREA") return;

    if (currentStep < totalSteps) {
      event.preventDefault();
      if (validateStep(currentStep)) goTo(currentStep + 1);
    }
  });

  form.addEventListener("submit", (event) => {
    if (!validateStep(3)) {
      event.preventDefault();
      goTo(3);
    }
  });

  goTo(currentStep);
}
