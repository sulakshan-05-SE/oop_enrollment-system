<?php
require_once '../config/Database.php';
require_once '../model/Enrollment.php';
require_once '../model/Student.php';
require_once '../model/Course.php';

// Initialize database and models
$database = new Database();
$enrollmentModel = new Enrollment($database);
$studentModel = new Student($database);
$courseModel = new Course($database);

$message = "";

// Handle Enroll using Stored Procedure
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'enroll') {
    $student_id = intval($_POST['student_id']);

    // Check if course_id is an array (multiple selection) or single value
    $course_ids = isset($_POST['course_id']) ? $_POST['course_id'] : [];
    if (!is_array($course_ids)) {
        $course_ids = [$course_ids];
    }

    // Enroll in multiple courses
    $result = $enrollmentModel->enrollMultiple($student_id, $course_ids);

    if ($result['success'] > 0 && $result['error'] == 0) {
        $message = "<div class='alert alert-success'>Student enrolled in " . $result['success'] . " course(s) successfully!</div>";
    } elseif ($result['success'] > 0 && $result['error'] > 0) {
        $message = "<div class='alert alert-warning'>Enrolled in " . $result['success'] . " course(s), but failed/already enrolled in " . $result['error'] . " course(s).</div>";
    } else {
        $message = "<div class='alert alert-warning'>No new enrollments made. Check if student is already enrolled.</div>";
    }
}

// Handle Unenroll
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $enrollmentModel->delete($id);
    header("Location: enrollments.php");
    exit;
}

// Fetch lists for dropdowns
$students_res = $studentModel->getForDropdown();
$courses_res = $courseModel->getForDropdown();

require_once 'includes/header.php';
?>

<div class="page-header">
    <h2 class="page-title">Enrollments & Reports</h2>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fas fa-print me-2"></i>Print Report
        </button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#enrollModal">
            <i class="fas fa-plus me-2"></i>Enroll Student
        </button>
    </div>
</div>

<?php echo $message; ?>

<div class="card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table-custom mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Course Name</th>
                    <th>Teacher</th>
                    <th>Enrollment Date</th>
                    <th class="text-end d-print-none">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $enrollmentModel->getAll();

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>#" . $row['id'] . "</td>";
                        echo "<td class='fw-bold'>" . htmlspecialchars($row['student_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['course_name']) . "</td>";
                        echo "<td><span class='badge bg-light text-dark border'>" . htmlspecialchars($row['teacher_name']) . "</span></td>";
                        echo "<td>" . date('M d, Y', strtotime($row['enrollment_date'])) . "</td>";
                        echo "<td class='text-end d-print-none'>
                                <a href='enrollments.php?delete=" . $row['id'] . "' class='btn btn-light btn-sm text-danger' onclick='return confirm(\"Unenroll this student?\")'><i class='fas fa-trash'></i></a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center py-4'>No enrollments found (Note: Courses without teachers are hidden due to Inner Join)</td></tr>";
                }

                // Free result to allow further queries if needed
                $enrollmentModel->freeResult();
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Enroll Modal -->
<div class="modal fade" id="enrollModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Enroll Student in Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="enrollments.php">
                    <input type="hidden" name="action" value="enroll">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select class="form-select" name="student_id" required>
                            <option value="">Select a student...</option>
                            <?php
                            if ($students_res && $students_res->num_rows > 0) {
                                while ($s = $students_res->fetch_assoc()) {
                                    echo "<option value='" . $s['id'] . "'>" . htmlspecialchars($s['name']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Courses (Hold Ctrl/Cmd to select multiple)</label>
                        <select class="form-select" name="course_id[]" multiple required style="height: 150px;">
                            <?php
                            if ($courses_res && $courses_res->num_rows > 0) {
                                while ($c = $courses_res->fetch_assoc()) {
                                    echo "<option value='" . $c['id'] . "'>" . htmlspecialchars($c['name']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Enroll</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>