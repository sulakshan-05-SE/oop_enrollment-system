<?php
/**
 * Report Model Class
 * Handles all report generation operations
 */
class Report {
    private $db;
    private $conn;
    
    /**
     * Constructor
     * @param Database $database
     */
    public function __construct($database) {
        $this->db = $database;
        $this->conn = $database->getConnection();
    }
    
    /**
     * Get all enrollments report
     * @return mysqli_result|false
     */
    public function getAllEnrollments() {
        $sql = "SELECT e.id, CONCAT(s.first_name, ' ', s.last_name) as student_name, 
                c.name as course_name, 
                CONCAT(t.first_name, ' ', t.last_name) as teacher_name, 
                e.enrollment_date 
                FROM enrollments e
                JOIN students s ON e.student_id = s.id
                JOIN courses c ON e.course_id = c.id
                LEFT JOIN teachers t ON c.teacher_id = t.id
                ORDER BY e.enrollment_date DESC";
        return $this->conn->query($sql);
    }
    
    /**
     * Get course class list (students enrolled in a course)
     * @param int $course_id
     * @return mysqli_result|false
     */
    public function getCourseClassList($course_id) {
        $course_id = intval($course_id);
        $sql = "SELECT s.id, CONCAT(s.first_name, ' ', s.last_name) as student_name, 
                s.email, e.enrollment_date 
                FROM enrollments e 
                JOIN students s ON e.student_id = s.id 
                WHERE e.course_id = $course_id
                ORDER BY s.first_name";
        return $this->conn->query($sql);
    }
    
    /**
     * Get student transcript (courses enrolled by student)
     * @param int $student_id
     * @return mysqli_result|false
     */
    public function getStudentTranscript($student_id) {
        $student_id = intval($student_id);
        $sql = "SELECT c.id, c.name as course_name, c.fees, c.duration, 
                CONCAT(t.first_name, ' ', t.last_name) as teacher_name, 
                e.enrollment_date 
                FROM enrollments e 
                JOIN courses c ON e.course_id = c.id 
                LEFT JOIN teachers t ON c.teacher_id = t.id 
                WHERE e.student_id = $student_id
                ORDER BY e.enrollment_date DESC";
        return $this->conn->query($sql);
    }
    
    /**
     * Get teacher workload (courses and student count)
     * @param int $teacher_id
     * @return mysqli_result|false
     */
    public function getTeacherWorkload($teacher_id) {
        $teacher_id = intval($teacher_id);
        $sql = "SELECT c.id, c.name as course_name, c.duration, 
                COUNT(e.id) as student_count 
                FROM courses c 
                LEFT JOIN enrollments e ON c.id = e.course_id 
                WHERE c.teacher_id = $teacher_id 
                GROUP BY c.id
                ORDER BY c.name";
        return $this->conn->query($sql);
    }
    
    /**
     * Get course info by ID
     * @param int $course_id
     * @return array|null
     */
    public function getCourseInfo($course_id) {
        $course_id = intval($course_id);
        $sql = "SELECT * FROM courses WHERE id=$course_id";
        $result = $this->conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * Get student info by ID
     * @param int $student_id
     * @return array|null
     */
    public function getStudentInfo($student_id) {
        $student_id = intval($student_id);
        $sql = "SELECT CONCAT(first_name, ' ', last_name) as name FROM students WHERE id=$student_id";
        $result = $this->conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * Get teacher info by ID
     * @param int $teacher_id
     * @return array|null
     */
    public function getTeacherInfo($teacher_id) {
        $teacher_id = intval($teacher_id);
        $sql = "SELECT CONCAT(first_name, ' ', last_name) as name FROM teachers WHERE id=$teacher_id";
        $result = $this->conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
}
?>