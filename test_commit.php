<?php
$data = array(
    'fasting_event_id' => 2,
    'full_name' => 'Test User',
    'email' => 'test@test.com',
    'phone' => '1234567890',
    'days_fasting' => array('Monday', 'Friday')
);

$options = array(
    'http' => array(
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data)
    )
);

$context  = stream_context_create($options);
$result = file_get_contents('http://localhost:8000/api/prayers/fasting/commit', false, $context);

echo "Result: " . $result . "\n";
echo "Headers: "; print_r($http_response_header);
