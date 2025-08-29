<?php
session_start();
include 'connection.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_name = trim($_POST['task_name'] ?? '');
    $due_date = $_POST['due_date'] ?: null;
    $category = trim($_POST['category'] ?? '');
    $user_id = $_SESSION['user_id'];

    if ($task_name === '') {
        $err = 'Task name required.';
    } else {
        $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_name, due_date, category) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $task_name, $due_date, $category);
        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $err = 'Failed to add task.';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Task - ToDo</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="topbar">
    <div class="top-left">My Task Manager</div>
    <div class="top-right"><?php echo htmlspecialchars($_SESSION['username']); ?> — <a href="dashboard.php">Dashboard</a></div>
  </div>
  <div class="container">
    <div class="card form-card">
      <h3>Add New Task</h3>
      <?php if($err): ?><div class="error"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
      <form method="post">
        <label>Task Name</label>
        <input name="task_name" placeholder="e.g. Finish report" required>
        <label>Due Date (optional)</label>
        <input type="date" name="due_date">
        <label>Category (optional)</label>
        <input name="category" placeholder="e.g. Work, Study">
        <button type="submit">Add Task</button>
      </form>
    </div>
  </div>
</body>
</html>
