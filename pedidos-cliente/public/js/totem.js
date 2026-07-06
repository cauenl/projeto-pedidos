// public/js/totem.js
// Identifica este COMPUTADOR/NAVEGADOR, e não mais o link usado para acessar.
//
// Como funciona:
// 1) Se este navegador já gerou um codigo antes (esta salvo no localStorage),
//    reaproveita o mesmo codigo para sempre, mesmo fechando e abrindo de novo.
// 2) Se o administrador definiu um nome fixo em config.js (TOTEM_ID_PADRAO),
//    usa esse nome (util para dar um apelido tipo "Caixa 1").
// 3) Caso contrario, gera um codigo unico automaticamente na primeira vez
//    que este computador acessa o sistema, e guarda salvo para sempre.
//
// IMPORTANTE: o codigo fica salvo no localStorage do navegador. Se o usuario
// limpar os dados do navegador, um novo codigo sera gerado na proxima visita.

function gerarCodigoUnico() {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
        return window.crypto.randomUUID().split('-')[0].toUpperCase();
    }
    // Fallback para navegadores muito antigos sem crypto.randomUUID
    return Math.random().toString(36).substring(2, 10).toUpperCase();
}

function obterTotemId() {
    // 1) Codigo ja salvo neste computador?
    const totemSalvo = localStorage.getItem('totem_id');
    if (totemSalvo) return totemSalvo;

    // 2) Nome fixo configurado manualmente pelo administrador?
    if (typeof TOTEM_ID_PADRAO !== 'undefined' && TOTEM_ID_PADRAO) {
        localStorage.setItem('totem_id', TOTEM_ID_PADRAO);
        return TOTEM_ID_PADRAO;
    }

    // 3) Gera um codigo novo e unico para este computador
    const novoId = 'PC-' + gerarCodigoUnico();
    localStorage.setItem('totem_id', novoId);
    return novoId;
}

window.totemId = obterTotemId();
