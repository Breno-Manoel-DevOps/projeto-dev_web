<?php
/**
 * Controller de Locais de Observação Astronômica.
 */

declare(strict_types=1);

class LocalController extends BaseController
{
    private Local $model;

    public function __construct()
    {
        $this->model = new Local();
    }

    public function index(): void
    {
        requireAuth();

        $filters = [
            'busca'         => trim((string) ($_GET['busca'] ?? '')),
            'qualidade_ceu' => trim((string) ($_GET['qualidade_ceu'] ?? '')),
            'ativo'         => $_GET['ativo'] ?? '',
        ];

        $this->render('locais/index', [
            'pageTitle' => 'Locais de Observação',
            'result'    => $this->model->paginate($filters, $this->currentPageNumber()),
            'filters'   => $filters,
        ]);
    }

    public function create(): void
    {
        requireAdmin('locais');

        $form = [
            'nome'          => '',
            'cidade'        => '',
            'estado'        => '',
            'qualidade_ceu' => 'boa',
            'latitude'      => '',
            'longitude'     => '',
            'descricao'     => '',
            'ativo'         => 1,
        ];
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('locais');
            $form = $this->extractFormData();
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $this->model->create($form);
                setFlash('success', 'Local de observação cadastrado com sucesso!');
                redirect('locais');
            }
        }

        $this->render('locais/form', [
            'pageTitle' => 'Novo Local de Observação',
            'isEdit'    => false,
            'form'      => $form,
            'errors'    => $errors,
        ]);
    }

    public function edit(): void
    {
        requireAdmin('locais');

        $id = $this->getInt('id');
        $item = $this->model->findById($id);
        if (!$item) {
            setFlash('danger', 'Local de observação não encontrado.');
            redirect('locais');
        }

        $form = $item;
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('locais');
            $form = array_merge($item, $this->extractFormData());
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $this->model->update($id, $form);
                setFlash('success', 'Local de observação atualizado com sucesso!');
                redirect('locais');
            }
        }

        $this->render('locais/form', [
            'pageTitle' => 'Editar Local de Observação',
            'isEdit'    => true,
            'form'      => $form,
            'errors'    => $errors,
        ]);
    }

    public function delete(): void
    {
        requireAdmin('locais');
        if (!$this->isPost()) {
            redirect('locais');
        }
        requireCsrf('locais');

        $result = $this->model->delete($this->getInt('id'));
        if ($result['deleted']) {
            setFlash('success', 'Local excluído com sucesso.');
        } else {
            setFlash('danger', $result['error'] ?? 'Local não encontrado.');
        }
        redirect('locais');
    }

    private function extractFormData(): array
    {
        return [
            'nome'          => trim((string) ($_POST['nome'] ?? '')),
            'cidade'        => trim((string) ($_POST['cidade'] ?? '')),
            'estado'        => mb_strtoupper(trim((string) ($_POST['estado'] ?? ''))),
            'qualidade_ceu' => (string) ($_POST['qualidade_ceu'] ?? 'boa'),
            'latitude'      => str_replace(',', '.', trim((string) ($_POST['latitude'] ?? ''))),
            'longitude'     => str_replace(',', '.', trim((string) ($_POST['longitude'] ?? ''))),
            'descricao'     => trim((string) ($_POST['descricao'] ?? '')),
            'ativo'         => isset($_POST['ativo']) ? 1 : 0,
        ];
    }

    private function validateForm(array $form): array
    {
        $errors = [];
        $this->validateRequired($form['nome'], 'Nome do local', $errors, 3);
        $this->validateRequired($form['cidade'], 'Cidade', $errors, 2);

        if (!preg_match('/^[A-Z]{2}$/', $form['estado'])) {
            $errors[] = 'Informe a sigla do Estado (UF) com 2 letras (ex.: SP, MG).';
        }

        $this->validateEnum($form['qualidade_ceu'], array_keys(enumOptions('qualidade_ceu')), 'Qualidade do céu', $errors);

        if ($form['latitude'] !== '' && (!is_numeric($form['latitude']) || (float) $form['latitude'] < -90 || (float) $form['latitude'] > 90)) {
            $errors[] = 'Latitude deve ser um número entre -90 e 90.';
        }
        if ($form['longitude'] !== '' && (!is_numeric($form['longitude']) || (float) $form['longitude'] < -180 || (float) $form['longitude'] > 180)) {
            $errors[] = 'Longitude deve ser um número entre -180 e 180.';
        }

        return $errors;
    }
}
