<?php
class GradeService {
    public function getGrade($marks) {
        $marks = floatval($marks);
        if ($marks < 0 || $marks > 100) return "Invalid Marks";
        if ($marks >= 90) return "A+";
        if ($marks >= 80) return "A";
        if ($marks >= 70) return "B";
        if ($marks >= 60) return "C";
        if ($marks >= 50) return "D";
        return "F";
    }
}
$options = ['uri' => 'http://localhost/soap06'];
$server = new SoapServer(null, $options);
$server->setClass('GradeService');
$server->handle();
