<?php
$result = file_get_contents('http://localhost:8000/api/prayers/fasting/events/1');
echo "Event 1: " . $result . "\n";
