<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Campus Lost and Found Registry</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@300;400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Source Sans 3', sans-serif; background: #F5EDED; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
    .login-wrapper { display: grid; grid-template-columns: 1fr 1fr; max-width: 860px; width: 100%; border-radius: 14px; background: #fff; box-shadow: 0 10px 40px rgba(61,12,12,0.15); overflow: hidden; }
    .brand-side { background: linear-gradient(135deg, #3D0C0C 0%, #5A1212 100%); padding: 3rem 2.5rem; display: flex; flex-direction: column; justify-content: space-between; color: #fff; position: relative; }
    .brand-side::after { content: ''; position: absolute; bottom: -50px; left: -50px; width: 200px; height: 200px; border-radius: 50%; background: rgba(255,255,255,0.03); }
    .brand-header { display: flex; align-items: center; gap: 12px; }
    .logo-box { width: 40px; height: 40px; background: #C9A84C; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #3D0C0C; font-size: 18px; }
    .brand-title { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: #fff; }
    .brand-title span { display: block; font-size: 11px; font-family: 'Source Sans 3', sans-serif; color: rgba(255,255,255,0.6); }
    .brand-hero h2 { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; margin-bottom: 0.75rem; color: #E8C97A; line-height: 1.2; }
    .brand-hero p { font-size: 14.5px; color: rgba(255,255,255,0.75); line-height: 1.6; }
    .brand-footer { font-size: 12px; color: rgba(255,255,255,0.4); }
    .form-side { padding: 3.5rem 3rem; display: flex; flex-direction: column; justify-content: center; }
    .form-side h1 { font-family: 'Playfair Display', serif; font-size: 26px; color: #3D0C0C; margin-bottom: 0.5rem; }
    .form-side .sub { font-size: 14px; color: #7A6A6A; margin-bottom: 2rem; }
    .oauth-btn { width: 100%; padding: 11px; border: 1.5px solid #EAE0E0; background: #fff; border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 14px; font-weight: 600; color: #2C1A1A; display: flex; align-items: center; justify-content: center; gap: 10px; cursor: pointer; transition: all 0.15s; text-decoration: none; }
    .oauth-btn:hover { background: #F5EDED; border-color: #C8756F; }
    .oauth-btn svg { width: 18px; height: 18px; }
    @media (max-width: 768px) { .login-wrapper { grid-template-columns: 1fr; max-width: 460px; } .brand-side { display: none; } }
  </style>
</head>
<body>

  <div class="login-wrapper">
    <div class="brand-side">
      <div class="brand-header">
        <div class="logo-box"><i class="fas fa-map-marked-alt"></i></div>
        <div class="brand-title">Campus L&amp;F Registry<span>EVSU Portal</span></div>
      </div>
      <div class="brand-hero">
        <h2>Reuniting Belongings, Building Community.</h2>
        <p>The centralized hub for tracking and recovering lost items across all departments of Eastern Visayas State University.</p>
      </div>
      <div class="brand-footer">&copy; 2026 Eastern Visayas State University. All rights reserved.</div>
    </div>

    <div class="form-side">
      <h1>Welcome Back</h1>
      <p class="sub">Please sign in using your university account credentials to access the registry tracking system.</p>
      
      <a href="api/auth/google.php" class="oauth-btn">
        <svg viewBox="0 0 24 24">
          <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
          <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
          <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
          <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
        </svg>
        Sign in with Google Workspace
      </a>
    </div>
  </div>

</body>
</html>