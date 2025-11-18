<?php
include('../includes/auth_check.php');
include('../includes/db.php');
$page_title = 'Job Management';

// Handle job addition
if (isset($_POST['add_job'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $department = $conn->real_escape_string($_POST['department']);
    $required_skills = $conn->real_escape_string($_POST['required_skills']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $education = $conn->real_escape_string($_POST['education']);
    $description = $conn->real_escape_string($_POST['description']);
    
    $sql = "INSERT INTO jobs (title, department, required_skills, experience, education, description)
            VALUES ('$title','$department','$required_skills','$experience','$education','$description')";
    
    if ($conn->query($sql)) {
        $success_msg = "Job posted successfully!";
    } else {
        $error_msg = "Error posting job: " . $conn->error;
    }
}

// Handle job deletion
if (isset($_GET['delete'])) {
    $job_id = intval($_GET['delete']);
    $conn->query("DELETE FROM jobs WHERE id=$job_id");
    header('Location: job.php');
    exit();
}

// Get all jobs
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");

// Get specific job for viewing
$view_job = null;
if (isset($_GET['view'])) {
    $job_id = intval($_GET['view']);
    $view_job = $conn->query("SELECT * FROM jobs WHERE id=$job_id")->fetch_assoc();
}
?>

<?php include('../includes/header.php'); ?>

<?php if (isset($success_msg)): ?>
    <div class="alert alert-success"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-error"><?php echo $error_msg; ?></div>
<?php endif; ?>

<?php if ($view_job): ?>
    <div class="card">
        <div class="card-header">
            <h3>Job Details: <?php echo htmlspecialchars($view_job['title']); ?></h3>
            <a href="job.php" class="btn btn-secondary">Back to List</a>
        </div>
        <div class="job-details">
            <p><strong>Department:</strong> <?php echo htmlspecialchars($view_job['department']); ?></p>
            <p><strong>Required Skills:</strong> <?php echo htmlspecialchars($view_job['required_skills']); ?></p>
            <p><strong>Experience:</strong> <?php echo htmlspecialchars($view_job['experience']); ?></p>
            <p><strong>Education:</strong> <?php echo htmlspecialchars($view_job['education']); ?></p>
            <p><strong>Description:</strong></p>
            <p><?php echo nl2br(htmlspecialchars($view_job['description'])); ?></p>
            <p><strong>Posted:</strong> <?php echo date('F d, Y', strtotime($view_job['created_at'])); ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <h3>Add New Job</h3>
        <form method="POST" class="job-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="title">Job Title *</label>
                    <input type="text" id="title" name="title" placeholder="e.g., Senior Python Developer" required>
                </div>
                
                <div class="form-group">
                    <label for="department">Department</label>
                    <input type="text" id="department" name="department" placeholder="e.g., Engineering">
                </div>
            </div>
            
            <div class="form-group">
                <label for="required_skills">Required Skills (comma separated) *</label>
                <input type="text" id="required_skills" name="required_skills" 
                       placeholder="e.g., python, sql, html, css, javascript" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="experience">Experience Required</label>
                    <input type="text" id="experience" name="experience" placeholder="e.g., 2-5 years">
                </div>
                
                <div class="form-group">
                    <label for="education">Education</label>
                    <input type="text" id="education" name="education" placeholder="e.g., Bachelor's in Computer Science">
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Job Description</label>
                <textarea id="description" name="description" rows="5" 
                          placeholder="Detailed job description..."></textarea>
            </div>
            
            <button type="submit" name="add_job" class="btn btn-primary">Post Job</button>
        </form>
    </div>

    <div class="card">
        <h3>All Jobs</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Department</th>
                        <th>Required Skills</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($jobs->num_rows > 0): ?>
                        <?php while($job = $jobs->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $job['id']; ?></td>
                                <td><?php echo htmlspecialchars($job['title']); ?></td>
                                <td><?php echo htmlspecialchars($job['department']); ?></td>
                                <td><?php echo htmlspecialchars(substr($job['required_skills'], 0, 50)); ?>...</td>
                                <td><?php echo date('M d, Y', strtotime($job['created_at'])); ?></td>
                                <td>
                                    <a href="job.php?view=<?php echo $job['id']; ?>" class="btn btn-small btn-info">View</a>
                                    <a href="job.php?delete=<?php echo $job['id']; ?>" 
                                       class="btn btn-small btn-danger" 
                                       onclick="return confirm('Delete this job?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center">No jobs posted yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include('../includes/footer.php'); ?>
