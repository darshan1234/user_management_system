<?php

namespace App\BO;

use App\DAO\UserDAO;

class UserBO
{
    protected $dao;

    public function __construct(UserDAO $dao)
    {
        $this->dao = $dao;
    }

    public function getAllUsers()
    {
        return $this->dao->all();
    }

    public function getUserById($id)
    {
        return $this->dao->find($id);
    }

    public function createUser(array $data)
    {
        return $this->dao->create($data);
    }

    public function updateUser($id, array $data)
    {
        return $this->dao->update($id, $data);
    }

    public function deleteUser($id)
    {
        return $this->dao->delete($id);
    }
}
