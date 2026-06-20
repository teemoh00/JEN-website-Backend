<?php

namespace Src\Models;

use Config\Database;
use PDO;

class EventBudget {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Get all versions for an event
    public function getBudgetsByEvent($eventId) {
        $query = "SELECT * FROM event_budgets WHERE event_id = :event_id ORDER BY version_number DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':event_id', $eventId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create a new budget version
    public function createBudgetVersion($data) {
        // Find latest version number
        $query = "SELECT MAX(version_number) as max_v FROM event_budgets WHERE event_id = :event_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':event_id', $data['event_id']);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $nextVersion = ($row && $row['max_v']) ? $row['max_v'] + 1 : 1;

        // Set all other versions to inactive
        $updateQuery = "UPDATE event_budgets SET is_active = false WHERE event_id = :event_id";
        $stmtUpdate = $this->conn->prepare($updateQuery);
        $stmtUpdate->bindParam(':event_id', $data['event_id']);
        $stmtUpdate->execute();

        // Insert new version
        $insertQuery = "INSERT INTO event_budgets (event_id, name, version_number, notes, is_active) 
                        VALUES (:event_id, :name, :version_number, :notes, true) RETURNING id";
        $stmtInsert = $this->conn->prepare($insertQuery);
        $stmtInsert->bindParam(':event_id', $data['event_id']);
        $stmtInsert->bindParam(':name', $data['name']);
        $stmtInsert->bindParam(':version_number', $nextVersion);
        $stmtInsert->bindParam(':notes', $data['notes']);
        $stmtInsert->execute();
        
        $newId = $stmtInsert->fetchColumn();

        // If copying from previous, get previous items
        if ($nextVersion > 1) {
            $prevQuery = "SELECT id FROM event_budgets WHERE event_id = :event_id AND version_number = :prev_v";
            $stmtPrev = $this->conn->prepare($prevQuery);
            $prevV = $nextVersion - 1;
            $stmtPrev->bindParam(':event_id', $data['event_id']);
            $stmtPrev->bindParam(':prev_v', $prevV);
            $stmtPrev->execute();
            $prevId = $stmtPrev->fetchColumn();

            if ($prevId) {
                $copyQuery = "INSERT INTO event_budget_items (budget_id, category, description, estimated_amount, actual_amount, vendor, notes, status)
                              SELECT :new_id, category, description, estimated_amount, actual_amount, vendor, notes, status 
                              FROM event_budget_items WHERE budget_id = :prev_id";
                $stmtCopy = $this->conn->prepare($copyQuery);
                $stmtCopy->bindParam(':new_id', $newId);
                $stmtCopy->bindParam(':prev_id', $prevId);
                $stmtCopy->execute();
            }
        }

        return $newId;
    }

    // Update budget version
    public function updateBudgetVersion($id, $data) {
        $query = "UPDATE event_budgets SET name = :name, notes = :notes WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':notes', $data['notes']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Get items for a budget
    public function getItemsByBudget($budgetId) {
        $query = "SELECT * FROM event_budget_items WHERE budget_id = :budget_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':budget_id', $budgetId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Add a new item to a budget
    public function addBudgetItem($data) {
        $query = "INSERT INTO event_budget_items (budget_id, category, description, estimated_amount, vendor, notes) 
                  VALUES (:budget_id, :category, :description, :estimated_amount, :vendor, :notes) RETURNING id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':budget_id', $data['budget_id']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':estimated_amount', $data['estimated_amount']);
        $stmt->bindParam(':vendor', $data['vendor']);
        $stmt->bindParam(':notes', $data['notes']);
        $stmt->execute();
        
        return $stmt->fetchColumn();
    }

    // Update budget item
    public function updateBudgetItem($id, $data) {
        $query = "UPDATE event_budget_items SET category = :category, description = :description, estimated_amount = :estimated_amount, vendor = :vendor, notes = :notes WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':estimated_amount', $data['estimated_amount']);
        $stmt->bindParam(':vendor', $data['vendor']);
        $stmt->bindParam(':notes', $data['notes']);
        $stmt->bindParam(':id', $id);
        $result = $stmt->execute();
        
        $this->recalculateBudgetItemTotal($id);
        return $result;
    }
    
    // Mark item as paid / update actual amount
    public function payBudgetItem($itemId, $actualAmount) {
        $query = "UPDATE event_budget_items SET actual_amount = :actual_amount, status = 'Paid' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':actual_amount', $actualAmount);
        $stmt->bindParam(':id', $itemId);
        return $stmt->execute();
    }
    
    // Delete budget item
    public function deleteBudgetItem($itemId) {
        $query = "DELETE FROM event_budget_items WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $itemId);
        return $stmt->execute();
    }

    // EXPENDITURES
    public function getExpendituresByBudget($budgetId) {
        $query = "
            SELECT e.* 
            FROM event_expenditures e
            JOIN event_budget_items i ON e.budget_item_id = i.id
            WHERE i.budget_id = :budget_id
            ORDER BY e.created_at DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':budget_id', $budgetId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addExpenditure($data) {
        $query = "INSERT INTO event_expenditures (budget_item_id, description, amount, vendor, date_incurred, quantity, price_per_unit, unit) 
                  VALUES (:budget_item_id, :description, :amount, :vendor, :date_incurred, :quantity, :price_per_unit, :unit) RETURNING id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':budget_item_id', $data['budget_item_id']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':amount', $data['amount']);
        $stmt->bindParam(':vendor', $data['vendor']);
        $stmt->bindParam(':date_incurred', $data['date_incurred']);
        $stmt->bindParam(':quantity', $data['quantity']);
        $stmt->bindParam(':price_per_unit', $data['price_per_unit']);
        $stmt->bindParam(':unit', $data['unit']);
        $stmt->execute();
        $id = $stmt->fetchColumn();

        $this->recalculateBudgetItemTotal($data['budget_item_id']);
        return $id;
    }

    public function deleteExpenditure($id) {
        // Get the budget item id before deleting
        $query = "SELECT budget_item_id FROM event_expenditures WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $budgetItemId = $stmt->fetchColumn();

        if ($budgetItemId) {
            $delQuery = "DELETE FROM event_expenditures WHERE id = :id";
            $delStmt = $this->conn->prepare($delQuery);
            $delStmt->bindParam(':id', $id);
            $delStmt->execute();

            $this->recalculateBudgetItemTotal($budgetItemId);
            return true;
        }
        return false;
    }

    private function recalculateBudgetItemTotal($budgetItemId) {
        // Sum the expenditures
        $sumQuery = "SELECT COALESCE(SUM(amount), 0) FROM event_expenditures WHERE budget_item_id = :budget_item_id";
        $sumStmt = $this->conn->prepare($sumQuery);
        $sumStmt->bindParam(':budget_item_id', $budgetItemId);
        $sumStmt->execute();
        $totalAmount = $sumStmt->fetchColumn();

        // Get estimated amount
        $estQuery = "SELECT estimated_amount FROM event_budget_items WHERE id = :id";
        $estStmt = $this->conn->prepare($estQuery);
        $estStmt->bindParam(':id', $budgetItemId);
        $estStmt->execute();
        $estimatedAmount = $estStmt->fetchColumn();

        $status = ($totalAmount > 0 && $totalAmount >= $estimatedAmount) ? 'Paid' : 'Pending';

        // Update the budget item
        $updateQuery = "
            UPDATE event_budget_items 
            SET actual_amount = :actual_amount, 
                status = :status
            WHERE id = :id
        ";
        $updateStmt = $this->conn->prepare($updateQuery);
        $updateStmt->bindParam(':actual_amount', $totalAmount);
        $updateStmt->bindParam(':status', $status);
        $updateStmt->bindParam(':id', $budgetItemId);
        $updateStmt->execute();
    }
}
