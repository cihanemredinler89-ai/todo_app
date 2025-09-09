<?php
require_once 'models/GorevModel.php';

class GorevController {
    private $model;
    
    public function __construct() {
        $this->model = new GorevModel();
    }
    
    public function index() {
        // Sadece arama parametresini al
        $arama = isset($_GET['arama']) ? trim($_GET['arama']) : '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'ekle':
                        $this->gorevEkle();
                        break;
                    case 'guncelle':
                        $this->gorevGuncelle();
                        break;
                    case 'baslat':
                        $this->gorevBaslat();
                        break;
                    case 'tamamla':
                        $this->gorevTamamla();
                        break;
                    case 'sil':
                        $this->gorevSil();
                        break;
                }
            }
        }
        
        // Guncelleme icin gorev bilgilerini al
        $guncellenecekGorev = null;
        if (isset($_GET['guncelle']) && !empty($_GET['guncelle'])) {
            $guncellenecekGorev = $this->model->gorevGetirById($_GET['guncelle']);
        }
        
        $gorevler = $this->model->tumGorevleriGetir($arama);
        $alarmGorevler = $this->model->alarmZamaniGelenGorevler();
        $toplamSayi = $this->model->toplamGorevSayisi($arama);
        
        include 'views/gorev_view.php';
    }
    
    private function gorevEkle() {
        if (!empty($_POST['baslik'])) {
            $baslik = trim($_POST['baslik']);
            $aciklama = trim($_POST['aciklama']);
            
            $baslama_tarihi = !empty($_POST['baslama_tarihi']) ? $_POST['baslama_tarihi'] : null;
            $bitis_tarihi = !empty($_POST['bitis_tarihi']) ? $_POST['bitis_tarihi'] : null;
            $alarm_tarihi = !empty($_POST['alarm_tarihi']) ? $_POST['alarm_tarihi'] : null;
            
            $this->model->gorevEkle($baslik, $aciklama, $baslama_tarihi, $bitis_tarihi, $alarm_tarihi);
        }
        header('Location: index.php');
        exit;
    }
    
    private function gorevGuncelle() {
        if (!empty($_POST['ID']) && !empty($_POST['baslik'])) {
            $ID = $_POST['ID'];
            $baslik = trim($_POST['baslik']);
            $aciklama = trim($_POST['aciklama']);
            $durum = $_POST['durum'];
            
            $baslama_tarihi = !empty($_POST['baslama_tarihi']) ? $_POST['baslama_tarihi'] : null;
            $bitis_tarihi = !empty($_POST['bitis_tarihi']) ? $_POST['bitis_tarihi'] : null;
            $alarm_tarihi = !empty($_POST['alarm_tarihi']) ? $_POST['alarm_tarihi'] : null;
            
            $this->model->gorevGuncelle($ID, $baslik, $aciklama, $durum, $baslama_tarihi, $bitis_tarihi, $alarm_tarihi);
        }
        header('Location: index.php');
        exit;
    }
    
    private function gorevBaslat() {
        if (!empty($_POST['ID'])) {
            $this->model->gorevBaslat($_POST['ID']);
        }
        header('Location: index.php');
        exit;
    }
    
    private function gorevTamamla() {
        if (!empty($_POST['ID'])) {
            $this->model->gorevTamamla($_POST['ID']);
        }
        header('Location: index.php');
        exit;
    }
    
    private function gorevSil() {
        if (!empty($_POST['ID'])) {
            $this->model->gorevSil($_POST['ID']);
        }
        header('Location: index.php');
        exit;
    }
}
?>