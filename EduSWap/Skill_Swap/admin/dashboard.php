<?php 
include '../config.php';



// ================= DELETE LOGIC =================
if(isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=? AND role!='admin'");
    $stmt->execute([$id]);
    header("Location: dashboard.php");
    exit();
}

if(isset($_GET['delete_course'])) {
    $id = $_GET['delete_course'];
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id=?");
    $stmt->execute([$id]);
    header("Location: dashboard.php");
    exit();
}

// ================= FETCH DATA =================
$users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$teachers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='teacher'")->fetchColumn();
$students = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();

$usersList = $pdo->query("SELECT * FROM users ORDER BY id DESC LIMIT 10")->fetchAll();

$coursesList = $pdo->query("
    SELECT c.*, u.username as teacher 
    FROM courses c 
    JOIN users u ON c.teacher_id = u.id
    ORDER BY c.id DESC LIMIT 10
")->fetchAll();

// Get admin username from session
$adminName = isset($_SESSION['username']) ? $_SESSION['username'] : 'Administrator';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel | Dashboard</title>
<link rel="shortcut icon" href="88bc6e9b5_logo.png" type="image/x-icon">

<!-- Bootstrap 5 + Icons + Chart.js + Font Awesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: white;
    font-family: 'Segoe UI', 'Poppins', sans-serif;
    overflow-x: hidden;
}

/* ========= SIDEBAR ========= */
.sidebar {
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
    padding: 20px 15px;
    background: linear-gradient(180deg, #0a1a1f, #152e38, #1e3a44);
    box-shadow: 5px 0 25px rgba(0,0,0,0.5);
    transition: all 0.3s ease;
    border-right: 1px solid rgba(255,255,255,0.08);
}

.sidebar h4 {
    margin-bottom: 30px;
    color: #fff;
    font-weight: 800;
    text-align: center;
    letter-spacing: 1.5px;
    background: linear-gradient(135deg, #e0eafc, #cfdef3);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    font-size: 1.7rem;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #d1e2ed;
    padding: 12px 16px;
    margin-bottom: 10px;
    text-decoration: none;
    border-radius: 16px;
    transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    font-weight: 500;
    backdrop-filter: blur(2px);
}

.sidebar a i {
    font-size: 1.2rem;
    width: 28px;
    text-align: center;
}

.sidebar a:hover {
    background: linear-gradient(95deg, #5f7ef2, #7b4fcf);
    color: white;
    transform: translateX(6px) scale(1.02);
    box-shadow: 0 10px 22px -5px rgba(95, 126, 242, 0.5);
}

.sidebar a.active {
    background: linear-gradient(95deg, #667eea, #764ba2);
    color: #fff;
    font-weight: 600;
    box-shadow: 0 10px 20px rgba(102,126,234,0.4);
    border-left: 3px solid #ffd966;
}

.sidebar::-webkit-scrollbar {
    width: 5px;
}
.sidebar::-webkit-scrollbar-thumb {
    background: #667eea;
    border-radius: 10px;
}

/* ========= TOP NAVBAR (Admin Welcome) ========= */
.admin-topbar {
    background: rgba(10, 25, 30, 0.65);
    backdrop-filter: blur(12px);
    border-radius: 24px;
    padding: 10px 24px;
    margin-bottom: 28px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    border: 1px solid rgba(255,255,255,0.15);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.welcome-area {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255,255,255,0.08);
    padding: 6px 20px 6px 18px;
    border-radius: 60px;
    backdrop-filter: blur(4px);
}

.welcome-area i {
    font-size: 1.8rem;
    color: #ffd966;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

.welcome-text {
    font-size: 1.25rem;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.welcome-text span {
    color: #ffdf7e;
    font-weight: 800;
    margin-left: 5px;
    text-shadow: 0 0 5px rgba(0,0,0,0.3);
}

.date-badge {
    font-size: 0.85rem;
    background: rgba(0,0,0,0.4);
    padding: 6px 14px;
    border-radius: 40px;
    font-weight: 400;
}

/* ========= CARDS (modern glass) ========= */
.card-box {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 22px 12px;
    border-radius: 28px;
    text-align: center;
    transition: all 0.4s ease;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    cursor: default;
}

.card-box:hover {
    transform: translateY(-10px) scale(1.02);
    background: rgba(255,255,255,0.15);
    box-shadow: 0 25px 35px -12px rgba(0,0,0,0.4);
    border-color: rgba(255,215,0,0.4);
}

.card-box h3 {
    font-size: 2.6rem;
    font-weight: 800;
    margin-bottom: 8px;
    background: linear-gradient(120deg, #fff, #ffecb3);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.card-box p {
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 500;
    color: #cfecf0;
}

/* Chart container */
.chart-container {
    background: rgba(0,0,0,0.3);
    backdrop-filter: blur(8px);
    border-radius: 32px;
    padding: 20px;
    margin-top: 20px;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s;
}

canvas {
    max-height: 380px;
    width: 100%;
}

/* Sections */
.section {
    display: none;
    animation: fadeSlideUp 0.5s ease-out;
}

.section.active {
    display: block;
}

@keyframes fadeSlideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Tables glass style */
.table-custom {
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(5px);
    border-radius: 24px;
    overflow: hidden;
    border-collapse: separate;
    border-spacing: 0;
}

.table-custom th {
    background: rgba(30, 58, 68, 0.8);
    color: #ffecb3;
    font-weight: 600;
    padding: 14px;
    border-bottom: 2px solid #667eea;
}

.table-custom td {
    background-color: #f8f9fa !important;
    color: black !important;
    vertical-align: middle;
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.btn-glow {
    transition: 0.2s;
    box-shadow: 0 2px 8px rgba(220,53,69,0.3);
}

.btn-glow:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(220,53,69,0.6);
}

.protected-badge {
    background: #ffc10720;
    padding: 5px 12px;
    border-radius: 40px;
    font-size: 0.75rem;
    font-weight: 500;
    color: #ffda7c;
    border: 1px solid #ffc10760;
}
</style>
</head>
<body>

<div class="container-fluid p-0 m-0">
<div class="row g-0">

<!-- Sidebar -->
<div class="col-md-2 sidebar">
    <h4><i class="fas fa-crown me-2"></i>ADMIN</h4>
    <a href="#" onclick="showSection('dashboard')" class="active" id="dashboardLink">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="#" onclick="showSection('users')">
        <i class="fas fa-users"></i> Manage Users
    </a>
    <a href="#" onclick="showSection('courses')">
        <i class="fas fa-book-open"></i> Manage Courses
    </a>
    <a href="../logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<!-- Main Content -->
<div class="col-md-10 p-4">

<!-- ================= TOP NAVBAR WITH ADMIN NAME ================= -->
<div class="admin-topbar">
    <div class="welcome-area">
        <i class="fas fa-user-astronaut"></i>
        <div class="welcome-text">
            Welcome back, <span id="adminUsername"><?php echo htmlspecialchars($adminName); ?></span> 👋
        </div>
    </div>
    <div class="date-badge">
        <i class="far fa-calendar-alt me-1"></i> 
        <span id="liveDate"></span>
    </div>
</div>

<!-- ================= DASHBOARD SECTION ================= -->
<div id="dashboard" class="section active">
    <h2 class="mb-3 fw-bold"><i class="fas fa-chart-line me-2"></i>Analytics Overview</h2>
    <div class="row mt-3">
        <div class="col-md-3">
            <div class="card-box">
                <i class="fas fa-user-friends fs-1 mb-2 opacity-75"></i>
                <h3><?php echo $users; ?></h3>
                <p>Total Users</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-box">
                <i class="fas fa-chalkboard-user fs-1 mb-2 opacity-75"></i>
                <h3><?php echo $teachers; ?></h3>
                <p>Teachers</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-box">
                <i class="fas fa-graduation-cap fs-1 mb-2 opacity-75"></i>
                <h3><?php echo $students; ?></h3>
                <p>Students</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-box">
                <i class="fas fa-layer-group fs-1 mb-2 opacity-75"></i>
                <h3><?php echo $courses; ?></h3>
                <p>Courses</p>
            </div>
        </div>
    </div>

    <!-- Professional Animated Chart Section -->
    <div class="chart-container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0"><i class="fas fa-chart-simple me-2"></i>Dynamic Insights (Bar + Line)</h5>
            <span class="badge bg-light text-dark">real-time stats</span>
        </div>
        <canvas id="dynamicChart" width="400" height="250" style="max-height: 360px;"></canvas>
    </div>
</div>

<!-- ================= USERS SECTION ================= -->
<div id="users" class="section">
    <h2 class="mb-4"><i class="fas fa-user-edit me-2"></i>Manage Users</h2>
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Action</th> </tr>
            </thead>
            <tbody>
                <?php foreach($usersList as $u): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($u['username']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><span class="badge bg-info bg-opacity-50"><?php echo $u['role']; ?></span></td>
                    <td>
                        <?php if($u['role'] != 'admin'): ?>
                        <a href="?delete_user=<?php echo $u['id']; ?>" class="btn btn-danger btn-sm btn-glow" onclick="return confirm('⚠️ Delete this user permanently?');">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                        <?php else: ?>
                        <span class="protected-badge"><i class="fas fa-shield-alt"></i> Protected</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================= COURSES SECTION ================= -->
<div id="courses" class="section">
    <h2 class="mb-4"><i class="fas fa-chalkboard me-2"></i>Manage Courses</h2>
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>ID</th><th>Title</th><th>Teacher</th><th>Action</th> </tr>
            </thead>
            <tbody>
                <?php foreach($coursesList as $c): ?>
                <tr>
                    <td><?php echo $c['id']; ?></td>
                    <td><i class="fas fa-book me-1"></i> <?php echo htmlspecialchars($c['title']); ?></td>
                    <td><i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($c['teacher']); ?></td>
                    <td>
                        <a href="?delete_course=<?php echo $c['id']; ?>" class="btn btn-danger btn-sm btn-glow" onclick="return confirm('Delete this course? All related data may be lost.');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
</div>
</div>

<script>
// Pass PHP variables to JavaScript correctly
const userCount = <?php echo json_encode($users); ?>;
const teacherCount = <?php echo json_encode($teachers); ?>;
const studentCount = <?php echo json_encode($students); ?>;
const courseCount = <?php echo json_encode($courses); ?>;

let chart;

// Live Date Update
function updateDate() {
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateElement = document.getElementById('liveDate');
    if(dateElement) {
        dateElement.innerText = now.toLocaleDateString(undefined, options);
    }
}

// Initialize chart to show real analtics of data 
function initChart() {
    const ctx = document.getElementById('dynamicChart').getContext('2d');
    
    chart = new Chart(ctx, {
        data: {
            labels: ['Users', 'Teachers', 'Students', 'Courses'],
            datasets: [
                {
                    type: 'bar',
                    label: 'Bar Data',
                    data: [userCount, teacherCount, studentCount, courseCount],
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.7)',
                        'rgba(102, 126, 234, 0.7)',
                        'rgba(102, 126, 234, 0.7)',
                        'rgba(102, 126, 234, 0.7)'
                    ],
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 1,
                    borderRadius: 8,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8,
                    animation: {
                        duration: 3000,
                        easing: 'easeOutQuart',
                        delay: (context) => context.dataIndex * 300
                    }
                },
                {
                    type: 'line',
                    label: 'Growth Line',
                    data: [userCount, teacherCount, studentCount, courseCount],
                    borderColor: '#FFD966',
                    backgroundColor: 'rgba(255, 217, 102, 0.1)',
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: '#FFD966',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 8,
                    tension: 0.4,
                    fill: true,
                    animation: {
                        duration: 3500,
                        easing: 'easeOutQuart',
                        delay: 500
                    }
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#FFD966',
                    bodyColor: '#fff',
                    borderColor: '#ffd966',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            let val = context.raw;
                            return `${label}: ${val}`;
                        }
                    }
                },
                legend: {
                    labels: {
                        color: 'white',
                        font: { size: 12, weight: 'bold' },
                        usePointStyle: true
                    },
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255,255,255,0.1)', lineWidth: 1 },
                    title: {
                        display: true,
                        text: 'Count',
                        color: '#cbd5e6'
                    },
                    ticks: { stepSize: 1, color: '#fff' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#ffecb3', font: { size: 12, weight: '500' } }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            },
            animation: {
                duration: 3000,
                easing: 'easeOutQuart'
            }
        }
    });
    
    // Add a small delay to ensure animation plays smoothly
    setTimeout(() => {
        if(chart) {
            chart.update();
        }
    }, 100);
}

// Section switching function
function showSection(section) {
    document.querySelectorAll('.section').forEach(div => {
        div.classList.remove('active');
    });
    document.getElementById(section).classList.add('active');
    
    // Update sidebar active state
    document.querySelectorAll('.sidebar a').forEach(link => {
        link.classList.remove('active');
    });
    
    // Find and highlight the active link
    const links = document.querySelectorAll('.sidebar a');
    links.forEach(link => {
        if(link.textContent.toLowerCase().includes(section.toLowerCase())) {
            link.classList.add('active');
        } else if(section === 'dashboard' && link.textContent.includes('Dashboard')) {
            link.classList.add('active');
        }
    });
    
    // Refresh chart when switching back to dashboard
    if(section === 'dashboard' && chart) {
        setTimeout(() => {
            chart.resize();
            chart.update({ duration: 800 });
        }, 150);
    }
}

// Initialize everything when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateDate();
    initChart();
    
    // Update date every minute
    setInterval(updateDate, 60000);
});
</script>

</body>
</html>