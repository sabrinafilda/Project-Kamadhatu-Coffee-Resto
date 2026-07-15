<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';

    public function __construct()
    {
        parent::__construct();
    }

    public function verify($email, $password)
    {
        $user = $this->db
            ->where('email', $email)
            ->get($this->table)
            ->row();

        if (!$user) {
            return false;
        }

        // Password bcrypt (password_hash)
        if (!empty($user->password) && password_verify($password, $user->password)) {
            return $user;
        }

        // Password plain text
        if ($password === $user->password) {
            return $user;
        }

        // Password MD5
        if (md5($password) === $user->password) {
            return $user;
        }

        return false;
    }

    public function getById($id)
    {
        return $this->db
            ->where('user_id', $id)
            ->get($this->table)
            ->row();
    }

    public function getAll()
    {
        return $this->db
            ->order_by('user_id', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('user_id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('user_id', $id)
            ->delete($this->table);
    }
}