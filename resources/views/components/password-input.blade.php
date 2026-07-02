@props(['disabled' => false])

<div class="input-wrap input-wrap--password">
  <i class="fa-solid fa-lock input-wrap__icon" aria-hidden="true"></i>
  <input
    @disabled($disabled)
    type="password"
    {{ $attributes->merge(['class' => 'input input--auth']) }}
  />
  <button
    type="button"
    class="input-toggle-pwd"
    data-password-toggle
    aria-label="Mostrar senha"
    aria-pressed="false"
  >
    <i class="fa-solid fa-eye" aria-hidden="true"></i>
  </button>
</div>
