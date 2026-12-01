<?php
/**
 * Controller de Membros (CRUD completo + foto de perfil).
 */

declare(strict_types=1);

class MembroController extends BaseController
{
    private Membro $model;
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->model = new Membro();
        $this->usuarioModel = new Usuario();
    }

    public function index(): void
    {
        requireAuth();

        $filters = [
            'busca'             => trim((string) ($_GET['busca'] ?? '')),
            'nivel_experiencia' => trim((string) ($_GET['nivel_experiencia'] ?? '')),
            'nivel'             => trim((string) ($_GET['nivel'] ?? '')),
            'status'            => trim((string) ($_GET['status'] ?? '')),
        ];

        $result = $this->model->paginate($filters, $this->currentPageNumber());

        $this->render('membros/index', [
            'pageTitle' => 'Membros do Clube',
            'result'    => $result,
            'filters'   => $filters,
        ]);
    }

    public function create(): void
    {
        requireAdmin('membros');

        $form = [
            'nome'              => '',
            'email'             => '',
            'telefone'          => '',
            'nivel'             => 'membro',
            'status'            => 'ativo',
            'nivel_experiencia' => 'iniciante',
            'data_entrada'      => date('Y-m-d'),
            'observacoes'       => '',
            'foto'              => null,
        ];
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('membros');
            $form = $this->extractFormData();
            $errors = $this->validateForm($form, true);

            if (empty($errors)) {
                $upload = handleImageUpload('foto', 'membros');
                if (!$upload['success']) {
                    $errors[] = $upload['error'];
                } else {
                    $form['foto'] = $upload['filename'];
                    $this->model->createWithUsuario($form);
                    setFlash('success', 'Membro cadastrado com sucesso!');
                    redirect('membros');
                }
            }
        }

        $this->render('membros/form', [
            'pageTitle' => 'Novo Membro',
            'isEdit'    => false,
            'form'      => $form,
            'errors'    => $errors,
        ]);
    }

    public function edit(): void
    {
        requireAdmin('membros');

        $id = $this->getInt('id');
        $member = $this->model->findById($id);
        if (!$member) {
            setFlash('danger', 'Membro não encontrado.');
            redirect('membros');
        }

        $form = $member;
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('membros');
            $form = array_merge($member, $this->extractFormData());
            $errors = $this->validateForm($form, false, (int) $member['usuario_id']);

            if (empty($errors)) {
                $upload = handleImageUpload('foto', 'membros', $member['foto']);
                if (!$upload['success']) {
                    $errors[] = $upload['error'];
                } else {
                    $form['foto'] = $upload['filename'];
                    $this->model->updateWithUsuario($id, $form);
                    setFlash('success', 'Dados do membro atualizados com sucesso!');
                    redirect('membros');
                }
            }
        }

        $this->render('membros/form', [
            'pageTitle' => 'Editar Membro',
            'isEdit'    => true,
            'form'      => $form,
            'errors'    => $errors,
        ]);
    }

    public function delete(): void
    {
        requireAdmin('membros');
        if (!$this->isPost()) {
            redirect('membros');
        }
        requireCsrf('membros');

        $id = $this->getInt('id');
        $member = $this->model->findById($id);
        if (!$member) {
            setFlash('danger', 'Membro não encontrado.');
            redirect('membros');
        }

        if ((int) $member['usuario_id'] === currentUser()['id']) {
            setFlash('danger', 'Você não pode excluir sua própria conta de administrador enquanto estiver logado.');
            redirect('membros');
        }

        $result = $this->model->delete($id);
        if ($result['deleted']) {
            deleteUploadedFile('membros', $result['foto']);
            setFlash('success', 'Membro removido com sucesso.');
        } else {
            setFlash('danger', $result['error'] ?? 'Não foi possível excluir o membro.');
        }

        redirect('membros');
    }

    private function extractFormData(): array
    {
        return [
            'nome'              => trim((string) ($_POST['nome'] ?? '')),
            'email'             => mb_strtolower(trim((string) ($_POST['email'] ?? ''))),
            'senha'             => (string) ($_POST['senha'] ?? ''),
            'telefone'          => trim((string) ($_POST['telefone'] ?? '')),
            'nivel'             => (string) ($_POST['nivel'] ?? 'membro'),
            'status'            => (string) ($_POST['status'] ?? 'ativo'),
            'nivel_experiencia' => (string) ($_POST['nivel_experiencia'] ?? 'iniciante'),
            'data_entrada'      => trim((string) ($_POST['data_entrada'] ?? '')),
            'observacoes'       => trim((string) ($_POST['observacoes'] ?? '')),
        ];
    }

    private function validateForm(array $form, bool $isCreate, ?int $excludeUserId = null): array
    {
        $errors = [];
        $this->validateRequired($form['nome'], 'Nome completo', $errors, 3);

        if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Informe um endereço de e-mail válido.';
        } elseif ($this->usuarioModel->emailExists($form['email'], $excludeUserId)) {
            $errors[] = 'Já existe outro usuário cadastrado com este e-mail.';
        }

        if ($isCreate && mb_strlen($form['senha']) < 6) {
            $errors[] = 'A senha inicial deve ter pelo menos 6 caracteres.';
        } elseif (!$isCreate && $form['senha'] !== '' && mb_strlen($form['senha']) < 6) {
            $errors[] = 'A nova senha deve ter pelo menos 6 caracteres.';
        }

        $this->validateEnum($form['nivel'], array_keys(enumOptions('nivel')), 'Nível de acesso', $errors);
        $this->validateEnum($form['status'], array_keys(enumOptions('status_usuario')), 'Status', $errors);
        $this->validateEnum($form['nivel_experiencia'], array_keys(enumOptions('nivel_experiencia')), 'Nível de experiência', $errors);
        $this->validateDate($form['data_entrada'], 'Data de entrada', true, $errors);

        return $errors;
    }
}
