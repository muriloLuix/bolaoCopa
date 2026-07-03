/**
 * Pitaquinho — Painel (/dashboard)
 * Sidebar mobile (drawer) e backdrop.
 */
(function () {
  "use strict";

  const app = document.getElementById("dash-app");
  const sidebar = document.getElementById("dash-sidebar");
  const openBtn = document.getElementById("dash-sidebar-open");
  const closeBtn = document.getElementById("dash-sidebar-close");
  const backdrop = document.getElementById("dash-backdrop");

  if (!app || !sidebar) return;

  function openSidebar() {
    app.classList.add("is-sidebar-open");
    if (backdrop) backdrop.hidden = false;
    openBtn?.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
  }

  function closeSidebar() {
    app.classList.remove("is-sidebar-open");
    if (backdrop) backdrop.hidden = true;
    openBtn?.setAttribute("aria-expanded", "false");
    document.body.style.overflow = "";
  }

  openBtn?.addEventListener("click", openSidebar);
  closeBtn?.addEventListener("click", closeSidebar);
  backdrop?.addEventListener("click", closeSidebar);

  sidebar.addEventListener("click", (e) => {
    if (e.target.closest("a")) closeSidebar();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeSidebar();
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 768) closeSidebar();
  });
})();
