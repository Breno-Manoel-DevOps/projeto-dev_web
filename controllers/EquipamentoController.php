<?php
/**
 * Controller de Equipamentos Astronômicos.
 */

declare(strict_types=1);

class EquipamentoController extends BaseController
{
    private Equipamento $model;
    private Membro $membroModel;

    public function __construct()
    {
        $this->model = new Equipamento();
        $this->membroModel = new Membro();
    }

    public function index(): void
    {
        requireAuth();

        $filters = [
            'busca'  => trim((string) ($_GET['busca'] ?? '')),
            'tipo'   => trim((string) ($_GET['tipo'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
        ];

        $this->render('equipamentos/index', [
            'pageTitle' => 'Equipamentos Astronômicos',
            'result'    => $this->model->paginate($filters, $this->currentPageNumber()),
            'filters'   => $filters,
        ]);
    }

    public function create(): void
    {
        requireAdmin('equipamentos');

        $form = [
            'nome'           => '',
            'tipo'           => 'telescopio',
            'marca'          => '',
            'modelo'         => '',
            'dono'           => 'clube',
            'status'         => 'disponivel',
            'data_aquisicao' => date('Y-m-d'),
            'observacoes'    => '',
        ];
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('equipamentos');
            $form = $this->extractFormData();
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $this->model->create($form);
                setFlash('success', 'Equipamento cadastrado com sucesso!');
                redirect('equipamentos');
            }
        }

        $this->render('equipamentos/form', [
            'pageTitle' => 'Novo Equipamento',
            'isEdit'    => false,
            'form'      => $form,
            'membros'   => $this->membroModel->allForSelect(),
            'errors'    => $errors,
        ]);
    }

    public function edit(): void
    {
        requireAdmin('equipamentos');

        $id = $this->getInt('id');
        $item = $this->model->findById($id);
        if (!$item) {
            setFlash('danger', 'Equipamento não encontrado.');
            redirect('equipamentos');
        }

        $form = $item;
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('equipamentos');
            $form = array_merge($item, $this->extractFormData());
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $this->model->update($id, $form);
                setFlash('success', 'Equipamento atualizado com sucesso!');
                redirect('equipamentos');
            }
        }

        $this->render('equipamentos/form', [
            'pageTitle' => 'Editar Equipamento',
            'isEdit'    => true,
            'form'      => $form,
            'membros'   => $this->membroModel->allForSelect(),
            'errors'    => $errors,
        ]);
    }

    public function delete(): void
    {
        requireAdmin('equipamentos');
        if (!$this->isPost()) {
            redirect('equipamentos');
        }
        requireCsrf('equipamentos');

        $result = $this->model->delete($this->getInt('id'));
        if ($result['deleted']) {
            setFlash('success', 'Equipamento excluído com sucesso.');
        } else {
            setFlash('danger', $result['error'] ?? 'Equipamento não encontrado.');
        }
        redirect('equipamentos');
    }

    private function extractFormData(): array
    {
        return [
            'nome'           => trim((string) ($_POST['nome'] ?? '')),
            'tipo'           => (string) ($_POST['tipo'] ?? 'telescopio'),
            'marca'          => trim((string) ($_POST['marca'] ?? '')),
            'modelo'         => trim((string) ($_POST['modelo'] ?? '')),
            'dono'           => trim((string) ($_POST['dono'] ?? 'clube')),
            'status'         => (string) ($_POST['status'] ?? 'disponivel'),
            'data_aquisicao' => trim((string) ($_POST['data_aquisicao'] ?? '')),
            'observacoes'    => trim((string) ($_POST['observacoes'] ?? '')),
        ];
    }

    private function validateForm(array $form): array
    {
        $errors = [];
        $this->validateRequired($form['nome'], 'Nome do equipamento', $errors, 2);
        $this->validateRequired($form['marca'], 'Marca', $errors, 2);
        $this->validateRequired($form['modelo'], 'Modelo', $errors, 1);
        $this->validateEnum($form['tipo'], array_keys(enumOptions('equipamento_tipo')), 'Tipo', $errors);
        $this->validateEnum($form['status'], array_keys(enumOptions('equipamento_status')), 'Status', $errors);
        $this->validateDate($form['data_aquisicao'], 'Data de aquisição', false, $errors);

        if ($form['dono'] !== 'clube') {
            $ownerId = ctype_digit($form['dono']) ? (int) $form['dono'] : 0;
            if ($ownerId <= 0 || !$this->membroModel->findById($ownerId)) {
                $errors[] = 'Proprietário inválido selecionado para o equipamento.';
            }
        }

        return $errors;
    }
}
