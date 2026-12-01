<?php
/**
 * Controller do Perfil do Usuário autenticado.
 */

declare(strict_types=1);

class PerfilController extends BaseController
{
    private Membro $membroModel;
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->membroModel = new Membro();
        $this->usuarioModel = new Usuario();
    }

    public function index(): void
    {
        requireAuth();

        $user = currentUser();
        $perfil = $this->membroModel->findByUsuarioId((int) $user['id']);
        if (!$perfil) {
            setFlash('warning', 'Perfil de membro não localizado para este usuário.');
            redirect('dashboard');
        }

        $form = $perfil;
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('perfil');

            $form['nome'] = trim((string) ($_POST['nome'] ?? ''));
            $form['email'] = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $form['telefone'] = trim((string) ($_POST['telefone'] ?? ''));
            $form['nivel_experiencia'] = (string) ($_POST['nivel_experiencia'] ?? $perfil['nivel_experiencia']);
            $form['observacoes'] = trim((string) ($_POST['observacoes'] ?? ''));
            $novaSenha = (string) ($_POST['nova_senha'] ?? '');
            $confirmaSenha = (string) ($_POST['confirmar_senha'] ?? '');

            $this->validateRequired($form['nome'], 'Nome completo', $errors, 3);
            if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Informe um e-mail válido.';
            } elseif ($this->usuarioModel->emailExists($form['email'], (int) $user['id'])) {
                $errors[] = 'Este e-mail já está em uso por outro usuário.';
            }

            $this->validateEnum($form['nivel_experiencia'], array_keys(enumOptions('nivel_experiencia')), 'Nível de experiência', $errors);

            if ($novaSenha !== '') {
                if (mb_strlen($novaSenha) < 6) {
                    $errors[] = 'A nova senha deve ter no mínimo 6 caracteres.';
                } elseif ($novaSenha !== $confirmaSenha) {
                    $errors[] = 'A confirmação de senha não confere.';
                }
            }

            if (empty($errors)) {
                $upload = handleImageUpload('foto', 'membros', $perfil['foto']);
                if (!$upload['success']) {
                    $errors[] = $upload['error'];
                } else {
                    $form['foto'] = $upload['filename'];
                    $form['senha'] = $novaSenha;
                    $this->membroModel->updateOwnProfile((int) $user['id'], $form);

                    $updated = $this->usuarioModel->findById((int) $user['id']);
                    if ($updated) {
                        refreshSessionUser($updated);
                    }

                    setFlash('success', 'Seu perfil foi atualizado com sucesso!');
                    redirect('perfil');
                }
            }
        }

        $this->render('perfil/index', [
            'pageTitle' => 'Meu Perfil',
            'form'      => $form,
            'errors'    => $errors,
        ]);
    }
}
