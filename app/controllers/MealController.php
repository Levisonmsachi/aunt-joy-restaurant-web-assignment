<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Meal.php';

class MealController {
    private $db;
    private $meal;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->meal = new Meal($this->db);
    }

    public function getAvailableMeals($page = 1, $limit = 9) {
        $page = max(1, (int)$page);
        $limit = max(1, (int)$limit);

        $meals = $this->meal->getAvailableMeals($page, $limit);
        $totalMeals = $this->meal->getAvailableCount();
        $totalPages = ceil($totalMeals / $limit);
        $hasMore = $page < $totalPages;

        return [
            'success' => true,
            'meals' => $meals,
            'page' => $page,
            'totalPages' => $totalPages,
            'hasMore' => $hasMore,
            'totalMeals' => $totalMeals,
            'code' => 200
        ];
    }

    public function getByCategory($category_id, $page = 1, $limit = 9) {
        $page = max(1, (int)$page);
        $limit = max(1, (int)$limit);
        $category_id = (int)$category_id;

        $meals = $this->meal->getByCategory($category_id, $page, $limit);
        $totalMeals = $this->meal->getCategoryCount($category_id);
        $totalPages = ceil($totalMeals / $limit);
        $hasMore = $page < $totalPages;

        return [
            'success' => true,
            'meals' => $meals,
            'page' => $page,
            'totalPages' => $totalPages,
            'hasMore' => $hasMore,
            'totalMeals' => $totalMeals,
            'code' => 200
        ];
    }

    public function search($keyword) {
        if (empty($keyword)) {
            return [
                'success' => false,
                'message' => 'Search keyword is required',
                'code' => 400
            ];
        }

        $keyword = trim($keyword);
        $meals = $this->meal->search($keyword);

        return [
            'success' => true,
            'meals' => $meals,
            'code' => 200
        ];
    }

    public function getFeatured() {
        $meals = $this->meal->getFeatured();

        return [
            'success' => true,
            'meals' => $meals,
            'code' => 200
        ];
    }

    public function getMealById($id) {
        $id = (int)$id;
        $meal = $this->meal->getMealById($id);

        if (!$meal) {
            return [
                'success' => false,
                'message' => 'Meal not found',
                'code' => 404
            ];
        }

        return [
            'success' => true,
            'meal' => $meal,
            'code' => 200
        ];
    }

    public function create($name, $description, $price, $category_id, $preparation_time) {
        if (empty($name) || empty($price) || empty($category_id)) {
            return [
                'success' => false,
                'message' => 'Name, price, and category are required',
                'code' => 400
            ];
        }

        $this->meal->name = $name;
        $this->meal->description = $description ?? '';
        $this->meal->price = (float)$price;
        $this->meal->category_id = (int)$category_id;
        $this->meal->preparation_time = (int)$preparation_time ?? 0;
        $this->meal->is_available = 1;

        $result = $this->meal->create();

        return array_merge($result, ['code' => $result['success'] ? 201 : 400]);
    }

    public function update($id, $name, $description, $price, $category_id, $preparation_time) {
        $id = (int)$id;

        if (empty($name) || empty($price) || empty($category_id)) {
            return [
                'success' => false,
                'message' => 'Name, price, and category are required',
                'code' => 400
            ];
        }

        $this->meal->id = $id;
        $this->meal->name = $name;
        $this->meal->description = $description ?? '';
        $this->meal->price = (float)$price;
        $this->meal->category_id = (int)$category_id;
        $this->meal->preparation_time = (int)$preparation_time ?? 0;

        $result = $this->meal->update();
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function delete($id) {
        $id = (int)$id;
        $result = $this->meal->delete($id);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function toggleAvailability($id, $is_available) {
        $id = (int)$id;
        $is_available = (bool)$is_available;

        $result = $this->meal->toggleAvailability($id, $is_available);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function setFeatured($id, $is_featured) {
        $id = (int)$id;
        $is_featured = (bool)$is_featured;

        $result = $this->meal->setFeatured($id, $is_featured);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function updateImage($id, $image_url) {
        $id = (int)$id;

        if (empty($image_url)) {
            return [
                'success' => false,
                'message' => 'Image URL is required',
                'code' => 400
            ];
        }

        $result = $this->meal->updateImage($id, $image_url);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function getAll() {
        $meals = $this->meal->getAll();

        return [
            'success' => true,
            'meals' => $meals,
            'code' => 200
        ];
    }

    public function getTotalCount() {
        $total = $this->meal->getTotalCount();

        return [
            'success' => true,
            'total' => $total,
            'code' => 200
        ];
    }
}
?>
