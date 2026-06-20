<?php

// Handle CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

header("Content-Type: application/json; charset=UTF-8");

// Simple Autoloader
spl_autoload_register(function ($class) {
    // Project specific namespace prefix
    // E.g., Src\Controllers\AuthController maps to src/Controllers/AuthController.php
    $base_dir = __DIR__ . '/../';
    
    // Convert namespace separators to directory separators
    $file = $base_dir . str_replace('\\', '/', $class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use Src\Router;

$router = new Router();

// Define routes here

// Example fallback routes to verify it works
$router->get('/api/test', function() {
    echo json_encode(['message' => 'API is working']);
});

// Setup controllers and routes
$router->post('/api/auth/login', [\Src\Controllers\AuthController::class, 'login']);
$router->post('/api/accounts/login/', [\Src\Controllers\AuthController::class, 'login']); // Frontend alias
$router->post('/api/accounts/register/', [\Src\Controllers\AuthController::class, 'register']); // Registration alias
$router->patch('/api/accounts/user/', [\Src\Controllers\AuthController::class, 'updateProfile']); // Profile update
$router->get('/api/accounts/user/', [\Src\Controllers\AuthController::class, 'getUser']); // Fetch user
$router->post('/api/accounts/user/avatar/', [\Src\Controllers\AuthController::class, 'updateAvatar']); // Avatar upload
$router->get('/api/users', [\Src\Controllers\UserController::class, 'index']);
$router->get('/api/members', [\Src\Controllers\MemberController::class, 'index']);
$router->get('/api/members/{id}', [\Src\Controllers\MemberController::class, 'show']);
$router->post('/api/church/members/commit_to_ministry/', [\Src\Controllers\MemberController::class, 'commitToMinistry']);
$router->post('/api/members/assign', [\Src\Controllers\MemberController::class, 'assignCell']);
$router->get('/api/accounts/attendance/', [\Src\Controllers\MemberController::class, 'getAttendance']);
$router->get('/api/cells', [\Src\Controllers\CellController::class, 'index']);
$router->post('/api/cells', [\Src\Controllers\CellController::class, 'store']);
$router->delete('/api/cells/{id}', [\Src\Controllers\CellController::class, 'destroy']);

$router->get('/api/meetings/categories/', [\Src\Controllers\MeetingCategoryController::class, 'index']);
$router->post('/api/meetings/categories/', [\Src\Controllers\MeetingCategoryController::class, 'store']);
$router->delete('/api/meetings/categories/{id}/', [\Src\Controllers\MeetingCategoryController::class, 'destroy']);

$router->get('/api/events', [\Src\Controllers\EventController::class, 'index']);
$router->post('/api/events', [\Src\Controllers\EventController::class, 'store']);
$router->get('/api/events/by_slug/', [\Src\Controllers\EventController::class, 'getBySlug']);
$router->post('/api/events/attendance/join/', [\Src\Controllers\EventAttendanceController::class, 'joinEvent']);
$router->get('/api/events/attendance/', [\Src\Controllers\EventAttendanceController::class, 'getAttendees']);
$router->post('/api/events/attendance/check-in/', [\Src\Controllers\EventAttendanceController::class, 'checkInAttendee']);
$router->post('/api/events/attendance/undo/', [\Src\Controllers\EventAttendanceController::class, 'undoCheckInAttendee']);

$router->get('/api/events/sessions/', [\Src\Controllers\EventSessionController::class, 'getSessions']);
$router->post('/api/events/sessions/', [\Src\Controllers\EventSessionController::class, 'createSession']);
$router->delete('/api/events/sessions/', [\Src\Controllers\EventSessionController::class, 'deleteSession']);

$router->get('/api/events/budgets/', [\Src\Controllers\EventBudgetController::class, 'index']);
$router->post('/api/events/budgets/', [\Src\Controllers\EventBudgetController::class, 'store']);
$router->put('/api/events/budgets/', [\Src\Controllers\EventBudgetController::class, 'updateBudget']);
$router->get('/api/events/budgets/items/', [\Src\Controllers\EventBudgetController::class, 'getItems']);
$router->post('/api/events/budgets/items/', [\Src\Controllers\EventBudgetController::class, 'addItem']);
$router->put('/api/events/budgets/items/', [\Src\Controllers\EventBudgetController::class, 'updateItem']);
$router->delete('/api/events/budgets/items/', [\Src\Controllers\EventBudgetController::class, 'deleteItem']);
$router->patch('/api/events/budgets/items/pay/', [\Src\Controllers\EventBudgetController::class, 'payItem']);
$router->get('/api/events/budgets/items/expenditures/', [\Src\Controllers\EventBudgetController::class, 'getExpenditures']);
$router->post('/api/events/budgets/items/expenditures/', [\Src\Controllers\EventBudgetController::class, 'addExpenditure']);
$router->delete('/api/events/budgets/items/expenditures/', [\Src\Controllers\EventBudgetController::class, 'deleteExpenditure']);

$router->get('/api/meetings/meetings/', [\Src\Controllers\MeetingController::class, 'index']);
$router->post('/api/meetings/meetings/', [\Src\Controllers\MeetingController::class, 'store']);
$router->get('/api/meetings/meetings/stats/', [\Src\Controllers\MeetingController::class, 'stats']);
$router->get('/api/meetings/meetings/by_slug/', [\Src\Controllers\MeetingController::class, 'bySlug']);
$router->delete('/api/meetings/meetings/{id}/', [\Src\Controllers\MeetingController::class, 'destroy']);

$router->post('/api/attendance/sessions/join_meeting/', [\Src\Controllers\AttendanceController::class, 'joinMeeting']);
$router->get('/api/attendance/sessions/attendees/', [\Src\Controllers\AttendanceController::class, 'getAttendees']);
$router->get('/api/attendance/analytics/', [\Src\Controllers\AttendanceController::class, 'getAnalytics']);

$router->get('/api/prayers/fasting/events', [\Src\Controllers\PrayerFastingController::class, 'getEvents']);
$router->get('/api/prayers/fasting/events/{id}', [\Src\Controllers\PrayerFastingController::class, 'getEvent']);
$router->post('/api/prayers/fasting/events', [\Src\Controllers\PrayerFastingController::class, 'createEvent']);
$router->get('/api/prayers/fasting/commitments', [\Src\Controllers\PrayerFastingController::class, 'getCommitments']);
$router->post('/api/prayers/fasting/commit', [\Src\Controllers\PrayerFastingController::class, 'commitToFast']);
$router->get('/api/prayers/fasting/stats', [\Src\Controllers\PrayerFastingController::class, 'getStats']);

$router->get('/api/prayers/prophetic', [\Src\Controllers\PropheticController::class, 'getInstructions']);
$router->post('/api/prayers/prophetic', [\Src\Controllers\PropheticController::class, 'createInstruction']);
$router->get('/api/prayers/schedules', [\Src\Controllers\PropheticController::class, 'getSchedules']);
$router->post('/api/prayers/schedules', [\Src\Controllers\PropheticController::class, 'createSchedule']);

$router->get('/api/prayers/communications', [\Src\Controllers\PrayerCommunicationController::class, 'getMessages']);
$router->post('/api/prayers/communications/send', [\Src\Controllers\PrayerCommunicationController::class, 'sendMessage']);
$router->get('/api/prayers/communications/stats', [\Src\Controllers\PrayerCommunicationController::class, 'getStats']);

// Media & Devotionals
$router->get('/api/devotionals', [\Src\Controllers\DevotionalController::class, 'getDevotionals']);
$router->post('/api/devotionals', [\Src\Controllers\DevotionalController::class, 'createDevotional']);

$method = $_SERVER['REQUEST_METHOD'];
// When using PHP built-in server, $_SERVER['REQUEST_URI'] will contain the path
$uri = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $uri);
