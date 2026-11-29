<?php

namespace iEducar\Packages\BuritiAssinaturaDigital\Support;

/**
 * Remove credenciais LibreSign/Nextcloud de estruturas persistidas ou serializadas.
 * Senhas resolvem-se em runtime via UsuarioLibreSign / config — nunca no JSON do pedido.
 */
final class SignatarioSanitizer
{
    private const CHAVES_SENSIVEIS = [
        'password',
        'senha',
        'pass',
        'pwd',
        'libresign_password',
        'nc_password',
    ];

    /**
     * @param  list<array<string,mixed>>|array<string,mixed>  $signers
     * @return list<array<string,mixed>>|array<string,mixed>
     */
    public static function semSenhas(array $signers): array
    {
        $isList = array_is_list($signers);
        $out = [];
        foreach ($signers as $key => $row) {
            if (! is_array($row)) {
                $out[$key] = $row;

                continue;
            }
            $limpo = $row;
            foreach (self::CHAVES_SENSIVEIS as $chave) {
                unset($limpo[$chave]);
            }
            // Nested (raro): limpa um nível.
            foreach ($limpo as $k => $v) {
                if (is_array($v) && array_is_list($v)) {
                    $limpo[$k] = self::semSenhas($v);
                }
            }
            $out[$key] = $limpo;
        }

        return $isList ? array_values($out) : $out;
    }

    /** @param  array<string,mixed>  $pedido */
    public static function pedidoSemSenhas(array $pedido): array
    {
        if (isset($pedido['signatarios']) && is_array($pedido['signatarios'])) {
            $pedido['signatarios'] = self::semSenhas($pedido['signatarios']);
        }
        if (isset($pedido['meta']) && is_array($pedido['meta'])) {
            $meta = $pedido['meta'];
            if (isset($meta['assinaturas_visuais']) && is_array($meta['assinaturas_visuais'])) {
                $meta['assinaturas_visuais'] = self::semSenhas($meta['assinaturas_visuais']);
            }
            if (isset($meta['signers']) && is_array($meta['signers'])) {
                $meta['signers'] = self::semSenhas($meta['signers']);
            }
            $pedido['meta'] = $meta;
        }

        return $pedido;
    }
}
