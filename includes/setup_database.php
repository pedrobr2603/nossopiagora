<?php
require_once 'conexao.php';

function setupDatabase() {
    try {
        $conn = getDbConnection();
        
        // SQL para criar as tabelas (use seu SQL aqui)
        $sql = "-- ========================
-- USUÁRIOS (CAR ENTHUSIASTS)
-- ========================
CREATE TABLE usuario (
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
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL
) ENGINE=InnoDB;



-- ========================
-- VEÍCULOS DOS USUÁRIOS
-- ========================
CREATE TABLE veiculo (
    idveiculo INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    idusuario INT UNSIGNED NOT NULL,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    ano YEAR NOT NULL,
    versao VARCHAR(100),
    cor VARCHAR(30),
    modificacoes TEXT,
    foto_principal VARCHAR(255),
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_veiculo_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



-- ========================
-- POSTAGENS (SOBRE CARROS)
-- ========================
CREATE TABLE postagem (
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
    url_amigavel VARCHAR(255) NOT NULL,
    idusuario INT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_postagem_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario),
    CONSTRAINT fk_postagem_postagempai FOREIGN KEY (idpostagem_pai) REFERENCES postagem(idpostagem),
    CONSTRAINT fk_postagem_veiculo FOREIGN KEY (idveiculo) REFERENCES veiculo(idveiculo)
) ENGINE=InnoDB;



-- ========================
-- COMENTÁRIOS
-- ========================
CREATE TABLE comentario (
    idcomentario INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    idpostagem INT UNSIGNED NOT NULL,
    idcomentario_pai INT UNSIGNED NULL,
    texto TEXT NOT NULL,
    data_emissao DATETIME NOT NULL,
    visibilidade ENUM('publico','privado') NOT NULL DEFAULT 'publico',
    contador_respostas INT NOT NULL DEFAULT 0,
    url_amigavel VARCHAR(255),
    tipo_comentario ENUM('texto','imagem','video') NOT NULL DEFAULT 'texto',
    idusuario INT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_comentario_postagem FOREIGN KEY (idpostagem) REFERENCES postagem(idpostagem),
    CONSTRAINT fk_comentario_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario),
    CONSTRAINT fk_comentario_comentariopai FOREIGN KEY (idcomentario_pai) REFERENCES comentario(idcomentario)
) ENGINE=InnoDB;



-- ========================
-- CURTIDAS
-- ========================
CREATE TABLE curtidas (
    idcurtida INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    tipo_recurso ENUM('postagem','comentario') NOT NULL,
    idcomentario INT UNSIGNED NULL,
    idpostagem INT UNSIGNED NULL,
    idusuario INT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_curtida_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario),
    CONSTRAINT fk_curtida_postagem FOREIGN KEY (idpostagem) REFERENCES postagem(idpostagem),
    CONSTRAINT fk_curtida_comentario FOREIGN KEY (idcomentario) REFERENCES comentario(idcomentario)
) ENGINE=InnoDB;



-- ========================
-- CONVERSAS
-- ========================
CREATE TABLE conversa (
    idconversa INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    idremetente INT UNSIGNED NOT NULL,
    iddestinatario INT UNSIGNED NOT NULL,
    assunto VARCHAR(255),
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_conversa_remetente FOREIGN KEY (idremetente) REFERENCES usuario(idusuario),
    CONSTRAINT fk_conversa_destinatario FOREIGN KEY (iddestinatario) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



CREATE TABLE mensagem_conversa (
    idmensagem_conversa INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    conteudo TEXT NOT NULL,
    data_envio DATETIME NOT NULL,
    idconversa INT UNSIGNED NOT NULL,
    idautor INT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_mensagem_conversa_conversa FOREIGN KEY (idconversa) REFERENCES conversa(idconversa),
    CONSTRAINT fk_mensagem_conversa_usuario FOREIGN KEY (idautor) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



-- ========================
-- GRUPOS (CLUBES DE CARROS)
-- ========================
CREATE TABLE grupo (
    idgrupo INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    foto_capa VARCHAR(255),
    tipo_grupo ENUM('marca','modelo','local','personalizado') NOT NULL DEFAULT 'personalizado',
    marca VARCHAR(50),
    modelo VARCHAR(50),
    localizacao VARCHAR(100),
    idadministrador INT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_grupo_administrador FOREIGN KEY (idadministrador) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



CREATE TABLE grupo_usuarios (
    idgrupo_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    idgrupo INT UNSIGNED NOT NULL,
    idusuario INT UNSIGNED NOT NULL,
    cargo ENUM('membro','moderador','administrador') NOT NULL DEFAULT 'membro',
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_grupo_usuario_grupo FOREIGN KEY (idgrupo) REFERENCES grupo(idgrupo),
    CONSTRAINT fk_grupo_usuario_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



-- ========================
-- INTERESSES (CARROS)
-- ========================
CREATE TABLE interesse (
    idinteresse INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    tipo ENUM('marca','modelo','estilo','modificacao') NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL
) ENGINE=InnoDB;



CREATE TABLE interesse_usuario (
    idinteresse_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    idinteresse INT UNSIGNED NOT NULL,
    idusuario INT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_interesse_usuario_interesse FOREIGN KEY (idinteresse) REFERENCES interesse(idinteresse),
    CONSTRAINT fk_interesse_usuario_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



-- ========================
-- EVENTOS (ENCONTROS DE CARROS)
-- ========================
CREATE TABLE evento (
    idevento INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    data_evento DATETIME NOT NULL,
    localizacao VARCHAR(255) NOT NULL,
    idcriador INT UNSIGNED NOT NULL,
    foto_capa VARCHAR(255),
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_evento_usuario FOREIGN KEY (idcriador) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



CREATE TABLE evento_participantes (
    idevento_participante INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    idevento INT UNSIGNED NOT NULL,
    idusuario INT UNSIGNED NOT NULL,
    status ENUM('confirmado','pendente','recusado') NOT NULL DEFAULT 'pendente',
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    CONSTRAINT fk_evento_participante_evento FOREIGN KEY (idevento) REFERENCES evento(idevento),
    CONSTRAINT fk_evento_participante_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario)
) ENGINE=InnoDB;



-- ========================
-- NOTIFICAÇÕES
-- ========================
CREATE TABLE tipo_notificacao (
    idtipo_notificacao INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome_do_tipo VARCHAR(255) NOT NULL
) ENGINE=InnoDB;



CREATE TABLE notificacao (
    idnotificacao INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    conteudo VARCHAR(255) NOT NULL,
    idtipo_notificacao INT UNSIGNED NOT NULL,
    idreferencia INT UNSIGNED,
    criado_em DATETIME NOT NULL,
    CONSTRAINT fk_notificacao_tipo FOREIGN KEY (idtipo_notificacao) REFERENCES tipo_notificacao(idtipo_notificacao)
) ENGINE=InnoDB;



CREATE TABLE notificacao_usuario (
    idnotificacao_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    idusuario INT UNSIGNED NOT NULL,
    idnotificacao INT UNSIGNED NOT NULL,
    lida BOOLEAN NOT NULL DEFAULT FALSE,
    criado_em DATETIME NOT NULL,
    CONSTRAINT fk_notificacao_usuario_usuario FOREIGN KEY (idusuario) REFERENCES usuario(idusuario),
    CONSTRAINT fk_notificacao_usuario_notificacao FOREIGN KEY (idnotificacao) REFERENCES notificacao(idnotificacao)
) ENGINE=InnoDB;";
        
        // Executar em transação
        $conn->beginTransaction();
        
        // Quebrar o SQL em statements individuais
        $statements = explode(';', $sql);
        
        foreach ($statements as $statement) {
            if (trim($statement) != '') {
                $conn->exec($statement);
            }
        }
        
        $conn->commit();
        echo "Banco de dados configurado com sucesso!";
        
    } catch(PDOException $e) {
        $conn->rollBack();
        echo "Erro ao configurar o banco: " . $e->getMessage();
    }
}

// Executar apenas se solicitado via URL
if (isset($_GET['setup']) && $_GET['setup'] == 'true') {
    setupDatabase();
} else {
    echo "Acesse esta página com ?setup=true para configurar o banco";
}
?>