@extends('layouts.auth')

@section('head')
  <title>Seus palpites — {{ $bolao->bol_nome }}</title>
  <meta name="description" content="Informe seus palpites nos jogos ainda abertos do {{ $bolao->bol_nome }}.">
@endsection

@section('content')
  <div class="auth-card__head">
    <span class="auth-eyebrow"><i class="fa-solid fa-futbol" aria-hidden="true"></i> Palpites</span>
    <h1>Olá, {{ $nome }}!</h1>
    <p>Estes são os jogos que <strong>ainda não começaram</strong>. Informe seu palpite em cada um para entrar no bolão.</p>
  </div>

  @if ($jogosAbertos->isEmpty())
    <div class="bolao-palpites-empty">
      <p><i class="fa-solid fa-clock" aria-hidden="true"></i> No momento não há jogos abertos para palpite. Você ainda pode entrar e acompanhar o bolão.</p>
    </div>

    <form method="POST" action="{{ route('bolao.palpites-convidado.store', $bolao->bol_slug) }}" class="auth-form">
      @csrf
      <div class="auth-actions auth-actions--stack">
        <button type="submit" class="btn btn--primary btn--block btn--lg">
          <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Entrar no bolão
        </button>
      </div>
    </form>
  @else
    <form method="POST" action="{{ route('bolao.palpites-convidado.store', $bolao->bol_slug) }}" class="auth-form bolao-palpites-form">
      @csrf

      <ul class="bolao-palpites-list">
        @foreach ($jogosAbertos as $jogo)
          <li class="bolao-palpite-item">
            <div class="bolao-palpite-item__head">
              <span class="bolao-palpite-item__chave">Chave {{ $jogo->jog_chave }}</span>
              <span class="bolao-palpite-item__fase">{{ $jogos->labelFase($jogo->jog_fase) }}</span>
              <time class="bolao-palpite-item__data">{{ $jogos->formatarAgenda($jogo) }}</time>
            </div>
            <p class="bolao-palpite-item__match">
              <strong>{{ $jogo->jog_time_casa }}</strong>
              <span>×</span>
              <strong>{{ $jogo->jog_time_fora }}</strong>
            </p>
            <div class="bolao-palpite-item__inputs">
              <div class="form-group">
                <label class="form-label" for="pal_casa_{{ $jogo->jog_id }}">{{ $jogo->jog_time_casa }}</label>
                <input
                  id="pal_casa_{{ $jogo->jog_id }}"
                  name="palpites[{{ $jogo->jog_id }}][casa]"
                  type="number"
                  min="0"
                  max="20"
                  class="input input--auth bolao-palpite-input"
                  value="{{ old('palpites.'.$jogo->jog_id.'.casa') }}"
                  required
                  inputmode="numeric"
                >
                <x-input-error :messages="$errors->get('palpites.'.$jogo->jog_id.'.casa')" />
              </div>
              <span class="bolao-palpite-sep" aria-hidden="true">×</span>
              <div class="form-group">
                <label class="form-label" for="pal_fora_{{ $jogo->jog_id }}">{{ $jogo->jog_time_fora }}</label>
                <input
                  id="pal_fora_{{ $jogo->jog_id }}"
                  name="palpites[{{ $jogo->jog_id }}][fora]"
                  type="number"
                  min="0"
                  max="20"
                  class="input input--auth bolao-palpite-input"
                  value="{{ old('palpites.'.$jogo->jog_id.'.fora') }}"
                  required
                  inputmode="numeric"
                >
                <x-input-error :messages="$errors->get('palpites.'.$jogo->jog_id.'.fora')" />
              </div>
            </div>
          </li>
        @endforeach
      </ul>

      <p class="form-hint bolao-palpites-hint">Jogos que já começaram ou têm placar oficial não aparecem aqui.</p>

      <div class="auth-actions auth-actions--stack">
        <button type="submit" class="btn btn--primary btn--block btn--lg">
          <i class="fa-solid fa-check" aria-hidden="true"></i> Confirmar palpites e entrar
        </button>
        <a href="{{ route('bolao.show', $bolao->bol_slug) }}" class="btn btn--secondary btn--block">Voltar</a>
      </div>
    </form>
  @endif
@endsection

@section('visual')
  <div class="auth-visual-brand">
    <div class="auth-visual-brand__logo-wrap">
      <img src="{{ asset('images/logoPitaquinho.png') }}" alt="" class="auth-visual-brand__logo" width="180" height="180" decoding="async">
    </div>
    <h2 class="auth-visual-brand__title">{{ $bolao->bol_nome }}</h2>
    <p class="auth-visual-brand__tagline">{{ $jogosAbertos->count() }} jogo(s) aberto(s) para palpite agora.</p>
  </div>
@endsection
