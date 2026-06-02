<?php

class Pemilih_model extends Model {
    private $table = "pemilih";

    public function getAll($keyword = "") {
        $query = "SELECT * FROM " . $this->table;
        if ($keyword !== "") {
            $query .= " WHERE nis LIKE :keyword OR nama LIKE :keyword";
        }
        $query .= " ORDER BY nama ASC, id DESC";

        $this->db->query($query);
        if ($keyword !== "") {
            $this->db->bind(":keyword", "%" . $keyword . "%");
        }
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(":id", (int) $id);
        return $this->db->single();
    }

    public function nisExists($nis, $ignoreId = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE nis = :nis";
        if ($ignoreId !== null) {
            $query .= " AND id != :ignore_id";
        }

        $this->db->query($query);
        $this->db->bind(":nis", $nis);
        if ($ignoreId !== null) {
            $this->db->bind(":ignore_id", (int) $ignoreId);
        }

        return (bool) $this->db->single();
    }

    public function create($data) {
        $this->db->query(
            "INSERT INTO " . $this->table . " (nis, nama, sudah_memilih)
             VALUES (:nis, :nama, :sudah_memilih)"
        );
        $this->bindData($data);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($id, $data) {
        $this->db->query(
            "UPDATE " . $this->table . "
             SET nis = :nis, nama = :nama, sudah_memilih = :sudah_memilih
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
        $this->db->bind(":nis", $data['nis']);
        $this->db->bind(":nama", $data['nama']);
        $this->db->bind(":sudah_memilih", (int) $data['sudah_memilih']);
    }
}
