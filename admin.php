
<?php
include('db.php');
session_start();    
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  die("Access denied. Please log in as admin.");
}

if (isset($_GET['accept_id'])) {
    $id = $_GET['accept_id'];

    try {
       
        $pdo->beginTransaction();

      
        $stmt1 = $pdo->prepare("INSERT INTO order_accept (sno) SELECT sno FROM bookings WHERE sno = ?");
        $stmt1->execute([$id]);

     
        $stmt2 = $pdo->prepare("UPDATE bookings SET is_accepted = 1 WHERE sno = ?");
        $stmt2->execute([$id]);

    
        $pdo->commit();

        $message = "Booking #$id accepted successfully!";

    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}

// 2. Fetch Data
$view = isset($_GET['view']) ? $_GET['view'] : 'pending';

if ($view == 'accepted') {
    $query = "SELECT 
    b.name,
    b.mobile,
    b.location,
    b.booked_at,
    b.date,
    b.booking_for,
    oa.accepted_at
FROM order_accept oa
JOIN bookings b ON oa.sno = b.sno
ORDER BY oa.accepted_at DESC;";
    $title = "Accepted Orders";
} else {
    $query = "SELECT * FROM bookings WHERE is_accepted = 0 ORDER BY booked_at DESC";
    $title = "Pending Bookings";
}

$result = $pdo->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" type="image/png" href="images/image.png">
    <title>Booking Admin Panel</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        :root {
            --bg: #f8fafc;
            --card: #ffffff;
            --primary: #6366f1;
            --success: #22c55e;
            --text-dark: #1e293b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text-dark);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .nav-buttons a {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .btn-pending { background: #e2e8f0; color: #475569; }
        .btn-accepted { background: #dcfce7; color: #166534; margin-left: 10px; }

        .active { outline: 2px solid var(--primary); }

        .table-card {
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            padding: 15px;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #64748b;
        }

        td {
            padding: 15px;
            border-top: 1px solid var(--border);
            font-size: 0.9rem;
        }

        .btn-accept {
            background: var(--success);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
        }

        .alert {
            padding: 15px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1><?php echo $title; ?></h1>
        <div class="nav-buttons">
            <a href="?view=pending" class="btn-pending <?php echo $view == 'pending' ? 'active' : ''; ?>">Pending Requests</a>
            <a href="?view=accepted" class="btn-accepted <?php echo $view == 'accepted' ? 'active' : ''; ?>">View Accepted</a>
            <a href="logout.php" class="btn-accepted" style="background: #ef4444; margin-left: 20px; color: white;">Logout</a>       
        </div>
    </header>

    <?php if(isset($message)) echo "<div class='alert'>$message</div>"; ?>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>SNo</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Location</th>
                    <th>Booked At</th>
                    <th>Booking For</th>
                    <th>Booking Date</th>
                    <?php if($view == 'pending'): ?><th>Action</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->rowCount() > 0) {
                     $sno =1;
                    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                       
                        echo "<tr>";
                        echo "<td>" . $sno++ . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['mobile'] . "</td>";
                        echo "<td>" . $row['location'] . "</td>";
                        echo "<td>" . $row['booked_at'] . "</td>";
                        echo "<td>" . $row['booking_for'] . "</td>";
                        echo "<td>" . $row['date'] . "</td>";
                        
                        if($view == 'pending') {
                            echo "<td>
                                    <a href='?accept_id=" . $row['sno'] . "' class='btn-accept'>
                                        <span class='material-symbols-outlined' style='font-size:18px'>check_circle</span> Accept
                                    </a>
                                  </td>";
                        }
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center; padding: 40px;'>No records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>