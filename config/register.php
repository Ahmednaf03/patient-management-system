<?php 


require __DIR__ . "/../config/db.php";
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method.");
}
    $patientName = $_POST['patientName'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $diagnosis = $_POST['diagnosis'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql = "INSERT INTO patients (patientName, age, gender, diagnosis, phone, email) 
            VALUES (:patientName, :age, :gender, :diagnosis, :phone, :email)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'patientName' => $patientName,
        'age' => $age,
        'gender' => $gender,
        'diagnosis' => $diagnosis,
        'phone' => $phone,
        'email' => $email
    ]);
    header("Location: index.php");
?>