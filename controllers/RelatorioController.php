<?php
/**
 * Controller de Relatórios (Geração de Diário de Observações em PDF via Dompdf).
 */

declare(strict_types=1);

use Dompdf\Dompdf;
use Dompdf\Options;

class RelatorioController extends BaseController
{
    private RegistroObservacao $registroModel;
    private Membro $membroModel;

    public function __construct()
    {
        $this->registroModel = new RegistroObservacao();
        $this->membroModel = new Membro();
    }

    public function index(): void
    {
        requireAuth();

        $filters = [
            'data_inicio'   => trim((string) ($_GET['data_inicio'] ?? '')),
            'data_fim'      => trim((string) ($_GET['data_fim'] ?? '')),
            'membro_id'     => trim((string) ($_GET['membro_id'] ?? '')),
            'condicoes_ceu' => trim((string) ($_GET['condicoes_ceu'] ?? '')),
        ];

        $previewRecords = $this->registroModel->forReport($filters);

        $this->render('relatorios/index', [
            'pageTitle'      => 'Diário de Observações (PDF)',
            'filters'        => $filters,
            'membros'        => $this->membroModel->allForSelect(),
            'previewRecords' => $previewRecords,
        ]);
    }

    public function gerarPdf(): void
    {
        requireAuth();

        $filters = [
            'data_inicio'   => trim((string) ($_GET['data_inicio'] ?? '')),
            'data_fim'      => trim((string) ($_GET['data_fim'] ?? '')),
            'membro_id'     => trim((string) ($_GET['membro_id'] ?? '')),
            'condicoes_ceu' => trim((string) ($_GET['condicoes_ceu'] ?? '')),
        ];

        $autoloadLib = ROOT_PATH . '/lib/dompdf/autoload.inc.php';
        $autoloadComposer = ROOT_PATH . '/vendor/autoload.php';

        if (is_file($autoloadLib)) {
            require_once $autoloadLib;
        } elseif (is_file($autoloadComposer)) {
            require_once $autoloadComposer;
        } else {
            setFlash('danger', 'Biblioteca Dompdf não encontrada em lib/dompdf ou vendor/.');
            redirect('relatorios');
        }

        $registros = $this->registroModel->forReport($filters);
        $membroSelecionado = null;
        if (!empty($filters['membro_id']) && ctype_digit((string) $filters['membro_id'])) {
            $membroSelecionado = $this->membroModel->findById((int) $filters['membro_id']);
        }

        $geradoPor = currentUser()['nome'] ?? 'Sistema';
        $dataEmissao = date('d/m/Y H:i');

        ob_start();
        require ROOT_PATH . '/views/relatorios/pdf_diario.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'diario_observacoes_' . date('Y-m-d') . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }
}
