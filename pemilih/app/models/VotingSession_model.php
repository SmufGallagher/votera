<?php

class VotingSession_model extends Model {
    private $table = "voting_session";

    public function getAll() {
        $this->autoExpireSessions();
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY starts_at DESC, id DESC");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(":id", (int) $id);
        return $this->db->single();
    }

    public function getActiveSession() {
        $this->autoExpireSessions();
        $this->db->query(
            "SELECT * FROM " . $this->table . " 
             WHERE NOW() BETWEEN starts_at AND ends_at 
             LIMIT 1"
        );
        return $this->db->single();
    }

    private function autoExpireSessions() {
        $this->db->query(
            "UPDATE " . $this->table . " 
             SET status = 'selesai' 
             WHERE status = 'aktif' AND ends_at <= NOW()"
        );
        $this->db->execute();
    }
}