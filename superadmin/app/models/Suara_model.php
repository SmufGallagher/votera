<?php

class Suara_model extends Model {
    private $table = "suara";

    public function getTotalSuara() {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table);
        return (int) $this->db->single()['total'];
    }

    public function getTotalGolput() {
        $this->db->query("SELECT COUNT(*) as total FROM pemilih WHERE sudah_memilih = 0");
        return (int) $this->db->single()['total'];
    }

    public function getPerolehanSuara($keyword = '') {
        $sql = "SELECT 
                    k.id, 
                    k.nomor_urut, 
                    k.nama_ketua, 
                    k.nama_wakil,
                    k.slogan,
                    COUNT(s.id) as jumlah_suara,
                    vs.title AS session_title
                FROM kandidat k
                LEFT JOIN " . $this->table . " s ON k.id = s.kandidat_id
                LEFT JOIN voting_session vs ON k.session_id = vs.id";

        if ($keyword) {
            $sql .= " WHERE k.nama_ketua LIKE :keyword OR k.nama_wakil LIKE :keyword2";
        }

        $sql .= " GROUP BY k.id ORDER BY k.nomor_urut ASC";

        $this->db->query($sql);

        if ($keyword) {
            $this->db->bind(':keyword', '%' . $keyword . '%');
            $this->db->bind(':keyword2', '%' . $keyword . '%');
        }

        $kandidatData = $this->db->resultSet();
        $totalSuara = $this->getTotalSuara();

        foreach ($kandidatData as &$kand) {
            $kand['jumlah_suara'] = (int) $kand['jumlah_suara'];
            $kand['persentase'] = $totalSuara > 0
                ? round(($kand['jumlah_suara'] / $totalSuara) * 100, 1)
                : 0;
        }

        return $kandidatData;
    }

    public function getCounts() {
        $this->db->query("SELECT COUNT(*) as total_votes FROM " . $this->table);
        return $this->db->single();
    }

    public function checkHasVoted($pemilihId, $sessionId) {
        $this->db->query(
            "SELECT COUNT(*) as total FROM " . $this->table . 
            " WHERE pemilih_id = :pemilih_id AND session_id = :session_id"
        );
        $this->db->bind(':pemilih_id', $pemilihId);
        $this->db->bind(':session_id', $sessionId);
        return (int) $this->db->single()['total'] > 0;
    }

    public function coblos($pemilihId, $kandidatId, $sessionId) {
        $this->db->query(
            "INSERT INTO " . $this->table . " (pemilih_id, kandidat_id, session_id) 
             VALUES (:pemilih_id, :kandidat_id, :session_id)"
        );
        $this->db->bind(':pemilih_id', $pemilihId);
        $this->db->bind(':kandidat_id', $kandidatId);
        $this->db->bind(':session_id', $sessionId);

        if ($this->db->execute()) {
            $this->db->query(
                "UPDATE pemilih SET sudah_memilih = 1 WHERE id = :id"
            );
            $this->db->bind(':id', $pemilihId);
            return $this->db->execute();
        }
        return false;
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function resetAll() {
        $this->db->query("SET FOREIGN_KEY_CHECKS = 0");
        $this->db->execute();

        $this->db->query("TRUNCATE TABLE " . $this->table);
        $this->db->execute();

        $this->db->query("SET FOREIGN_KEY_CHECKS = 1");
        $this->db->execute();

        $this->db->query("UPDATE pemilih SET sudah_memilih = 0");
        return $this->db->execute();
    }
}