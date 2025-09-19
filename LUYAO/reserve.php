<?php
// ==== Database Connection ====
$host = "localhost";    // usually "localhost"
$dbname = "your_database";  // replace with your DB name
$username = "your_username"; // replace with your DB username
$password = "your_password"; // replace with your DB password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// ==== Handle Form Submission ====
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];
    $message = trim($_POST['message']);

    // Basic validation
    if (empty($fullname) || empty($email) || empty($phone) || empty($date) || empty($time) || empty($guests)) {
        echo "⚠️ Please fill in all required fields.";
        exit;
    }

    try {
        $sql = "INSERT INTO reservations (fullname, email, phone, reservation_date, reservation_time, guests, message)
                VALUES (:fullname, :email, :phone, :reservation_date, :reservation_time, :guests, :message)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':fullname' => $fullname,
            ':email' => $email,
            ':phone' => $phone,
            ':reservation_date' => $date,
            ':reservation_time' => $time,
            ':guests' => $guests,
            ':message' => $message
        ]);

        echo "✅ Reservation submitted successfully!";
    } catch (PDOException $e) {
        echo "❌ Error: " . $e->getMessage();
    }
}
?>
