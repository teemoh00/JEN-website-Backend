<?php

namespace Src\Controllers;

use Src\Models\MeetingCategory;

class MeetingCategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new MeetingCategory();
    }

    public function index() {
        $categories = $this->categoryModel->findAll();
        http_response_code(200);
        echo json_encode($categories);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if(!empty($data['name'])) {
            $categoryId = $this->categoryModel->create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null
            ]);

            if($categoryId) {
                http_response_code(201);
                echo json_encode(["message" => "Category created successfully.", "id" => $categoryId]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to create category."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Unable to create category. Data is incomplete."]);
        }
    }

    public function destroy($id) {
        if ($this->categoryModel->delete($id)) {
            http_response_code(200);
            echo json_encode(["message" => "Category deleted successfully."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to delete category."]);
        }
    }
}
