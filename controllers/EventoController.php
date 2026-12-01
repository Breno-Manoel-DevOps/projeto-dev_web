<?php
/**
 * Controller de Eventos Astronômicos (CRUD completo + Busca Avançada).
 */

declare(strict_types=1);

class EventoController extends BaseController
{
    private Evento $model;
    private Local $localModel;

    public function __construct()
    {
        $this->model = new Evento();
        $this->localModel = new Local();
    }

    public function index(): void
    {
        requireAuth();

        $filters = [
            'busca'         => trim((string) ($_GET['busca'] ?? '')),
            'tipo'          => trim((string) ($_GET['tipo'] ?? '')),
            'status'        => trim((string) ($_GET['status'] ?? '')),
            'local_id'      => trim((string) ($_GET['local_id'] ?? '')),
            'qualidade_ceu' => trim((string) ($_GET['qualidade_ceu'] ?? '')),
            'data_inicio'   => trim((string) ($_GET['data_inicio'] ?? '')),
            'data_fim'      => trim((string) ($_GET['data_fim'] ?? '')),
        ];

        $this->render('eventos/index', [
            'pageTitle' => 'Eventos de Observação',
            'result'    => $this->model->paginate($filters, $this->currentPageNumber()),
            'filters'   => $filters,
            'locais'    => $this->localModel->allForSelect(),
        ]);
    }

    public function create(): void
    {
        requireAdmin('eventos');

        $form = [
            'titulo'      => '',
            'data_evento' => date('Y-m-d'),
            'hora_inicio' => '20:00',
            'local_id'    => '',
            'tipo'        => 'deep_sky',
            'descricao'   => '',
            'status'      => 'agendado',
        ];
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('eventos');
            $form = $this->extractFormData();
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $form['criado_por'] = currentUser()['id'];
                $this->model->create($form);
                setFlash('success', 'Evento de observação cadastrado com sucesso!');
                redirect('eventos');
            }
        }

        $this->render('eventos/form', [
            'pageTitle' => 'Novo Evento',
            'isEdit'    => false,
            'form'      => $form,
            'locais'    => $this->localModel->allForSelect(true),
            'errors'    => $errors,
        ]);
    }

    public function edit(): void
    {
        requireAdmin('eventos');

        $id = $this->getInt('id');
        $item = $this->model->findById($id);
        if (!$item) {
            setFlash('danger', 'Evento não encontrado.');
            redirect('eventos');
        }

        $form = $item;
        $form['hora_inicio'] = formatTime($item['hora_inicio']);
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('eventos');
            $form = array_merge($item, $this->extractFormData());
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $this->model->update($id, $form);
                setFlash('success', 'Evento atualizado com sucesso!');
                redirect('eventos');
            }
        }

        $this->render('eventos/form', [
            'pageTitle' => 'Editar Evento',
            'isEdit'    => true,
            'form'      => $form,
            'locais'    => $this->localModel->allForSelect(),
            'errors'    => $errors,
        ]);
    }

    public function delete(): void
    {
        requireAdmin('eventos');
        if (!$this->isPost()) {
            redirect('eventos');
        }
        requireCsrf('eventos');

        $result = $this->model->delete($this->getInt('id'));
        if ($result['deleted']) {
            setFlash('success', 'Evento excluído com sucesso.');
        } else {
            setFlash('danger', $result['error'] ?? 'Evento não encontrado.');
        }
        redirect('eventos');
    }

    private function extractFormData(): array
    {
        $hora = trim((string) ($_POST['hora_inicio'] ?? ''));
        if (strlen($hora) === 5) {
            $hora .= ':00';
        }

        return [
            'titulo'      => trim((string) ($_POST['titulo'] ?? '')),
            'data_evento' => trim((string) ($_POST['data_evento'] ?? '')),
            'hora_inicio' => $hora,
            'local_id'    => trim((string) ($_POST['local_id'] ?? '')),
            'tipo'        => (string) ($_POST['tipo'] ?? 'outro'),
            'descricao'   => trim((string) ($_POST['descricao'] ?? '')),
            'status'      => (string) ($_POST['status'] ?? 'agendado'),
        ];
    }

    private function validateForm(array $form): array
    {
        $errors = [];
        $this->validateRequired($form['titulo'], 'Título do evento', $errors, 3);
        $this->validateDate($form['data_evento'], 'Data do evento', true, $errors);

        if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $form['hora_inicio'])) {
            $errors[] = 'Informe uma hora de início válida (HH:MM).';
        }

        $localId = ctype_digit((string) $form['local_id']) ? (int) $form['local_id'] : 0;
        if ($localId <= 0 || !$this->localModel->findById($localId)) {
            $errors[] = 'Selecione um local de observação válido.';
        }

        $this->validateEnum($form['tipo'], array_keys(enumOptions('evento_tipo')), 'Tipo de evento', $errors);
        $this->validateEnum($form['status'], array_keys(enumOptions('evento_status')), 'Status do evento', $errors);

        return $errors;
    }
}
