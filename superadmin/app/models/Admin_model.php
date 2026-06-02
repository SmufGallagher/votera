<?php

class Admin_model extends Model{
    private $table = "admin";

    public function getByUsername($username){
        $this->db->query("SELECT id, username, password_hash AS password FROM " . $this->table . " WHERE username = :username");
        $this->db->bind(":username", $username);
        return $this->db->single();
    }
}
