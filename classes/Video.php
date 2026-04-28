<?php
// File: classes/Video.php
class Video extends BaseModel {
    protected $table = 'videos';
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Ambil semua video
    public function getAll() {
        $result = $this->db->query("SELECT * FROM {$this->table} ORDER BY sort_order ASC, created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Ambil video aktif untuk ditampilkan
    public function getActiveVideo() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE is_active = 1 LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Ambil video by ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Deteksi platform dari URL
    public function detectPlatform($url) {
        $url = strtolower($url);
        
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            return 'youtube';
        } elseif (strpos($url, 'instagram.com') !== false) {
            return 'instagram';
        } elseif (strpos($url, 'facebook.com') !== false || strpos($url, 'fb.watch') !== false || strpos($url, 'fb.com') !== false) {
            return 'facebook';
        } elseif (strpos($url, 'tiktok.com') !== false) {
            return 'tiktok';
        } elseif (strpos($url, 'twitter.com') !== false || strpos($url, 'x.com') !== false) {
            return 'twitter';
        } elseif (strpos($url, 'vimeo.com') !== false) {
            return 'vimeo';
        } else {
            return 'other';
        }
    }
    
    // Ekstrak Facebook video ID dari URL
    public function extractFacebookId($url) {
        // Format: https://www.facebook.com/reel/34924292253882378
        if (preg_match('/facebook\.com\/reel\/(\d+)/', $url, $matches)) {
            return $matches[1];
        }
        // Format: https://www.facebook.com/watch?v=123456789
        if (preg_match('/watch\?v=(\d+)/', $url, $matches)) {
            return $matches[1];
        }
        // Format: https://fb.watch/xxxxx/
        if (preg_match('/fb\.watch\/([a-zA-Z0-9]+)/', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
    
    // Generate embed URL dari berbagai platform
    public function getEmbedUrl($url, $platform = null) {
        if (!$platform) {
            $platform = $this->detectPlatform($url);
        }
        
        switch ($platform) {
            case 'youtube':
                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $url, $matches);
                $video_id = isset($matches[1]) ? $matches[1] : '';
                return $video_id ? "https://www.youtube.com/embed/{$video_id}" : null;
                
            case 'instagram':
                if (preg_match('/instagram\.com\/reel\/([A-Za-z0-9_-]+)/', $url, $matches)) {
                    $code = $matches[1];
                    return "https://www.instagram.com/reel/{$code}/embed";
                }
                if (preg_match('/instagram\.com\/p\/([A-Za-z0-9_-]+)/', $url, $matches)) {
                    $code = $matches[1];
                    return "https://www.instagram.com/p/{$code}/embed";
                }
                return null;
                
            case 'facebook':
                $video_id = $this->extractFacebookId($url);
                if ($video_id) {
                    return "https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/reel/{$video_id}&show_text=0&mute=0";
                }
                return null;
                
            case 'tiktok':
                preg_match('/video\/(\d+)/', $url, $matches);
                $video_id = isset($matches[1]) ? $matches[1] : '';
                return $video_id ? "https://www.tiktok.com/embed/v2/{$video_id}" : null;
                
            default:
                return null;
        }
    }
    
    // Generate HTML embed code
    public function getEmbedCode($url, $width = '100%', $height = '500px') {
        $platform = $this->detectPlatform($url);
        
        switch ($platform) {
            case 'youtube':
                $video_id = $this->extractYoutubeId($url);
                if (!$video_id) {
                    return '<p class="text-red-500">Invalid YouTube URL</p>';
                }
                return '<iframe width="' . $width . '" height="' . $height . '" 
                        src="https://www.youtube.com/embed/' . $video_id . '?autoplay=1&mute=1&loop=1&playlist=' . $video_id . '&controls=1" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen></iframe>';
                        
            case 'instagram':
                $code = null;
                if (preg_match('/instagram\.com\/reel\/([A-Za-z0-9_-]+)/', $url, $matches)) {
                    $code = $matches[1];
                } elseif (preg_match('/instagram\.com\/p\/([A-Za-z0-9_-]+)/', $url, $matches)) {
                    $code = $matches[1];
                }
                if (!$code) {
                    return '<p class="text-red-500">Invalid Instagram URL</p>';
                }
                return '<div class="instagram-embed-wrapper" style="position: relative; width: 100%; padding-bottom: 100%; height: 0; overflow: hidden; border-radius: 12px;">
                            <iframe 
                                src="https://www.instagram.com/reel/' . $code . '/embed" 
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;"
                                frameborder="0"
                                allowfullscreen>
                            </iframe>
                        </div>';
                        
            case 'facebook':
                $video_id = $this->extractFacebookId($url);
                if (!$video_id) {
                    return '<p class="text-red-500">Invalid Facebook URL</p>';
                }
                
                return '<div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px; background: #000;">
                            <iframe 
                                src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/reel/' . $video_id . '&show_text=0&autoplay=1&mute=1&loop=1&controls=0&width=100%"
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;"
                                scrolling="no"
                                frameborder="0"
                                allowfullscreen="true"
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                            </iframe>
                        </div>';
                        
            case 'tiktok':
                preg_match('/video\/(\d+)/', $url, $matches);
                $video_id = isset($matches[1]) ? $matches[1] : '';
                if (!$video_id) {
                    return '<p class="text-red-500">Invalid TikTok URL</p>';
                }
                return '<div class="tiktok-embed-wrapper" style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px;">
                            <iframe 
                                src="https://www.tiktok.com/embed/v2/' . $video_id . '"
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>';
                        
            default:
                return '<div class="bg-gray-100 rounded-lg p-8 text-center">
                            <i class="fas fa-link text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">Video tidak dapat di-embed</p>
                            <a href="' . htmlspecialchars($url) . '" target="_blank" class="text-blue-500 hover:underline mt-2 inline-block">Buka di platform asli</a>
                        </div>';
        }
    }
    
    // Extract YouTube ID
    public function extractYoutubeId($url) {
        $patterns = [
            '/(?:youtube\.com\/watch\?v=)([^&]+)/',
            '/(?:youtu\.be\/)([^?]+)/',
            '/(?:youtube\.com\/embed\/)([^?]+)/'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }
        return null;
    }
    
    // Create video - PERBAIKAN UNTUK MYSQLI
    public function create($data) {
        $platform = $this->detectPlatform($data['video_url']);
        $embed_code = $this->getEmbedCode($data['video_url']);
        
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (title, description, platform, video_url, embed_code, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        
        // Bind parameter dengan mysqli
        $stmt->bind_param("sssss", 
            $data['title'],
            $data['description'],
            $platform,
            $data['video_url'],
            $embed_code
        );
        
        return $stmt->execute();
    }
    
    // Update video - PERBAIKAN UNTUK MYSQLI
    public function update($id, $data) {
        $platform = $this->detectPlatform($data['video_url']);
        $embed_code = $this->getEmbedCode($data['video_url']);
        
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET title = ?, description = ?, platform = ?, video_url = ?, embed_code = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        // Bind parameter dengan mysqli
        $stmt->bind_param("sssssi", 
            $data['title'],
            $data['description'],
            $platform,
            $data['video_url'],
            $embed_code,
            $id
        );
        
        return $stmt->execute();
    }
    
    // Set active video - PERBAIKAN UNTUK MYSQLI
    public function setActive($id) {
        // Reset semua video ke tidak aktif
        $stmt1 = $this->db->prepare("UPDATE {$this->table} SET is_active = 0");
        $stmt1->execute();
        $stmt1->close();
        
        // Set video yang dipilih menjadi aktif
        $stmt2 = $this->db->prepare("UPDATE {$this->table} SET is_active = 1 WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $result = $stmt2->execute();
        $stmt2->close();
        
        return $result;
    }
    
    // Delete video - PERBAIKAN UNTUK MYSQLI
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
}
?>