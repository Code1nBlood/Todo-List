<?php

namespace App\Models;

class Task{
    private int $id;
    private string $title;
    private bool $completed;

    public function __construct(int $id, string $title, bool $completed = false){
        $this -> id = $id;
        $this -> title = $title;
        $this -> completed = $completed;
    }

    public function getId(): int{
        return $this -> id;
    }

    public function getTitle(): string{
        return $this -> title;
    }

    public function isCompleted(): bool{
        return $this -> completed;
    }

    public function complete(){
        $this -> completed = true;
    }

    public function uncomplete(){
        $this -> completed = false;
    }
}

?>