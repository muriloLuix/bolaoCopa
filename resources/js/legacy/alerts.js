/**
 * Alertas padronizados via SweetAlert2.
 */
const BolaoAlert = {
  base() {
    return {
      confirmButtonColor: "#047857",
      cancelButtonColor: "#64748b",
      customClass: {
        popup: "bolao-swal",
        title: "bolao-swal-title",
        htmlContainer: "bolao-swal-text",
        confirmButton: "bolao-swal-btn"
      }
    };
  },

  success(title, text) {
    if (typeof Swal === "undefined") return Promise.resolve();
    return Swal.fire({
      ...this.base(),
      icon: "success",
      title,
      text,
      timer: 2800,
      showConfirmButton: false
    });
  },

  error(title, text) {
    if (typeof Swal === "undefined") return Promise.resolve();
    return Swal.fire({
      ...this.base(),
      icon: "error",
      title,
      text,
      confirmButtonText: "Entendi"
    });
  },

  warning(title, text) {
    if (typeof Swal === "undefined") return Promise.resolve();
    return Swal.fire({
      ...this.base(),
      icon: "warning",
      title,
      text,
      confirmButtonText: "Ok"
    });
  },

  info(title, text) {
    if (typeof Swal === "undefined") return Promise.resolve();
    return Swal.fire({
      ...this.base(),
      icon: "info",
      title,
      text,
      confirmButtonText: "Ok"
    });
  },

  toast(title, icon = "success") {
    if (typeof Swal === "undefined") return;
    const Toast = Swal.mixin({
      toast: true,
      position: "top-end",
      showConfirmButton: false,
      timer: 2600,
      timerProgressBar: true,
      customClass: {
        popup: "bolao-swal-toast",
        title: "bolao-swal-toast-title"
      },
      didOpen: (toast) => {
        toast.addEventListener("mouseenter", Swal.stopTimer);
        toast.addEventListener("mouseleave", Swal.resumeTimer);
      }
    });
    Toast.fire({ icon, title });
  }
};

function faIcon(name, extraClass = "") {
  return `<i class="fa-solid fa-${name}${extraClass ? ` ${extraClass}` : ""}" aria-hidden="true"></i>`;
}

// [Migração Laravel/Vite] Expõe as globais para os demais scripts do bundle.
// Sob o Vite cada arquivo vira um módulo com escopo próprio; sem isto o escopo
// global compartilhado do site estático original se perderia. Comportamento idêntico.
window.BolaoAlert = BolaoAlert;
window.faIcon = faIcon;
