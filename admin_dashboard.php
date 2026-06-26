<?php
session_start();
include 'config.php';

/* ---------------- LOGIN CHECK ---------------- */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$check = $conn->query("SELECT role FROM users WHERE id='$user_id'");
$user = $check->fetch_assoc();

if($user['role'] != 'admin'){
    echo "Access Denied!";
    exit();
}

/* ---------------- PAGINATION ---------------- */

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$start = ($page - 1) * $limit;

/* ---------------- FILTER QUERY ---------------- */

$query = "SELECT * FROM incidents WHERE 1";
$params = [];
$types = "";

/* Search filter */
if(!empty($_GET['search'])){
    $query .= " AND (category LIKE ? OR description LIKE ?)";
    $search = "%" . $_GET['search'] . "%";
    $params[] = $search;
    $params[] = $search;
    $types .= "ss";
}

/* Status filter */
if(!empty($_GET['status'])){
    $query .= " AND status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

/* Category filter */
if(!empty($_GET['category'])){
    $query .= " AND category = ?";
    $params[] = $_GET['category'];
    $types .= "s";
}

$query .= " LIMIT ?, ?";
$params[] = $start;
$params[] = $limit;
$types .= "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();


/* ---------------- STATISTICS ---------------- */

$total = $conn->query("SELECT COUNT(*) as count FROM incidents")->fetch_assoc()['count'];
$pending = $conn->query("
    SELECT COUNT(*) as count 
    FROM incidents 
    WHERE LOWER(status)='pending'
")->fetch_assoc()['count'];

$resolved = $conn->query("
    SELECT COUNT(*) as count 
    FROM incidents 
    WHERE LOWER(status)='resolved'
")->fetch_assoc()['count'];
$users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$status = $_GET['status'] ?? '';

?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
}
.container {
    width: 95%;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
}
h2 { text-align:center; }

.stats {
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    margin-bottom:20px;
}
.stat-box {
    flex:1;
    margin:10px;
    padding:20px;
    text-align:center;
    color:white;
    border-radius:8px;
}
.stat-box:nth-child(1){ background:#2196F3; }
.stat-box:nth-child(2){ background:#ff9800; }
.stat-box:nth-child(3){ background:#4CAF50; }
.stat-box:nth-child(4){ background:#9C27B0; }

table {
    width:100%;
    border-collapse:collapse;
}
th, td {
    border:1px solid #ddd;
    padding:8px;
    text-align:center;
}
th {
    background:#007bff;
    color:white;
}
a {
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
    color:white;
}
.resolve { background:green; }
.delete { background:red; }
.pdf { background:#28a745; }
</style>

</head>
<body>

<div style="text-align:right; position:relative;">
    <span style="font-size:22px; cursor:pointer;" onclick="toggleDropdown()">
        🔔
        <span id="notificationCount"
              style="background:red; color:white; padding:3px 8px;
              border-radius:50%; font-size:12px; position:absolute; top:-5px; right:-10px;">
        </span>
    </span>

    <div id="notificationDropdown"
         style="display:none; position:absolute; right:0; background:white;
         width:300px; max-height:300px; overflow:auto;
         box-shadow:0 0 10px rgba(0,0,0,0.2); padding:10px; z-index:1000;">
    </div>
</div>
<h2>Admin Dashboard - All Incidents</h2>

<div class="stats">
    <div class="stat-box">
        <h3>Total</h3>
        <?php echo $total; ?>
    </div>
    <div class="stat-box">
        <h3>Pending</h3>
        <?php echo $pending; ?>
    </div>
    <div class="stat-box">
        <h3>Resolved</h3>
        <?php echo $resolved; ?>
    </div>
    <div class="stat-box">
        <h3>Users</h3>
        <?php echo $users; ?>
    </div>
</div>
<h3>Complaint Status Overview</h3>
<div style="width: 300px; margin: auto;">
    <canvas id="statusChart"></canvas>
</div>


<form method="GET">
    <input type="text" name="search" placeholder="Search by Area or Category">
    
    <select name="status">
        <option value="">All Status</option>
        <option value="Pending">Pending</option>
        <option value="Resolved">Resolved</option>
    </select>

    <select name="category">
        <option value="">All Categories</option>
        <option value="Road Damage">Road Damage</option>
        <option value="Garbage Issue">Garbage Issue</option>
        <option value="Water Leakage">Water Leakage</option>
        <option value="Street Light Problem">Street Light Problem</option>
    </select>

    <button type="submit">Filter</button>
</form>

<div style="overflow-x:auto;">
<table>

<tr>
<th>ID</th>
<th>User ID</th>
<th>Category</th>
<th>Description</th>
<th>Location</th>
<th>Image</th>
<th>Status</th>
<th>Admin Comment</th>
<th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['description']; ?></td>

<!-- ✅ LOCATION (GPS BASED) -->
<td>
<?php if(!empty($row['latitude']) && !empty($row['longitude'])) { ?>
    <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" 
       target="_blank"
       style="color:#007bff; font-weight:bold;">
       View Location
    </a>
<?php } else { echo "No Location"; } ?>
</td>

<!-- ✅ IMAGE -->
<td>
<img src="uploads/<?php echo $row['image']; ?>" width="70">
</td>

<!-- ✅ STATUS -->
<td>
<?php 
$status = strtolower(trim($row['status']));

if($status == 'resolved'){ 
?>
    <span style="color:green; font-weight:bold;">Resolved</span>
<?php 
} else { 
?>
    <span style="color:orange; font-weight:bold;">Pending</span>
<?php 
} 
?>
</td>

<!-- ✅ ADMIN COMMENT -->
<td>
<form action="update_status.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <input type="text" name="comment" placeholder="Add comment..." 
           style="width:90%; margin-bottom:5px;">

    <button type="submit" name="resolve" class="resolve">
        Mark as Resolved
    </button>
</form>
</td>

<!-- ✅ ACTIONS -->
<td>
<a href="delete_incident.php?id=<?php echo $row['id']; ?>" 
   class="delete"
   onclick="return confirm('Are you sure?')">
   Delete
</a>
</td>

</tr>
<?php } ?>

</table>
<h2>Analytics Dashboard</h2>

<canvas id="categoryChart" height="80"></canvas>
<br>

<canvas id="monthlyChart" height="80"></canvas>
</div>

<br>

<?php
$total_records = $conn->query("SELECT COUNT(*) as total FROM incidents")->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

for($i=1; $i <= $total_pages; $i++){
    echo "<a href='admin_dashboard.php?page=$i' style='background:#007bff; margin:5px;'>$i</a>";
}
?>

<br><br>
<a href="dashboard.php" style="background:#555;">Back</a>

</div>
<script>
var ctx = document.getElementById('statusChart').getContext('2d');

var statusChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Resolved'],
        datasets: [{
            data: [<?php echo $pending; ?>, <?php echo $resolved; ?>],
            backgroundColor: [
                '#f39c12',
                '#27ae60'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
<?php
// Category Count
$categoryData = $conn->query("
    SELECT category, COUNT(*) as count 
    FROM incidents 
    GROUP BY category
");

$categories = [];
$categoryCounts = [];

while($row = $categoryData->fetch_assoc()){
    $categories[] = $row['category'];
    $categoryCounts[] = $row['count'];
}

// Status Count
$statusData = $conn->query("
    SELECT status, COUNT(*) as count 
    FROM incidents 
    GROUP BY status
");

$statuses = [];
$statusCounts = [];

while($row = $statusData->fetch_assoc()){
    $statuses[] = $row['status'];
    $statusCounts[] = $row['count'];
}

// Monthly Count
$monthlyData = $conn->query("
    SELECT MONTH(created_at) as month, COUNT(*) as count
    FROM incidents
    GROUP BY MONTH(created_at)
");

$months = [];
$monthlyCounts = [];

while($row = $monthlyData->fetch_assoc()){
    $months[] = $row['month'];
    $monthlyCounts[] = $row['count'];
}
?>
<script>
const categories = <?php echo json_encode($categories); ?>;
const categoryCounts = <?php echo json_encode($categoryCounts); ?>;

const statuses = <?php echo json_encode($statuses); ?>;
const statusCounts = <?php echo json_encode($statusCounts); ?>;

const months = <?php echo json_encode($months); ?>;
const monthlyCounts = <?php echo json_encode($monthlyCounts); ?>;

// Category Bar Chart
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: categories,
        datasets: [{
            label: 'Complaints by Category',
            data: categoryCounts,
            backgroundColor: 'rgba(54, 162, 235, 0.7)'
        }]
    }
});

// Status Pie Chart
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: statuses,
        datasets: [{
            label: 'Status Distribution',
            data: statusCounts,
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(50, 192, 192, 0.7)'
            ]
        }]
    }
});

// Monthly Line Chart
new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Monthly Complaints',
            data: monthlyCounts,
            borderColor: 'rgba(153, 102, 255, 0.8)',
            fill: false
        }]
    }
});
</script>
<script>
function checkNotifications(){
    fetch('check_notifications.php')
    .then(response => response.json())
    .then(data => {

        document.getElementById('notificationCount').innerText = data.count;

        let dropdown = document.getElementById('notificationDropdown');
        dropdown.innerHTML = "";

        if(data.notifications.length === 0){
            dropdown.innerHTML = "<p>No new notifications</p>";
        } else {
            data.notifications.forEach(item => {
                dropdown.innerHTML += `
                    <div style="border-bottom:1px solid #ddd; padding:8px;">
                        <strong>${item.category}</strong><br>
                        <small>${item.description}</small><br>
                        <small style="color:gray;">${item.created_at}</small>
                    </div>
                `;
            });
        }
    });
}

function toggleDropdown(){
    let dropdown = document.getElementById('notificationDropdown');
    dropdown.style.display =
        dropdown.style.display === "none" ? "block" : "none";

    fetch('mark_seen.php');
}

setInterval(checkNotifications, 5000);
checkNotifications();
</script>
</body>
</html>
