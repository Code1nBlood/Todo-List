<?php

namespace App\Models;
use PDO;
use PDOException;

class TaskRepo{

    private PDO $pdo;

    public function __construct()
    {
        try{
            $this -> pdo = new PDO('sqlite:' . __DIR__ . '/../../database.sqlite');
            $this -> pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $this -> createTable();
            
            }catch (PDOException $e){
                echo 'Connection failed: ' . $e -> getMessage();
        }
    }

    private function createTable(){
        $sql = "CREATE TABLE IF NOT EXISTS tasks (
            id INTEGER PRIMARY KEY,
            title TEXT NOT NULL,
            completed BOOLEAN NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        $this -> pdo -> exec($sql);
    }

    public function getAll(){
        $selAll = $this -> pdo -> query('SELECT * FROM tasks ORDER BY created_at DESC');
        $task = [];

        while($row = $selAll -> fetch(PDO::FETCH_ASSOC)){
            $task[] = new Task((int)$row['id'], $row['title'], (bool)$row['completed']);
        }
        return $task;
    }

    public function findById(int $id){
        $selId = $this -> pdo -> prepare('SELECT * FROM tasks WHERE id = :id');
        $selId -> execute(['id' => $id]);
        $row = $selId -> fetch(PDO::FETCH_ASSOC);

        if (!$row){
            return null;
        }

        return new Task((int)$row['id'], $row['title'], (bool)$row['completed']);
    }

    public function create($title){
        $crt = $this -> pdo -> prepare('INSERT INTO tasks (title) VALUES (:title)');
        $crt -> execute(['title' => $title]);
        $id = (int)$this -> pdo -> lastInsertId();
        return new Task($id, $title, false);
    }

    public function update($id, array $data){
        $task = $this -> findById($id);
        if (!$task){
            return null;
        }

        $fields = [];
        $params = ['id' => $id];

        if (array_key_exists('title', $data)){
            $fields[] = 'title = :title';
            $params['title'] = $data['title'];
        }

        if (array_key_exists('completed', $data)){
            $fields[] = 'completed = :completed';
            $params['completed'] = $data['completed'] ? 1 : 0;
        }

        if (empty($fields)){
            return null;
        }

        $sql = "UPDATE tasks SET " . implode(', ', $fields) . ' WHERE id = :id';
        $this -> pdo -> prepare($sql) -> execute($params);
        return $this -> findById($id);  
    }

    public function delete ($id){
        $del = $this -> pdo -> prepare("DELETE FROM tasks WHERE id = :id");
        $del -> execute(['id' => $id]);
        return true;
    }
}

?>