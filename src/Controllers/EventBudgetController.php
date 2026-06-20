<?php

namespace Src\Controllers;

use Src\Models\EventBudget;

class EventBudgetController {
    public function index() {
        $eventId = $_GET['event'] ?? null;
        if (!$eventId) {
            http_response_code(400);
            echo json_encode(['error' => 'Event ID is required']);
            return;
        }

        $model = new EventBudget();
        $budgets = $model->getBudgetsByEvent($eventId);
        echo json_encode($budgets);
    }

    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['event_id']) || empty($input['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Event ID and Name are required']);
            return;
        }

        $model = new EventBudget();
        $id = $model->createBudgetVersion($input);
        
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => $id]);
    }

    public function updateBudget() {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Budget ID is required']);
            return;
        }

        $data = [
            'name' => $input['name'] ?? '',
            'notes' => $input['notes'] ?? ''
        ];

        $model = new EventBudget();
        $success = $model->updateBudgetVersion($id, $data);
        
        echo json_encode(['success' => $success]);
    }

    public function getItems() {
        $budgetId = $_GET['budget'] ?? null;
        if (!$budgetId) {
            http_response_code(400);
            echo json_encode(['error' => 'Budget ID is required']);
            return;
        }

        $model = new EventBudget();
        $items = $model->getItemsByBudget($budgetId);
        echo json_encode($items);
    }

    public function addItem() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['budget_id', 'category', 'description', 'estimated_amount'];
        foreach ($required as $field) {
            if (empty($input[$field]) && $input[$field] !== '0' && $input[$field] !== 0) {
                http_response_code(400);
                echo json_encode(['error' => "Field '$field' is required"]);
                return;
            }
        }

        $data = [
            'budget_id' => $input['budget_id'],
            'category' => $input['category'],
            'description' => $input['description'],
            'estimated_amount' => $input['estimated_amount'],
            'vendor' => $input['vendor'] ?? null,
            'notes' => $input['notes'] ?? null,
        ];

        $model = new EventBudget();
        $id = $model->addBudgetItem($data);
        
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => $id]);
    }

    public function updateItem() {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Item ID is required']);
            return;
        }

        $data = [
            'category' => $input['category'],
            'description' => $input['description'],
            'estimated_amount' => $input['estimated_amount'],
            'vendor' => $input['vendor'] ?? null,
            'notes' => $input['notes'] ?? null
        ];

        $model = new EventBudget();
        $success = $model->updateBudgetItem($id, $data);
        
        echo json_encode(['success' => $success]);
    }
    
    public function payItem() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['id']) || !isset($input['actual_amount'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Item ID and actual_amount are required']);
            return;
        }

        $model = new EventBudget();
        $success = $model->payBudgetItem($input['id'], $input['actual_amount']);
        
        echo json_encode(['success' => $success]);
    }
    
    public function deleteItem() {
        $itemId = $_GET['id'] ?? null;
        if (!$itemId) {
            http_response_code(400);
            echo json_encode(['error' => 'Item ID is required']);
            return;
        }

        $model = new EventBudget();
        $success = $model->deleteBudgetItem($itemId);
        
        echo json_encode(['success' => $success]);
    }

    // EXPENDITURES
    public function getExpenditures() {
        $budgetId = $_GET['budget'] ?? null;
        if (!$budgetId) {
            http_response_code(400);
            echo json_encode(['error' => 'Budget ID is required']);
            return;
        }

        $model = new EventBudget();
        $items = $model->getExpendituresByBudget($budgetId);
        echo json_encode($items);
    }

    public function addExpenditure() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['budget_item_id', 'description', 'quantity', 'price_per_unit'];
        foreach ($required as $field) {
            if (empty($input[$field]) && $input[$field] !== '0' && $input[$field] !== 0) {
                http_response_code(400);
                echo json_encode(['error' => "Field '$field' is required"]);
                return;
            }
        }

        $data = [
            'budget_item_id' => $input['budget_item_id'],
            'description' => $input['description'],
            'quantity' => $input['quantity'],
            'price_per_unit' => $input['price_per_unit'],
            'unit' => $input['unit'] ?? 'pcs',
            'amount' => $input['quantity'] * $input['price_per_unit'],
            'vendor' => $input['vendor'] ?? null,
            'date_incurred' => $input['date_incurred'] ?? date('Y-m-d')
        ];

        $model = new EventBudget();
        $id = $model->addExpenditure($data);
        
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => $id]);
    }

    public function deleteExpenditure() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Expenditure ID is required']);
            return;
        }

        $model = new EventBudget();
        $success = $model->deleteExpenditure($id);
        
        echo json_encode(['success' => $success]);
    }
}
