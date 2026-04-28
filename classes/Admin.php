<?php
// File: classes/Admin.php
class Admin extends BaseModel {
    protected $table = 'admin_users';
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Ambil semua admin
    public function getAll() {
        $result = $this->db->query("SELECT id, username, email, full_name, role, is_active, last_login, created_at FROM {$this->table} ORDER BY created_at DESC");
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }
    
    // Ambil admin by ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id, username, email, full_name, role, is_active, last_login, created_at FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Cek username exist
    public function usernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE username = ? AND id != ?");
            $stmt->bind_param("si", $username, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE username = ?");
            $stmt->bind_param("s", $username);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    
    // Cek email exist
    public function emailExists($email, $excludeId = null) {
        if (empty($email)) return false;
        
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE email = ?");
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    
    // Create admin
    public function create($data) {
        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (username, password, email, full_name, role, is_active) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param("sssssi", 
            $data['username'],
            $hashedPassword,
            $data['email'],
            $data['full_name'],
            $data['role'],
            $data['is_active']
        );
        
        return $stmt->execute();
    }
    
    // Update admin
    public function update($id, $data) {
        // Jika password diisi, update dengan password baru
        if (!empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("
                UPDATE {$this->table} 
                SET username = ?, password = ?, email = ?, full_name = ?, role = ?, is_active = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->bind_param("sssssii", 
                $data['username'],
                $hashedPassword,
                $data['email'],
                $data['full_name'],
                $data['role'],
                $data['is_active'],
                $id
            );
        } else {
            // Update tanpa password
            $stmt = $this->db->prepare("
                UPDATE {$this->table} 
                SET username = ?, email = ?, full_name = ?, role = ?, is_active = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->bind_param("ssssii", 
                $data['username'],
                $data['email'],
                $data['full_name'],
                $data['role'],
                $data['is_active'],
                $id
            );
        }
        
        return $stmt->execute();
    }
    
    // Delete admin
    public function delete($id) {
        // Cek apakah ini super admin terakhir
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE role = 'super_admin' AND is_active = 1");
        $stmt->execute();
        $result = $stmt->get_result();
        $totalSuperAdmin = $result->fetch_assoc()['total'];
        
        $admin = $this->getById($id);
        if ($admin['role'] == 'super_admin' && $totalSuperAdmin <= 1) {
            return false; // Tidak boleh menghapus super admin terakhir
        }
        
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Update last login
    public function updateLastLogin($id, $ip = null) {
        $ip = $ip ?? $_SERVER['REMOTE_ADDR'];
        $stmt = $this->db->prepare("UPDATE {$this->table} SET last_login = NOW(), last_ip = ? WHERE id = ?");
        $stmt->bind_param("si", $ip, $id);
        return $stmt->execute();
    }
    
    // Authenticate user
    public function authenticate($username, $password) {
        $stmt = $this->db->prepare("SELECT id, username, password, role, is_active FROM {$this->table} WHERE username = ? AND is_active = 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        return false;
    }
    
    // Change password
    public function changePassword($id, $oldPassword, $newPassword) {
        // Get current password
        $stmt = $this->db->prepare("SELECT password FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        
        if ($admin && password_verify($oldPassword, $admin['password'])) {
            $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE {$this->table} SET password = ?, updated_at = NOW() WHERE id = ?");
            $stmt->bind_param("si", $newHashedPassword, $id);
            return $stmt->execute();
        }
        return false;
    }
}
?>