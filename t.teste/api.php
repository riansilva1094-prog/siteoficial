<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/sanitize.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

$action = $_GET['action'] ?? '';

// Gerar novo token CSRF para ações de formulário
if ($action === 'cadastrar' || $action === 'login') {
    $csrfToken = $_POST['csrf_token'] ?? '';
}

switch ($action) {
    case 'cadastrar':
        $data = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $data['csrf_token'] ?? '';
        $res = cadastrarUsuario($data['nome'], $data['email'], $data['telefone'], $data['senha'], $csrfToken);
        echo json_encode($res);
        break;
        
    case 'login':
        $data = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $data['csrf_token'] ?? '';
        $res = loginUsuario($data['email'], $data['senha'], $csrfToken);
        echo json_encode($res);
        break;
        
    case 'logout':
        $res = logoutUsuario();
        echo json_encode($res);
        break;
        
    case 'listar_veiculos':
        $categoria = sanitizarEntrada($_GET['categoria'] ?? 'todos');
        $busca = sanitizarEntrada($_GET['busca'] ?? '');
        
        $sql = "SELECT v.*, c.nome as categoria_nome, c.slug as categoria_slug 
                FROM veiculos v 
                JOIN categorias c ON v.categoriaId = c.id 
                WHERE v.status = 'disponivel'";
        $params = [];
        
        if ($categoria !== 'todos') {
            $sql .= " AND c.slug = ?";
            $params[] = $categoria;
        }
        
        if (!empty($busca)) {
            $sql .= " AND (v.modelo LIKE ? OR v.marca LIKE ?)";
            $params[] = "%$busca%";
            $params[] = "%$busca%";
        }
        
        $sql .= " ORDER BY v.id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $veiculos = $stmt->fetchAll();
        
        echo json_encode($veiculos);
        break;
        
    case 'categorias':
        $stmt = $pdo->query("SELECT * FROM categorias WHERE ativa = 'sim' ORDER BY nome");
        $categorias = $stmt->fetchAll();
        echo json_encode($categorias);
        break;
        
    case 'reservar':
        if (!estaLogado()) {
            echo json_encode(["sucesso" => false, "mensagem" => "Faça login para realizar uma reserva."]);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $veiculoId = (int)$data['veiculoId'];
        $dataInicio = $data['data_inicio'];
        $dataFim = $data['data_fim'];
        
        // Validar datas
        if (strtotime($dataInicio) < strtotime(date('Y-m-d'))) {
            echo json_encode(["sucesso" => false, "mensagem" => "Data de início inválida."]);
            break;
        }
        
        if (strtotime($dataFim) <= strtotime($dataInicio)) {
            echo json_encode(["sucesso" => false, "mensagem" => "Data de fim deve ser posterior à data de início."]);
            break;
        }
        
        try {
            $pdo->beginTransaction();
            
            // Verificar disponibilidade
            $stmt = $pdo->prepare("SELECT status FROM veiculos WHERE id = ? AND status = 'disponivel'");
            $stmt->execute([$veiculoId]);
            if (!$stmt->fetch()) {
                echo json_encode(["sucesso" => false, "mensagem" => "Veículo não disponível."]);
                break;
            }
            
            // Calcular valor total
            $stmt = $pdo->prepare("SELECT diaria FROM veiculos WHERE id = ?");
            $stmt->execute([$veiculoId]);
            $veiculo = $stmt->fetch();
            
            $dias = (strtotime($dataFim) - strtotime($dataInicio)) / (60 * 60 * 24);
            $valorTotal = $veiculo['diaria'] * $dias;
            
            // Criar reserva
            $stmt = $pdo->prepare("INSERT INTO reservas (usuarioId, veiculoId, data_inicio, data_fim, valor_total) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['usuario_id'], $veiculoId, $dataInicio, $dataFim, $valorTotal]);
            
            // Atualizar status do veículo
            $stmt = $pdo->prepare("UPDATE veiculos SET status = 'reservado' WHERE id = ?");
            $stmt->execute([$veiculoId]);
            
            // Log de atividade
            $stmt = $pdo->prepare("INSERT INTO logs_atividades (usuarioId, acao, detalhes, ip, user_agent) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['usuario_id'], 'reserva', "Reserva criada para veículo $veiculoId", $_SERVER['REMOTE_ADDR'] ?? null, $_SERVER['HTTP_USER_AGENT'] ?? null]);
            
            $pdo->commit();
            echo json_encode(["sucesso" => true, "mensagem" => "Reserva realizada com sucesso!"]);
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Erro na reserva: " . $e->getMessage());
            echo json_encode(["sucesso" => false, "mensagem" => "Erro ao realizar reserva."]);
        }
        break;
        
    case 'minhas_reservas':
        if (!estaLogado()) {
            echo json_encode(["erro" => "Não autorizado."]);
            break;
        }
        
        $stmt = $pdo->prepare("
            SELECT r.*, v.modelo, v.marca, v.imagemUrl 
            FROM reservas r 
            JOIN veiculos v ON r.veiculoId = v.id 
            WHERE r.usuarioId = ? 
            ORDER BY r.createdAt DESC
        ");
        $stmt->execute([$_SESSION['usuario_id']]);
        $reservas = $stmt->fetchAll();
        echo json_encode($reservas);
        break;
        
    default:
        echo json_encode(["erro" => "Ação inválida."]);
        break;
}
?>