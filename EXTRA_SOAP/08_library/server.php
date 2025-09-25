<?php
class LibraryService {
    private $books = [
        101 => ['id'=>101, 'name'=>'Clean Code', 'author'=>'Robert C. Martin'],
        102 => ['id'=>102, 'name'=>'The Pragmatic Programmer', 'author'=>'Andrew Hunt'],
        103 => ['id'=>103, 'name'=>'Design Patterns', 'author'=>'GoF'],
    ];
    public function getBook($id) {
        $id = intval($id);
        return $this->books[$id] ?? ['error'=>'Book not found'];
    }
}
$options = ['uri'=>'http://localhost/esoap08'];
$server = new SoapServer(null, $options);
$server->setClass('LibraryService');
$server->handle();
