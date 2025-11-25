<!--<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Step 3 - Pembayaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 900px; margin: 20px auto; padding: 20px; }
        .form-card { background: white; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; }
        .form-header { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 30px; text-align: center; }
        .steps { display: flex; justify-content: center; gap: 20px; margin: 20px 0; }
        .step { padding: 8px 16px; border-radius: 20px; font-size: 14px; }
        .step.active { background: rgba(255,255,255,0.3); }
        .step.completed { background: rgba(34,197,94,0.3); }
        .form-body { padding: 40px; }
        .payment-info { background: #f8fafc; padding: 30px; border-radius: 15px; margin-bottom: 30px; }
        .payment-amount { font-size: 32px; font-weight: bold; color: #1e3a8a; text-align: center; margin-bottom: 20px; }
        .bank-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
        .bank-card { background: white; padding: 20px; border-radius: 10px; border: 2px solid #e2e8f0; text-align: center; }
        .bank-logo { font-size: 24px; margin-bottom: 10px; }
        .upload-area { border: 2px dashed #3b82f6; border-radius: 15px; padding: 40px; text-align: center; margin: 30px 0; }
        .btn-submit { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 15px 40px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; width: 100%; }
        .btn-back { background: #6b7280; color: white; padding: 10px 20px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 15px; }
        .file-input { display: none; }
        .upload-btn { background: #3b82f6; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('pendaftaran.step2') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="form-card">
            <div class="form-header">
                <h1><i class="fas fa-credit-card"></i> Pembayaran Pendaftaran</h1>
                <div class="steps">
                    <div class="step completed">1. Data Pribadi</div>
                    <div class="step completed">2. Upload Dokumen</div>
                    <div class="step active">3. Pembayaran</div>
                </div>
            </div>

            <div class="form-body">
                <div class="payment-info">
                    <div id="payment-amount" class="payment-amount">Rp 150.000</div>
                    <p style="text-align: center; color: #6b7280;">Biaya Pendaftaran SMK Bakti Nusantara 666</p>
                    <p id="gelombang-info" style="text-align: center; color: #1e3a8a; font-weight: 600; margin-top: 10px;"></p>
                </div>

                <h3 style="margin-bottom: 20px; color: #1e3a8a;">Pilih Metode Pembayaran:</h3>
                
                <div class="bank-info">
                    <div class="bank-card">
                        <div class="bank-logo" style="color: #1e40af;">
                            <i class="fas fa-university"></i>
                        </div>
                        <h4>Bank BCA</h4>
                        <p><strong>1234567890</strong></p>
                        <p>a.n. SMK Bakti Nusantara 666</p>
                    </div>
                    
                    <div class="bank-card">
                        <div class="bank-logo" style="color: #dc2626;">
                            <i class="fas fa-university"></i>
                        </div>
                        <h4>Bank Mandiri</h4>
                        <p><strong>0987654321</strong></p>
                        <p>a.n. SMK Bakti Nusantara 666</p>
                    </div>
                    
                    <div class="bank-card">
                        <div class="bank-logo" style="color: #059669;">
                            <i class="fas fa-university"></i>
                        </div>
                        <h4>Bank BNI</h4>
                        <p><strong>1122334455</strong></p>
                        <p>a.n. SMK Bakti Nusantara 666</p>
                    </div>
                    
                    <div class="bank-card">
                        <div class="bank-logo" style="color: #7c3aed;">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h4>QRIS</h4>
                        <p><strong>Scan QR Code</strong></p>
                        <p>Semua Bank & E-Wallet</p>
                    </div>
                </div>

                <!-- QR Code Section -->
                <div id="qris-section" style="display: none; text-align: center; margin: 30px 0; padding: 30px; background: #f8fafc; border-radius: 15px;">
                    <h3 style="color: #1e3a8a; margin-bottom: 20px;">Scan QR Code untuk Pembayaran</h3>
                    <div style="background: white; padding: 20px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <img id="qr-code-step3" src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=00020101021226670016COM.NOBUBANK.WWW01189360050300000898240214540123456789030208QRIS52040000530336054061500005802ID5925SMK BAKTI NUSANTARA 6666009INDONESIA6105123456304" 
                             alt="QR Code QRIS" 
                             style="width: 200px; height: 200px; border: 2px solid #e2e8f0;">
                    </div>
                    <p style="margin-top: 15px; color: #6b7280;">Nominal: <strong style="color: #1e3a8a;">Rp 150.000</strong></p>
                    <p style="color: #6b7280; font-size: 14px;">Gunakan aplikasi mobile banking atau e-wallet untuk scan</p>
                </div>

                <form action="{{ route('pendaftaran.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1e3a8a;">Metode Pembayaran *</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="">Pilih Metode Pembayaran</option>
                            <option value="BCA">Bank BCA</option>
                            <option value="Mandiri">Bank Mandiri</option>
                            <option value="BNI">Bank BNI</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>

                    <div class="upload-area">
                        <div style="font-size: 48px; color: #3b82f6; margin-bottom: 20px;">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <h3 style="margin-bottom: 10px;">Upload Bukti Transfer</h3>
                        <p style="color: #6b7280; margin-bottom: 20px;">Upload foto/scan bukti transfer pembayaran (Max: 5MB)</p>
                        <button type="button" class="upload-btn" onclick="document.getElementById('bukti_transfer').click()">
                            <i class="fas fa-upload"></i> Pilih File
                        </button>
                        <input type="file" id="bukti_transfer" name="bukti_transfer" class="file-input" accept="image/*,application/pdf" required>
                        <div id="file-preview" style="margin-top: 15px; display: none;"></div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check"></i> Selesaikan Pendaftaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('bukti_transfer').addEventListener('change', function() {
            const file = this.files[0];
            const preview = document.getElementById('file-preview');
            
            if (file) {
                preview.style.display = 'block';
                preview.innerHTML = `
                    <div style="background: #f0f9ff; padding: 15px; border-radius: 8px;">
                        <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        <strong>${file.name}</strong> (${(file.size/1024/1024).toFixed(2)} MB)
                    </div>
                `;
            }
        });

        // Update payment info based on gelombang
        const gelombangPrices = {
            '1': { price: 150000, name: 'Gelombang 1' },
            '2': { price: 200000, name: 'Gelombang 2' },
            '3': { price: 250000, name: 'Gelombang 3' }
        };

        // Get gelombang from session or URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const gelombangId = urlParams.get('gelombang') || '{{ session("gelombang_id") }}';
        
        if (gelombangId && gelombangPrices[gelombangId]) {
            const gelombang = gelombangPrices[gelombangId];
            const formattedPrice = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(gelombang.price);
            
            document.getElementById('payment-amount').textContent = formattedPrice;
            document.getElementById('gelombang-info').textContent = gelombang.name;
            
            // Update QR code dengan nominal yang sesuai
            const qrData = `00020101021226670016COM.NOBUBANK.WWW01189360050300000898240214540123456789030208QRIS520400005303360540${gelombang.price.toString().padStart(2, '0')}5802ID5925SMK BAKTI NUSANTARA 6666009INDONESIA6105123456304`;
            document.getElementById('qr-code-step3').src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(qrData)}`;
        }

        document.querySelector('select[name="payment_method"]').addEventListener('change', function() {
            const qrisSection = document.getElementById('qris-section');
            if (this.value === 'QRIS') {
                qrisSection.style.display = 'block';
            } else {
                qrisSection.style.display = 'none';
            }
        });
    </script>
</body>
</html>