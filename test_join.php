<?php
// Simulate the POST request
$_SERVER['REQUEST_METHOD'] = 'POST';

// Mock the input stream
$data = json_encode([
    'slug' => 'mtg_6a35aeab85e2d',
    'identifier' => '0712345678'
]);
file_put_contents('php://memory', $data); // We can't mock php://input directly like this in CLI easily

$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => 'Content-type: application/json',
        'content' => $data,
        'ignore_errors' => true // to get response even on 4xx/5xx
    ]
];
$context  = stream_context_create($options);
$result = file_get_contents('http://localhost:8000/api/attendance/sessions/join_meeting/', false, $context);
$response_info = $http_response_header;

echo "Response Headers:\n";
print_r($response_info);
echo "Response Body:\n";
echo $result;
