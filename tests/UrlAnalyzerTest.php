<?php

namespace Tests;

use App\UrlAnalyzer;
use PHPUnit\Framework\TestCase;

/**
 * Pruebas del analizador de URLs.
 *
 * PRACTICA: agrega aquí tus propios métodos de prueba (con tu matrícula en el
 * nombre, como en la práctica real), abre un Pull Request y mira cómo el CI
 * corre estas pruebas automáticamente.
 */
class UrlAnalyzerTest extends TestCase
{
    private UrlAnalyzer $analyzer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->analyzer = new UrlAnalyzer();
    }

    // ---------- Uso correcto ----------

    public function test_url_segura_tiene_puntaje_cero(): void
    {
        $result = $this->analyzer->inspect('https://www.google.com');
        $this->assertSame(0, $result['score']);
        $this->assertEmpty($result['indicators']);
    }

    public function test_url_segura_no_es_maliciosa(): void
    {
        $result = $this->analyzer->analyze('https://www.google.com');
        $this->assertFalse($result['is_malicious']);
        $this->assertSame('undefined', $result['risk_level']);
    }

    // ---------- Abuso / detección ----------

    public function test_host_ip_se_detecta(): void
    {
        $result = $this->analyzer->inspect('http://192.168.0.1');
        $this->assertContains('El host es una dirección IP', $result['indicators']);
        $this->assertGreaterThanOrEqual(35, $result['score']);
    }

    public function test_url_maliciosa_se_clasifica_high(): void
    {
        $result = $this->analyzer->analyze('http://paypal-login-verify.xyz/login');
        $this->assertTrue($result['is_malicious']);
        $this->assertSame('high', $result['risk_level']);
    }

    // ---------- Entradas inválidas ----------

    public function test_url_invalida_devuelve_100(): void
    {
        $result = $this->analyzer->inspect('esto-no-es-una-url');
        $this->assertSame(100, $result['score']);
    }

    // ---------- Valores límite ----------

    public function test_riesgo_medio_se_clasifica_medium(): void
    {
        // http (+15) + .tk (+25) = 40 -> medium
        $result = $this->analyzer->analyze('http://ejemplo.tk');
        $this->assertSame('medium', $result['risk_level']);
        $this->assertFalse($result['is_malicious']);
    }

    // ====== TUS PRUEBAS (agrégalas aquí abajo) ======
    //
    // public function test_22151173_mi_caso(): void
    // {
    //     $result = $this->analyzer->inspect('...');
    //     $this->assertSame(..., $result['score']);
    // }
}
