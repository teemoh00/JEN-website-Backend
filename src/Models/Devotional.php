<?php

namespace Src\Models;

class Devotional extends BaseModel {
    protected $table = 'devotionals';

    public function createDevotional($data) {
        $query = "INSERT INTO " . $this->table . " 
            (title, date, slug, scripture_reference, author, scripture_text, message, kingdom_insight, prayer, featured_image, status) 
            VALUES 
            (:title, :date, :slug, :scripture_reference, :author, :scripture_text, :message, :kingdom_insight, :prayer, :featured_image, :status)";
            
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':date', $data['date']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':scripture_reference', $data['scriptureReference']);
        $stmt->bindParam(':author', $data['author']);
        $stmt->bindParam(':scripture_text', $data['scriptureText']);
        $stmt->bindParam(':message', $data['message']);
        $stmt->bindParam(':kingdom_insight', $data['kingdomInsight']);
        $stmt->bindParam(':prayer', $data['prayer']);
        $stmt->bindParam(':featured_image', $data['featuredImage']);
        $stmt->bindParam(':status', $data['status']);

        return $stmt->execute();
    }

    public function getAllDevotionals() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY date DESC, created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
