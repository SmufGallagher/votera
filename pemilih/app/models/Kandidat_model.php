<?php

class Kandidat_model extends Model {
    private $table = "kandidat";

    public function getAll() {
        $this->db->query(
            "SELECT kandidat.*, voting_session.title AS session_title
             FROM " . $this->table . "
             LEFT JOIN voting_session ON voting_session.id = kandidat.session_id
             ORDER BY kandidat.nomor_urut ASC, kandidat.id DESC"
        );
        return $this->db->resultSet();
    }

    public function getKandidatByActiveSession() {
        $this->db->query(
            "SELECT k.*, s.title AS session_title 
             FROM " . $this->table . " k
             INNER JOIN voting_session s ON k.session_id = s.id
             WHERE s.status = 'aktif'
             ORDER BY k.nomor_urut ASC"
        );
        return $this->db->resultSet();
    }
}