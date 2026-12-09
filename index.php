<?php
// กำหนดอัตราแลกเปลี่ยนเทียบกับ 1 THB (THB = 1)
// อ้างอิงจาก Test Case ในใบงาน: 1000 THB = 30 USD, 100 USD = 16666.67 JPY, 500 JPY = 23 HKD
$rates = [
    'THB' => 1.00,   // บาทไทย (Thai Baht)
    'USD' => 0.03,   // ดอลลาร์สหรัฐ (US Dollar)
    'JPY' => 5.00,   // เยนญี่ปุ่น (Japanese Yen)
    'HKD' => 0.23,   // ดอลลาร์ฮ่องกง (Hong Kong Dollar)
    'EUR' => 0.028,  // ยูโร (Euro)
    'GBP' => 0.024,  // ปอนด์สเตอร์ลิง (British Pound)
    'SGD' => 0.04,   // ดอลลาร์สิงคโปร์ (Singapore Dollar)
    'CNY' => 0.22    // หยวนจีน (Chinese Yuan)
];

// รับค่าจากฟอร์มเมื่อมีการกด Submit (Method POST)
$amount = $_POST['amount'] ?? '';
$from_currency = $_POST['from_currency'] ?? 'THB';
$to_currency = $_POST['to_currency'] ?? 'USD';
$result = '';

// ประมวลผลเมื่อมีการส่งค่าตัวเลขเข้ามา (ไม่ใช้ if-else / switch-case ในการคำนวณสกุลเงิน)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_numeric($amount)) {
    // สูตรคณิตศาสตร์บรรทัดเดียว: แปลงต้นทางเป็น THB ก่อน แล้วคูณด้วยอัตราของสกุลเงินปลายทาง
    $converted = ($amount / $rates[$from_currency]) * $rates[$to_currency];
    $result = number_format($converted, 2) . ' ' . $to_currency;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAB-02: Currency Converter</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .converter-card {
            max-width: 650px;
            margin: 50px auto;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .card-header {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 1.25rem;
        }
        .currency-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        @media (max-width: 576px) {
            .currency-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card converter-card">
        <div class="card-header text-center">
            <h4 class="mb-1">Currency Converter</h4>
            <small class="opacity-75">โปรแกรมคำนวณอัตราแลกเปลี่ยนเงินตรา (8 สกุลเงิน)</small>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="lab02.php">
                
                <!-- 01 / INPUT NUMBER -->
                <div class="mb-4">
                    <label for="amount" class="form-label fw-bold">จำนวนเงิน (Amount)</label>
                    <input type="number" step="any" class="form-control form-control-lg" id="amount" name="amount" 
                           placeholder="กรอกจำนวนเงิน เช่น 1000" value="<?= htmlspecialchars($amount) ?>" required>
                </div>

                <!-- 02 / SOURCE CURRENCY -->
                <div class="mb-4">
                    <label class="form-label fw-bold d-block">สกุลเงินต้นทาง (From Currency)</label>
                    <div class="currency-grid">
                        <?php foreach ($rates as $code => $rate): ?>
                            <div class="form-check border rounded p-2 px-3 bg-light">
                                <input class="form-check-input" type="radio" name="from_currency" 
                                       id="from_<?= $code ?>" value="<?= $code ?>" 
                                       <?= ($from_currency === $code) ? 'checked' : '' ?> required>
                                <label class="form-check-label fw-semibold w-100" for="from_<?= $code ?>">
                                    <?= $code ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 03 / TARGET CURRENCY -->
                <div class="mb-4">
                    <label class="form-label fw-bold d-block">สกุลเงินปลายทาง (To Currency)</label>
                    <div class="currency-grid">
                        <?php foreach ($rates as $code => $rate): ?>
                            <div class="form-check border rounded p-2 px-3 bg-light">
                                <input class="form-check-input" type="radio" name="to_currency" 
                                       id="to_<?= $code ?>" value="<?= $code ?>" 
                                       <?= ($to_currency === $code) ? 'checked' : '' ?> required>
                                <label class="form-check-label fw-semibold w-100" for="to_<?= $code ?>">
                                    <?= $code ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 04 / OUTPUT -->
                <div class="mb-4">
                    <label for="result" class="form-label fw-bold">ผลลัพธ์ (Converted Result)</label>
                    <input type="text" class="form-control form-control-lg bg-white fw-bold text-primary" 
                           id="result" value="<?= htmlspecialchars($result) ?>" placeholder="ผลลัพธ์จะแสดงที่นี่" readonly>
                </div>

                <!-- 05 / ACTIONS -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg flex-grow-1">คำนวณ (Submit)</button>
                    <a href="lab02.php" class="btn btn-outline-secondary btn-lg">ล้างข้อมูล (Reset)</a>
                </div>

            </form>
        </div>
        <div class="card-footer text-muted text-center small">
            004 Krittaphong Tinakhat | LAB-02 PHP Web Application
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
