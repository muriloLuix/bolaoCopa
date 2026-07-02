@php
  $flash = session('auth_flash');
  $errorMessage = (isset($errors) && $errors->any()) ? $errors->first() : null;
  $authFlashPayload = $flash ?: ($errorMessage ? [
      'type' => 'error',
      'title' => 'Não foi possível continuar',
      'text' => $errorMessage,
  ] : null);
@endphp
@if ($authFlashPayload)
  <script>
    window.AUTH_FLASH = @json($authFlashPayload);
  </script>
@endif
