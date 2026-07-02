  {{-- Footer da landing (Pitaquinho). Extraído verbatim de index.html. --}}
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-about">
          <a href="{{ route('home') }}" class="brand"><span class="brand__mark"><i class="fa-solid fa-futbol"></i></span> Pitaquinho</a>
          <p>Seu bolão de futebol, organizado em um só lugar. Palpites, rankings e resultados automáticos entre amigos.</p>
          <div class="footer-social">
            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>
        <div class="footer-col">
          <h4>Produto</h4>
          <ul>
            <li><a href="#como-funciona">Como funciona</a></li>
            <li><a href="#recursos">Recursos</a></li>
            <li><a href="{{ url('/criar-bolao') }}">Criar bolão</a></li>
            <li><a href="{{ route('bolao') }}">Bolão Copa 2026</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Competições</h4>
          <ul>
            <li><a href="#competicoes">Copa do Mundo</a></li>
            <li><a href="#competicoes">Champions League</a></li>
            <li><a href="#competicoes">Premier League</a></li>
            <li><a href="#competicoes">Brasileirão</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Institucional</h4>
          <ul>
            <li><a href="#sobre">Sobre</a></li>
            <li><a href="#contato">Contato</a></li>
            <li><a href="#contato">FAQ</a></li>
            <li><a href="#">Termos & Privacidade</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-disclaimer">
        <i class="fa-solid fa-circle-info"></i>
        O Pitaquinho é uma plataforma de entretenimento e organização de palpites entre amigos. Não somos uma casa de apostas.
      </div>

      <div class="footer-bottom">
        <span>© 2026 Pitaquinho. Feito por quem gosta de futebol.</span>
        <span>Dados esportivos fornecidos por <a href="https://footballdata.io/documentation" target="_blank" rel="noopener noreferrer">Footballdata.io</a></span>
      </div>
    </div>
  </footer>
