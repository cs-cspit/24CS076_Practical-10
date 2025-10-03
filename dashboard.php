<?php
session_start();

// Session Timeout: 5 minutes
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 300)) {
    session_unset();
    session_destroy();
    header("Location: index.php?timeout=true");
    exit();
}

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0f4f7;
        }
        .navbar {
            background: #4facfe;
            color: white;
            padding: 15px;
            text-align: right;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            background: #f44336;
            padding: 8px 15px;
            border-radius: 6px;
            margin-left: 10px;
        }
        .navbar a:hover {
            background: #d32f2f;
        }
        .content {
            text-align: center;
            margin-top: 80px;
        }
        .card {
            display: inline-block;
            background: white;
            padding: 25px;
            margin: 20px;
            border-radius: 12px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
            width: 300px;
        }
        h2 { color: #333; }
        p { color: #555; }
    </style>
</head>
<body>
    <div class="navbar">
        Logged in as <b><?php echo $_SESSION['username']; ?></b>
        <a href="logout.php">Logout</a>
    </div>
    <div class="content">
        <div class="card">
            <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
            <p>You are logged in as <b><?php echo $_SESSION['role']; ?></b>.</p>

            <?php if ($_SESSION['role'] == 'admin') { ?>
                <p style="color:green;"><b>Admin Access:</b> You can manage users and system settings.</p>
            <?php } else { ?>
                <p style="color:blue;"><b>User Access:</b> You can view your personal dashboard.</p>
            <?php } ?>
        </div>
    </div>
</body>
</html>
