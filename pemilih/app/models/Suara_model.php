<?php

class Suara_model extends Model {
    private $table = "suara";

    public function getCounts($sessionId = null) {
        if ($sessionId) {
            $this->db->query("SELECT COUNT(*) as total_votes FROM " . $this->table . " WHERE session_id = :session_id");
            $this->db->bind(':session_id', (int) $sessionId);
        } else {
            $this->db->query("SELECT COUNT(*) as total_votes FROM " . $this->table);
        }
        return $this->db->single();
    }

    public function checkHasVoted($pemilihId, $sessionId) {
        $this->db->query("SELECT id FROM " . $this->table . " WHERE pemilih_id = :pemilih_id AND session_id = :session_id");
        $this->db->bind(':pemilih_id', (int) $pemilihId);
        $this->db->bind(':session_id', (int) $sessionId);
        return (bool) $this->db->single();
    }

    public function coblos($pemilihId, $kandidatId, $sessionId) {
        $this->db->query(
            "INSERT INTO " . $this->table . " (pemilih_id, kandidat_id, session_id, voted_at) 
                VALUES (:pemilih_id, :kandidat_id, :session_id, NOW())"
        );
        $this->db->bind(':pemilih_id', (int) $pemilihId);
        $this->db->bind(':kandidat_id', (int) $kandidatId);
        $this->db->bind(':session_id', (int) $sessionId);
        $this->db->execute();

        $this->db->query("UPDATE pemilih SET sudah_memilih = 1 WHERE id = :pemilih_id");
        $this->db->bind(':pemilih_id', (int) $pemilihId);
        $this->db->execute();
        return true;
    }
}