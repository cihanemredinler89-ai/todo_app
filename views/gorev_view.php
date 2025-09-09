<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gorev Listesi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin: 3px;
        }
        
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        
        .btn-warning {
            background-color: #ffc107;
            color: black;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.8;
        }
        
        .gorev-item {
            border: 2px solid #ddd;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            background: #f9f9f9;
            position: relative;
        }
        
        .gorev-item.beklemede {
            border-color: #ffc107;
            background: #fff9e6;
        }
        
        .gorev-item.baslandi {
            border-color: #007bff;
            background: #e6f3ff;
        }
        
        .gorev-item.tamamlandi {
            border-color: #28a745;
            background: #e6ffe6;
            opacity: 0.8;
        }
        
        .gorev-item.alarm-aktif {
            border-color: #dc3545;
            background: #ffe6e6;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
        
        .gorev-baslik {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 8px;
        }
        
        .gorev-aciklama {
            color: #666;
            margin-bottom: 10px;
        }
        
        .gorev-durum {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .durum-beklemede {
            background: #fff3cd;
            color: #856404;
        }
        
        .durum-baslandi {
            background: #cce5ff;
            color: #004085;
        }
        
        .durum-tamamlandi {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .gorev-tarihler {
            font-size: 13px;
            color: #555;
            margin-bottom: 10px;
        }
        
        .tarih-item {
            margin-bottom: 3px;
        }
        
        .alarm-uyari {
            color: #dc3545;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .alarm-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 1000;
            animation: slideIn 0.5s ease-in-out;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }
        
        .alarm-ses {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gorev Listesi</h1>
        
        <!-- Alarm Bildirimleri -->
        <?php if (!empty($alarmGorevler)): ?>
            <?php foreach ($alarmGorevler as $alarmGorev): ?>
                <div class="alarm-notification" id="alarm-<?php echo $alarmGorev['ID']; ?>">
                    <strong>ALARM!</strong><br>
                    <?php echo htmlspecialchars($alarmGorev['baslik']); ?>
                    <button onclick="closeAlarm(<?php echo $alarmGorev['ID']; ?>)" style="float: right; background: none; border: none; color: white; font-size: 16px; cursor: pointer;">&times;</button>
                </div>
            <?php endforeach; ?>
            <audio class="alarm-ses" autoplay loop>
                <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmMcBjiR1/LNeSsFJHfH8N2QQAoUXrTp66hVFApGn+Dvwn0vBSJ5yO/Zd0oLFlu06uqrYB0IOm284MWMNQkSgM7y2Ig3CBhot+3nq2EOCS6Z1/LMeSwFJnPI8N2SQw0QYLHo66NSFAg+ltry0n8xBSF6x+/bdUgPEVG47OqrYh0IOm284MWNNAoSes5MjkaSIgQFgsvy2Ig3CBhqs+3nq2ANCSmc1/LMeSwFJnPI8NuSQwwRXbPp66JSFAc9ltryy3psAA=="/>
            </audio>
        <?php endif; ?>
        
        <!-- Basit Arama -->
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Gorev Ara:</label>
            <input type="text" id="aramaInput" placeholder="Gorev baslik veya aciklama ara..." 
                   value="<?php echo htmlspecialchars($arama); ?>"
                   style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 14px;">
            
            <div style="margin-top: 8px; font-size: 14px; color: #666;">
                <strong>Toplam <?php echo $toplamSayi; ?> gorev bulundu</strong>
                <?php if (!empty($arama)): ?>
                    - "<?php echo htmlspecialchars($arama); ?>" icin sonuclar
                    <a href="index.php" style="margin-left: 10px; color: #007bff; text-decoration: none;">[Temizle]</a>
                <?php endif; ?>
            </div>
        </div>
        <!-- Yeni Gorev Ekleme / Guncelleme Formu -->
        <div style="background: <?php echo isset($guncellenecekGorev) ? '#fff3cd' : '#ffffff'; ?>; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 2px solid <?php echo isset($guncellenecekGorev) ? '#ffc107' : '#ddd'; ?>;">
            <h3><?php echo isset($guncellenecekGorev) ? 'Gorev Guncelle' : 'Yeni Gorev Ekle'; ?></h3>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo isset($guncellenecekGorev) ? 'guncelle' : 'ekle'; ?>">
                <?php if (isset($guncellenecekGorev)): ?>
                    <input type="hidden" name="ID" value="<?php echo $guncellenecekGorev['ID']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Gorev Basligi:</label>
                    <input type="text" name="baslik" placeholder="Gorev basligini yazin..." 
                           value="<?php echo isset($guncellenecekGorev) ? htmlspecialchars($guncellenecekGorev['baslik']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Gorev Aciklamasi:</label>
                    <textarea name="aciklama" rows="2" placeholder="Gorev aciklamasini yazin (opsiyonel)"><?php echo isset($guncellenecekGorev) ? htmlspecialchars($guncellenecekGorev['aciklama']) : ''; ?></textarea>
                </div>
                
                <?php if (isset($guncellenecekGorev)): ?>
                    <div class="form-group">
                        <label>Gorev Durumu:</label>
                        <select name="durum" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px;">
                            <option value="beklemede" <?php echo $guncellenecekGorev['durum'] === 'beklemede' ? 'selected' : ''; ?>>Beklemede</option>
                            <option value="baslandi" <?php echo $guncellenecekGorev['durum'] === 'baslandi' ? 'selected' : ''; ?>>Baslandi</option>
                            <option value="tamamlandi" <?php echo $guncellenecekGorev['durum'] === 'tamamlandi' ? 'selected' : ''; ?>>Tamamlandi</option>
                        </select>
                    </div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Baslama Tarihi:</label>
                        <input type="datetime-local" name="baslama_tarihi" 
                               value="<?php echo isset($guncellenecekGorev) && $guncellenecekGorev['baslama_tarihi'] ? date('Y-m-d\TH:i', strtotime($guncellenecekGorev['baslama_tarihi'])) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Bitis Tarihi:</label>
                        <input type="datetime-local" name="bitis_tarihi"
                               value="<?php echo isset($guncellenecekGorev) && $guncellenecekGorev['bitis_tarihi'] ? date('Y-m-d\TH:i', strtotime($guncellenecekGorev['bitis_tarihi'])) : ''; ?>">
                    </div>
                </div>
                
                
                
                <button type="submit" class="btn btn-primary">
                    <?php echo isset($guncellenecekGorev) ? 'Guncelle' : 'Gorev Ekle'; ?>
                </button>
                
                <?php if (isset($guncellenecekGorev)): ?>
                    <a href="index.php" class="btn" style="background: #6c757d; color: white; text-decoration: none;">Iptal</a>
                <?php endif; ?>
            </form>
        </div>
        
        <hr style="margin: 30px 0;">
        
        <!-- Gorevler Listesi -->
        <?php if (empty($gorevler)): ?>
            <p style="text-align: center; color: #666; padding: 20px;">
                Henuz hic gorev eklenmedi. Yukaridan ilk gorevinizi ekleyin!
            </p>
        <?php else: ?>
            <?php foreach ($gorevler as $gorev): ?>
                <?php 
                $alarmAktif = false;
                if (!empty($gorev['alarm_tarihi']) && strtotime($gorev['alarm_tarihi']) <= time() && $gorev['durum'] != 'tamamlandi') {
                    $alarmAktif = true;
                }
                ?>
                <div class="gorev-item <?php echo $gorev['durum']; ?> <?php echo $alarmAktif ? 'alarm-aktif' : ''; ?>">
                    <div class="gorev-baslik"><?php echo htmlspecialchars($gorev['baslik']); ?></div>
                    
                    <?php if (!empty($gorev['aciklama'])): ?>
                        <div class="gorev-aciklama"><?php echo htmlspecialchars($gorev['aciklama']); ?></div>
                    <?php endif; ?>
                    
                    <div class="gorev-durum durum-<?php echo $gorev['durum']; ?>">
                        <?php 
                        switch($gorev['durum']) {
                            case 'beklemede': echo 'Beklemede'; break;
                            case 'baslandi': echo 'Baslandi'; break;
                            case 'tamamlandi': echo 'Tamamlandi'; break;
                        }
                        ?>
                    </div>
                    
                    <?php if ($alarmAktif): ?>
                        <div class="alarm-uyari">🔔 ALARM ZAMANI!</div>
                    <?php endif; ?>
                    
                    <div class="gorev-tarihler">
                        <div class="tarih-item">
                            <strong>Olusturma:</strong> <?php echo date('d.m.Y H:i', strtotime($gorev['olusturma_tarihi'])); ?>
                        </div>
                        <?php if (!empty($gorev['baslama_tarihi'])): ?>
                            <div class="tarih-item">
                                <strong>Baslama:</strong> <?php echo date('d.m.Y H:i', strtotime($gorev['baslama_tarihi'])); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($gorev['bitis_tarihi'])): ?>
                            <div class="tarih-item">
                                <strong>Bitis:</strong> <?php echo date('d.m.Y H:i', strtotime($gorev['bitis_tarihi'])); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($gorev['alarm_tarihi'])): ?>
                            <div class="tarih-item">
                                <strong>Alarm:</strong> <?php echo date('d.m.Y H:i', strtotime($gorev['alarm_tarihi'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <?php if ($gorev['durum'] === 'beklemede'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="baslat">
                                <input type="hidden" name="ID" value="<?php echo $gorev['ID']; ?>">
                                <button type="submit" class="btn btn-warning">Baslat</button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($gorev['durum'] !== 'tamamlandi'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="tamamla">
                                <input type="hidden" name="ID" value="<?php echo $gorev['ID']; ?>">
                                <button type="submit" class="btn btn-success">Tamamla</button>
                            </form>
                        <?php endif; ?>
                        
                        <a href="?guncelle=<?php echo $gorev['ID']; ?>" class="btn" style="background: #17a2b8; color: white; text-decoration: none;">Guncelle</a>
                        
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="sil">
                            <input type="hidden" name="ID" value="<?php echo $gorev['ID']; ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Bu gorevi silmek istediginizden emin misiniz?')">Sil</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <script>
        function closeAlarm(id) {
            document.getElementById('alarm-' + id).style.display = 'none';
        }
        
        // Otomatik arama
        document.getElementById('aramaInput').addEventListener('input', function() {
            var aramaMetni = this.value;
            var url = new URL(window.location);
            
            if (aramaMetni.length > 0) {
                url.searchParams.set('arama', aramaMetni);
            } else {
                url.searchParams.delete('arama');
            }
            
            // 500ms bekle sonra ara (hizli yazmayi beklemek icin)
            clearTimeout(window.aramaTimeout);
            window.aramaTimeout = setTimeout(function() {
                window.location.href = url.toString();
            }, 500);
        });
        
        // Her 30 saniyede bir sayfa yenileme (alarm kontrolu icin)
        setInterval(function() {
            location.reload();
        }, 30000);
        
        // Alarm sesi
        <?php if (!empty($alarmGorevler)): ?>
            // Basit alarm sesi olustur
            function playAlarmSound() {
                var context = new (window.AudioContext || window.webkitAudioContext)();
                var oscillator = context.createOscillator();
                var gainNode = context.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(context.destination);
                
                oscillator.frequency.value = 800;
                gainNode.gain.setValueAtTime(0, context.currentTime);
                gainNode.gain.linearRampToValueAtTime(1, context.currentTime + 0.01);
                gainNode.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.5);
                
                oscillator.start(context.currentTime);
                oscillator.stop(context.currentTime + 0.5);
            }
            
            // Alarm sesini cal
            playAlarmSound();
            
            // 3 saniye arayla alarm sesini tekrarla
            var alarmInterval = setInterval(playAlarmSound, 3000);
            
            // 30 saniye sonra alarm sesini durdur
            setTimeout(function() {
                clearInterval(alarmInterval);
            }, 30000);
        <?php endif; ?>
    </script>
</body>
</html>