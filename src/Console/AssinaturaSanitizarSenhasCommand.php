<?php

namespace iEducar\Packages\BuritiAssinaturaDigital\Console;

use iEducar\Packages\BuritiAssinaturaDigital\Services\PedidoAssinaturaService;
use Illuminate\Console\Command;

/** Remove passwords eventualmente gravados em signatarios/meta de pedidos legados. */
final class AssinaturaSanitizarSenhasCommand extends Command
{
    protected $signature = 'assinatura:sanitizar-senhas
        {--limite=500 : Máximo de pedidos a varrer}';

    protected $description = 'Remove senhas LibreSign persistidas no JSON de pedidos';

    public function handle(PedidoAssinaturaService $pedidos): int
    {
        $limite = max(1, (int) $this->option('limite'));
        $res = $pedidos->sanitizarSenhasPersistidas($limite);
        $this->info("Varridos: {$res['pedidos']} · alterados: {$res['alterados']}");

        return self::SUCCESS;
    }
}
