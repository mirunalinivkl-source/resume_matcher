<?php
include('../includes/auth_check.php');
include('../includes/db.php');
$page_title = 'Analysis Reports';

// Get filter parameters
$job_filter = isset($_GET['job']) ? intval($_GET['job']) : 0;
$score_filter = isset($_GET['score']) ? $_GET['score'] : 'all';

// Build query
$where = [];
if ($job_filter > 0) {
    $where[] = "ar.job_id = $job_filter";
}
if ($score_filter == 'excellent') {
    $where[] = "ar.match_score >= 80";
} elseif ($score_filter == 'good') {
    $where[] = "ar.match_score >= 50 AND ar.match_score < 80";
} elseif ($score_filter == 'average') {
    $where[] = "ar.match_score < 50";
}

$where_clause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$results = $conn->query("SELECT ar.*, j.title as job_title, j.department 
                         FROM analysis_results ar 
                         JOIN jobs j ON ar.job_id = j.id 
                         $where_clause
                         ORDER BY ar.report_date DESC");

// Get statistics
$total_candidates = $conn->query("SELECT COUNT(*) as count FROM analysis_results $where_clause")->fetch_assoc()['count'];
$avg_score = $conn->query("SELECT AVG(match_score) as avg FROM analysis_results $where_clause")->fetch_assoc()['avg'];
$excellent_count = $conn->query("SELECT COUNT(*) as count FROM analysis_results WHERE match_score >= 80 $where_clause")->fetch_assoc()['count'];

// Get all jobs for filter
$jobs = $conn->query("SELECT * FROM jobs ORDER BY title");
?>

<?php include('../includes/header.php'); ?>

<div class="card">
    <h3>Filter Reports</h3>
    <form method="GET" class="filter-form">
        <div class="form-row">
            <div class="form-group">
                <label for="job">Filter by Job</label>
                <select id="job" name="job">
                    <option value="0">All Jobs</option>
                    <?php while($job = $jobs->fetch_assoc()): ?>
                        <option value="<?php echo $job['id']; ?>" 
                                <?php echo $job_filter == $job['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($job['title']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="score">Filter by Score</label>
                <select id="score" name="score">
                    <option value="all" <?php echo $score_filter == 'all' ? 'selected' : ''; ?>>All Scores</option>
                    <option value="excellent" <?php echo $score_filter == 'excellent' ? 'selected' : ''; ?>>Excellent (80%+)</option>
                    <option value="good" <?php echo $score_filter == 'good' ? 'selected' : ''; ?>>Good (50-79%)</option>
                    <option value="average" <?php echo $score_filter == 'average' ? 'selected' : ''; ?>>Average (<50%)</option>
                </select>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                <a href="report.php" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="dashboard-cards">
    <div class="card stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <h3><?php echo $total_candidates; ?></h3>
            <p>Total Candidates</p>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-info">
            <h3><?php echo $avg_score ? round($avg_score, 1) . '%' : 'N/A'; ?></h3>
            <p>Average Score</p>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-info">
            <h3><?php echo $excellent_count; ?></h3>
            <p>Excellent Matches</p>
        </div>
    </div>
</div>

<div class="card">
    <h3>Match Score Distribution</h3>
    <canvas id="scoreChart" height="80"></canvas>
</div>

<div class="card">
    <div class="card-header">
        <h3>Detailed Analysis Report</h3>
        <button onclick="exportToCSV()" class="btn btn-secondary">Export to CSV</button>
    </div>
    <div class="table-container">
        <table id="reportTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Candidate Name</th>
                    <th>Job Title</th>
                    <th>Department</th>
                    <th>Match Score</th>
                    <th>Matched Skills</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php if($results->num_rows > 0): ?>
                    <?php while($result = $results->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($result['report_date'])); ?></td>
                            <td><?php echo htmlspecialchars($result['candidate_name']); ?></td>
                            <td><?php echo htmlspecialchars($result['job_title']); ?></td>
                            <td><?php echo htmlspecialchars($result['department']); ?></td>
                            <td>
                                <span class="score-badge score-<?php echo $result['match_score'] > 80 ? 'high' : ($result['match_score'] > 50 ? 'medium' : 'low'); ?>">
                                    <?php echo round($result['match_score'], 1); ?>%
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($result['matched_skills']); ?></td>
                            <td><?php echo htmlspecialchars($result['remarks']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No results found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../assets/js/dashboard.js"></script>

<?php include('../includes/footer.php'); ?>
