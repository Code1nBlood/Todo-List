<?php

namespace App;

use App\Models\TaskRepo;
use App\Service\TaskService;

class Container{
    private array $ininstance = [];

    public function get($class){
        if(!isset($this -> ininstance[$class])){
            $this -> ininstance[$class]  = $this -> resolve($class);
        }
        return $this -> ininstance[$class];
    }
    

    private function resolve($class){
        if($class == TaskService::class){
            return new TaskService($this -> get(TaskRepo::class));
        }

        if ($class == TaskRepo::class) {
            return new TaskRepo();
        }
    }
}



?>