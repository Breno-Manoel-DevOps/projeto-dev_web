<?php
/**
 * Controller do Dashboard principal.
 */

declare(strict_types=1);

class DashboardController extends BaseController
{
    public function index(): void
    {
        requireAuth();

        $membroModel = new Membro();
        $eventoModel = new Evento();
        $registroModel = new RegistroObservacao();
        $equipamentoModel = new Equipamento();

        $this->render('dashboard/index', [
            'pageTitle'               => 'Dashboard',
            'totalMembros'            => $membroModel->countActive(),
            'proximosEventosCount'    => $eventoModel->countUpcoming(),
            'totalRegistros'          => $registroModel->countAll(),
            'equipamentosDisponiveis' => $equipamentoModel->countAvailable(),
            'proximosEventos'         => $eventoModel->upcoming(5),
            'registrosRecentes'       => $registroModel->recent(5),
            'skyStats'                => $registroModel->skyConditionStats(),
            'objectStats'             => $registroModel->objectTypeStats(),
        ]);
    }
}
