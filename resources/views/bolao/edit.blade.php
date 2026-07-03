@extends('layouts.dashboard')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Editar — {{ $bolao->bol_nome }}</title>
  @include('partials.favicon')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
  <x-vite-assets :assets="['resources/css/app-dashboard.css']" />
@endsection

@section('page_title', 'Editar bolão')
@section('page_subtitle', $bolao->bol_nome . ' — configure regras, acesso e funcionalidades.')

@section('content')
  @if (session('status') === 'bolao-updated')
    <div class="dash-alert dash-alert--ok" role="status">Alterações salvas com sucesso.</div>
  @endif
  @if (session('status') === 'pen-vencedor-updated')
    <div class="dash-alert dash-alert--ok" role="status">Vencedor dos pênaltis atualizado.</div>
  @endif

  <div class="dash-manage-grid">
    <section class="card dash-manage-form">
      <form method="POST" action="{{ route('bolao.manage.update', $bolao->bol_slug) }}">
        @csrf
        @method('PATCH')

        <h2 class="dash-manage-section-title"><i class="fa-solid fa-pen"></i> Informações gerais</h2>

        <div class="form-group">
          <label class="form-label" for="bol_nome">Nome do bolão</label>
          <input id="bol_nome" name="bol_nome" class="input" value="{{ old('bol_nome', $bolao->bol_nome) }}" required>
          <x-input-error :messages="$errors->get('bol_nome')" />
        </div>

        <div class="form-group">
          <label class="form-label" for="bol_descricao">Descrição</label>
          <textarea id="bol_descricao" name="bol_descricao" class="input" rows="3">{{ old('bol_descricao', $bolao->bol_descricao) }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="bol_premio">Prêmio</label>
          <input id="bol_premio" name="bol_premio" class="input" value="{{ old('bol_premio', $bolao->bol_premio) }}" placeholder="Ex.: R$ 120">
        </div>

        <div class="dash-manage-row">
          <div class="form-group">
            <label class="form-label" for="bol_pts_exato">Pts placar exato</label>
            <input id="bol_pts_exato" type="number" min="1" max="20" name="bol_pts_exato" class="input" value="{{ old('bol_pts_exato', $bolao->bol_pts_exato) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="bol_pts_vencedor">Pts vencedor</label>
            <input id="bol_pts_vencedor" type="number" min="0" max="20" name="bol_pts_vencedor" class="input" value="{{ old('bol_pts_vencedor', $bolao->bol_pts_vencedor) }}" required>
          </div>
        </div>

        <h2 class="dash-manage-section-title"><i class="fa-solid fa-futbol"></i> Regra de placar</h2>

        <div class="form-group">
          <label class="form-label" for="bol_placar_modo">Qual placar vale para pontuação?</label>
          <select id="bol_placar_modo" name="bol_placar_modo" class="input">
            <option value="regulamentar" @selected(old('bol_placar_modo', $bolao->placarModo()) === 'regulamentar')>
              Tempo regulamentar (90 min) — empate segue nos pênaltis só para o chaveamento
            </option>
            <option value="final" @selected(old('bol_placar_modo', $bolao->placarModo()) === 'final')>
              Placar final — inclui prorrogação e gols na prorrogação
            </option>
          </select>
          <p class="form-hint">Ex.: Bélgica 2×2 Senegal nos 90 min (pênaltis) vs placar final 3×2. A alteração vale na hora, sem novo sync.</p>
          <x-input-error :messages="$errors->get('bol_placar_modo')" />
        </div>

        <h2 class="dash-manage-section-title"><i class="fa-solid fa-lock"></i> Acesso</h2>

        <div class="form-group">
          <label class="form-label" for="bol_acesso">Visibilidade</label>
          <select id="bol_acesso" name="bol_acesso" class="input">
            <option value="empresa" @selected(old('bol_acesso', $bolao->bol_acesso) === 'empresa')>Empresa — só criador e IDs permitidos veem no painel</option>
            <option value="link" @selected(old('bol_acesso', $bolao->bol_acesso) === 'link')>Por link — qualquer um com a URL pode jogar</option>
            <option value="publico" @selected(old('bol_acesso', $bolao->bol_acesso) === 'publico')>Público — listado para todos (futuro)</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="bol_usuarios_permitidos">IDs de usuários permitidos no painel</label>
          <input id="bol_usuarios_permitidos" name="bol_usuarios_permitidos" class="input" value="{{ old('bol_usuarios_permitidos', implode(', ', $bolao->usuariosPermitidosIds())) }}" placeholder="Ex.: 1, 2, 5">
          <p class="form-hint">Separados por vírgula. Além do criador, só estes usuários logados verão o bolão no dashboard.</p>
        </div>

        <label class="form-checkbox">
          <input type="checkbox" name="bol_convidados_sem_conta" value="1" @checked(old('bol_convidados_sem_conta', $bolao->bol_convidados_sem_conta))>
          <span>Permitir entrada de convidados sem cadastro (só o nome)</span>
        </label>

        <h2 class="dash-manage-section-title"><i class="fa-solid fa-star"></i> Funcionalidades</h2>
        <p class="dash-manage-note">Criar bolão é grátis. Marque os extras que deseja ativar neste bolão.</p>

        <ul class="dash-func-list">
          @foreach ($funcionalidades as $key => $func)
            <li>
              <label class="form-checkbox dash-func-item">
                <input type="checkbox" name="func_{{ $key }}" value="1" @checked($bolao->funcionalidadeAtiva($key, $key === 'chaveamento_visual'))>
                <span>
                  <strong>{{ $func['label'] }}</strong>
                  @if ($func['extra'])<span class="badge badge--gold">Extra</span>@endif
                  <small>{{ $func['desc'] }}</small>
                </span>
              </label>
            </li>
          @endforeach
        </ul>

        <div class="dash-manage-actions">
          <button type="submit" class="btn btn--primary">Salvar alterações</button>
          <a href="{{ route('dashboard') }}" class="btn btn--secondary">Voltar ao painel</a>
        </div>
      </form>
    </section>

    @if ($jogosPendentesPenaltis->isNotEmpty())
      <section class="card dash-manage-form">
        <h2 class="dash-manage-section-title"><i class="fa-solid fa-futbol"></i> Empates decididos nos pênaltis</h2>
        <p class="dash-manage-note">
          A API ainda não informou quem venceu a disputa de pênaltis destes jogos. Escolha o vencedor manualmente
          — assim que a API trouxer o resultado, ele passa a valer automaticamente de novo.
        </p>

        <ul class="dash-func-list">
          @foreach ($jogosPendentesPenaltis as $jogo)
            <li>
              <form method="POST" action="{{ route('bolao.manage.jogos.pen-vencedor', [$bolao->bol_slug, $jogo->jog_id]) }}" class="dash-manage-row">
                @csrf
                @method('PATCH')
                <span>{{ $jogo->jog_time_casa }} {{ $jogo->jog_rt_casa ?? $jogo->jog_final_casa }}×{{ $jogo->jog_rt_fora ?? $jogo->jog_final_fora }} {{ $jogo->jog_time_fora }}</span>
                <select name="jog_pen_vencedor" class="input" required>
                  <option value="" disabled selected>Quem venceu nos pênaltis?</option>
                  <option value="{{ $jogo->jog_time_casa }}" @selected($jogo->jog_pen_vencedor === $jogo->jog_time_casa)>{{ $jogo->jog_time_casa }}</option>
                  <option value="{{ $jogo->jog_time_fora }}" @selected($jogo->jog_pen_vencedor === $jogo->jog_time_fora)>{{ $jogo->jog_time_fora }}</option>
                </select>
                <button type="submit" class="btn btn--primary btn--sm">Salvar</button>
              </form>
            </li>
          @endforeach
        </ul>
      </section>
    @endif

    <aside class="dash-manage-aside">
      <section class="card dash-manage-link-box">
        <h2><i class="fa-solid fa-link"></i> Link para jogar</h2>
        <p>Compartilhe com os participantes. Eles entram com o nome, sem criar conta.</p>
        <code class="dash-manage-url">{{ $bolao->urlJogar() }}</code>
        <a href="{{ $bolao->urlJogar() }}" target="_blank" rel="noopener" class="btn btn--primary btn--block btn--sm">
          Abrir bolão <i class="fa-solid fa-arrow-up-right-from-square"></i>
        </a>
      </section>

      <section class="card dash-manage-link-box">
        <h2><i class="fa-solid fa-users"></i> Participantes</h2>
        <p>{{ $bolao->participantes()->count() }} cadastrados neste bolão.</p>
        <ul class="dash-manage-participants">
          @foreach ($bolao->participantes()->orderBy('par_ordem')->get() as $p)
            <li>
              {{ $p->par_nome }}
              @if ($p->par_convidado)<span class="badge badge--soon">Convidado</span>@endif
            </li>
          @endforeach
        </ul>
      </section>
    </aside>
  </div>
@endsection
