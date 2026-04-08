<?php
require 'db.php';

if (isset($_POST['employee'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $rate = $_POST['rate'];
    $worked = $_POST['worked'];
    $absents = $_POST['absents'];


    $net_days = $worked - $absents;
    $total_salary = $net_days * $rate;

    try {
        $sql = "INSERT INTO employees (id, name, position, rate, salary) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([$id, $name, $position, $rate, $total_salary]);

        echo "Employee saved! Total Salary computed: ₱" . number_format($total_salary, 2);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>