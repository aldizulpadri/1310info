<?php
class Settings extends BaseModel {
    public function __construct() {
        parent::__construct('settings');
    }
    
    public function getSetting($key) {
        $key = $this->db->escape($key);
        $sql = "SELECT value FROM {$this->table} WHERE setting_key = '$key'";
        $result = $this->db->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['value'];
        }
        
        return null;
    }
    
    public function setSetting($key, $value) {
        $key = $this->db->escape($key);
        $value = $this->db->escape($value);
        
        // Check if setting exists
        $existing = $this->getSetting($key);
        
        if ($existing !== null) {
            $sql = "UPDATE {$this->table} SET value = '$value', updated_at = NOW() WHERE setting_key = '$key'";
        } else {
            $sql = "INSERT INTO {$this->table} (setting_key, value, created_at) VALUES ('$key', '$value', NOW())";
        }
        
        return $this->db->query($sql);
    }
    
    public function getFeaturedImages() {
        $sql = "SELECT g.* FROM gallery g 
                INNER JOIN settings s ON g.id = s.value 
                WHERE s.setting_key LIKE 'featured_image_%' 
                ORDER BY s.setting_key";
        $result = $this->db->query($sql);
        
        $images = [];
        while ($row = $result->fetch_assoc()) {
            $images[] = $row;
        }
        
        return $images;
    }
}
?>