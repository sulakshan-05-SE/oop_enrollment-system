<?php
/**
 * Teacher Model Class
 * Handles all teacher-related database operations
 */
class Teacher {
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
     * Get all teachers with their assigned courses
     * @return mysqli_result|false
     */
    public function getAll() {
        $sql = "SELECT t.*, GROUP_CONCAT(c.name SEPARATOR ', ') as course_names 
                FROM teachers t 
                LEFT JOIN courses c ON t.id = c.teacher_id 
                GROUP BY t.id 
                ORDER BY t.id DESC";
        return $this->conn->query($sql);
    }
    
    /**
     * Get teacher by ID
     * @param int $id
     * @return array|null
     */
    public function getById($id) {
        $id = intval($id);
        $sql = "SELECT * FROM teachers WHERE id = $id";
        $result = $this->conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * Add new teacher
     * @param array $data
     * @return bool
     */
    public function add($data) {
        $first_name = $this->db->escape($data['first_name']);
        $last_name = $this->db->escape($data['last_name']);
        $email = $this->db->escape($data['email']);
        $phone = $this->db->escape($data['phone']);
        
        $sql = "INSERT INTO teachers (first_name, last_name, email, phone) 
                VALUES ('$first_name', '$last_name', '$email', '$phone')";
        
        return $this->conn->query($sql);
    }
    
    /**
     * Update teacher
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $id = intval($id);
        $first_name = $this->db->escape($data['first_name']);
        $last_name = $this->db->escape($data['last_name']);
        $email = $this->db->escape($data['email']);
        $phone = $this->db->escape($data['phone']);
        
        $sql = "UPDATE teachers SET 
                first_name='$first_name', 
                last_name='$last_name', 
                email='$email', 
                phone='$phone' 
                WHERE id=$id";
        
        return $this->conn->query($sql);
    }
    
    /**
     * Delete teacher
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $id = intval($id);
        $sql = "DELETE FROM teachers WHERE id=$id";
        return $this->conn->query($sql);
    }
    
    /**
     * Check if teacher has assigned courses
     * @param int $id
     * @return int
     */
    public function getCourseCount($id) {
        $id = intval($id);
        $result = $this->conn->query("SELECT COUNT(*) as count FROM courses WHERE teacher_id=$id");
        if ($result) {
            return $result->fetch_assoc()['count'];
        }
        return 0;
    }
    
    /**
     * Get total count of teachers
     * @return int
     */
    public function getCount() {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM teachers");
        if ($result) {
            return $result->fetch_assoc()['count'];
        }
        return 0;
    }
    
    /**
     * Get teachers for dropdown
     * @return mysqli_result|false
     */
    public function getForDropdown() {
        $sql = "SELECT id, first_name, last_name FROM teachers ORDER BY first_name";
        return $this->conn->query($sql);
    }
}
?>