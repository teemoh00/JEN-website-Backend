<?php
$result = file_get_contents('http://localhost:8000/api/prayers/fasting/events');
echo $result . "\n";
