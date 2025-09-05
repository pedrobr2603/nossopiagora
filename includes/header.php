<?php
// header.php

// Iniciar sessão se não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluir arquivos necessários na ordem correta
require_once 'config.php';
require_once 'conexao.php';
require_once 'functions.php';
require_once 'auth.php';

// Verificar se usuário está logado
$loggedIn = isLoggedIn();
$currentUser = null;

// Buscar dados do usuário se estiver logado
if ($loggedIn) {
    global $db;
    try {
        $stmt = $db->prepare("SELECT * FROM usuario WHERE idusuario = :id");
        $stmt->bindParam(':id', $_SESSION['user_id']);
        $stmt->execute();
        $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        error_log("Erro ao buscar usuário: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoSocial - Rede Social para Entusiastas de Carros</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff3b30;
            --secondary-color: #007aff;
            --dark-color: #1c1c1e;
            --light-color: #f2f2f7;
            --text-color: #333333;
            --border-color: #e5e5ea;
            --success-color: #34c759;
            --warning-color: #ff9500;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .main-header {
            background: linear-gradient(135deg, var(--dark-color) 0%, #2c2c2e 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }
        
        .logo a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .logo a:hover {
            color: var(--primary-color);
        }
        
        .main-nav {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .main-nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .main-nav a:hover {
            background-color: rgba(255,255,255,0.1);
            color: var(--primary-color);
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .auth-links {
            display: flex;
            gap: 1rem;
        }
        
        .login-btn, .register-btn {
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .login-btn {
            background-color: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }
        
        .login-btn:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .register-btn {
            background-color: var(--primary-color);
            color: white;
            border: 2px solid var(--primary-color);
        }
        
        .register-btn:hover {
            background-color: transparent;
            color: var(--primary-color);
        }
        
        .profile-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: white;
            text-decoration: none;
        }
        
        .avatar-sm {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-color);
        }
        
        .avatar-default {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            border: 2px solid var(--primary-color);
        }
        
        .logout-btn {
            background-color: transparent;
            border: 2px solid var(--warning-color);
            color: var(--warning-color);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background-color: var(--warning-color);
            color: white;
        }
        
        .main-content {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }
        
        .main-footer {
            background-color: var(--dark-color);
            color: white;
            padding: 2rem 0;
            margin-top: auto;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .footer-nav {
            display: flex;
            gap: 1.5rem;
        }
        
        .footer-nav a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }
        
        .footer-nav a:hover {
            opacity: 1;
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .main-nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
            
            .user-menu {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .footer-nav {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">🏎️ AutoSocial</a>
                </div>
                
                <nav class="main-nav">
                    <a href="index.php">🏠 Home</a>
                    <a href="new-post.php">📝 Nova Postagem</a>
                    <a href="profile.php">🔍 Explorar</a>
                    
                    <?php if ($loggedIn && $currentUser): ?>
                        <div class="user-menu">
                            <span>👋 Olá, <?php echo sanitize($currentUser['username']); ?></span>
                            <a href="profile.php?id=<?php echo $currentUser['idusuario']; ?>" class="profile-link">
                                <?php if (!empty($currentUser['foto_perfil'])): ?>
                                    <img src="<?php echo $currentUser['foto_perfil']; ?>" alt="Avatar" class="avatar-sm">
                                <?php else: ?>
                                    <div class="avatar-default"><?php echo strtoupper(substr($currentUser['nome'], 0, 1)); ?></div>
                                <?php endif; ?>
                            </a>
                            <a href="logout.php" class="logout-btn">🚪 Sair</a>
                        </div>
                    <?php else: ?>
                        <div class="auth-links">
                            <a href="login.php" class="login-btn">🔑 Login</a>
                            <a href="register.php" class="register-btn">📝 Cadastrar</a>
                        </div>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">