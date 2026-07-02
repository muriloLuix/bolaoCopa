/**
 * Alertas SweetAlert2 nas telas de autenticação e landing (flash do servidor).
 */
import "./legacy/alerts.js";

function showAuthFlash() {
  const flash = window.AUTH_FLASH;
  if (!flash || typeof Swal === "undefined" || window.__authFlashShown) return;

  window.__authFlashShown = true;
  const type = flash.type === "success" ? "success" : "error";
  const method = type === "success" ? "success" : "error";

  window.BolaoAlert?.[method](flash.title || "", flash.text || "");
  delete window.AUTH_FLASH;
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", showAuthFlash);
} else {
  showAuthFlash();
}

export { showAuthFlash };
