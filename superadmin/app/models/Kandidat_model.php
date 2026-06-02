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

    public function getById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(":id", (int) $id);
        return $this->db->single();
    }

    public function nomorUrutExists($sessionId, $nomorUrut, $ignoreId = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE session_id = :session_id AND nomor_urut = :nomor_urut";
        if ($ignoreId !== null) {
            $query .= " AND id != :ignore_id";
        }

        $this->db->query($query);
        $this->db->bind(":session_id", (int) $sessionId);
        $this->db->bind(":nomor_urut", (int) $nomorUrut);
        if ($ignoreId !== null) {
            $this->db->bind(":ignore_id", (int) $ignoreId);
        }

        return (bool) $this->db->single();
    }

    public function create($data) {
        $this->db->query(
            "INSERT INTO " . $this->table . "
             (session_id, nomor_urut, nama_ketua, nama_wakil, slogan, visi, misi)
             VALUES (:session_id, :nomor_urut, :nama_ketua, :nama_wakil, :slogan, :visi, :misi)"
        );
        $this->bindData($data);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($id, $data) {
        $this->db->query(
            "UPDATE " . $this->table . "
             SET session_id = :session_id,
                 nomor_urut = :nomor_urut,
                 nama_ketua = :nama_ketua,
                 nama_wakil = :nama_wakil,
                 slogan = :slogan,
                 visi = :visi,
                 misi = :misi
             WHERE id = :id"
        );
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
        $this->db->bind(":session_id", (int) $data['session_id']);
        $this->db->bind(":nomor_urut", (int) $data['nomor_urut']);
        $this->db->bind(":nama_ketua", $data['nama_ketua']);
        $this->db->bind(":nama_wakil", $data['nama_wakil']);
        $this->db->bind(":slogan", $data['slogan']);
        $this->db->bind(":visi", $data['visi']);
        $this->db->bind(":misi", $data['misi']);
    }
}
