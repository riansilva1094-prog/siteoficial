<?php
// =============================================
// CONFIGURAÇÕES DO BANCO DE DADOS
// =============================================

$host = 'localhost';        // Servidor do banco de dados
$dbname = 'locafacil';      // Nome do banco de dados
$user = 'root';             // Usuário do MySQL
$pass = '';                 // Senha do MySQL (deixe em branco se não tiver)

// =============================================
// CONEXÃO PDO
// =============================================

try {
    // Criar conexão com charset utf8mb4 para suporte completo a emojis
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ]
    );
} catch (PDOException $e) {
    // Em desenvolvimento, exibe o erro detalhado
    die(" Erro ao conectar ao banco de dados:<br><br>" . 
        "<strong>Mensagem:</strong> " . $e->getMessage() . "<br>" .
        "<strong>Código:</strong> " . $e->getCode() . "<br><br>" .
        "Verifique se o MySQL está rodando e as credenciais estão corretas.");
}

// =============================================
// FUNÇÕES AUXILIARES
// =============================================

/**
 * Executa uma consulta SQL com prepared statements
 */
function executarConsulta($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Erro na consulta SQL: " . $e->getMessage());
        throw $e;
    }
}

/**
 * Obtém o último ID inserido
 */
function ultimoId() {
    global $pdo;
    return $pdo->lastInsertId();
}

/**
 * Inicia uma transação
 */
function iniciarTransacao() {
    global $pdo;
    return $pdo->beginTransaction();
}

/**
 * Confirma uma transação
 */
function confirmarTransacao() {
    global $pdo;
    return $pdo->commit();
}

/**
 * Desfaz uma transação
 */
function desfazerTransacao() {
    global $pdo;
    return $pdo->rollBack();
}

// =============================================
// VARIÁVEIS DE AMBIENTE (opcional)
// =============================================

// Define o fuso horário
date_default_timezone_set('America/Sao_Paulo');

// Define o locale para pt_BR
setlocale(LC_ALL, 'pt_BR.utf8', 'pt_BR', 'portuguese');

?>