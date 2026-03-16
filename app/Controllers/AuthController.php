<?php


/**
 * Responsalvel pela autenticação do usuario
 * Login: exibe o formulario Get e pocessa  as credenciais(POST)
 * Logout encerra a sessão
 * Register exibe o formulario de cadastro 
 * 
 * Utlizar a Model  para buscar e criar os usuarios
 * Mantem usuario Logado via $_SESSION
 * 
 * Rotas utlizadas
 * 
 * ?c=auth&a=Login  - Pagina de Login 
 * ?c=auth&a=Logout  - Encerrar a sessão
 * ?c=auth&a=register  - Pagina de cadastro
 */

class AuthController
{
    /**
     * Montar a URL base do inde.php para usar em direcionamento 
     * 
     */

    private function urlIndex(): string
    {
        return (BASE_URL === '' ? '' : BASE_URL . '/') . 'index.php';
    }

    /**
     * Login: Get exibe o formulario; POST valida as credencias e grava a sessão
     * se for sucesso ele rediireciona para o mapa (?c=mapa)
     */

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ??  '';

            //Validação de campos vazios 
            if ($email === '' || $senha === '') {
                $_SESSION['erro_login'] = 'Preencha email e senha';
                header('Location:' . $this->urlIndex() . '?c=auth&a=login');
                exit;
            }

            // Buscar usuarios pelo email no banco
            $model = new UsuarioModel();
            $usuario = $model->buscarPorEmail($email);

            // compara a senha digitada com a hash guardados no banco
            if (!$usuario || !password_verify($senha, $usuario['senha'])) {
                $_SESSION['erro_login'] = 'Email ou senha incorretas.';
                header('Location:' . $this->urlIndex() . '?c=auth&a=login');
                exit;
            }

            // Grava os dados da Sessão ai redirecionamos ele
            $_SESSION['usuario_id'] = (int) $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            unset($_SESSION['erro_login']); // remove  a mensagem de erro de login anterior
            header('Location: ' . $this->urlIndex() . '?c=mapa');
            exit;
        }

        // Exibir o formulario de Login 
        require APP_PATH  . '/Views/auth/login.php';
    }

    /**
     * Limpar a sessão, invalida o cokie de sessão e redireciona para o mapa
     * Garantir que o usuario não permaneça logado apos clicar em sair 
     */
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params(); // paga os dados usado para montar a sessão no cookie
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
            // controi uma nova rota de sessão zerada
        }

        session_destroy(); // encerra a sessão no servidor e apaga os dados
        header('Location: ' . $this->urlIndex() . '?c=mapa'); // redireciona para o mapa mais com o usuario deslogado
        exit;
    }

    /**
     * Função de cadastrar usuario
     */

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';
            $confirmarSenha = $_POST['confirmar_senha'] ?? '';

            //Validação de campos vazios
            if ($nome === '' || $email === '' || $senha === '' || $confirmarSenha === '') {
                $_SESSION['erro_cadastro'] = 'Preencha dos os campos.';
                header('Location: ' . $this->urlIndex() . '?c=auth&a=register');
                exit;
            }

            //Validação de senhas iguais 
            if ($senha !== $confirmarSenha) {
                $_SESSION['erro_cadastro'] = 'As senhas não coincidem.';
                header('Location: ' . $this->urlIndex() . '?c=auth&a=register');
                exit;
            }

            // Validação de quantidade de Caractere
            if (strlen($senha) < 6) {
                $_SESSION['erro_cadastro'] = 'A senha deve ter no minimo 6 caracteres.';
                header('Location: ' . $this->urlIndex() . '?c=auth&a=register');
                exit;
            }

            $model = new UsuarioModel();

            try {
                $model->criar($nome, $email, password_hash($senha, PASSWORD_DEFAULT));
                unset($_SESSION['erro_cadastro']);
                $_SESSION['sucesso_cadastro'] = ' Conta criada. faça Login.';
                header('Location: ' . $this->urlIndex() . '?c=auth&a=login');
                exit;
            } catch (PDOException $e) {
                $msg = $e->getMessage();
                $_SESSION['error_cadastro'] = (stripos($msg, 'Duplicate') !== false ||  stripos($msg, '1062') !== false) ? ' Este email ja está cadastrado' : 'Erro ao cadastrar' . $msg;
                header('Location: ' . $this->urlIndex() . '?c=auth&a=login');
                exit;
            } catch (Throwable $e) {
                $_SESSION['erro_cadastro'] = 'Erro a cadastrar' . $e->getMessage();
                header('Location: ' . $this->urlIndex() . '?c=auth&a=register');
                exit;
            }
        }

        require APP_PATH .'/views/auth/register.php';
    }
}
