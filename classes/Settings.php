<?php
// File: classes/Settings.php
class Settings extends BaseModel {
    protected $table = 'settings';
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Ambil semua setting
    public function getAll() {
        $result = $this->db->query("SELECT setting_key, setting_value FROM {$this->table}");
        $settings = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        }
        return $settings;
    }
    
    // Ambil satu setting
    public function get($key) {
        $stmt = $this->db->prepare("SELECT setting_value FROM {$this->table} WHERE setting_key = ?");
        if (!$stmt) return null;
        
        $stmt->bind_param("s", $key);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ? $row['setting_value'] : null;
    }
    
    // Update atau insert setting - dengan ON DUPLICATE KEY UPDATE
    public function set($key, $value) {
        // Gunakan INSERT ... ON DUPLICATE KEY UPDATE
        $sql = "INSERT INTO {$this->table} (setting_key, setting_value) VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)";
        
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            error_log("Settings set error prepare: " . $this->db->error);
            return false;
        }
        
        $stmt->bind_param("ss", $key, $value);
        $result = $stmt->execute();
        
        if (!$result) {
            error_log("Settings set error execute: " . $stmt->error);
        }
        
        return $result;
    }
    
    // Update multiple settings
    public function updateMultiple($settings) {
        $success = true;
        foreach ($settings as $key => $value) {
            if (!$this->set($key, $value)) {
                $success = false;
                error_log("Failed to save setting: $key");
            }
        }
        return $success;
    }
}
?>