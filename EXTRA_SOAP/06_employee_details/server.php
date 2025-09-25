<?php
class EmployeeService {
    private $emps = [
        1 => ['id'=>1,'name'=>'Anita','salary'=>55000],
        2 => ['id'=>2,'name'=>'Rahul','salary'=>62000],
        3 => ['id'=>3,'name'=>'Meera','salary'=>48000],
    ];
    public function getEmployee($id) {
        $id = intval($id);
        return $this->emps[$id] ?? ['error'=>'Employee not found'];
    }
}
$options = ['uri'=>'http://localhost/esoap06'];
$server = new SoapServer(null, $options);
$server->setClass('EmployeeService');
$server->handle();
