<?php
require 'db_connect.php'; // Inclui a conexão PDO

header('Content-Type: application/json');

// Garante que o método de requisição é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

// Decodifica o JSON enviado pelo Ajax
$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';
$id = $data['id'] ?? null;
$status = $data['status'] ?? null;

if (empty($action)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Ação não especificada.']);
    exit;
}

try {
    switch ($action) {
        // Ação para MARCAR/DESMARCAR TAREFA COMO CONCLUÍDA
        case 'toggle_status':
            if ($id === null || $status === null) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID ou status ausente.']);
                exit;
            }
            $sql = "UPDATE tarefas SET concluida = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$status, $id]);
            echo json_encode(['success' => true, 'message' => 'Status atualizado com sucesso.']);
            break;

        // Ação para EXCLUIR TAREFA
        case 'delete_task':
            if ($id === null) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID ausente.']);
                exit;
            }
            $sql = "DELETE FROM tarefas WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Tarefa excluída com sucesso.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Ação desconhecida.']);
            break;
    }

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()]);
}
?>