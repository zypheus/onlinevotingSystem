<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and is a voter
if (!isLoggedIn() || isAdmin()) {
    redirect('../auth/login.php');
}

$page_title = 'Voter Dashboard';

// Get active elections for the voter
$active_elections = [];
$voted_elections = [];
$upcoming_elections = [];

try {
    // Get current date
    $current_date = date('Y-m-d H:i:s');
    
    // Get all elections
    $stmt = $pdo->query("
        SELECT e.*, 
               (SELECT COUNT(*) FROM votes v WHERE v.election_id = e.id AND v.voter_id = " . $_SESSION['user_id'] . ") as has_voted
        FROM elections e
        WHERE e.end_date >= '$current_date'
        ORDER BY e.start_date ASC
    ");
    $all_elections = $stmt->fetchAll();
    
    // Categorize elections
    foreach ($all_elections as $election) {
        if ($election['start_date'] > $current_date) {
            $upcoming_elections[] = $election;
        } else {
            if ($election['has_voted'] > 0) {
                $voted_elections[] = $election;
            } else {
                $active_elections[] = $election;
            }
        }
    }
    
    // Get voter's voting history
    $stmt = $pdo->prepare("
        SELECT e.title, e.end_date, v.voted_at 
        FROM votes v
        JOIN elections e ON v.election_id = e.id
        WHERE v.voter_id = ?
        ORDER BY v.voted_at DESC
        LIMIT 5
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $voting_history = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $_SESSION['error'] = 'Error: ' . $e->getMessage();
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Voter Dashboard</h1>
    </div>

    <!-- Welcome Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h6>
        </div>
        <div class="card-body">
            <p>Welcome to the Online Voting System. Here you can participate in active elections, view your voting history, and check results.</p>
            <p class="mb-0">Your vote is your voice. Exercise your right to vote in the ongoing elections.</p>
        </div>
    </div>

    <!-- Active Elections -->
    <?php if (!empty($active_elections)): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Active Elections</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($active_elections as $election): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-left-success h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="card-title text-success"><?php echo htmlspecialchars($election['title']); ?></h5>
                                        <span class="badge bg-success">Active</span>
                                    </div>
                                    <p class="card-text"><?php echo htmlspecialchars($election['description']); ?></p>
                                    <div class="small text-muted mb-3">
                                        <div>Starts: <?php echo date('M d, Y', strtotime($election['start_date'])); ?></div>
                                        <div>Ends: <?php echo date('M d, Y', strtotime($election['end_date'])); ?></div>
                                    </div>
                                    <a href="vote.php?election_id=<?php echo $election['id']; ?>" class="btn btn-success btn-block">
                                        <i class="fas fa-vote-yea"></i> Vote Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Upcoming Elections -->
    <?php if (!empty($upcoming_elections)): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Upcoming Elections</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Election Title</th>
                                <th>Starts On</th>
                                <th>Ends On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($upcoming_elections as $election): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($election['title']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($election['start_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($election['end_date'])); ?></td>
                                    <td><span class="badge bg-info">Upcoming</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Voting History -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Your Voting History</h6>
            <a href="history.php" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <?php if (!empty($voting_history)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Election</th>
                                <th>Date Voted</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($voting_history as $history): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($history['title']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($history['voted_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo (strtotime($history['end_date']) > time()) ? 'warning' : 'success'; ?>">
                                            <?php echo (strtotime($history['end_date']) > time()) ? 'In Progress' : 'Completed'; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted">You haven't voted in any elections yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
