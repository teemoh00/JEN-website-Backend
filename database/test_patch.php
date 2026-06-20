<?php
$data = ['email' => 'demo@jenkenya.org', 'profile' => ['full_name' => 'Test', 'about_me' => 'Me'], 'residence' => 'Nairobi', 'employment_status' => 'Employed', 'date_of_birth' => ''];
$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'PATCH',
        'content' => json_encode($data),
        'ignore_errors' => true
    ]
];
$context  = stream_context_create($options);
$result = file_get_contents('http://localhost:8000/api/accounts/user/', false, $context);
echo $result;
