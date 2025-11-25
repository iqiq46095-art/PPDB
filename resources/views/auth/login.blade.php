<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login PPDB - SMK Bakti Nusantara 666</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Reset */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Poppins", Arial, sans-serif;
      background: url('{{ asset('images/bg-login.jpg') }}') center/cover no-repeat;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow: hidden;
    }
    
    body::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(30, 58, 138, 0.7);
      z-index: 0;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.15) 0%, transparent 50%);
      animation: float 6s ease-in-out infinite;
    }

    /* Floating particles */
    .particles {
      position: absolute;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    .particle {
      position: absolute;
      background: rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      animation: floatParticle 15s infinite linear;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 2.5rem 2rem;
      border-radius: 20px;
      width: 100%;
      max-width: 420px;
      box-shadow: 
        0 20px 40px rgba(0, 0, 0, 0.2),
        0 0 0 1px rgba(255, 255, 255, 0.1);
      animation: fadeInUp 0.8s ease;
      position: relative;
      z-index: 2;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .login-container::before {
      content: "";
      position: absolute;
      top: -2px;
      left: -2px;
      right: -2px;
      bottom: -2px;
      background: linear-gradient(45deg, #1e3a8a, #3b82f6, #1e3a8a);
      border-radius: 22px;
      z-index: -1;
      opacity: 0.1;
    }

    .logo-container {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .logo {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #1e3a8a, #3b82f6);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      color: white;
      font-size: 2rem;
      box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .login-container h2 {
      text-align: center;
      color: #1e293b;
      margin-bottom: 1.8rem;
      font-size: 1.8rem;
      font-weight: 700;
      background: linear-gradient(135deg, #1e3a8a, #3b82f6);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .input-group {
      position: relative;
      margin-bottom: 1.5rem;
    }

    label {
      display: block;
      margin-bottom: 0.6rem;
      color: #374151;
      font-weight: 600;
      font-size: 0.95rem;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 14px 16px 14px 45px;
      margin-bottom: 0.5rem;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s ease;
      background: #f8fafc;
      font-family: "Poppins", sans-serif;
    }

    .input-icon {
      position: absolute;
      left: 16px;
      top: 40px;
      color: #6b7280;
      transition: all 0.3s ease;
    }

    input:focus {
      border-color: #3b82f6;
      outline: none;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
      background: #ffffff;
      transform: translateY(-2px);
    }

    input:focus + .input-icon {
      color: #3b82f6;
    }

    input:hover {
      border-color: #93c5fd;
    }

    .password-toggle {
      position: absolute;
      right: 16px;
      top: 40px;
      color: #6b7280;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .password-toggle:hover {
      color: #3b82f6;
    }

    .remember-forgot {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: #374151;
    }

    .forgot-password {
      color: #3b82f6;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .forgot-password:hover {
      color: #1e40af;
      text-decoration: underline;
    }

    button {
      width: 100%;
      background: linear-gradient(135deg, #1e3a8a, #3b82f6);
      color: white;
      padding: 14px;
      font-size: 16px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 600;
      margin-top: 0.5rem;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    button::before {
      content: "";
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: 0.5s;
    }

    button:hover {
      background: linear-gradient(135deg, #1e40af, #2563eb);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    button:hover::before {
      left: 100%;
    }

    button:active {
      transform: translateY(0);
    }

    .error {
      color: #dc2626;
      background: #fef2f2;
      border: 1.5px solid #fecaca;
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 1.2rem;
      text-align: center;
      font-size: 14px;
      font-weight: 500;
      animation: shake 0.5s ease-in-out;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .success {
      color: #059669;
      background: #f0fdf4;
      border: 1.5px solid #bbf7d0;
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 1.2rem;
      text-align: center;
      font-size: 14px;
      font-weight: 500;
      animation: fadeIn 0.5s ease-in-out;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .footer {
      text-align: center;
      margin-top: 1.8rem;
      font-size: 13px;
      color: #6b7280;
      line-height: 1.6;
    }

    .footer small {
      color: #9ca3af;
    }

    @keyframes fadeInUp {
      from { 
        opacity: 0; 
        transform: translateY(20px); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0); 
      }
    }

    @keyframes float {
      0%, 100% { 
        transform: translateY(0px) rotate(0deg); 
      }
      50% { 
        transform: translateY(-10px) rotate(1deg); 
      }
    }

    @keyframes floatParticle {
      0% {
        transform: translateY(0) translateX(0);
        opacity: 0;
      }
      10% {
        opacity: 1;
      }
      90% {
        opacity: 1;
      }
      100% {
        transform: translateY(-100px) translateX(100px);
        opacity: 0;
      }
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
      20%, 40%, 60%, 80% { transform: translateX(5px); }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* Responsive adjustments */
    @media (max-width: 480px) {
      .login-container {
        padding: 2rem 1.5rem;
        margin: 10px;
      }
      
      .login-container h2 {
        font-size: 1.6rem;
      }
      
      .remember-forgot {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>
  <div class="particles" id="particles"></div>
  
  <div class="login-container">
    <div class="logo-container">
      <div class="logo">
        <i class="fas fa-graduation-cap"></i>
      </div>
    </div>
    
    <h2>Login PPDB Online</h2>

    @if ($errors->any())
      <div class="error">
        <i class="fas fa-exclamation-circle"></i>
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('status'))
      <div class="success">
        <i class="fas fa-check-circle"></i>
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      
      <div class="input-group">
        <label for="email">Email</label>
        <i class="fas fa-envelope input-icon"></i>
        <input type="email" id="email" name="email" placeholder="Masukkan email" required>
      </div>
      
      <div class="input-group">
        <label for="password">Password</label>
        <i class="fas fa-lock input-icon"></i>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
      </div>
      
      <div class="remember-forgot">
        <label class="remember-me">
          <input type="checkbox" name="remember">
          Ingat saya
        </label>
        <a href="#" class="forgot-password">Lupa password?</a>
      </div>

      <button type="submit">
        <i class="fas fa-sign-in-alt"></i>
        Masuk
      </button>
    </form>

    <div class="footer">
      &copy; {{ date('Y') }} Sistem PPDB Online<br>
      <small>SMK Bakti Nusantara 666</small>
    </div>
  </div>

  <script>
    // Tambahkan efek interaktif sederhana
    document.addEventListener('DOMContentLoaded', function() {
      const inputs = document.querySelectorAll('input');
      const togglePassword = document.getElementById('togglePassword');
      const passwordInput = document.getElementById('password');
      
      // Efek saat input aktif
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
          this.style.transform = 'translateY(0)';
        });
      });
      
      // Efek hover untuk button
      const button = document.querySelector('button');
      
      button.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
      });
      
      button.addEventListener('mouseleave', function() {
        if (document.activeElement !== this) {
          this.style.transform = 'translateY(0)';
        }
      });
      
      // Toggle password visibility
      togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
      });
      
      // Create floating particles
      createParticles();
    });
    
    function createParticles() {
      const particlesContainer = document.getElementById('particles');
      const particleCount = 15;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        
        // Random size and position
        const size = Math.random() * 10 + 5;
        const left = Math.random() * 100;
        const animationDuration = Math.random() * 20 + 10;
        const animationDelay = Math.random() * 5;
        
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${left}%`;
        particle.style.top = '100%';
        particle.style.animationDuration = `${animationDuration}s`;
        particle.style.animationDelay = `${animationDelay}s`;
        
        particlesContainer.appendChild(particle);
      }
    }
  </script>
</body>
</html>