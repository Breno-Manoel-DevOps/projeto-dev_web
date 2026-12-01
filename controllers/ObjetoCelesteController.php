<?php
/**
 * Controller de Objetos Celestes.
 */

declare(strict_types=1);

class ObjetoCelesteController extends BaseController
{
    private ObjetoCeleste $model;

    public function __construct()
    {
        $this->model = new ObjetoCeleste();
    }

    public function index(): void
    {
        requireAuth();

        $filters = [
            'busca' => trim((string) ($_GET['busca'] ?? '')),
            'tipo'  => trim((string) ($_GET['tipo'] ?? '')),
        ];

        $this->render('objetos/index', [
            'pageTitle' => 'Catálogo de Objetos Celestes',
            'result'    => $this->model->paginate($filters, $this->currentPageNumber()),
            'filters'   => $filters,
        ]);
    }

    public function create(): void
    {
        requireAdmin('objetos');

        $form = [
            'nome'        => '',
            'tipo'        => 'nebulosa',
            'magnitude'   => '',
            'constelacao' => '',
            'descricao'   => '',
        ];
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('objetos');
            $form = $this->extractFormData();
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $this->model->create($form);
                setFlash('success', 'Objeto celeste catalogado com sucesso!');
                redirect('objetos');
            }
        }

        $this->render('objetos/form', [
            'pageTitle' => 'Novo Objeto Celeste',
            'isEdit'    => false,
            'form'      => $form,
            'errors'    => $errors,
        ]);
    }

    public function edit(): void
    {
        requireAdmin('objetos');

        $id = $this->getInt('id');
        $item = $this->model->findById($id);
        if (!$item) {
            setFlash('danger', 'Objeto celeste não encontrado.');
            redirect('objetos');
        }

        $form = $item;
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('objetos');
            $form = array_merge($item, $this->extractFormData());
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $this->model->update($id, $form);
                setFlash('success', 'Objeto celeste atualizado com sucesso!');
                redirect('objetos');
            }
        }

        $this->render('objetos/form', [
            'pageTitle' => 'Editar Objeto Celeste',
            'isEdit'    => true,
            'form'      => $form,
            'errors'    => $errors,
        ]);
    }

    public function delete(): void
    {
        requireAdmin('objetos');
        if (!$this->isPost()) {
            redirect('objetos');
        }
        requireCsrf('objetos');

        $result = $this->model->delete($this->getInt('id'));
        if ($result['deleted']) {
            setFlash('success', 'Objeto celeste removido do catálogo.');
        } else {
            setFlash('danger', $result['error'] ?? 'Objeto celeste não encontrado.');
        }
        redirect('objetos');
    }

    private function extractFormData(): array
    {
        return [
            'nome'        => trim((string) ($_POST['nome'] ?? '')),
            'tipo'        => (string) ($_POST['tipo'] ?? 'outro'),
            'magnitude'   => str_replace(',', '.', trim((string) ($_POST['magnitude'] ?? ''))),
            'constelacao' => trim((string) ($_POST['constelacao'] ?? '')),
            'descricao'   => trim((string) ($_POST['descricao'] ?? '')),
        ];
    }

    private function validateForm(array $form): array
    {
        $errors = [];
        $this->validateRequired($form['nome'], 'Nome do objeto celeste', $errors, 2);
        $this->validateEnum($form['tipo'], array_keys(enumOptions('objeto_tipo')), 'Tipo de objeto', $errors);

        if ($form['magnitude'] !== '' && (!is_numeric($form['magnitude']) || (float) $form['magnitude'] < -30 || (float) $form['magnitude'] > 30)) {
            $errors[] = 'Magnitude aparente deve estar entre -30 e +30.';
        }

        return $errors;
    }
}
