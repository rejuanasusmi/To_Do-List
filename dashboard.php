<?php
session_start();
include 'connection.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];


if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] === 'complete') {
        $stmt = $conn->prepare("UPDATE tasks SET status='Completed' WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($_GET['action'] === 'ongoing') {
        $stmt = $conn->prepare("UPDATE tasks SET status='Ongoing' WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: dashboard.php");
    exit;
}


$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$tasks = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();


$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total = 0; $completed = 0;
foreach ($tasks as $t) {
    $total++;
    if ($t['status'] === 'Completed') $completed++;
}
$progress = $total ? round(($completed/$total) * 100) : 0;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - ToDo</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="brand">ToDo List</div>
      <nav>
        <a class="active" href="dashboard.php">My Task</a>
        <a href="add_task.php">Add Task</a>
        <a href="logout.php">Logout</a>
      </nav>
    </aside>

    <!-- MAIN -->
    <div class="main">
      <div class="topbar">
        <div class="top-left">My Task</div>
        <div class="top-right">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></div>
      </div>

      <div class="content">
        <!-- Left: calendar placeholder / list -->
        <section class="center">
          <div class="card">
            <div class="card-head">
              <h3>Tasks</h3>
              <div><a class="btn small" href="add_task.php">+ Add new</a></div>
            </div>
            <div class="task-grid">
              <?php if(empty($tasks)): ?>
                <div class="empty">No tasks yet. Add your first task.</div>
              <?php else: ?>
                <?php foreach($tasks as $t): 
                  $cls = $t['status'] === 'Completed' ? 'task complete' : 'task ongoing';
                ?>
                  <div class="<?php echo $cls; ?>">
                    <div class="task-head">
                      <strong><?php echo htmlspecialchars($t['task_name']); ?></strong>
                      <div class="task-actions">
                        <?php if($t['status'] === 'Ongoing'): ?>
                          <a class="link" href="?action=complete&id=<?php echo $t['id']; ?>">Mark Completed</a>
                        <?php else: ?>
                          <a class="link" href="?action=ongoing&id=<?php echo $t['id']; ?>">Mark Ongoing</a>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="task-meta">
                      <span><?php echo $t['category'] ? htmlspecialchars($t['category']) : '—'; ?></span>
                      <span><?php echo $t['due_date'] ? htmlspecialchars($t['due_date']) : 'No due date'; ?></span>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </section>

        <!-- Right column -->
        <aside class="rightcol">
          <div class="card small-card">
            <h4>Recently Task</h4>
            <?php if(empty($recent)): ?>
              <div class="muted">No recent tasks</div>
            <?php else: ?>
              <?php foreach($recent as $r): ?>
                <div class="recent-item">
                  <div class="recent-title"><?php echo htmlspecialchars($r['task_name']); ?></div>
                  <div class="recent-meta"><?php echo $r['created_at']; ?> • <?php echo $r['status']; ?></div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <div class="card small-card">
            <h4>Daily progress</h4>
            <div class="progress-wrap">
              <div class="progress-circle" data-percent="<?php echo $progress; ?>">
                <svg viewBox="0 0 36 36" class="circular-chart">
                  <path class="circle-bg" d="M18 2.0845
                      a 15.9155 15.9155 0 0 1 0 31.831
                      a 15.9155 15.9155 0 0 1 0 -31.831"/>
                  <path class="circle" stroke-dasharray="<?php echo $progress; ?>, 100" d="M18 2.0845
                      a 15.9155 15.9155 0 0 1 0 31.831
                      a 15.9155 15.9155 0 0 1 0 -31.831"/>
                  <text x="18" y="20.35" class="percentage"><?php echo $progress; ?>%</text>
                </svg>
              </div>
              <div class="muted small"><?php echo $completed; ?> / <?php echo $total; ?> completed</div>
            </div>
          </div>
        </aside>

      </div> <!-- content -->
    </div> <!-- main -->
  </div> <!-- app -->
</body>
</html>
