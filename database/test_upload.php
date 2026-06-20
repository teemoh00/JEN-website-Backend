<?php
$data = ['email' => 'demo@jenkenya.org'];
$ch = curl_init('http://localhost:8000/api/accounts/user/avatar/');
$cfile = new CURLFile(__DIR__ . '/test.txt', 'text/plain', 'test.txt');
$data['profile.avatar'] = $cfile;
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
echo "Response: $response\n";
