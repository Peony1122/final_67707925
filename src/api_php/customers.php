<?php
header('Content-Type: application/json');
  // เชื่อมต่อฐานข้อมูล
require 'condb.php';

try {
 //ตรวจสอบคำขอที่ได้รับจาก Client  ตามประเภทของคำ ว่าเป็น GET หรือ POST
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == 'GET') {
        // ดึงข้อมูลลูกค้าทั้งหมด
        $stmt = $conn->prepare("SELECT * FROM Customers");
        $stmt->execute();
        $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $customers]);
    } elseif ($method == 'POST') {
        // รับข้อมูลจาก Client
        $data = json_decode(file_get_contents("php://input"), true);

        // ตรวจสอบค่าที่จำเป็น
        if (isset($data['FirstName'], $data['LastName'], $data['PhoneNumber'], $data['Username'], $data['Password'])) {
            // เพิ่มข้อมูลลูกค้าใหม่
            $stmt = $conn->prepare("INSERT INTO Customers (FirstName, LastName, PhoneNumber, Username, Password) VALUES (:FirstName, :LastName, :PhoneNumber, :Username, :Password)");
            $stmt->bindParam(':FirstName', $data['FirstName']);
            $stmt->bindParam(':LastName', $data['LastName']);
            $stmt->bindParam(':PhoneNumber', $data['PhoneNumber']);
            $stmt->bindParam(':Username', $data['Username']);
            $hashedPassword = password_hash($data['Password'], PASSWORD_BCRYPT);
            $stmt->bindParam(':Password', $hashedPassword);

            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Customer added successfully"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error adding customer"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Missing required fields"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Invalid request method"]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
}
?>
