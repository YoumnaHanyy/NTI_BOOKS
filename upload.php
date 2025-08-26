<?php
$conn = new mysqli("localhost", "root", "", "books");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["pdf"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    if ($fileType != "pdf") {
        die("Only PDF files are allowed.");
    }

    if (move_uploaded_file($_FILES["pdf"]["tmp_name"], $targetFilePath)) {
        $sql = "INSERT INTO books (title, description, pdf_path) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $title, $description, $targetFilePath);
        $stmt->execute();
    }
}
$conn->close();


header("Location: list.php");
exit;
?>
