<?php
/**
 * Course Model Class
 * Handles all course-related database operations
 */
class Course {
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
     * Get all courses with teacher information
     * @return mysqli_result|false
     */
    public function getAll() {
        $sql = "SELECT courses.*, CONCAT(teachers.first_name, ' ', teachers.last_name) as teacher_name 
                FROM courses 
                LEFT JOIN teachers ON courses.teacher_id = teachers.id 
                ORDER BY courses.id DESC";
        return $this->conn->query($sql);
    }
    
    /**
     * Get course by ID
     * @param int $id
     * @return array|null
     */
    public function getById($id) {
        $id = intval($id);
        $sql = "SELECT * FROM courses WHERE id = $id";
        $result = $this->conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * Add new course
     * @param array $data
     * @return bool
     */
    public function add($data) {
        $name = $this->db->escape($data['name']);
        $description = $this->db->escape($data['description']);
        $fees = floatval($data['fees']);
        $duration = $this->db->escape($data['duration']);
        $teacher_id = intval($data['teacher_id']);
        
        $sql = "INSERT INTO courses (name, description, fees, duration, teacher_id) 
                VALUES ('$name', '$description', '$fees', '$duration', $teacher_id)";
        
        return $this->conn->query($sql);
    }
    
    /**
     * Update course
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $id = intval($id);
        $name = $this->db->escape($data['name']);
        $description = $this->db->escape($data['description']);
        $fees = floatval($data['fees']);
        $duration = $this->db->escape($data['duration']);
        $teacher_id = intval($data['teacher_id']);
        
        $sql = "UPDATE courses SET 
                name='$name', 
                description='$description', 
                fees='$fees', 
                duration='$duration', 
                teacher_id=$teacher_id 
                WHERE id=$id";
        
        return $this->conn->query($sql);
    }
    
    /**
     * Delete course
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $id = intval($id);
        $sql = "DELETE FROM courses WHERE id=$id";
        return $this->conn->query($sql);
    }
    
    /**
     * Get total count of courses
     * @return int
     */
    public function getCount() {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM courses");
        if ($result) {
            return $result->fetch_assoc()['count'];
        }
        return 0;
    }
    
    /**
     * Get courses for dropdown
     * @return mysqli_result|false
     */
    public function getForDropdown() {
        $sql = "SELECT id, name FROM courses ORDER BY name";
        return $this->conn->query($sql);
    }
}
?>