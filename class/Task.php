<?php

namespace App;

class Task
{
    public function create()
    {
        if (!isset($_POST['addNewTaskBtn'])) return;
        $taskInput = $_POST['taskInput'];
        $userId = $_SESSION['User_ID'];
        $date = date("Y-m-d H:i:s");
        $insertQuery = "INSERT INTO `to-do-list` VALUES (NULL,?,0,?,?)";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($insertQuery);
        $stmtObj->bind_param("sis", $taskInput, $userId, $date);
        $checkQuery = $stmtObj->execute();
        if ($checkQuery) {
            $_SESSION['taskCreated'] = "Task Created Successfully";
            header('Location: TaskView.php');
            //Alert::printMessage('', 'success');
        } else {
            Alert::printMessage('Error creating task', 'danger');
        }
    }

    public function viewTodaysTasks()
    {
        $date = date("Y-m-d");
        $userId = $_SESSION['User_ID'];
        $selectQuery = "SELECT * FROM `to-do-list` WHERE DATE(date) = ? AND user_id  = ? ORDER BY is_done ASC;";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($selectQuery);
        $stmtObj->bind_param("si", $date, $userId);
        $stmtObj->execute();
        return $stmtObj->get_result(); // Object -> mysqli_result
    }

    public function updateTaskStatus()
    {
        if (isset($_GET['taskStatus'])) {
            $taskId = $_GET['taskId'];
            $taskNewStatus = $_GET['taskStatus'];
            $userId = $_SESSION['User_ID'];
            $updateQuery = "UPDATE `to-do-list` SET is_done = ? WHERE id = ? AND user_id = ?;";
            $myDB = new DB();
            $stmtObj = $myDB->connection->prepare($updateQuery);
            $stmtObj->bind_param("iii", $taskNewStatus, $taskId, $userId);
            $stmtObj->execute();
            $_SESSION['taskUpdateStatus'] = "Task Status Updated Successfully";
            //header('Location: TaskView.php');
        }
    }
    public function delete()
    {
        if (isset($_GET['taskToDelete'])) {
            $taskId = $_GET['taskToDelete'];
            $userId = $_SESSION['User_ID'];
            $updateQuery = "DELETE FROM `to-do-list` WHERE id = ? AND user_id = ?;";
            $myDB = new DB();
            $stmtObj = $myDB->connection->prepare($updateQuery);
            $stmtObj->bind_param("ii", $taskId, $userId);
            $stmtObj->execute();
            $_SESSION['taskDelete'] = "Task Deleted Successfully";
            //header('Location: TaskView.php');
        }
    }

    public function getPostById($taskId)
    {
        $userId = $_SESSION['User_ID'];
        $selectQuery = "SELECT task FROM `to-do-list` WHERE id = ? AND user_id  = ?";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($selectQuery);
        $stmtObj->bind_param("ii", $taskId, $userId);
        $stmtObj->execute();
        return ($stmtObj->get_result())->fetch_assoc(); // Object -> mysqli_result
    }

    public function update($taskId)
    {
        if (!isset($_POST['updateTaskBtn'])) return;
        $taskNewValue = $_POST['taskInput'];
        $userId = $_SESSION['User_ID'];
        $updateQuery = "UPDATE `to-do-list` SET task = ? WHERE id = ? AND user_id = ?;";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($updateQuery);
        $stmtObj->bind_param("sii", $taskNewValue, $taskId, $userId);
        $checkQuery = $stmtObj->execute();
        if ($checkQuery) {
            $_SESSION['taskUpdated'] = "Task Updated Successfully";
            header('Location: TaskView.php');
            //Alert::printMessage('', 'success');
        } else {
            Alert::printMessage('Error updating task', 'danger');
        }
    }


}