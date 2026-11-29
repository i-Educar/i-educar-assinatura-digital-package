<?php

namespace iEducar\Packages\BuritiAssinaturaDigital\Support;

use iEducar\Packages\BuritiAssinaturaDigital\Services\UsuarioLibreSign;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * ACL de pedidos: solicitante ∪ signatário ∪ administrador.
 */
final class PedidoAcesso
{
    public static function ehAdmin(?Authenticatable $user): bool
    {
        return $user !== null
            && method_exists($user, 'isAdmin')
            && $user->isAdmin();
    }

    /**
     * @param  array<string,mixed>  $pedido
     */
    public static function podeVer(?Authenticatable $user, array $pedido): bool
    {
        if ($user === null || $pedido === []) {
            return false;
        }
        if (self::ehAdmin($user)) {
            return true;
        }
        if (self::ehSolicitante($user, $pedido)) {
            return true;
        }

        return self::ehSignatario($user, $pedido);
    }

    /**
     * @param  array<string,mixed>  $pedido
     */
    public static function ehSolicitante(Authenticatable $user, array $pedido): bool
    {
        $sid = (int) ($pedido['solicitante_id'] ?? 0);
        $uid = (int) ($user->getAuthIdentifier() ?? 0);

        return $sid > 0 && $uid > 0 && $sid === $uid;
    }

    /**
     * @param  array<string,mixed>  $pedido
     */
    public static function ehSignatario(Authenticatable $user, array $pedido): bool
    {
        $ids = self::identidade($user);
        if ($ids['user_id'] === null && ($ids['login'] ?? '') === '') {
            return false;
        }

        foreach (self::slots($pedido) as $slot) {
            if (self::slotPertence($slot, $ids)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{user_id:?int,login:?string}
     */
    public static function identidade(Authenticatable $user): array
    {
        $auth = [];
        try {
            $auth = app(UsuarioLibreSign::class)->usuarioAutenticado();
        } catch (\Throwable) {
            $auth = [];
        }

        $userId = $auth['id'] ?? null;
        if ($userId === null || (int) $userId <= 0) {
            $userId = (int) ($user->getAuthIdentifier() ?? 0);
            $userId = $userId > 0 ? $userId : null;
        } else {
            $userId = (int) $userId;
        }

        $login = isset($auth['login']) ? trim((string) $auth['login']) : '';
        if ($login === '') {
            $login = trim((string) ($user->login ?? ''));
        }

        return [
            'user_id' => $userId,
            'login' => $login !== '' ? $login : null,
        ];
    }

    /**
     * @param  array<string,mixed>  $pedido
     * @return list<array<string,mixed>>
     */
    private static function slots(array $pedido): array
    {
        $meta = is_array($pedido['meta'] ?? null) ? $pedido['meta'] : [];
        $visuais = is_array($meta['assinaturas_visuais'] ?? null) ? $meta['assinaturas_visuais'] : [];
        if ($visuais !== []) {
            return array_values(array_filter($visuais, 'is_array'));
        }

        $signatarios = is_array($pedido['signatarios'] ?? null) ? $pedido['signatarios'] : [];

        return array_values(array_filter($signatarios, 'is_array'));
    }

    /**
     * @param  array<string,mixed>  $slot
     * @param  array{user_id:?int,login:?string}  $ids
     */
    private static function slotPertence(array $slot, array $ids): bool
    {
        $uid = (int) ($slot['user_id'] ?? 0);
        if ($ids['user_id'] !== null && $uid > 0 && $uid === (int) $ids['user_id']) {
            return true;
        }

        $loginSlot = mb_strtolower(trim((string) ($slot['login'] ?? '')));
        $loginUser = mb_strtolower(trim((string) ($ids['login'] ?? '')));
        if ($loginUser !== '' && $loginSlot !== '' && $loginSlot === $loginUser) {
            return true;
        }

        $account = mb_strtolower(trim((string) ($slot['account'] ?? '')));
        if ($loginUser !== '' && $account !== '' && $account === $loginUser) {
            return true;
        }

        return false;
    }
}
