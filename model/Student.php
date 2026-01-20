<?php
/**
 * Student Model Class
 * Handles all student-related database operations
 */
class Student {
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
     * Get all students
     * @return mysqli_result|false
     */
    public function getAll() {
        $sql = "SELECT *, CONCAT(first_name, ' ', last_name) as full_name FROM students ORDER BY id DESC";
        return $this->conn->query($sql);
    }
    
    /**
     * Get student by ID
     * @param int $id
     * @return array|null
     */
    public function getById($id) {
        $id = intval($id);
        $sql = "SELECT * FROM students WHERE id = $id";
        $result = $this->conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * Add new student using stored procedure
     * @param array $data
     * @return bool
     */
    public function add($data) {
        $first_name = $this->db->escape($data['first_name']);
        $last_name = $this->db->escape($data['last_name']);
        $email = $this->db->escape($data['email']);
        $dob = $this->db->escape($data['dob']);
        $age = intval($data['age']);
        $address = $this->db->escape($data['address']);
        
        $sql = "CALL sp_add_student('$first_name', '$last_name', '$email', '$dob', $age, '$address')";
        
        try {
            return $this->conn->query($sql);
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Update student
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $id = intval($id);
        $first_name = $this->db->escape($data['first_name']);
        $last_name = $this->db->escape($data['last_name']);
        $email = $this->db->escape($data['email']);
        $dob = $this->db->escape($data['dob']);
        $age = intval($data['age']);
        $address = $this->db->escape($data['address']);
        
        $sql = "UPDATE students SET 
                first_name='$first_name', 
                last_name='$last_name', 
                email='$email', 
                dob='$dob', 
                age=$age, 
                address='$address' 
                WHERE id=$id";
        
        return $this->conn->query($sql);
    }
    
    /**
     * Delete student
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $id = intval($id);
        $sql = "DELETE FROM students WHERE id=$id";
        return $this->conn->query($sql);
    }
    
    /**
     * Get total count of students
     * @return int
     */
    public function getCount() {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM students");
        if ($result) {
            return $result->fetch_assoc()['count'];
        }
        return 0;
    }
    
    /**
     * Get students for dropdown
     * @return mysqli_result|false
     */
    public function getForDropdown() {
        $sql = "SELECT id, CONCAT(first_name, ' ', last_name) as name FROM students ORDER BY first_name";
        return $this->conn->query($sql);
    }
}
?>