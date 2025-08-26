<?php
$conn = new mysqli("localhost", "root", "", "books");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    if (!empty($_FILES["pdf"]["name"])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["pdf"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        if ($fileType != "pdf") {
            die("Only PDF files are allowed.");
        }

        if (move_uploaded_file($_FILES["pdf"]["tmp_name"], $targetFilePath)) {
            $sql = "UPDATE books SET title=?, description=?, pdf_path=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $title, $description, $targetFilePath, $id);
        }
    } else {
        $sql = "UPDATE books SET title=?, description=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $title, $description, $id);
    }

    $stmt->execute();
}
$conn->close();
header("Location: list.php");
exit;
?>
