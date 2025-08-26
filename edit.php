<?php

$conn = new mysqli("localhost", "root", "", "books");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);


if ($id === false) {
    die("Error: Invalid book ID.");
}
$sql = "SELECT id, title, description FROM books WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();
if (!$book) {
    die("Error: Book not found.");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #3498db;
            --light-bg: #f4f7f6;
            --card-bg: #ffffff;
            --border-color: #e0e6e3;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 40px;
            background-color: var(--light-bg);
            color: var(--primary-color);
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            width: 100%;
            background-color: var(--card-bg);
            padding: 40px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        h2 {
            font-weight: 600;
            font-size: 2rem;
            margin-top: 0;
            margin-bottom: 30px;
            color: var(--primary-color);
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 500;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        textarea:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        button[type="submit"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            background-color: var(--accent-color);
            color: white;
            box-shadow: var(--shadow);
            margin-top: 10px;
        }
        
        button[type="submit"]:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-size: 1rem;
            color: #7f8c8d;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--accent-color);
        }
        
        .icon {
            margin-right: 8px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit Book</h2>
        <form action="update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($book['id']); ?>">

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4"><?php echo htmlspecialchars($book['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="pdf">Upload New PDF (optional)</label>
                <input type="file" name="pdf" id="pdf" accept="application/pdf">
            </div>
            
            <button type="submit">
                <span class="icon">✅</span>Update Book
            </button>
        </form>
        <a href="list.php" class="back-link">
            ⬅ Back to Book List
        </a>
    </div>
</body>
</html>