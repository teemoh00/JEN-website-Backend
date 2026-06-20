<?php
require 'config/database.php';

try {
    $db = (new \Config\Database())->getConnection();

    // Fetch all members
    $stmt = $db->query("SELECT id FROM members");
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $updateStmt = $db->prepare("UPDATE members SET gender = :gender WHERE id = :id");

    $maleCount = 0;
    $femaleCount = 0;

    foreach ($members as $member) {
        // Randomly assign Male or Female
        $gender = (rand(0, 1) === 0) ? 'Male' : 'Female';
        
        $updateStmt->execute([
            ':gender' => $gender,
            ':id' => $member['id']
        ]);

        if ($gender === 'Male') $maleCount++;
        else $femaleCount++;
    }

    echo "Successfully backfilled genders for " . count($members) . " members.\n";
    echo "Males: $maleCount, Females: $femaleCount\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
