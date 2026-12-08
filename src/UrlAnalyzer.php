<?php

namespace App;

/**
 * Analizador de URLs para práctica de CI/CD.
 *
 * Recibe una URL, la examina buscando señales de phishing y devuelve un
 * reporte con el puntaje de riesgo (0-100), el nivel y los indicadores.
 *
 * Es una versión simplificada del controlador de la práctica T4, pensada
 * para practicar: escribir pruebas, abrir Pull Requests y ver el CI en verde.
 */
class UrlAnalyzer
{
    /** Dominios de riesgo (suelen ser gratis y usados por phishers). */
    private const SUSPICIOUS_TLDS = ['tk', 'ml', 'ga', 'cf', 'gq', 'xyz', 'top', 'work'];

    /** Palabras típicas de engaño en links de phishing. */
    private const PHISHING_KEYWORDS = ['login', 'verify', 'secure', 'account', 'update', 'password', 'bank'];

    /** Acortadores de URL conocidos. */
    private const URL_SHORTENERS = ['bit.ly', 'tinyurl.com', 't.co', 'goo.gl', 'ow.ly'];

    /**
     * Analiza la URL y devuelve el reporte completo.
     *
     * @return array{url:string, score:int, risk_level:string, is_malicious:bool, indicators:array<int,string>}
     */
    public function analyze(string $url): array
    {
        $report = $this->inspect($url);

        return [
            'url'          => $url,
            'score'        => $report['score'],
            'risk_level'   => $this->riskLevel($report['score']),
            'is_malicious' => $report['score'] >= 60,
            'indicators'   => $report['indicators'],
        ];
    }

    /**
     * Lógica central: examina la URL regla por regla y acumula el puntaje.
     *
     * @return array{score:int, indicators:array<int,string>}
     */
    public function inspect(string $url): array
    {
        $indicators = [];
        $score = 0;

        $parsed = parse_url($url);

        // Guardia: si la URL no es válida, riesgo máximo.
        if ($parsed === false || !isset($parsed['host']) || empty($parsed['scheme'])) {
            return ['score' => 100, 'indicators' => ['URL inválida o sin esquema/host detectable']];
        }

        $scheme = strtolower($parsed['scheme']);
        $host   = strtolower($parsed['host']);
        $path   = strtolower($parsed['path'] ?? '');
        $query  = strtolower($parsed['query'] ?? '');

        // Regla 1: no usa HTTPS.
        if ($scheme !== 'https') {
            $score += 15;
            $indicators[] = "Esquema no seguro: {$scheme}";
        }

        // Regla 2: el host es una dirección IP.
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $score += 35;
            $indicators[] = 'El host es una dirección IP';
        }

        // Regla 3: exceso de subdominios.
        $labels = explode('.', $host);
        if (count($labels) > 3) {
            $score += 20;
            $indicators[] = 'Exceso de subdominios (' . count($labels) . ')';
        }

        // Regla 4: dominio final en la lista negra.
        $tld = end($labels);
        if (in_array($tld, self::SUSPICIOUS_TLDS, true)) {
            $score += 25;
            $indicators[] = "TLD de alto riesgo: .{$tld}";
        }

        // Regla 5: uso excesivo de guiones en el host.
        if (substr_count($host, '-') >= 2) {
            $score += 15;
            $indicators[] = 'Uso excesivo de guiones en el host';
        }

        // Regla 6: palabras de phishing en la ruta o la query.
        $haystack = $path . ' ' . $query;
        foreach (self::PHISHING_KEYWORDS as $kw) {
            if (str_contains($haystack, $kw)) {
                $score += 8;
                $indicators[] = "Palabra sensible en la ruta: '{$kw}'";
            }
        }

        // Regla 7: acortador de URL.
        if (in_array($host, self::URL_SHORTENERS, true)) {
            $score += 20;
            $indicators[] = 'Acortador de URL detectado';
        }

        // Regla 8: '@' antes del host (enmascaramiento).
        if (str_contains($url, '@') && strpos($url, '@') < strpos($url, $host)) {
            $score += 25;
            $indicators[] = "Carácter '@' antes del host (enmascaramiento)";
        }

        $score = min(100, $score);

        return ['score' => $score, 'indicators' => $indicators];
    }

    /** Traduce el puntaje a una etiqueta de riesgo. */
    private function riskLevel(int $score): string
    {
        return match (true) {
            $score >= 60 => 'high',
            $score >= 30 => 'medium',
            $score > 0   => 'low',
            default      => 'undefined',
        };
    }
}
