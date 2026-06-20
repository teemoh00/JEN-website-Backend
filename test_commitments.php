<?php
$result = file_get_contents('http://localhost:8000/api/prayers/fasting/commitments');
echo $result . "\n";
