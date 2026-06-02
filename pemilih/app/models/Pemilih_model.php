<?php

class Pemilih_model extends Model {
    public function getByNisAndName($nis, $name){
        $this->db->query("SELECT * FROM pemilih WHERE nis = :nis AND nama = :nama");
        $this->db->bind(':nis', $nis);
        $this->db->bind(':nama', $name);
        return $this->db->single();
    }
}