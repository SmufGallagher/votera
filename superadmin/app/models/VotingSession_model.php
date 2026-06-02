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

    public function create($data) {
        $this->db->query("INSERT INTO " . $this->table . " (title, status, starts_at, ends_at) VALUES (:title, :status, :starts_at, :ends_at)");
        $this->bindData($data);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($id, $data) {
        $this->db->query("UPDATE " . $this->table . " SET title = :title, status = :status, starts_at = :starts_at, ends_at = :ends_at WHERE id = :id");
        $this->bindData($data);
        $this->db->bind(":id", (int) $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(":id", (int) $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    private function bindData($data) {
        $this->db->bind(":title", $data['title']);
        $this->db->bind(":status", $data['status']);
        $this->db->bind(":starts_at", $data['starts_at']);
        $this->db->bind(":ends_at", $data['ends_at']);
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

    public function closeActiveSession() {
        $this->db->query("UPDATE " . $this->table . " SET status = 'selesai' WHERE status = 'aktif'");
        $this->db->execute();
        return $this->db->rowCount();
    }
}
