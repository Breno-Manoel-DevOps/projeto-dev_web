<?php
/**
 * Controller de Autenticação (Login e Logout com sessões nativas).
 */

declare(strict_types=1);

class AuthController extends BaseController
{
    public function login(): void
    {
        if (isLoggedIn()) {
            redirect('dashboard');
        }

        $email = '';
        $errors = [];

        if ($this->isPost()) {
            requireCsrf('login');
            $email = trim((string) ($_POST['email'] ?? ''));
            $senha = (string) ($_POST['senha'] ?? '');

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Informe um e-mail válido.';
            }
            if ($senha === '') {
                $errors[] = 'Informe sua senha de acesso.';
            }

            if (empty($errors)) {
                $userModel = new Usuario();
                $user = $userModel->findByEmail($email);

                if (!$user || !password_verify($senha, $user['senha'])) {
                    $errors[] = 'E-mail ou senha incorretos. Verifique suas credenciais e tente novamente.';
                } elseif ($user['status'] !== 'ativo') {
                    $errors[] = 'Sua conta está inativa no momento. Entre em contato com a diretoria do clube.';
                } else {
                    loginUser($user);
                    setFlash('success', 'Bem-vindo(a) ao ' . APP_SHORT_NAME . ', ' . $user['nome'] . '!');
                    redirect('dashboard');
                }
            }
        }

        $this->render('auth/login', [
            'pageTitle' => 'Entrar — ' . APP_SHORT_NAME,
            'email'     => $email,
            'errors'    => $errors,
        ], null);
    }

    public function logout(): void
    {
        if ($this->isPost()) {
            requireCsrf('dashboard');
        }
        logoutUser();
        session_start();
        setFlash('info', 'Sua sessão foi encerrada com segurança. Até a próxima observação!');
        redirect('login');
    }
}
