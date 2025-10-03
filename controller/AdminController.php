<?php
require_once __DIR__ . '/../model/AdminModel.php';

class AdminController {
    private $model;

    public function __construct($adminModel) {
        $this->model = $adminModel;
    }

    public function login($username, $password) {
        $admin = $this->model->checkLogin($username, $password);
        return $admin ? true : false;
    }
}
