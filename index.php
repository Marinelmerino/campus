<?php
session_start();
// Front-end dashboard guard
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse Items — Campus Lost and Found Registry</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@300;400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --maroon-deep:   #3D0C0C;
      --maroon:        #5A1212;
      --maroon-mid:    #7B1C1C;
      --maroon-light:  #C8756F;
      --gold:          #C9A84C;
      --gold-light:    #E8C97A;
      --cream:         #F5EDED;
      --cream-dark:    #EAE0E0;
      --white:         #FFFFFF;
      --text-dark:     #2C1A1A;
      --text-mid:      #4A2020;
      --text-muted:    #7A6A6A;
      --text-faint:    #B0A0A0;
      --found-bg:      #EAF6EF;
      --found-color:   #1B6B3A;
      --lost-bg:       #FEF0EE;
      --lost-color:    #9B2C1A;
      --shadow-card:   0 4px 20px rgba(61,12,12,0.10);
      --shadow-hover:  0 10px 36px rgba(61,12,12,0.18);
      --radius:        12px;
    }

    body { font-family: 'Source Sans 3', sans-serif; background: var(--cream); min-height: 100vh; color: var(--text-dark); }

    /* NAV */
    nav { background: var(--maroon); position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 14px rgba(61,12,12,0.35); }
    .nav-inner { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; height: 60px; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
    .nav-logo { width: 34px; height: 34px; background: var(--gold); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--maroon-deep); font-size: 15px; }
    .nav-title { font-family: 'Playfair Display', serif; color: #fff; font-size: 15px; font-weight: 700; line-height: 1.2; }
    .nav-title span { display: block; font-size: 10.5px; font-weight: 400; font-family: 'Source Sans 3', sans-serif; color: rgba(255,255,255,0.55); letter-spacing: 0.3px; }
    .nav-actions { display: flex; align-items: center; gap: 0.75rem; }
    .nav-btn { display: flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 7px; font-family: 'Source Sans 3', sans-serif; font-size: 13px; font-weight: 500; cursor: pointer; border: none; transition: all 0.15s; text-decoration: none; }
    .nav-btn-ghost { background: transparent; color: rgba(255,255,255,0.75); }
    .nav-btn-ghost:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .nav-btn-gold { background: var(--gold); color: var(--maroon-deep); }
    .nav-btn-gold:hover { background: var(--gold-light); }
    .nav-avatar { width: 32px; height: 32px; background: rgba(255,255,255,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.8); font-size: 13px; cursor: pointer; border: 1.5px solid rgba(255,255,255,0.2); transition: all 0.15s; }
    .nav-avatar:hover { border-color: var(--gold); color: var(--gold); }

    /* PAGE HEADER */
    .page-header { background: linear-gradient(135deg, var(--maroon-deep) 0%, var(--maroon) 60%, #8B2020 100%); padding: 2.5rem 1.5rem 3.5rem; position: relative; overflow: hidden; }
    .page-header::before { content: ''; position: absolute; top: -60px; right: -60px; width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,0.03); }
    .page-header::after  { content: ''; position: absolute; bottom: -80px; left: 10%; width: 300px; height: 300px; border-radius: 50%; background: rgba(0,0,0,0.07); }
    .header-inner { max-width: 1200px; margin: 0 auto; position: relative; z-index: 1; }
    .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: rgba(255,255,255,0.5); margin-bottom: 1rem; }
    .breadcrumb a { color: rgba(255,255,255,0.5); text-decoration: none; }
    .breadcrumb a:hover { color: var(--gold-light); }
    .breadcrumb i { font-size: 9px; }
    .page-header h1 { font-family: 'Playfair Display', serif; color: #fff; font-size: 28px; font-weight: 700; margin-bottom: 0.4rem; }
    .page-header h1 span { color: var(--gold-light); }
    .page-header p { color: rgba(255,255,255,0.6); font-size: 14px; line-height: 1.6; max-width: 480px; }
    .header-stats { display: flex; gap: 1.25rem; margin-top: 1.5rem; flex-wrap: wrap; }
    .stat-pill { display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); border-radius: 30px; padding: 6px 14px; font-size: 13px; color: rgba(255,255,255,0.8); }
    .stat-pill strong { color: var(--gold-light); }
    .stat-pill i { color: var(--gold); font-size: 11px; }

    /* GRID */
    .items-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 1.25rem; }
    .item-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow-card); border: 1px solid var(--cream-dark); overflow: hidden; display: flex; flex-direction: column; transition: box-shadow 0.2s, transform 0.2s; cursor: pointer; animation: fadeUp 0.35s ease both; }
    .item-card:hover { box-shadow: var(--shadow-hover); transform: translateY(-3px); }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

    /* CARD IMAGE */
    .card-img { width: 100%; height: 170px; position: relative; overflow: hidden; flex-shrink: 0; background: linear-gradient(135deg, #F0E8E8 0%, #EAE0E0 100%); }
    .card-img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.4s ease, opacity 0.3s ease; opacity: 0; }
    .card-img img.loaded { opacity: 1; }
    .item-card:hover .card-img img { transform: scale(1.05); }
    .card-img .img-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 48px; color: var(--cream-dark); }
    .card-badge { position: absolute; top: 10px; left: 10px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; backdrop-filter: blur(4px); }
    .badge-lost  { background: rgba(254,240,238,0.92); color: var(--lost-color); }
    .badge-found { background: rgba(234,246,239,0.92); color: var(--found-color); }

    /* FILTER BAR */
    .filter-bar { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow-card); padding: 1.1rem 1.25rem; margin-top: -1.75rem; margin-bottom: 1.75rem; display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; border: 1px solid var(--cream-dark); }
    .search-wrap { position: relative; flex: 1; min-width: 200px; }
    .search-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-faint); font-size: 13px; pointer-events: none; }
    .search-wrap input { width: 100%; padding: 9px 12px 9px 34px; border: 1.5px solid var(--cream-dark); border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 13.5px; color: var(--text-dark); background: var(--cream); transition: border-color 0.15s; outline: none; }
    .search-wrap input:focus { border-color: var(--maroon-mid); background: #fff; }
    .search-wrap input::placeholder { color: var(--text-faint); }
    .filter-select { padding: 9px 32px 9px 12px; border: 1.5px solid var(--cream-dark); border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 13.5px; color: var(--text-dark); background: var(--cream) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%237A6A6A'/%3E%3C/svg%3E") no-repeat right 10px center; appearance: none; cursor: pointer; outline: none; transition: border-color 0.15s; min-width: 140px; }
    .filter-select:focus { border-color: var(--maroon-mid); background-color: #fff; }
    .filter-label { font-size: 12.5px; color: var(--text-muted); white-space: nowrap; }
    .filter-label strong { color: var(--maroon-mid); }
    .type-tabs { display: flex; background: var(--cream); border-radius: 8px; padding: 3px; gap: 2px; border: 1.5px solid var(--cream-dark); }
    .type-tab { padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; background: transparent; color: var(--text-muted); font-family: 'Source Sans 3', sans-serif; transition: all 0.15s; display: flex; align-items: center; gap: 6px; }
    .type-tab.active { background: #fff; color: var(--maroon); box-shadow: 0 1px 4px rgba(61,12,12,0.12); }
    .type-tab.active.lost  { color: var(--lost-color); }
    .type-tab.active.found { color: var(--found-color); }
    .type-tab .tab-dot { width: 7px; height: 7px; border-radius: 50%; }
    .type-tab.lost  .tab-dot { background: var(--lost-color); }
    .type-tab.found .tab-dot { background: var(--found-color); }
    .type-tab.all   .tab-dot { background: var(--maroon); }

    .card-body { padding: 1rem 1.1rem; flex: 1; display: flex; flex-direction: column; gap: 0.4rem; }
    .card-category { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: var(--gold); }
    .card-title { font-family: 'Playfair Display', serif; font-size: 15.5px; font-weight: 700; color: var(--maroon); line-height: 1.3; }
    .card-desc { font-size: 12.5px; color: var(--text-muted); line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .card-meta { display: flex; flex-direction: column; gap: 4px; margin-top: auto; padding-top: 0.6rem; border-top: 1px solid var(--cream-dark); }
    .card-meta-row { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-muted); }
    .card-meta-row i { color: var(--maroon-light); font-size: 11px; width: 13px; text-align: center; }
    .card-footer { padding: 0.75rem 1.1rem; border-top: 1px solid var(--cream-dark); display: flex; align-items: center; justify-content: space-between; }
    .card-date { font-size: 11.5px; color: var(--text-faint); }
    .card-claim-btn { padding: 6px 14px; background: var(--maroon); color: #fff; border: none; border-radius: 6px; font-family: 'Source Sans 3', sans-serif; font-size: 12.5px; font-weight: 500; cursor: pointer; transition: background 0.15s; }
    .card-claim-btn:hover { background: var(--maroon-mid); }
    .card-claim-btn.claimed { background: #E8E0E0; color: var(--text-faint); cursor: default; }

    /* SKELETON LOADING */
    .skeleton-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow-card); border: 1px solid var(--cream-dark); overflow: hidden; }
    .skeleton-img  { height: 170px; }
    .skeleton-body { padding: 1rem 1.1rem; display: flex; flex-direction: column; gap: 0.7rem; }
    .skeleton-line { height: 12px; border-radius: 6px; background: linear-gradient(90deg, var(--cream-dark) 25%, #F8F2F2 50%, var(--cream-dark) 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
    .skeleton-img  { background: linear-gradient(90deg, var(--cream-dark) 25%, #F8F2F2 50%, var(--cream-dark) 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
    .skeleton-line.s { width: 40%; }
    .skeleton-line.m { width: 70%; }
    .skeleton-line.l { width: 90%; }
    .skeleton-line.xl { width: 100%; height: 15px; }
    @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

    /* EMPTY STATES */
    .empty-state { grid-column: 1 / -1; padding: 5rem 2rem; text-align: center; display: none; }
    .empty-state.visible { display: block; }
    .empty-icon { width: 88px; height: 88px; background: linear-gradient(135deg, #F0E8E8, var(--cream-dark)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; color: var(--maroon-light); margin: 0 auto 1.5rem; border: 2px dashed #D4C0C0; }
    .empty-state h3 { font-family: 'Playfair Display', serif; color: var(--maroon); font-size: 22px; margin-bottom: 0.6rem; }
    .empty-state .empty-sub { font-size: 14px; color: var(--text-muted); line-height: 1.7; max-width: 400px; margin: 0 auto 2rem; }
    .empty-cta { display: inline-flex; align-items: center; gap: 9px; padding: 11px 24px; background: var(--maroon); color: #fff; border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 14px; font-weight: 600; text-decoration: none; transition: background 0.15s; box-shadow: 0 4px 14px rgba(90,18,18,0.3); }
    .empty-cta:hover { background: var(--maroon-mid); }
    .empty-filter-state { grid-column: 1 / -1; padding: 3.5rem 2rem; text-align: center; display: none; }
    .empty-filter-state.visible { display: block; }
    .empty-filter-icon { width: 64px; height: 64px; background: var(--cream-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 26px; color: var(--text-faint); margin: 0 auto 1rem; }
    .empty-filter-state h3 { font-family: 'Playfair Display', serif; color: var(--maroon); font-size: 17px; margin-bottom: 0.3rem; }
    .empty-filter-state p { font-size: 13px; color: var(--text-muted); }

    /* PAGINATION */
    .pagination { display: flex; align-items: center; justify-content: center; gap: 0.4rem; margin-top: 2rem; }
    .page-btn { min-width: 34px; height: 34px; padding: 0 8px; border: 1.5px solid var(--cream-dark); background: #fff; border-radius: 7px; font-family: 'Source Sans 3', sans-serif; font-size: 13px; color: var(--text-mid); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s; }
    .page-btn:hover { border-color: var(--maroon); color: var(--maroon); }
    .page-btn.active { background: var(--maroon); border-color: var(--maroon); color: #fff; }
    .page-btn:disabled { opacity: 0.4; cursor: default; }

    /* MODAL */
    .modal-overlay { position: fixed; inset: 0; background: rgba(61,12,12,0.5); backdrop-filter: blur(3px); z-index: 200; display: flex; align-items: center; justify-content: center; padding: 1rem; opacity: 0; visibility: hidden; transition: opacity 0.2s, visibility 0.2s; }
    .modal-overlay.open { opacity: 1; visibility: visible; }
    .modal { background: #fff; border-radius: 16px; max-width: 620px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 30px 80px rgba(61,12,12,0.3); transform: scale(0.95) translateY(10px); transition: transform 0.22s ease; }
    .modal-overlay.open .modal { transform: scale(1) translateY(0); }
    .modal-header { background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-mid) 100%); padding: 1.5rem 1.5rem 1.25rem; border-radius: 16px 16px 0 0; display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; }
    .modal-header-left { display: flex; flex-direction: column; gap: 0.3rem; }
    .modal-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; }
    .modal-badge.lost  { background: var(--lost-bg);  color: var(--lost-color); }
    .modal-badge.found { background: var(--found-bg); color: var(--found-color); }
    .modal-title    { font-family: 'Playfair Display', serif; color: #fff; font-size: 20px; font-weight: 700; line-height: 1.3; }
    .modal-category { font-size: 12px; color: var(--gold-light); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
    .modal-close { width: 32px; height: 32px; background: rgba(255,255,255,0.15); border: none; border-radius: 8px; color: rgba(255,255,255,0.7); font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all 0.15s; }
    .modal-close:hover { background: rgba(255,255,255,0.25); color: #fff; }
    .modal-img { width: 100%; height: 220px; overflow: hidden; background: linear-gradient(135deg, #F0E8E8 0%, #EAE0E0 100%); display: flex; align-items: center; justify-content: center; }
    .modal-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .modal-img .placeholder { font-size: 60px; color: var(--cream-dark); }
    .modal-body { padding: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem; }
    .modal-description { font-size: 14px; color: var(--text-mid); line-height: 1.7; }
    .modal-details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
    .detail-item { background: var(--cream); border-radius: 8px; padding: 0.75rem 1rem; }
    .detail-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-faint); margin-bottom: 3px; }
    .detail-value { font-size: 13.5px; color: var(--text-dark); font-weight: 500; display: flex; align-items: center; gap: 6px; }
    .detail-value i { color: var(--maroon-light); font-size: 12px; }
    .claim-section { border-top: 1px solid var(--cream-dark); padding-top: 1.25rem; }
    .claim-section h3 { font-family: 'Playfair Display', serif; font-size: 16px; color: var(--maroon); margin-bottom: 0.3rem; }
    .claim-section .claim-note { font-size: 12.5px; color: var(--text-muted); margin-bottom: 1rem; line-height: 1.55; }
    .form-group { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 0.85rem; }
    .form-group label { font-size: 12.5px; font-weight: 600; color: var(--text-mid); }
    .form-group input, .form-group textarea { width: 100%; padding: 9px 12px; border: 1.5px solid var(--cream-dark); border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 13.5px; color: var(--text-dark); background: #fff; outline: none; transition: border-color 0.15s; }
    .form-group input:focus, .form-group textarea:focus { border-color: var(--maroon-mid); }
    .form-group textarea { resize: vertical; min-height: 80px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
    .claim-submit { width: 100%; padding: 11px; background: var(--maroon); color: #fff; border: none; border-radius: 8px; font-family: 'Source Sans 3', sans-serif; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.15s; margin-top: 0.25rem; }
    .claim-submit:hover { background: var(--maroon-mid); }
    .claim-submit:disabled { background: var(--cream-dark); color: var(--text-faint); cursor: default; }
    .claim-success { display: none; flex-direction: column; align-items: center; text-align: center; padding: 1.5rem 1rem; gap: 0.6rem; }
    .claim-success.visible { display: flex; }
    .success-icon { width: 60px; height: 60px; background: var(--found-bg); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; color: var(--found-color); margin-bottom: 0.25rem; }
    .claim-success h3 { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--maroon); }
    .claim-success p { font-size: 13px; color: var(--text-muted); line-height: 1.6; max-width: 360px; }
    .claim-success .ref-code { background: var(--cream); border: 1.5px dashed var(--cream-dark); border-radius: 8px; padding: 8px 18px; font-size: 18px; font-weight: 700; letter-spacing: 2px; color: var(--maroon); font-family: 'Playfair Display', serif; }
    .modal::-webkit-scrollbar { width: 5px; }
    .modal::-webkit-scrollbar-track { background: transparent; }
    .modal::-webkit-scrollbar-thumb { background: var(--cream-dark); border-radius: 3px; }

    @media (max-width: 640px) {
      .nav-title span, .nav-btn-ghost { display: none; }
      .filter-bar { gap: 0.5rem; }
      .filter-select { min-width: 120px; font-size: 13px; }
      .modal-details-grid { grid-template-columns: 1fr; }
      .form-row { grid-template-columns: 1fr; }
      .items-grid { grid-template-columns: 1fr 1fr; }
      .page-header h1 { font-size: 22px; }
    }
    @media (max-width: 420px) { .items-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>

  <nav>
    <div class="nav-inner">
      <a href="#" class="nav-brand">
        <div class="nav-logo"><i class="fas fa-map-marked-alt"></i></div>
        <div class="nav-title">
          Campus L&amp;F Registry
          <span>Eastern Visayas State University</span>
        </div>
      </a>
      <div class="nav-actions">
        <a href="#" class="nav-btn nav-btn-ghost"><i class="fas fa-list-ul"></i> My Reports</a>
        <a href="test_post.php" class="nav-btn nav-btn-gold"><i class="fas fa-plus"></i> Report Item</a>
        <div class="nav-avatar" title="My Account"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></div>
      </div>
    </div>
  </nav>

  <header class="page-header">
    <div class="header-inner">
      <div class="breadcrumb">
        <a href="#">Home</a>
        <i class="fas fa-chevron-right"></i>
        <span>Browse Items</span>
      </div>
      <h1>Browse <span>Lost &amp; Found</span> Items</h1>
      <p>Search and filter all reported items on campus. Find your belongings or help someone reunite with theirs.</p>
      <div class="header-stats">
        <div class="stat-pill"><i class="fas fa-circle" style="color:#E07070"></i> <strong id="lostCount">0</strong> Lost</div>
        <div class="stat-pill"><i class="fas fa-circle" style="color:#4CAF7D"></i> <strong id="foundCount">0</strong> Found</div>
        <div class="stat-pill"><i class="fas fa-check-circle"></i> <strong id="claimedCount">0</strong> Claimed</div>
      </div>
    </div>
  </header>

  <main class="main">
    <div class="filter-bar">
      <div class="search-wrap">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Search by item name, description…">
      </div>
      <select class="filter-select" id="categoryFilter">
        <option value="">All Categories</option>
        <option value="Electronics">Electronics</option>
        <option value="ID / Cards">ID / Cards</option>
        <option value="Clothing">Clothing</option>
        <option value="Books / Notes">Books / Notes</option>
        <option value="Bags">Bags</option>
        <option value="Keys">Keys</option>
        <option value="Accessories">Accessories</option>
        <option value="Others">Others</option>
      </select>
      <select class="filter-select" id="locationFilter">
        <option value="">All Locations</option>
        <option value="Library">Library</option>
        <option value="Canteen">Canteen</option>
        <option value="Gymnasium">Gymnasium</option>
        <option value="Engineering Bldg">Engineering Bldg</option>
        <option value="Admin Building">Admin Building</option>
        <option value="Parking Area">Parking Area</option>
        <option value="Classroom">Classroom</option>
        <option value="Corridor">Corridor</option>
      </select>
      <div class="type-tabs">
        <button class="type-tab all active" data-type="all"><span class="tab-dot"></span>All</button>
        <button class="type-tab lost" data-type="lost"><span class="tab-dot"></span>Lost</button>
        <button class="type-tab found" data-type="found"><span class="tab-dot"></span>Found</button>
      </div>
      <span class="filter-label">Showing <strong id="visibleCount">0</strong> item(s)</span>
    </div>

    <div class="items-grid" id="itemsGrid">
      <div class="empty-state" id="emptyState">
        <div class="empty-icon"><i class="fas fa-box-open"></i></div>
        <h3>No items reported yet</h3>
        <p class="empty-sub">The registry is empty. Be the first to report a lost or found item on campus.</p>
        <a href="test_post.php" class="empty-cta"><i class="fas fa-plus"></i> Report the First Item</a>
      </div>
      <div class="empty-filter-state" id="emptyFilterState">
        <div class="empty-filter-icon"><i class="fas fa-filter"></i></div>
        <h3>No items match your filters</h3>
        <p>Try adjusting your search terms, category, or location.</p>
      </div>
    </div>
    <div class="pagination" id="pagination"></div>
  </main>

  <div class="modal-overlay" id="modalOverlay">
    <div class="modal" id="modal">
      <div class="modal-header">
        <div class="modal-header-left">
          <span class="modal-badge" id="modalBadge"></span>
          <div class="modal-title" id="modalTitle"></div>
          <div class="modal-category" id="modalCategory"></div>
        </div>
        <button class="modal-close" id="modalClose"><i class="fas fa-times"></i></button>
      </div>
      <div class="modal-img" id="modalImg"></div>
      <div class="modal-body">
        <div class="modal-description" id="modalDesc"></div>
        <div class="modal-details-grid" id="modalDetails"></div>
        <div class="claim-section" id="claimSection">
          <h3>Submit a Claim</h3>
          <p class="claim-note">Please provide your details and proof of ownership.</p>
          <div class="form-row">
            <div class="form-group">
              <label>Full Name</label>
              <input type="text" id="claimName" value="<?php echo htmlspecialchars($user['name']); ?>">
            </div>
            <div class="form-group">
              <label>Student / Employee ID</label>
              <input type="text" id="claimId" placeholder="e.g. 2021-00123">
            </div>
          </div>
          <div class="form-group">
            <label>Institutional Email</label>
            <input type="email" id="claimEmail" value="<?php echo htmlspecialchars($user['email']); ?>">
          </div>
          <div class="form-group">
            <label>Contact Number</label>
            <input type="text" id="claimContact" placeholder="09XX-XXX-XXXX">
          </div>
          <div class="form-group">
            <label>Proof of Ownership / Description</label>
            <textarea id="claimProof" placeholder="Describe something unique about the item that proves it's yours…"></textarea>
          </div>
          <button class="claim-submit" id="claimSubmitBtn"><i class="fas fa-paper-plane"></i> Submit Claim Request</button>
        </div>
        <div class="claim-success" id="claimSuccess">
          <div class="success-icon"><i class="fas fa-check"></i></div>
          <h3>Claim Submitted!</h3>
          <p>Your claim has been recorded. Reference Code:</p>
          <div class="ref-code" id="refCode"></div>
        </div>
      </div>
    </div>
  </div>

<script>
  const API_BASE  = '/campus-lost-and-found/api';
  const PER_PAGE  = 9;

  let ALL_ITEMS   = [];
  let filtered    = [];
  let currentPage = 1;
  let activeType  = 'all';
  let activeItem  = null;

  const grid             = document.getElementById('itemsGrid');
  const emptyState       = document.getElementById('emptyState');
  const emptyFilterState = document.getElementById('emptyFilterState');
  const searchInput      = document.getElementById('searchInput');
  const catFilter        = document.getElementById('categoryFilter');
  const locFilter        = document.getElementById('locationFilter');
  const typeTabs         = document.querySelectorAll('.type-tab');
  const visibleCount     = document.getElementById('visibleCount');
  const lostCount        = document.getElementById('lostCount');
  const foundCount       = document.getElementById('foundCount');
  const claimedCount     = document.getElementById('claimedCount');
  const pagination       = document.getElementById('pagination');
  const overlay          = document.getElementById('modalOverlay');
  const modalBadge       = document.getElementById('modalBadge');
  const modalTitle       = document.getElementById('modalTitle');
  const modalCategory    = document.getElementById('modalCategory');
  const modalImg         = document.getElementById('modalImg');
  const modalDesc        = document.getElementById('modalDesc');
  const modalDetails     = document.getElementById('modalDetails');
  const claimSection     = document.getElementById('claimSection');
  const claimSuccess     = document.getElementById('claimSuccess');
  const claimSubmitBtn   = document.getElementById('claimSubmitBtn');
  const refCode          = document.getElementById('refCode');
  const modalClose       = document.getElementById('modalClose');

  function clearCards() {
    Array.from(grid.children).forEach(c => { if (!c.id) c.remove(); });
  }

  function showSkeletons() {
    clearCards();
    emptyState.classList.remove('visible');
    emptyFilterState.classList.remove('visible');
    for (let i = 0; i < 6; i++) {
      const sk = document.createElement('div');
      sk.className = 'skeleton-card';
      sk.innerHTML = `
        <div class="skeleton-img"></div>
        <div class="skeleton-body">
          <div class="skeleton-line s"></div>
          <div class="skeleton-line xl"></div>
          <div class="skeleton-line m"></div>
        </div>
      `;
      grid.insertBefore(sk, emptyState);
    }
  }

  function loadItems() {
    showSkeletons();
    fetch(`${API_BASE}/items/index.php`)
      .then(r => r.json())
      .then(data => {
        ALL_ITEMS = Array.isArray(data) ? data : (data.data || data.items || []);
        updateStats();
        applyFilters();
      })
      .catch(() => {
        ALL_ITEMS = [];
        updateStats();
        applyFilters();
      });
  }

  function updateStats() {
    lostCount.textContent    = ALL_ITEMS.filter(i => i.type === 'lost').length;
    foundCount.textContent   = ALL_ITEMS.filter(i => i.type === 'found').length;
    claimedCount.textContent = ALL_ITEMS.filter(i => i.status === 'claimed').length;
  }

  function applyFilters() {
    const q   = searchInput.value.trim().toLowerCase();
    const cat = catFilter.value;
    const loc = locFilter.value;

    filtered = ALL_ITEMS.filter(item => {
      if (activeType !== 'all' && item.type !== activeType) return false;
      if (cat && item.category !== cat) return false;
      if (loc && item.location !== loc) return false;
      if (q) {
        const haystack = (item.title + ' ' + (item.description || '')).toLowerCase();
        if (!haystack.includes(q)) return false;
      }
      return true;
    });
    currentPage = 1;
    renderGrid();
    renderPagination();
    visibleCount.textContent = filtered.length;
  }

  function categoryIcon(cat) {
    const map = { 'Electronics': 'headphones', 'ID / Cards': 'id-card', 'Clothing': 'tshirt', 'Books / Notes': 'book' };
    return map[cat] || 'box';
  }

  function formatDate(d) {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
  }

  function renderGrid() {
    clearCards();
    emptyState.classList.remove('visible');
    emptyFilterState.classList.remove('visible');

    if (ALL_ITEMS.length === 0) { emptyState.classList.add('visible'); return; }
    if (filtered.length === 0) { emptyFilterState.classList.add('visible'); return; }

    const start = (currentPage - 1) * PER_PAGE;
    filtered.slice(start, start + PER_PAGE).forEach((item, idx) => {
      const isClaimed = item.status === 'claimed';
      const card = document.createElement('div');
      card.className = 'item-card';
      
      const imgWrap = document.createElement('div');
      imgWrap.className = 'card-img';
      if (item.image_url) {
        const img = document.createElement('img');
        img.src = item.image_url;
        img.onload = () => img.classList.add('loaded');
        imgWrap.appendChild(img);
      } else {
        imgWrap.innerHTML = `<div class="img-placeholder"><i class="fas fa-${categoryIcon(item.category)}"></i></div>`;
      }
      
      const badge = document.createElement('span');
      badge.className = `card-badge ${item.type === 'lost' ? 'badge-lost' : 'badge-found'}`;
      badge.innerHTML  = item.type === 'lost' ? '⚠ Lost' : '✔ Found';
      imgWrap.appendChild(badge);
      card.appendChild(imgWrap);

      const body = document.createElement('div');
      body.className = 'card-body';
      body.innerHTML = `
        <div class="card-category">${item.category || ''}</div>
        <div class="card-title">${item.title}</div>
        <div class="card-desc">${item.description || ''}</div>
        <div class="card-meta"><div class="card-meta-row"><i class="fas fa-map-marker-alt"></i>${item.location || '—'}</div></div>
      `;
      card.appendChild(body);

      const footer = document.createElement('div');
      footer.className = 'card-footer';
      footer.innerHTML = `
        <span class="card-date">${formatDate(item.date_reported || item.created_at)}</span>
        <button class="card-claim-btn${isClaimed ? ' claimed' : ''}" ${isClaimed ? 'disabled' : ''}>${isClaimed ? 'Claimed' : 'Action'}</button>
      `;
      card.appendChild(footer);

      card.addEventListener('click', () => openModal(item));
      grid.insertBefore(card, emptyState);
    });
  }

  function renderPagination() {
    pagination.innerHTML = '';
    const total = Math.ceil(filtered.length / PER_PAGE);
    if (total <= 1) return;
    for (let i = 1; i <= total; i++) {
      const btn = document.createElement('button');
      btn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
      btn.textContent = i;
      btn.addEventListener('click', () => { currentPage = i; renderGrid(); });
      pagination.appendChild(btn);
    }
  }

  function openModal(item) {
    activeItem = item;
    modalTitle.textContent = item.title;
    modalCategory.textContent = item.category || '';
    modalDesc.textContent = item.description || '';
    overlay.classList.add('open');
  }

  modalClose.addEventListener('click', () => overlay.classList.remove('open'));

  claimSubmitBtn.addEventListener('click', () => {
    const name = document.getElementById('claimName').value;
    const id = document.getElementById('claimId').value;
    const email = document.getElementById('claimEmail').value;
    const contact = document.getElementById('claimContact').value;
    const proof = document.getElementById('claimProof').value;

    fetch(`${API_BASE}/claims/index.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ item_id: activeItem.id, name, student_id: id, email, contact, proof })
    })
    .then(r => r.json())
    .then(data => {
      refCode.textContent = data.reference_code || 'CLM-DONE';
      claimSection.style.display = 'none';
      claimSuccess.classList.add('visible');
      loadItems();
    });
  });

  typeTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      typeTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      activeType = tab.dataset.type;
      applyFilters();
    });
  });

  searchInput.addEventListener('input', applyFilters);
  catFilter.addEventListener('change', applyFilters);
  locFilter.addEventListener('change', applyFilters);

  // Initialize
  loadItems();

  // Handle front-end dynamic signout routing
  document.querySelector('.nav-avatar').addEventListener('click', () => {
    if (confirm('Sign out of the registry system?')) {
      window.location.href = `api/auth/logout.php`;
    }
  });
</script>
</body>
</html>