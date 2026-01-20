<?php

/**
 * Enrollment Model Class
 * Handles all enrollment-related database operations
 */
class Enrollment
{
    private $db;
    private $conn;

    /**
     * Constructor
     * @param Database $database
     */
    public function __construct($database)
    {
        $this->db = $database;
        $this->conn = $database->getConnection();
    }

    /**
     * Get all enrollments using stored procedure or fallback query
     * @return mysqli_result|false
     */
    public function getAll()
    {
        // Try stored procedure first
        try {
            $result = $this->conn->query("CALL sp_get_enrollment_report()");
        } catch (Exception $e) {
            $result = false;
        }

        if (!$result) {
            // Fallback to direct query
            $sql = "SELECT e.id, CONCAT(s.first_name, ' ', s.last_name) as student_name, 
                    c.name as course_name, 
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name, 
                    e.enrollment_date 
                    FROM enrollments e
                    INNER JOIN students s ON e.student_id = s.id
                    INNER JOIN courses c ON e.course_id = c.id
                    INNER JOIN teachers t ON c.teacher_id = t.id
                    ORDER BY e.enrollment_date DESC";
            $result = $this->conn->query($sql);
        }

        return $result;
    }

    /**
     * Enroll student in course using stored procedure
     * @param int $student_id
     * @param int $course_id
     * @return bool
     */
    public function enroll($student_id, $course_id)
    {
        $student_id = intval($student_id);
        $course_id = intval($course_id);

        // Check if already enrolled
        if ($this->isEnrolled($student_id, $course_id)) {
            return false;
        }

        $sql = "CALL sp_enroll_student($student_id, $course_id)";

        try {
            return $this->conn->query($sql);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Check if student is already enrolled in course
     * @param int $student_id
     * @param int $course_id
     * @return bool
     */
    public function isEnrolled($student_id, $course_id)
    {
        $student_id = intval($student_id);
        $course_id = intval($course_id);

        $sql = "SELECT * FROM enrollments WHERE student_id=$student_id AND course_id=$course_id";
        $result = $this->conn->query($sql);

        return ($result && $result->num_rows > 0);
    }

    /**
     * Enroll student in multiple courses
     * @param int $student_id
     * @param array $course_ids
     * @return array ['success' => int, 'error' => int]
     */
    public function enrollMultiple($student_id, $course_ids)
    {
        $success_count = 0;
        $error_count = 0;

        foreach ($course_ids as $course_id) {
            $course_id = intval($course_id);
            if ($course_id <= 0) continue;

            if ($this->enroll($student_id, $course_id)) {
                $success_count++;
            } else {
                $error_count++;
            }
        }

        return ['success' => $success_count, 'error' => $error_count];
    }

    /**
     * Delete enrollment (unenroll)
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $id = intval($id);
        $sql = "DELETE FROM enrollments WHERE id=$id";
        return $this->conn->query($sql);
    }

    /**
     * Get total count of enrollments
     * @return int
     */
    public function getCount()
    {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM enrollments");
        if ($result) {
            return $result->fetch_assoc()['count'];
        }
        return 0;
    }

    /**
     * Free result set after stored procedure call
     * @return void
     */
    public function freeResult()
    {
        while ($this->conn->next_result()) {
            if ($res = $this->conn->store_result()) {
                $res->free();
            }
        }
    }
}
