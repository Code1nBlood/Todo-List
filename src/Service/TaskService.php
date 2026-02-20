<?php 
namespace App\Service;

use App\Models\TaskRepo;

    class TaskService{
        private TaskRepo $taskRepo;

        public function __construct(TaskRepo $taskRepo){
            $this -> taskRepo = $taskRepo;
        }

        public function getTasks(): array{
            return $this -> taskRepo -> getAll();
        }

        public function createTask($title){
            $this -> taskRepo -> create($title);

        }

        public function completeTask($id){
            $task = $this -> taskRepo -> findById($id);
            if ($task){
                $this -> taskRepo -> update($id, ['completed' => true]);
                return true;
            }
            return false;
        }

        public function uncompleteTask($id){
            $task = $this -> taskRepo -> findById($id);
            if ($task){
                $this -> taskRepo -> update($id, ['completed' => false]);
                return true;
            }
            return false;
        }

        public function deleteTask($id){
            return $this -> taskRepo -> delete($id);
        }

    }

?>