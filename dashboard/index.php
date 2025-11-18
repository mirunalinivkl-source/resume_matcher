<?php
include('../includes/auth_check.php');
include('../includes/db.php');
$page_title = 'Dashboard';

// Get statistics
$total_jobs = $conn->query("SELECT COUNT(*) as count FROM jobs")->fetch_assoc()['count'];
$total_resumes = $conn->query("SELECT COUNT(*) as count FROM resumes")->fetch_assoc()['count'];
$total_analysis = $conn->query("SELECT COUNT(*) as count FROM analysis_results")->fetch_assoc()['count'];
$avg_score = $conn->query("SELECT AVG(match_score) as avg FROM analysis_results")->fetch_assoc()['avg'];

// Get recent jobs
$recent_jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC LIMIT 5");

// Get recent analysis
$recent_analysis = $conn->query("SELECT ar.*, j.title as job_title FROM analysis_results ar 
                                 JOIN jobs j ON ar.job_id = j.id 
                                 ORDER BY ar.report_date DESC LIMIT 5");
?>

<?php include('../includes/header.php'); ?>

<div class="dashboard-cards">
    <div class="card stat-card">
        <div class="stat-icon">💼</div>
        <div class="stat-info">
            <h3><?php echo $total_jobs; ?></h3>
            <p>Total Jobs</p>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon">📄</div>
        <div class="stat-info">
            <h3><?php echo $total_resumes; ?></h3>
            <p>Resumes Uploaded</p>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-info">
            <h3><?php echo $total_analysis; ?></h3>
            <p>Analyses Completed</p>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-info">
            <h3><?php echo $avg_score ? round($avg_score, 1) . '%' : 'N/A'; ?></h3>
            <p>Average Match Score</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <h3>Recent Jobs</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Department</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($recent_jobs->num_rows > 0): ?>
                        <?php while($job = $recent_jobs->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($job['title']); ?></td>
                                <td><?php echo htmlspecialchars($job['department']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($job['created_at'])); ?></td>
                                <td><a href="job.php?view=<?php echo $job['id']; ?>" class="btn btn-small btn-info">View</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No jobs posted yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card">
        <h3>Recent Analysis Results</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Candidate</th>
                        <th>Job</th>
                        <th>Score</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($recent_analysis->num_rows > 0): ?>
                        <?php while($result = $recent_analysis->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($result['candidate_name']); ?></td>
                                <td><?php echo htmlspecialchars($result['job_title']); ?></td>
                                <td><span class="score-badge score-<?php echo $result['match_score'] > 80 ? 'high' : ($result['match_score'] > 50 ? 'medium' : 'low'); ?>">
                                    <?php echo round($result['match_score'], 1); ?>%
                                </span></td>
                                <td><?php echo htmlspecialchars($result['remarks']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No analysis results yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
