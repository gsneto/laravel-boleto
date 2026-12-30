<?php

namespace Eduardokum\LaravelBoleto\Tests\Boleto;

use Carbon\Carbon;
use Eduardokum\LaravelBoleto\Pessoa;
use Eduardokum\LaravelBoleto\Tests\TestCase;
use Eduardokum\LaravelBoleto\Boleto\Banco\Banrisul;

class SemLogoTest extends TestCase
{
    public function testBoletoSemLogoNaoDependeDePlaceholderExterno()
    {
        $boleto = $this->makeBanrisulBoletoSemLogo();

        $this->assertSame('', $boleto->getLogo());
        $this->assertSame('', $boleto->getLogoBase64());

        $pdf = $boleto->renderPDF();
        $this->assertNotEmpty($pdf);
        $this->assertStringStartsWith('%PDF', $pdf);

        $html = $boleto->renderHTML();
        $this->assertStringContainsString('ACME', $html);
        $this->assertStringNotContainsString('dummyimage.com', $html);
    }

    public function testBoletoComLogoExplicitoContinuaUsandoLogo()
    {
        $logo = realpath(__DIR__ . '/../../logos/') . DIRECTORY_SEPARATOR . '041.png';
        $boleto = $this->makeBanrisulBoletoSemLogo();
        $boleto->setLogo($logo);

        $this->assertSame($logo, $boleto->getLogo());
        $this->assertStringStartsWith('data:image/png;base64,', $boleto->getLogoBase64());
    }

    private function makeBanrisulBoletoSemLogo()
    {
        $beneficiario = new Pessoa([
            'nome'      => 'ACME',
            'endereco'  => 'Rua um, 123',
            'cep'       => '99999-999',
            'uf'        => 'UF',
            'cidade'    => 'CIDADE',
            'documento' => '99.999.999/9999-99',
        ]);

        $pagador = new Pessoa([
            'nome'      => 'Cliente',
            'endereco'  => 'Rua um, 123',
            'bairro'    => 'Bairro',
            'cep'       => '99999-999',
            'uf'        => 'UF',
            'cidade'    => 'CIDADE',
            'documento' => '999.999.999-99',
        ]);

        return new Banrisul([
            'dataVencimento'         => Carbon::create(2026, 4, 3),
            'valor'                  => 100.5,
            'multa'                  => false,
            'juros'                  => false,
            'numero'                 => 1,
            'diasBaixaAutomatica'    => 20,
            'numeroDocumento'        => 1,
            'pagador'                => $pagador,
            'beneficiario'           => $beneficiario,
            'carteira'               => 1,
            'agencia'                => 1111,
            'conta'                  => 22222,
            'descricaoDemonstrativo' => ['demonstrativo 1'],
            'instrucoes'             => ['instrucao 1'],
            'aceite'                 => 'S',
            'especieDoc'             => 'DM',
        ]);
    }
}
