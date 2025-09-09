<?php
require_once 'config/database.php';

class GorevModel {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function tumGorevleriGetir($arama = '') {
        $query = "SELECT * FROM gorevler WHERE 1=1";
        $params = array();
        
        if (!empty($arama)) {
            $query .= " AND (baslik LIKE :arama OR aciklama LIKE :arama)";
            $params[':arama'] = '%' . $arama . '%';
        }
        
        $query .= " ORDER BY 
                 CASE 
                    WHEN alarm_tarihi IS NOT NULL AND alarm_tarihi <= NOW() THEN 1
                    ELSE 2 
                 END, 
                 olusturma_tarihi DESC";
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function gorevEkle($baslik, $aciklama, $baslama_tarihi = null, $bitis_tarihi = null, $alarm_tarihi = null) {
        $query = "INSERT INTO gorevler (baslik, aciklama, baslama_tarihi, bitis_tarihi, alarm_tarihi) 
                  VALUES (:baslik, :aciklama, :baslama_tarihi, :bitis_tarihi, :alarm_tarihi)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':baslik', $baslik);
        $stmt->bindParam(':aciklama', $aciklama);
        $stmt->bindParam(':baslama_tarihi', $baslama_tarihi);
        $stmt->bindParam(':bitis_tarihi', $bitis_tarihi);
        $stmt->bindParam(':alarm_tarihi', $alarm_tarihi);
        return $stmt->execute();
    }
    
    public function gorevBaslat($ID) {
        $query = "UPDATE gorevler SET durum = 'baslandi' WHERE ID = :ID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ID', $ID);
        return $stmt->execute();
    }
    
    public function gorevTamamla($ID) {
        $query = "UPDATE gorevler SET durum = 'tamamlandi' WHERE ID = :ID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ID', $ID);
        return $stmt->execute();
    }
    
    public function gorevSil($ID) {
        $query = "DELETE FROM gorevler WHERE ID = :ID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ID', $ID);
        return $stmt->execute();
    }
    
    public function gorevGetirById($ID) {
        $query = "SELECT * FROM gorevler WHERE ID = :ID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ID', $ID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function gorevGuncelle($ID, $baslik, $aciklama, $durum, $baslama_tarihi = null, $bitis_tarihi = null, $alarm_tarihi = null) {
        $query = "UPDATE gorevler SET 
                  baslik = :baslik, 
                  aciklama = :aciklama, 
                  durum = :durum,
                  baslama_tarihi = :baslama_tarihi,
                  bitis_tarihi = :bitis_tarihi,
                  alarm_tarihi = :alarm_tarihi
                  WHERE ID = :ID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ID', $ID);
        $stmt->bindParam(':baslik', $baslik);
        $stmt->bindParam(':aciklama', $aciklama);
        $stmt->bindParam(':durum', $durum);
        $stmt->bindParam(':baslama_tarihi', $baslama_tarihi);
        $stmt->bindParam(':bitis_tarihi', $bitis_tarihi);
        $stmt->bindParam(':alarm_tarihi', $alarm_tarihi);
        return $stmt->execute();
    }
    
    public function alarmZamaniGelenGorevler() {
        $query = "SELECT * FROM gorevler 
                  WHERE alarm_tarihi IS NOT NULL 
                  AND alarm_tarihi <= NOW() 
                  AND durum != 'tamamlandi'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function toplamGorevSayisi($arama = '') {
        $query = "SELECT COUNT(*) as toplam FROM gorevler WHERE 1=1";
        $params = array();
        
        if (!empty($arama)) {
            $query .= " AND (baslik LIKE :arama OR aciklama LIKE :arama)";
            $params[':arama'] = '%' . $arama . '%';
        }
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['toplam'];
    }
}
?>