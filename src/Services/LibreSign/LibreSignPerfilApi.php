<?php

namespace iEducar\Packages\BuritiAssinaturaDigital\Services\LibreSign;

/**
 * Perfis de API LibreSign — as diferenças entre o container local (LibreSign 10.x /
 * Nextcloud self-host) e a cloud (API atual com `signers`+`identifyMethods`) exigem
 * payloads e estratégias de rodapé distintos.
 *
 * Configure em Configurações → Módulos → Assinatura (`libresign_api_perfil`)
 * ou `LIBRESIGN_API_PERFIL`.
 */
final class LibreSignPerfilApi
{
    public const AUTO = 'auto';

    /** Cloud / LibreSign recente: `signers` + `identifyMethods`, policy API. */
    public const MODERNO = 'moderno';

    /** Container / LibreSign 10.x: `users` + `identify`, app config occ. */
    public const LEGADO_V10 = 'legado_v10';

    /**
     * @return list<array{value:string,label:string}>
     */
    public static function opcoesUi(): array
    {
        return [
            [
                'value' => self::AUTO,
                'label' => 'Automático (detecta pela URL / tenta moderno → legado)',
            ],
            [
                'value' => self::MODERNO,
                'label' => 'Moderno / Cloud (signers + identifyMethods)',
            ],
            [
                'value' => self::LEGADO_V10,
                'label' => 'Legado / Container LibreSign 10.x (users + identify)',
            ],
        ];
    }

    public static function normalizar(?string $raw): string
    {
        $v = mb_strtolower(trim((string) $raw));
        return match ($v) {
            self::MODERNO, 'cloud', 'atual', 'v1', 'modern' => self::MODERNO,
            self::LEGADO_V10, 'legado', 'v10', '10', 'container', 'docker', 'legacy' => self::LEGADO_V10,
            default => self::AUTO,
        };
    }

    /**
     * Perfil efetivo: config explícita ou heurística pela URL base.
     */
    public static function efetivo(?string $baseUrl = null): string
    {
        $cfg = self::normalizar((string) config('assinatura.libresign.api_perfil', self::AUTO));
        if ($cfg !== self::AUTO) {
            return $cfg;
        }

        $base = $baseUrl ?? (string) config('assinatura.libresign.base_url', '');
        $host = strtolower((string) (parse_url($base, PHP_URL_HOST) ?: ''));
        if ($host === '') {
            return self::AUTO;
        }

        // SaaS LibreSign / hosts “cloud” → API moderna.
        if (str_contains($host, 'libresign.coop')
            || str_contains($host, 'cloud.')
            || str_ends_with($host, '.libresign.coop')) {
            return self::MODERNO;
        }

        // Docker / localhost tipicamente LibreSign 10.x do compose do monorepo.
        $locais = [
            'localhost',
            '127.0.0.1',
            'host.docker.internal',
            'nextcloud',
            'ieducar-libresign-nc',
        ];
        if (in_array($host, $locais, true)
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.internal')) {
            return self::LEGADO_V10;
        }

        return self::AUTO;
    }

    public static function rotulo(string $perfil): string
    {
        foreach (self::opcoesUi() as $op) {
            if ($op['value'] === $perfil) {
                return $op['label'];
            }
        }

        return $perfil;
    }

    /** Usa só payload moderno (`signers`). */
    public static function soModernos(string $perfil): bool
    {
        return $perfil === self::MODERNO;
    }

    /** Usa só payload legado (`users`). */
    public static function soLegado(string $perfil): bool
    {
        return $perfil === self::LEGADO_V10;
    }

    /** Tenta moderno e, se falhar, legado. */
    public static function tentaAmbos(string $perfil): bool
    {
        return $perfil === self::AUTO;
    }

    /**
     * Estratégia de rodapé: policy | appconfig | ambos | nenhum.
     */
    public static function estrategiaRodape(string $perfil, string $baseUrl = ''): string
    {
        $raw = config('assinatura.libresign.footer_via_api');
        if ($raw === false || $raw === 0 || $raw === '0' || $raw === 'false') {
            return 'nenhum';
        }
        if ($raw === true || $raw === 1 || $raw === '1' || $raw === 'true') {
            return match ($perfil) {
                self::MODERNO => 'policy',
                self::LEGADO_V10 => 'appconfig',
                default => 'ambos',
            };
        }

        // Auto footer: SaaS nunca; legado só appconfig; moderno só policy; auto ambos em host local.
        $host = strtolower((string) (parse_url($baseUrl !== '' ? $baseUrl : (string) config('assinatura.libresign.base_url', ''), PHP_URL_HOST) ?: ''));
        $saas = $host !== '' && (
            str_contains($host, 'libresign.coop')
            || str_contains($host, 'cloud.')
        );
        if ($saas) {
            return 'nenhum';
        }

        return match ($perfil) {
            self::MODERNO => 'policy',
            self::LEGADO_V10 => 'appconfig',
            default => 'ambos',
        };
    }

    /** Pausa anti-429 entre chamadas (cloud). */
    public static function pausaMs(string $perfil): int
    {
        return match ($perfil) {
            self::MODERNO => 400,
            self::AUTO => 250,
            default => 100,
        };
    }
}
