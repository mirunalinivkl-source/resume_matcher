<?php
/**
 * API Endpoint for Report Data
 * Returns JSON data for Chart.js visualization
 */

header('Content-Type: application/json');
include('../includes/auth_check.php');
include('../includes/db.php');

// Get filter parameters
$job_filter = isset($_GET['job']) ? intval($_GET['job']) : 0;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

// Build query
$where = "";
if ($job_filter > 0) {
    $where = "WHERE ar.job_id = $job_filter";
}

$sql = "SELECT 
            ar.candidate_name as name, 
            ar.match_score as score,
            ar.remarks,
            j.title as job_title
        FROM analysis_results ar 
        JOIN jobs j ON ar.job_id = j.id 
        $where
        ORDER BY ar.report_date DESC 
        LIMIT $limit";

$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = [
            'name' => $row['name'],
            'score' => floatval($row['score']),
            'remarks' => $row['remarks'],
            'job_title' => $row['job_title']
        ];
    }
}

echo json_encode($data);
?>
