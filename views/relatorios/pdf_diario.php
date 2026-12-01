<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Diário de Observações — <?= e(APP_SHORT_NAME) ?></title>
    <style>
        @page {
            margin: 105px 28px 65px 28px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9.5pt;
            color: #1E293B;
            line-height: 1.4;
        }

        header {
            position: fixed;
            top: -82px;
            left: 0;
            right: 0;
            height: 70px;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 8px;
        }

        footer {
            position: fixed;
            bottom: -45px;
            left: 0;
            right: 0;
            height: 34px;
            border-top: 1px solid #CBD5E1;
            padding-top: 6px;
            font-size: 8pt;
            color: #64748B;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .club-badge {
            display: inline-block;
            background-color: #0B0E17;
            color: #F59E0B;
            font-weight: bold;
            font-size: 11pt;
            padding: 6px 10px;
            border-radius: 6px;
            letter-spacing: 0.5px;
        }

        .doc-title {
            font-size: 14pt;
            font-weight: bold;
            color: #0F172A;
            margin: 0;
        }

        .doc-subtitle {
            font-size: 8.5pt;
            color: #475569;
            margin: 2px 0 0 0;
        }

        .meta-box {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-left: 4px solid #3B82F6;
            padding: 8px 12px;
            margin-bottom: 14px;
            font-size: 8.5pt;
        }

        .meta-box strong {
            color: #0F172A;
        }

        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .records-table thead th {
            background-color: #0B0E17;
            color: #F8FAFC;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 7px 6px;
            text-align: left;
            border: 1px solid #1E293B;
        }

        .records-table tbody td {
            padding: 6px;
            border: 1px solid #CBD5E1;
            vertical-align: top;
            font-size: 8.5pt;
        }

        .records-table tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        .tag {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 7.5pt;
            font-weight: bold;
        }

        .tag-limpo { background-color: #D1FAE5; color: #065F46; }
        .tag-parcialmente_nublado { background-color: #FEF3C7; color: #92400E; }
        .tag-nublado { background-color: #FEE2E2; color: #991B1B; }

        .small-muted {
            font-size: 7.5pt;
            color: #64748B;
        }

        .empty-msg {
            text-align: center;
            padding: 28px;
            border: 1px dashed #94A3B8;
            color: #475569;
        }

        .page-number::after {
            content: counter(page) " / " counter(pages);
        }
    </style>
</head>
<body>

<header>
    <table class="header-table">
        <tr>
            <td style="width: 65%; vertical-align: middle;">
                <span class="club-badge">ORIONIS</span>
                <span style="margin-left: 8px; vertical-align: middle; display: inline-block;">
                    <div class="doc-title">Diário Oficial de Observações Astronômicas</div>
                    <div class="doc-subtitle"><?= e(APP_NAME) ?></div>
                </span>
            </td>
            <td style="width: 35%; text-align: right; vertical-align: middle; font-size: 8pt; color: #475569;">
                <div><strong>Emitido em:</strong> <?= e($dataEmissao) ?></div>
                <div><strong>Responsável:</strong> <?= e($geradoPor) ?></div>
            </td>
        </tr>
    </table>
</header>

<footer>
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 70%;"><?= e(APP_NAME) ?> — Documento gerado automaticamente pelo sistema.</td>
            <td style="width: 30%; text-align: right;">Página <span class="page-number"></span></td>
        </tr>
    </table>
</footer>

<main>
    <div class="meta-box">
        <strong>Filtros aplicados:</strong>
        Período:
        <?= !empty($filters['data_inicio']) ? e(formatDate($filters['data_inicio'])) : 'Início aberto' ?>
        até
        <?= !empty($filters['data_fim']) ? e(formatDate($filters['data_fim'])) : 'Atual' ?>
        &nbsp;|&nbsp;
        Membro: <?= $membroSelecionado ? e($membroSelecionado['nome']) : 'Todos os membros' ?>
        &nbsp;|&nbsp;
        Céu: <?= !empty($filters['condicoes_ceu']) ? e(enumLabel('condicoes_ceu', $filters['condicoes_ceu'])) : 'Todas as condições' ?>
        &nbsp;|&nbsp;
        <strong>Total de registros:</strong> <?= count($registros) ?>
    </div>

    <?php if (empty($registros)): ?>
        <div class="empty-msg">
            Nenhum registro de observação encontrado para os critérios selecionados.
        </div>
    <?php else: ?>
        <table class="records-table">
            <thead>
                <tr>
                    <th style="width: 11%;">Data / Hora</th>
                    <th style="width: 17%;">Objeto Celeste</th>
                    <th style="width: 15%;">Observador</th>
                    <th style="width: 16%;">Equipamento</th>
                    <th style="width: 15%;">Evento / Local</th>
                    <th style="width: 10%;">Céu</th>
                    <th style="width: 16%;">Anotações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $reg): ?>
                    <?php
                    $ceuClass = 'tag-' . $reg['condicoes_ceu'];
                    ?>
                    <tr>
                        <td>
                            <strong><?= e(formatDate($reg['data_registro'])) ?></strong><br>
                            <span class="small-muted"><?= e(formatDateTime($reg['data_registro'], 'H:i')) ?></span>
                        </td>
                        <td>
                            <strong><?= e($reg['objeto_nome']) ?></strong><br>
                            <span class="small-muted">
                                <?= e(enumLabel('objeto_tipo', $reg['objeto_tipo'])) ?>
                                <?= !empty($reg['objeto_constelacao']) ? '· ' . e($reg['objeto_constelacao']) : '' ?>
                            </span>
                        </td>
                        <td><?= e($reg['membro_nome']) ?></td>
                        <td>
                            <strong><?= e($reg['equipamento_nome']) ?></strong><br>
                            <span class="small-muted"><?= e($reg['equipamento_marca'] . ' ' . $reg['equipamento_modelo']) ?></span>
                        </td>
                        <td>
                            <strong><?= e($reg['local_nome']) ?></strong><br>
                            <span class="small-muted"><?= e($reg['evento_titulo']) ?></span>
                        </td>
                        <td>
                            <span class="tag <?= e($ceuClass) ?>">
                                <?= e(enumLabel('condicoes_ceu', $reg['condicoes_ceu'])) ?>
                            </span>
                        </td>
                        <td><?= nl2br(e($reg['anotacoes'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

</body>
</html>
