{{-- Toolbar de filtros (chips) — mesmo padrão do card LibreSign no /painel --}}
<style>
    .ls-filtros {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 14px;
        align-items: end;
        margin: 2px 0 14px;
        padding: 10px 12px;
        border-radius: 12px;
        background: color-mix(in srgb, var(--clara, #e6f4f6) 35%, #fff);
        border: 1px solid color-mix(in srgb, var(--linha, #d5dee6) 80%, transparent);
    }
    .ls-filtros__campo,
    .ls-filtros__grupo {
        display: grid;
        gap: 5px;
        align-content: end;
    }
    .ls-filtros__campo {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: var(--suave, #5b6b76);
        padding-right: 12px;
        border-right: 1px solid color-mix(in srgb, var(--linha, #d5dee6) 85%, transparent);
    }
    .ls-filtros__legenda {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: var(--suave, #5b6b76);
    }
    .ls-filtros__grupo--periodo {
        padding-right: 12px;
        border-right: 1px solid color-mix(in srgb, var(--linha, #d5dee6) 85%, transparent);
    }
    .ls-filtros__grupo--periodo .ls-filtros__legenda { color: #6b5a2e; }
    .ls-filtros__grupo--escopo .ls-filtros__legenda,
    .ls-filtros__grupo--estado .ls-filtros__legenda { color: #17663f; }
    .ls-filtros__select {
        min-width: 132px;
        border: 1px solid var(--linha, #d5dee6);
        border-radius: 8px;
        padding: 5px 8px;
        font: inherit;
        font-size: .82rem;
        color: var(--tinta, #1a242b);
        background: var(--superficie, #fff);
    }
    .ls-filtros__chips {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .ls-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: 1px solid var(--linha, #d5dee6);
        background: var(--superficie, #fff);
        color: var(--suave, #5b6b76);
        border-radius: 999px;
        padding: 5px 11px;
        min-height: 32px;
        font: inherit;
        font-size: .75rem;
        font-weight: 700;
        line-height: 1.1;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
    }
    a.ls-chip:hover { text-decoration: none; color: inherit; }
    .ls-chip i { font-size: .85rem; line-height: 1; opacity: .92; }
    .ls-chip:hover { transform: translateY(-1px); }
    .ls-chip--periodo.is-ativo {
        border-color: color-mix(in srgb, #b7791f 50%, var(--linha, #d5dee6));
        background: color-mix(in srgb, #b7791f 14%, #fff);
        color: #8a5a12;
    }
    .ls-chip--escopo.is-ativo,
    .ls-chip--estado.is-ativo {
        border-color: color-mix(in srgb, var(--ok, #17663f) 50%, var(--linha, #d5dee6));
        background: color-mix(in srgb, var(--ok, #17663f) 14%, #fff);
        color: var(--ok, #17663f);
    }
    .ls-chip--estado.ls-chip--andamento.is-ativo {
        border-color: color-mix(in srgb, var(--ambar, #b7791f) 50%, var(--linha, #d5dee6));
        background: color-mix(in srgb, var(--ambar, #b7791f) 14%, #fff);
        color: #8a5a12;
    }
    .ls-chip--critico {
        color: #8a3a3a;
        border-color: color-mix(in srgb, var(--erro, #9b2c2c) 28%, var(--linha, #d5dee6));
    }
    .ls-chip--critico.is-ativo {
        background: color-mix(in srgb, var(--erro, #9b2c2c) 12%, #fff);
        border-color: color-mix(in srgb, var(--erro, #9b2c2c) 45%, var(--linha, #d5dee6));
        color: var(--erro, #9b2c2c);
    }
    .ls-chip.is-ativo:not(.ls-chip--periodo):not(.ls-chip--escopo):not(.ls-chip--estado):not(.ls-chip--critico) {
        border-color: color-mix(in srgb, var(--ok, #17663f) 45%, var(--linha, #d5dee6));
        background: color-mix(in srgb, var(--ok, #17663f) 10%, #fff);
        color: var(--ok, #17663f);
    }
    .ls-chip__count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 1.35em;
        padding: 0 5px;
        border-radius: 999px;
        font-size: .68rem;
        font-weight: 800;
        background: color-mix(in srgb, currentColor 12%, #fff);
        border: 1px solid color-mix(in srgb, currentColor 22%, transparent);
    }
    @media (max-width: 720px) {
        .ls-filtros__campo,
        .ls-filtros__grupo--periodo {
            border-right: 0;
            padding-right: 0;
        }
    }
</style>
