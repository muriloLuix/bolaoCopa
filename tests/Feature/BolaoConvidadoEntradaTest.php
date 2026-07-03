<?php

namespace Tests\Feature;

use App\Models\Bolao;
use App\Models\Participante;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BolaoConvidadoEntradaTest extends TestCase
{
    use RefreshDatabase;

    private function criarBolao(): Bolao
    {
        return Bolao::query()->create([
            'bol_slug' => 'teste',
            'bol_nome' => 'Bolão Teste',
            'bol_acesso' => Bolao::ACESSO_LINK,
            'bol_convidados_sem_conta' => true,
        ]);
    }

    public function test_nome_existente_entra_sem_criar_novo_participante(): void
    {
        $bolao = $this->criarBolao();

        $participante = Participante::query()->create([
            'par_bol_id' => $bolao->bol_id,
            'par_nome' => 'Murilo',
            'par_ordem' => 0,
            'par_convidado' => true,
        ]);

        $response = $this->post(route('bolao.entrar', $bolao->bol_slug), [
            'nome' => 'murilo',
        ]);

        $response->assertRedirect(route('bolao.show', $bolao->bol_slug));
        $this->assertSame(1, Participante::query()->where('par_bol_id', $bolao->bol_id)->count());
        $response->assertSessionHas('bolao.participante.'.$bolao->bol_id, $participante->par_id);
    }

    public function test_nome_vinculado_a_conta_exige_login(): void
    {
        $bolao = $this->criarBolao();
        $usuario = Usuario::factory()->create(['usu_nome' => 'Ana']);

        Participante::query()->create([
            'par_bol_id' => $bolao->bol_id,
            'par_usu_id' => $usuario->usu_id,
            'par_nome' => 'Ana',
            'par_ordem' => 0,
            'par_convidado' => false,
        ]);

        $response = $this->post(route('bolao.entrar', $bolao->bol_slug), [
            'nome' => 'Ana',
        ]);

        $response->assertSessionHasErrors('nome');
        $this->assertSame(1, Participante::query()->where('par_bol_id', $bolao->bol_id)->count());
    }

    public function test_nome_novo_vai_para_tela_de_palpites(): void
    {
        $bolao = $this->criarBolao();

        $response = $this->post(route('bolao.entrar', $bolao->bol_slug), [
            'nome' => 'João',
        ]);

        $response->assertRedirect(route('bolao.palpites-convidado', $bolao->bol_slug));
        $this->assertSame(0, Participante::query()->where('par_bol_id', $bolao->bol_id)->count());
    }
}
