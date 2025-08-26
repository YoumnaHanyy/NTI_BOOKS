<?php
$conn = new mysqli("localhost", "root", "", "books");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM books ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #3498db;
            --danger-color: #e74c3c;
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
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }

        h2 {
            font-weight: 600;
            font-size: 2.2rem;
            margin: 0;
            color: var(--primary-color);
        }

        .button {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            background-color: var(--accent-color);
            color: white;
            box-shadow: var(--shadow);
        }
        
        .button:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        .button.danger {
            background-color: var(--danger-color);
        }
        
        .button.danger:hover {
            background-color: #c0392b;
        }

        .icon {
            margin-right: 8px;
            font-size: 1.2rem;
        }

        .book-list {
            display: grid;
            gap: 20px;
        }

        .book-card {
            background-color: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .book-card h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .book-card p {
            margin: 0 0 15px;
            color: #555;
        }

        .book-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .book-actions .button {
            padding: 8px 16px;
            font-size: 0.9rem;
        }

        .no-books {
            text-align: center;
            font-size: 1.2rem;
            color: #7f8c8d;
            padding: 40px;
            border: 2px dashed var(--border-color);
            border-radius: 10px;
        }

        a.link-style {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        a.link-style:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h2>📚 Book Library</h2>
            <a href="add.php" class="button">
                <span class="icon">➕</span>Add New Book
            </a>
        </header>

        <main class="book-list">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="book-card">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        <a href="<?php echo htmlspecialchars($row['pdf_path']); ?>" target="_blank" class="link-style">
                            📖 View PDF
                        </a>
                        <div class="book-actions">
                            <a href="edit.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="button">
                                <span class="icon">✏</span>Edit
                            </a>
                            <a href="delete.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="button danger" onclick="return confirm('Are you sure you want to delete this book? This action cannot be undone.');">
                                <span class="icon">🗑</span>Delete
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-books">
                    <p>No books found. <a href="add.php" class="link-style">Add one here</a>.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

<?php $conn->close(); ?>