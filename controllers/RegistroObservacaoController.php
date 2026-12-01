<?php
/**
 * Controller de Registros de Observação (Busca Avançada + CRUD completo + Upload).
 */

declare(strict_types=1);

class RegistroObservacaoController extends BaseController
{
    private RegistroObservacao $model;
    private Evento $eventoModel;
    private Membro $membroModel;
    private ObjetoCeleste $objetoModel;
    private Equipamento $equipamentoModel;
    private Local $localModel;

    public function __construct()
    {
        $this->model = new RegistroObservacao();
        $this->eventoModel = new Evento();
        $this->membroModel = new Membro();
        $this->objetoModel = new ObjetoCeleste();
        $this->equipamentoModel = new Equipamento();
        $this->localModel = new Local();
    }

    public function index(): void
    {
        requireAuth();

        $filters = [
            'busca'          => trim((string) ($_GET['busca'] ?? '')),
            'tipo_objeto'    => trim((string) ($_GET['tipo_objeto'] ?? '')),
            'data_inicio'    => trim((string) ($_GET['data_inicio'] ?? '')),
            'data_fim'       => trim((string) ($_GET['data_fim'] ?? '')),
            'local_id'       => trim((string) ($_GET['local_id'] ?? '')),
            'equipamento_id' => trim((string) ($_GET['equipamento_id'] ?? '')),
            'condicoes_ceu'  => trim((string) ($_GET['condicoes_ceu'] ?? '')),
        ];

        $this->render('registros/index', [
            'pageTitle'    => 'Registros de Observação',
            'result'       => $this->model->paginate($filters, $this->currentPageNumber()),
            'filters'      => $filters,
            'locais'       => $this->localModel->allForSelect(),
            'equipamentos' => $this->equipamentoModel->allForSelect(),
        ]);
    }

    public function create(): void
    {
        requireAuth();

        $user = currentUser();
        $form = [
            'evento_id'      => '',
            'membro_id'      => $user['membro_id'] ?? '',
            'objeto_id'      => '',
            'equipamento_id' => '',
            'data_registro'  => date('Y-m-d\TH:i'),
            'condicoes_ceu'  => 'limpo',
            'anotacoes'      => '',
            'imagem'         => null,
        ];
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('registros');
            $form = $this->extractFormData();
            if (!isAdmin() && !empty($user['membro_id'])) {
                $form['membro_id'] = (string) $user['membro_id'];
            }
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $upload = handleImageUpload('imagem', 'registros');
                if (!$upload['success']) {
                    $errors[] = $upload['error'];
                } else {
                    $form['imagem'] = $upload['filename'];
                    $form['data_registro'] = str_replace('T', ' ', $form['data_registro']) . (strlen($form['data_registro']) === 16 ? ':00' : '');
                    $this->model->create($form);
                    setFlash('success', 'Registro de observação salvo com sucesso!');
                    redirect('registros');
                }
            }
        }

        $this->render('registros/form', [
            'pageTitle'    => 'Novo Registro de Observação',
            'isEdit'       => false,
            'form'         => $form,
            'eventos'      => $this->eventoModel->allForSelect(),
            'membros'      => $this->membroModel->allForSelect(),
            'objetos'      => $this->objetoModel->allForSelect(),
            'equipamentos' => $this->equipamentoModel->allForSelect(),
            'errors'       => $errors,
        ]);
    }

    public function edit(): void
    {
        requireAuth();

        $id = $this->getInt('id');
        $record = $this->model->findById($id);
        if (!$record) {
            setFlash('danger', 'Registro de observação não encontrado.');
            redirect('registros');
        }

        $user = currentUser();
        if (!isAdmin() && (int) $record['membro_id'] !== (int) ($user['membro_id'] ?? 0)) {
            setFlash('danger', 'Você só pode editar seus próprios registros de observação.');
            redirect('registros');
        }

        $form = $record;
        $form['data_registro'] = date('Y-m-d\TH:i', strtotime($record['data_registro']));
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('registros');
            $form = array_merge($record, $this->extractFormData());
            if (!isAdmin() && !empty($user['membro_id'])) {
                $form['membro_id'] = (string) $user['membro_id'];
            }
            $errors = $this->validateForm($form);

            if (empty($errors)) {
                $upload = handleImageUpload('imagem', 'registros', $record['imagem']);
                if (!$upload['success']) {
                    $errors[] = $upload['error'];
                } else {
                    $form['imagem'] = $upload['filename'];
                    $form['data_registro'] = str_replace('T', ' ', $form['data_registro']) . (strlen($form['data_registro']) === 16 ? ':00' : '');
                    $this->model->update($id, $form);
                    setFlash('success', 'Registro de observação atualizado com sucesso!');
                    redirect('registros');
                }
            }
        }

        $this->render('registros/form', [
            'pageTitle'    => 'Editar Registro de Observação',
            'isEdit'       => true,
            'form'         => $form,
            'eventos'      => $this->eventoModel->allForSelect(),
            'membros'      => $this->membroModel->allForSelect(),
            'objetos'      => $this->objetoModel->allForSelect(),
            'equipamentos' => $this->equipamentoModel->allForSelect(),
            'errors'       => $errors,
        ]);
    }

    public function delete(): void
    {
        requireAuth();
        if (!$this->isPost()) {
            redirect('registros');
        }
        requireCsrf('registros');

        $id = $this->getInt('id');
        $record = $this->model->findById($id);
        if (!$record) {
            setFlash('danger', 'Registro de observação não encontrado.');
            redirect('registros');
        }

        $user = currentUser();
        if (!isAdmin() && (int) $record['membro_id'] !== (int) ($user['membro_id'] ?? 0)) {
            setFlash('danger', 'Você só pode excluir seus próprios registros de observação.');
            redirect('registros');
        }

        $deletedImg = $this->model->delete($id);
        deleteUploadedFile('registros', $deletedImg);
        setFlash('success', 'Registro de observação removido com sucesso.');
        redirect('registros');
    }

    private function extractFormData(): array
    {
        return [
            'evento_id'      => trim((string) ($_POST['evento_id'] ?? '')),
            'membro_id'      => trim((string) ($_POST['membro_id'] ?? '')),
            'objeto_id'      => trim((string) ($_POST['objeto_id'] ?? '')),
            'equipamento_id' => trim((string) ($_POST['equipamento_id'] ?? '')),
            'data_registro'  => trim((string) ($_POST['data_registro'] ?? '')),
            'condicoes_ceu'  => (string) ($_POST['condicoes_ceu'] ?? 'limpo'),
            'anotacoes'      => trim((string) ($_POST['anotacoes'] ?? '')),
        ];
    }

    private function validateForm(array $form): array
    {
        $errors = [];

        if (!ctype_digit((string) $form['evento_id']) || !$this->eventoModel->findById((int) $form['evento_id'])) {
            $errors[] = 'Selecione um evento válido.';
        }
        if (!ctype_digit((string) $form['membro_id']) || !$this->membroModel->findById((int) $form['membro_id'])) {
            $errors[] = 'Selecione um membro observador válido.';
        }
        if (!ctype_digit((string) $form['objeto_id']) || !$this->objetoModel->findById((int) $form['objeto_id'])) {
            $errors[] = 'Selecione um objeto celeste válido.';
        }
        if (!ctype_digit((string) $form['equipamento_id']) || !$this->equipamentoModel->findById((int) $form['equipamento_id'])) {
            $errors[] = 'Selecione um equipamento válido.';
        }

        $dtNorm = str_replace('T', ' ', $form['data_registro']);
        $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i', substr($dtNorm, 0, 16));
        if (!$dt) {
            $errors[] = 'Informe uma data e hora válidas para o registro.';
        }

        $this->validateEnum($form['condicoes_ceu'], array_keys(enumOptions('condicoes_ceu')), 'Condições do céu', $errors);
        $this->validateRequired($form['anotacoes'], 'Anotações da observação', $errors, 5);

        return $errors;
    }
}
