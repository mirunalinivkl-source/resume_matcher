<?php
include('../includes/auth_check.php');
include('../includes/db.php');
$page_title = 'Resume Analysis';

// Handle resume upload and analysis
if (isset($_POST['analyze'])) {
    $job_id = intval($_POST['job_id']);
    $targetDir = "../assets/uploads/";
    
    // Get job details
    $job_result = $conn->query("SELECT * FROM jobs WHERE id=$job_id");
    $job = $job_result->fetch_assoc();
    
    $upload_count = 0;
    $analysis_results = [];
    
    if (!empty($_FILES['resumes']['name'][0])) {
        foreach($_FILES['resumes']['tmp_name'] as $key => $tmp) {
            $fileName = basename($_FILES['resumes']['name'][$key]);
            $filePath = $targetDir . time() . '_' . $fileName;
            
            if (move_uploaded_file($tmp, $filePath)) {
                // Insert resume record
                $conn->query("INSERT INTO resumes (job_id, file_path) VALUES ('$job_id','$filePath')");
                $resume_id = $conn->insert_id;
                $upload_count++;
                
                // Call Python script for analysis
                $python_path = "python"; // or full path: "C:\\Python39\\python.exe"
                $script_path = "../python/resume_analyzer.py";
                $command = "$python_path \"$script_path\" \"$filePath\" $job_id 2>&1";
                
                $output = shell_exec($command);
                
                // Parse JSON output from Python
                $analysis_data = json_decode($output, true);
                
                if ($analysis_data) {
                    $candidate_name = $conn->real_escape_string($analysis_data['candidate_name']);
                    $match_score = floatval($analysis_data['match_score']);
                    $matched_skills = $conn->real_escape_string($analysis_data['matched_skills']);
                    $remarks = $conn->real_escape_string($analysis_data['remarks']);
                    
                    // Insert analysis result
                    $sql = "INSERT INTO analysis_results (job_id, resume_id, candidate_name, match_score, matched_skills, remarks) 
                            VALUES ($job_id, $resume_id, '$candidate_name', $match_score, '$matched_skills', '$remarks')";
                    $conn->query($sql);
                    
                    $analysis_results[] = $analysis_data;
                } else {
                    $error_msg = "Python script error: " . $output;
                }
            }
        }
        
        if ($upload_count > 0) {
            $success_msg = "$upload_count resume(s) uploaded and analyzed successfully!";
        }
    } else {
        $error_msg = "Please select at least one resume file.";
    }
}

// Get all jobs for dropdown
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");

// Get recent analysis results
$recent_results = $conn->query("SELECT ar.*, j.title as job_title FROM analysis_results ar 
                                JOIN jobs j ON ar.job_id = j.id 
                                ORDER BY ar.report_date DESC LIMIT 10");
?>

<?php include('../includes/header.php'); ?>

<?php if (isset($success_msg)): ?>
    <div class="alert alert-success"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-error"><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="card">
    <h3>Upload Resumes for Analysis</h3>
    <form method="POST" enctype="multipart/form-data" class="analysis-form">
        <div class="form-group">
            <label for="job_id">Select Job *</label>
            <select id="job_id" name="job_id" required>
                <option value="">-- Choose a job --</option>
                <?php
                if($jobs->num_rows > 0) {
                    while($job = $jobs->fetch_assoc()) {
                        echo "<option value='{$job['id']}'>{$job['title']} - {$job['department']}</option>";
                    }
                } else {
                    echo "<option value='' disabled>No jobs available. Please add a job first.</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="resumes">Upload Resume Files (PDF, DOC, DOCX, TXT) *</label>
            <input type="file" id="resumes" name="resumes[]" multiple required 
                   accept=".pdf,.doc,.docx,.txt">
            <small>You can select multiple files at once</small>
        </div>
        
        <button type="submit" name="analyze" class="btn btn-primary">
            🔍 Analyze Resumes
        </button>
    </form>
</div>

<?php if (isset($analysis_results) && count($analysis_results) > 0): ?>
    <div class="card">
        <h3>Analysis Results (Current Upload)</h3>
        <div class="results-grid">
            <?php foreach($analysis_results as $result): ?>
                <div class="result-card">
                    <h4><?php echo htmlspecialchars($result['candidate_name']); ?></h4>
                    <div class="score-circle score-<?php echo $result['match_score'] > 80 ? 'high' : ($result['match_score'] > 50 ? 'medium' : 'low'); ?>">
                        <?php echo round($result['match_score'], 1); ?>%
                    </div>
                    <p><strong>Matched Skills:</strong> <?php echo htmlspecialchars($result['matched_skills']); ?></p>
                    <p><strong>Remarks:</strong> <span class="remarks"><?php echo htmlspecialchars($result['remarks']); ?></span></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Recent Analysis History</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Candidate</th>
                    <th>Job Title</th>
                    <th>Match Score</th>
                    <th>Matched Skills</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php if($recent_results->num_rows > 0): ?>
                    <?php while($result = $recent_results->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y H:i', strtotime($result['report_date'])); ?></td>
                            <td><?php echo htmlspecialchars($result['candidate_name']); ?></td>
                            <td><?php echo htmlspecialchars($result['job_title']); ?></td>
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
                    <tr><td colspan="6" class="text-center">No analysis results yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
