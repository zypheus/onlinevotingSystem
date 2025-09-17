<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

$page_title = 'Admin Dashboard';

// Get counts for dashboard
$voters_count = 0;
$elections_count = 0;
$candidates_count = 0;
$votes_count = 0;

try {
    // Count voters
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM users WHERE role = "voter"');
    $voters_count = $stmt->fetch()['count'];
    
    // Count elections
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM elections');
    $elections_count = $stmt->fetch()['count'];
    
    // Count candidates
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM candidates');
    $candidates_count = $stmt->fetch()['count'];
    
    // Count votes
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM votes');
    $votes_count = $stmt->fetch()['count'];
    
    // Get recent elections
    $recent_elections = $pdo->query('SELECT * FROM elections ORDER BY created_at DESC LIMIT 5')->fetchAll();
    
} catch(PDOException $e) {
    $_SESSION['error'] = 'Error: ' . $e->getMessage();
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <a href="elections/create.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Create New Election
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <!-- Voters Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Voters</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $voters_count; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Elections Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Elections</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $elections_count; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Candidates Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Candidates</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $candidates_count; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Votes Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Votes Cast</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $votes_count; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Elections -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Recent Elections</h6>
            <a href="elections/" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_elections)): ?>
                            <tr>
                                <td colspan="5" class="text-center">No elections found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_elections as $election): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($election['title']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($election['start_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($election['end_date'])); ?></td>
                                    <td>
                                        <?php
                                        $now = new DateTime();
                                        $start_date = new DateTime($election['start_date']);
                                        $end_date = new DateTime($election['end_date']);
                                        
                                        if ($now < $start_date) {
                                            echo '<span class="badge bg-warning">Upcoming</span>';
                                        } elseif ($now > $end_date) {
                                            echo '<span class="badge bg-secondary">Completed</span>';
                                        } else {
                                            echo '<span class="badge bg-success">Active</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="elections/view.php?id=<?php echo $election['id']; ?>" class="btn btn-sm btn-info">View</a>
                                        <a href="elections/edit.php?id=<?php echo $election['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="elections/delete.php?id=<?php echo $election['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this election? This action cannot be undone.');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
