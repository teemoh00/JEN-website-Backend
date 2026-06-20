<?php

namespace Src\Controllers;

use Src\Models\Cell;

class CellController {
    public function index() {
        $model = new Cell();
        $db = $model->getDb();
        $query = "SELECT c.*, COUNT(m.id) as member_count 
                  FROM cells c 
                  LEFT JOIN members m ON c.id = m.cell_group_id 
                  GROUP BY c.id 
                  ORDER BY c.name ASC";
        $stmt = $db->query($query);
        $cells = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        echo json_encode($cells);
    }

    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Cell name is required']);
            return;
        }

        $model = new Cell();
        // create() method inherited from BaseModel needs to be implemented or we can just run query directly
        $db = $model->getDb();
        $query = "INSERT INTO cells (name, leader_name) 
                  VALUES (:name, :leader_name)";
        $stmt = $db->prepare($query);
        $success = $stmt->execute([
            ':name' => $input['name'],
            ':leader_name' => $input['leader_name'] ?? null
        ]);

        if ($success) {
            http_response_code(201);
            echo json_encode(['message' => 'Cell created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create cell']);
        }
    }

    public function destroy($id) {
        $model = new Cell();
        $db = $model->getDb();
        $query = "DELETE FROM cells WHERE id = :id";
        $stmt = $db->prepare($query);
        $success = $stmt->execute([':id' => $id]);

        if ($success) {
            http_response_code(200);
            echo json_encode(['message' => 'Cell deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete cell']);
        }
    }
}
