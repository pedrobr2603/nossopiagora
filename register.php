<?php
// register.php

// Iniciar sessão primeiro
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluir arquivos na ordem correta
require_once 'includes/config.php';
require_once 'includes/conexao.php';
require_once 'includes/auth.php';      // Primeiro auth
require_once 'includes/functions.php'; // Depois functions

// Se já estiver logado, redirecionar para index
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

// Processar formulário de registro
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $nome = sanitize($_POST['nome']);
    $idade = intval($_POST['idade']);

    // Validações
    if (empty($username) || empty($email) || empty($senha) || empty($nome) || empty($idade)) {
        $error = 'Todos os campos são obrigatórios.';
    } elseif ($senha !== $confirmar_senha) {
        $error = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $error = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        try {
            global $db;
            
            // Verificar se username ou email já existem
            $stmt = $db->prepare("SELECT idusuario FROM usuario WHERE username = :username OR email = :email");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $error = 'Username ou email já estão em uso.';
            } else {
                // Hash da senha
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                
                // Inserir usuário
                $stmt = $db->prepare("INSERT INTO usuario (username, email, senha, nome, idade, data_criacao, criado_em, atualizado_em) 
                                    VALUES (:username, :email, :senha, :nome, :idade, NOW(), NOW(), NOW())");
                
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':senha', $senha_hash);
                $stmt->bindParam(':nome', $nome);
                $stmt->bindParam(':idade', $idade);
                
                if ($stmt->execute()) {
                    $success = 'Cadastro realizado com sucesso! Faça login.';
                    // Redirecionar para login após 2 segundos
                    header('Refresh: 2; URL=login.php');
                }
            }
        } catch(PDOException $e) {
            $error = 'Erro no cadastro: ' . $e->getMessage();
        }
    }
}

// Incluir header depois de todo o processamento
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-form">
        <h2>Criar Conta</h2>
        
        <?php if ($error): ?>
            <?php echo displayError($error); ?>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <?php echo displaySuccess($success); ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required 
                       value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required
                       value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <input type="password" name="senha" placeholder="Senha" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="confirmar_senha" placeholder="Confirmar Senha" required>
            </div>
            
            <div class="form-group">
                <input type="text" name="nome" placeholder="Nome Completo" required
                       value="<?php echo isset($_POST['nome']) ? $_POST['nome'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <input type="number" name="idade" placeholder="Idade" min="13" max="120" required
                       value="<?php echo isset($_POST['idade']) ? $_POST['idade'] : ''; ?>">
            </div>
            
            <button type="submit" class="btn-primary">Criar Conta</button>
        </form>
        
        <p class="auth-link">
            Já tem uma conta? <a href="login.php">Faça login</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>