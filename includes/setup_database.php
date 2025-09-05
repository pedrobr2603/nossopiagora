<?php
require_once 'database.php';

function createDatabaseTables() {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    // SQL modificado para entusiastas de carros
    $sql = "
    -- ========================
    -- USUÁRIOS (CAR ENTHUSIASTS)
    -- ========================
    CREATE TABLE IF NOT EXISTS usuario (
        idusuario INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        idade TINYINT UNSIGNED NOT NULL,
        foto_perfil VARCHAR(255),
        email VARCHAR(255) NOT NULL UNIQUE,
        nome VARCHAR(255) NOT NULL,
        senha VARCHAR(255) NOT NULL,
        bio TEXT,
        localizacao VARCHAR(100),
        marca_favorita VARCHAR(50),
        modelo_favorito VARCHAR(50),
        data_criacao DATETIME NOT NULL,
        status ENUM('ativo','inativo','banido') NOT NULL DEFAULT 'ativo',
        criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    -- ========================
    -- VEÍCULOS DOS USUÁRIOS
    -- ========================
    CREATE TABLE IF NOT EXISTS veiculo (
        idveiculo INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        idusuario INT UNSIGNED NOT NULL,
        marca VARCHAR(50) NOT NULL,
        modelo VARCHAR(50) NOT NULL,
        ano YEAR NOT NULL,
        versao VARCHAR(100),
        cor VARCHAR(30),
        modificacoes TEXT,
        foto_principal VARCHAR(255),
        criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT fk_veiculo_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    -- ========================
    -- POSTAGENS (SOBRE CARROS)
    -- ========================
    CREATE TABLE IF NOT EXISTS postagem (
        idpostagem INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        idpostagem_pai INT UNSIGNED NULL,
        idveiculo INT UNSIGNED NULL,
        titulo VARCHAR(255) NOT NULL,
        conteudo TEXT NOT NULL,
        visibilidade ENUM('publico','privado') NOT NULL DEFAULT 'publico',
        tipo_postagem ENUM('texto','imagem','video','modificacao','review') NOT NULL DEFAULT 'texto',
        midia_url VARCHAR(255),
        contador_comentario INT NOT NULL DEFAULT 0,
        contador_curtidas INT NOT NULL DEFAULT 0,
        url_amigavel VARCHAR(255),
        idusuario INT UNSIGNED NOT NULL,
        criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT fk_postagem_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario) ON DELETE CASCADE,
        CONSTRAINT fk_postagem_postagempai FOREIGN KEY (idpostagem_pai) REFERENCES postagem(idpostagem) ON DELETE SET NULL,
        CONSTRAINT fk_postagem_veiculo FOREIGN KEY (idveiculo) REFERENCES veiculo(idveiculo) ON DELETE SET NULL
    ) ENGINE=InnoDB;

    -- Restante das tabelas...
    ";

    try {
        $pdo->exec($sql);
        echo "Tabelas criadas com sucesso!";
    } catch (PDOException $e) {
        die("Erro ao criar tabelas: " . $e->getMessage());
    }
}

// Executar a função
createDatabaseTables();
?>