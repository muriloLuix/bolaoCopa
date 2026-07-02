/**
 * Transições suaves entre telas de autenticação (login, cadastro, senha).
 * Intercepta links internos, busca o HTML e troca só o formulário — sem reload completo.
 */
import { initAuthForms } from "./auth-forms.js";
import { showAuthFlash } from "./auth-alerts.js";

(function () {
  "use strict";

  const AUTH_ROUTE =
    /^\/(login|register|forgot-password|reset-password(?:\/[^/]+)?)\/?$/;

  const ROUTE_ORDER = {
    "/login": 0,
    "/register": 1,
    "/forgot-password": 2,
    "/reset-password": 3,
  };

  let navigating = false;
  let lastPath = window.location.pathname;

  function bodyEl() {
    return document.getElementById("auth-form-body");
  }

  function normalizePath(pathname) {
    if (pathname.startsWith("/reset-password")) return "/reset-password";
    return pathname.replace(/\/$/, "") || "/";
  }

  function isAuthUrl(pathname) {
    return AUTH_ROUTE.test(pathname);
  }

  function isAuthNavAnchor(anchor) {
    if (!anchor || anchor.tagName !== "A") return false;
    if (anchor.hasAttribute("download") || anchor.target === "_blank") return false;
    if (anchor.origin !== window.location.origin) return false;
    return isAuthUrl(anchor.pathname);
  }

  function wait(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
  }

  function directionFor(fromPath, toPath) {
    const from = ROUTE_ORDER[normalizePath(fromPath)] ?? 0;
    const to = ROUTE_ORDER[normalizePath(toPath)] ?? 0;
    return to >= from ? 1 : -1;
  }

  function prefersReducedMotion() {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  }

  async function animateSwap(applySwap, direction) {
    const el = bodyEl();
    if (!el || prefersReducedMotion()) {
      applySwap();
      return;
    }

    if (typeof document.startViewTransition === "function") {
      document.startViewTransition(applySwap);
      await wait(320);
      return;
    }

    const leaveClass =
      direction > 0 ? "auth-form-body--leave-forward" : "auth-form-body--leave-back";
    const enterClass =
      direction > 0 ? "auth-form-body--enter-forward" : "auth-form-body--enter-back";

    el.classList.add("auth-form-body--leaving", leaveClass);
    await wait(220);

    applySwap();

    el.classList.remove("auth-form-body--leaving", leaveClass);
    el.classList.add("auth-form-body--entering", enterClass);
    await wait(340);
    el.classList.remove("auth-form-body--entering", enterClass);
  }

  async function swapContent(html, url, direction) {
    const doc = new DOMParser().parseFromString(html, "text/html");
    const nextBody = doc.getElementById("auth-form-body");
    const title = doc.querySelector("title")?.textContent;

    if (!nextBody || !bodyEl()) {
      window.location.href = url;
      return;
    }

    const applySwap = () => {
      bodyEl().innerHTML = nextBody.innerHTML;
      if (title) document.title = title;
      initAuthForms(bodyEl());
      showAuthFlash();
    };

    await animateSwap(applySwap, direction);
  }

  async function navigate(url, { push = true, direction = null } = {}) {
    if (navigating || !bodyEl()) return;

    const target = new URL(url, window.location.href);
    if (!isAuthUrl(target.pathname)) {
      window.location.href = target.href;
      return;
    }

    navigating = true;

    try {
      const res = await fetch(target.href, {
        headers: {
          Accept: "text/html",
          "X-Requested-With": "XMLHttpRequest",
        },
        credentials: "same-origin",
      });

      if (!res.ok) throw new Error(`HTTP ${res.status}`);

      const html = await res.text();
      const dir =
        direction ??
        directionFor(window.location.pathname, target.pathname);

      await swapContent(html, target.href, dir);

      if (push) {
        history.pushState({ authTransition: true }, "", target.href);
      }

      lastPath = target.pathname;
    } catch {
      window.location.href = target.href;
    } finally {
      navigating = false;
    }
  }

  document.addEventListener("click", (event) => {
    const anchor = event.target.closest("a");
    if (!isAuthNavAnchor(anchor)) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    event.preventDefault();
    navigate(anchor.href);
  });

  window.addEventListener("popstate", () => {
    if (!bodyEl()) return;
    const dir = directionFor(lastPath, window.location.pathname);
    lastPath = window.location.pathname;
    navigate(window.location.href, { push: false, direction: dir });
  });

  if (bodyEl()) {
    if (!history.state?.authTransition) {
      history.replaceState({ authTransition: true }, "", window.location.href);
    }
    initAuthForms(bodyEl());
  }
})();
