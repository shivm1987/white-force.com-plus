<!-- Position Hiring Poster Generator Modal Content -->
<div class="modal-header custom-modal-header bg-dark text-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
  <div>
    <h4 class="modal-title font-w700 text-white mb-0 d-flex align-items-center gap-2">
      <i class="fa fa-sparkles text-warning"></i> Professional Recruitment Posters (30 Premium Templates)
    </h4>
    <small class="text-white-50">15 White-Collar &bull; 15 Blue-Collar &bull; Strict Fixed Grid Alignment &bull; Ultra HD 3x Scale</small>
  </div>
  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body custom-modal-body p-3 p-md-4 bg-light" id="poster-modal-body">
  <!-- Google Fonts for Modern Typography -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <style>
    /* ====================================================
       STRICT FIXED-ZONE CSS GRID / FLEXBOX ARCHITECTURE
       ==================================================== */
    *, *::before, *::after {
      box-sizing: border-box;
    }

    .poster-customizer-card {
      background: #ffffff;
      border-radius: 14px;
      border: 1px solid #cbd5e1;
      box-shadow: 0 4px 18px rgba(15, 43, 92, 0.06);
    }
    .poster-grid-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(390px, 1fr));
      gap: 30px;
      justify-items: center;
    }
    @media (max-width: 768px) {
      .poster-grid-container {
        grid-template-columns: 1fr;
      }
    }

    .poster-card-wrapper {
      width: 410px;
      max-width: 100%;
      background: #ffffff;
      border-radius: 16px;
      padding: 12px;
      box-shadow: 0 10px 25px -5px rgba(15, 43, 92, 0.1), 0 6px 10px -4px rgba(15, 43, 92, 0.05);
      border: 1px solid #e2e8f0;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .poster-card-wrapper:hover {
      transform: translateY(-4px);
      box-shadow: 0 20px 35px -8px rgba(15, 43, 92, 0.18);
      border-color: #3b82f6;
    }

    /* Fixed Canvas: 384px width x 510px height (Strict predictable vertical rhythm) */
    .poster-canvas {
      width: 384px;
      height: 510px;
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      flex-shrink: 0;
      position: relative;
      user-select: none;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    /* ----------------------------------------------------
       FIXED ZONES (No random floats, exact margins & heights)
       ---------------------------------------------------- */
    /* ZONE 1: HEADER (Height: 44px) */
    .p-zone-header {
      height: 44px;
      padding: 6px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 2px solid rgba(0,0,0,0.08);
      flex-shrink: 0;
    }
    .p-zone-header .brand-logo-box {
      background: #ffffff;
      padding: 3px 10px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    }
    .p-zone-header .brand-logo-box img {
      max-height: 20px;
      max-width: 110px;
      object-fit: contain;
    }
    .p-zone-header .header-badge {
      font-size: 8px;
      font-weight: 800;
      padding: 3px 10px;
      border-radius: 20px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      display: flex;
      align-items: center;
      gap: 4px;
    }

    /* ZONE 2: HEADLINE (Height: 52px) */
    .p-zone-headline {
      height: 52px;
      padding: 4px 14px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      flex-shrink: 0;
    }
    .p-zone-headline .eyebrow {
      font-size: 8px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 1px;
    }
    .p-zone-headline .main-title {
      font-size: 23px;
      font-weight: 900;
      line-height: 1;
      letter-spacing: -0.5px;
      margin: 0;
    }

    /* ZONE 3: ROLE & SALARY (Height: 74px) */
    .p-zone-role-salary {
      height: 74px;
      padding: 0 14px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      flex-shrink: 0;
    }
    .p-zone-role-salary .role-title-box {
      width: 100%;
      border-radius: 6px;
      padding: 5px 8px;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      max-height: 42px;
    }
    .p-zone-role-salary .role-title-box small {
      font-size: 7px;
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: 0.5px;
      line-height: 1;
    }
    .p-zone-role-salary .role-title-box strong {
      font-size: 11.5px;
      font-weight: 900;
      line-height: 1.2;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      width: 100%;
    }
    .p-zone-role-salary .salary-pill {
      font-size: 10px;
      font-weight: 900;
      padding: 3px 14px;
      border-radius: 20px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    }

    /* ZONE 4: VISUAL BANNER PHOTO (Height: 125px) */
    .p-zone-photo {
      height: 125px;
      margin: 0 14px;
      border-radius: 8px;
      overflow: hidden;
      position: relative;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .p-zone-photo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      display: block;
    }
    .p-zone-photo .photo-tag {
      position: absolute;
      bottom: 6px;
      right: 6px;
      padding: 2px 6px;
      border-radius: 4px;
      font-size: 7.5px;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 3px;
      backdrop-filter: blur(4px);
    }

    /* ZONE 5: 4-BOX JOB SPECS GRID (Height: 90px) */
    .p-zone-specs {
      height: 90px;
      padding: 0 14px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
      flex-shrink: 0;
      align-content: center;
    }
    .p-zone-specs .spec-tile {
      height: 38px;
      border-radius: 6px;
      padding: 4px 8px;
      display: flex;
      align-items: center;
      gap: 6px;
      overflow: hidden;
    }
    .p-zone-specs .spec-tile .icon-wrap {
      width: 20px;
      height: 20px;
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 9px;
      flex-shrink: 0;
    }
    .p-zone-specs .spec-tile .text-wrap {
      display: flex;
      flex-direction: column;
      overflow: hidden;
      width: calc(100% - 26px);
    }
    .p-zone-specs .spec-tile .text-wrap small {
      font-size: 6.5px;
      font-weight: 700;
      text-transform: uppercase;
      line-height: 1;
      opacity: 0.85;
    }
    .p-zone-specs .spec-tile .text-wrap strong {
      font-size: 9px;
      font-weight: 800;
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* ZONE 6: CONTACT & CTA FOOTER (Height: 55px) */
    .p-zone-footer {
      height: 55px;
      padding: 6px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-top: 2px solid rgba(0,0,0,0.08);
      flex-shrink: 0;
    }
    .p-zone-footer .contact-info {
      display: flex;
      flex-direction: column;
      gap: 1px;
      max-width: 180px;
      overflow: hidden;
    }
    .p-zone-footer .contact-item {
      font-size: 8px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .p-zone-footer .cta-qr-group {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .p-zone-footer .qr-box {
      background: #ffffff;
      padding: 2px;
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }
    .p-zone-footer .qr-box img {
      width: 32px;
      height: 32px;
      display: block;
    }
    .p-zone-footer .btn-cta {
      font-size: 9px;
      font-weight: 900;
      padding: 6px 12px;
      border-radius: 6px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      display: flex;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      border: none;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    /* Action bar below card */
    .poster-actions {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 12px;
      padding-top: 8px;
      border-top: 1px solid #f1f5f9;
    }

    /* Category Nav Pills */
    .nav-pills-custom .nav-link {
      color: #334155;
      font-weight: 700;
      border-radius: 24px;
      padding: 8px 18px;
      transition: all 0.2s;
    }
    .nav-pills-custom .nav-link.active {
      background-color: #0f2b5c;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(15, 43, 92, 0.3);
    }
  </style>

  @php
    // Dynamic values from position data
    $posName = $position->position_name ?? 'Senior Operations Executive';
    $minSal = $position->min_salary ? ($position->min_salary >= 100000 ? round($position->min_salary/100000, 1) . ' LPA' : number_format($position->min_salary)) : 'Best in Industry';
    $maxSal = $position->max_salary ? ($position->max_salary >= 100000 ? round($position->max_salary/100000, 1) . ' LPA' : number_format($position->max_salary)) : '';
    $salaryDisplay = $maxSal ? "₹ $minSal - $maxSal" : ($minSal != 'Best in Industry' ? "₹ $minSal" : 'Best in Industry');

    $minExp = $position->min_experience ?? 0;
    $maxExp = $position->max_experience ?? 0;
    $expDisplay = ($minExp || $maxExp) ? "{$minExp} - {$maxExp} Yrs" : "0 - 3 Years";

    $locCity = $position->city ?? ($position->location ?? 'Pan India / Hybrid');
    $qualDisplay = $position->qualification ?? '10th / 12th / Any Graduate';
    $recruiterEmail = $recruiter->email ?? ($position->client->email ?? 'careers@white-force.com');
    $recruiterMobile = $recruiter->mobile_no ?? '+91 78800 88000';

    // Direct Live Server Asset Paths
    $assetPath = 'https://white-force.com/plus/poster_images/assets/';
    $wfLogo = 'https://white-force.com/plus/assets/images/whiteforce.png';
    $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode('https://white-force.com/plus/load_poster/' . $position->id . '?apply=1');

    // 15 WHITE-COLLAR TEMPLATES DEFINITIONS
    $whiteCollarThemes = [
      ['id' => 'wc_1', 'name' => 'Sapphire Corporate Executive', 'bg' => '#ffffff', 'header_bg' => '#0f2b5c', 'header_color' => '#ffffff', 'badge_bg' => '#ff6b00', 'badge_color' => '#ffffff', 'title_color' => '#0f2b5c', 'accent_color' => '#ff6b00', 'role_bg' => '#0f2b5c', 'role_color' => '#ffffff', 'sal_bg' => '#ff6b00', 'sal_color' => '#ffffff', 'tile_bg' => '#f8fafc', 'tile_border' => '#e2e8f0', 'footer_bg' => '#0f2b5c', 'footer_color' => '#ffffff', 'cta_bg' => '#ff6b00', 'cta_color' => '#ffffff', 'img' => 'trendy_recruiter_girl_1.jpg', 'tag' => 'Corporate Pro', 'badge_txt' => 'Executive Search'],
      ['id' => 'wc_2', 'name' => 'Obsidian Gold Leadership', 'bg' => '#0f172a', 'header_bg' => '#020617', 'header_color' => '#ffffff', 'badge_bg' => '#f59e0b', 'badge_color' => '#0f172a', 'title_color' => '#ffffff', 'accent_color' => '#f59e0b', 'role_bg' => '#1e293b', 'role_color' => '#ffffff', 'sal_bg' => '#f59e0b', 'sal_color' => '#0f172a', 'tile_bg' => '#1e293b', 'tile_border' => '#334155', 'footer_bg' => '#020617', 'footer_color' => '#ffffff', 'cta_bg' => '#f59e0b', 'cta_color' => '#0f172a', 'img' => 'trendy_recruiter_boy_1.jpg', 'tag' => 'Senior Search', 'badge_txt' => 'High CTC Role'],
      ['id' => 'wc_3', 'name' => 'Emerald Wealth & Advisory', 'bg' => '#ffffff', 'header_bg' => '#064e3b', 'header_color' => '#ffffff', 'badge_bg' => '#10b981', 'badge_color' => '#ffffff', 'title_color' => '#064e3b', 'accent_color' => '#10b981', 'role_bg' => '#064e3b', 'role_color' => '#ffffff', 'sal_bg' => '#10b981', 'sal_color' => '#ffffff', 'tile_bg' => '#f0fdf4', 'tile_border' => '#bbf7d0', 'footer_bg' => '#064e3b', 'footer_color' => '#ffffff', 'cta_bg' => '#10b981', 'cta_color' => '#ffffff', 'img' => 'trendy_recruiter_girl_2.jpg', 'tag' => 'Banking & Wealth', 'badge_txt' => 'Direct Payroll'],
      ['id' => 'wc_4', 'name' => 'Royal Indigo Tech Lead', 'bg' => '#ffffff', 'header_bg' => '#1e1b4b', 'header_color' => '#ffffff', 'badge_bg' => '#6366f1', 'badge_color' => '#ffffff', 'title_color' => '#1e1b4b', 'accent_color' => '#6366f1', 'role_bg' => '#1e1b4b', 'role_color' => '#ffffff', 'sal_bg' => '#6366f1', 'sal_color' => '#ffffff', 'tile_bg' => '#eef2ff', 'tile_border' => '#c7d2fe', 'footer_bg' => '#1e1b4b', 'footer_color' => '#ffffff', 'cta_bg' => '#6366f1', 'cta_color' => '#ffffff', 'img' => 'trendy_recruiter_boy_2.jpg', 'tag' => 'IT & Software', 'badge_txt' => 'Hybrid Tech'],
      ['id' => 'wc_5', 'name' => 'Deep Teal Analytics', 'bg' => '#ffffff', 'header_bg' => '#134e4a', 'header_color' => '#ffffff', 'badge_bg' => '#0d9488', 'badge_color' => '#ffffff', 'title_color' => '#134e4a', 'accent_color' => '#0d9488', 'role_bg' => '#134e4a', 'role_color' => '#ffffff', 'sal_bg' => '#0d9488', 'sal_color' => '#ffffff', 'tile_bg' => '#f0fdfa', 'tile_border' => '#99f6e4', 'footer_bg' => '#134e4a', 'footer_color' => '#ffffff', 'cta_bg' => '#0d9488', 'cta_color' => '#ffffff', 'img' => 'trendy_recruiter_girl_3.jpg', 'tag' => 'Data & Analytics', 'badge_txt' => 'Hot Opening'],
      ['id' => 'wc_6', 'name' => 'Minimalist Slate Corporate', 'bg' => '#ffffff', 'header_bg' => '#0f172a', 'header_color' => '#ffffff', 'badge_bg' => '#2563eb', 'badge_color' => '#ffffff', 'title_color' => '#0f172a', 'accent_color' => '#2563eb', 'role_bg' => '#0f172a', 'role_color' => '#ffffff', 'sal_bg' => '#2563eb', 'sal_color' => '#ffffff', 'tile_bg' => '#f8fafc', 'tile_border' => '#cbd5e1', 'footer_bg' => '#0f172a', 'footer_color' => '#ffffff', 'cta_bg' => '#2563eb', 'cta_color' => '#ffffff', 'img' => 'trendy_office_team.jpg', 'tag' => 'Boardroom Team', 'badge_txt' => 'Corporate Office'],
      ['id' => 'wc_7', 'name' => 'Sunset Crimson & Amber', 'bg' => '#ffffff', 'header_bg' => '#881337', 'header_color' => '#ffffff', 'badge_bg' => '#f59e0b', 'badge_color' => '#881337', 'title_color' => '#881337', 'accent_color' => '#f59e0b', 'role_bg' => '#881337', 'role_color' => '#ffffff', 'sal_bg' => '#f59e0b', 'sal_color' => '#881337', 'tile_bg' => '#fff1f2', 'tile_border' => '#fecdd3', 'footer_bg' => '#881337', 'footer_color' => '#ffffff', 'cta_bg' => '#f59e0b', 'cta_color' => '#881337', 'img' => 'trendy_recruiter_boy_3.jpg', 'tag' => 'Growth Enterprise', 'badge_txt' => 'Fast Track'],
      ['id' => 'wc_8', 'name' => 'FinTech Cyan Velocity', 'bg' => '#082f49', 'header_bg' => '#031926', 'header_color' => '#ffffff', 'badge_bg' => '#06b6d4', 'badge_color' => '#082f49', 'title_color' => '#ffffff', 'accent_color' => '#38bdf8', 'role_bg' => '#075985', 'role_color' => '#ffffff', 'sal_bg' => '#06b6d4', 'sal_color' => '#082f49', 'tile_bg' => '#0c4a6e', 'tile_border' => '#0369a1', 'footer_bg' => '#031926', 'footer_color' => '#ffffff', 'cta_bg' => '#06b6d4', 'cta_color' => '#082f49', 'img' => 'skyscrapers_night.jpg', 'tag' => 'FinTech Pro', 'badge_txt' => 'Global Client'],
      ['id' => 'wc_9', 'name' => 'Executive Charcoal & Gold', 'bg' => '#ffffff', 'header_bg' => '#27272a', 'header_color' => '#ffffff', 'badge_bg' => '#d97706', 'badge_color' => '#ffffff', 'title_color' => '#27272a', 'accent_color' => '#d97706', 'role_bg' => '#27272a', 'role_color' => '#ffffff', 'sal_bg' => '#d97706', 'sal_color' => '#ffffff', 'tile_bg' => '#fafafa', 'tile_border' => '#e4e4e7', 'footer_bg' => '#27272a', 'footer_color' => '#ffffff', 'cta_bg' => '#d97706', 'cta_color' => '#ffffff', 'img' => 'desk_signing.jpg', 'tag' => 'Contract & Direct', 'badge_txt' => 'Premium Search'],
      ['id' => 'wc_10', 'name' => 'Modern Violet Strategy', 'bg' => '#ffffff', 'header_bg' => '#3b0764', 'header_color' => '#ffffff', 'badge_bg' => '#9333ea', 'badge_color' => '#ffffff', 'title_color' => '#3b0764', 'accent_color' => '#9333ea', 'role_bg' => '#3b0764', 'role_color' => '#ffffff', 'sal_bg' => '#9333ea', 'sal_color' => '#ffffff', 'tile_bg' => '#faf5ff', 'tile_border' => '#e9d5ff', 'footer_bg' => '#3b0764', 'footer_color' => '#ffffff', 'cta_bg' => '#9333ea', 'cta_color' => '#ffffff', 'img' => 'trendy_recruiter_girl_1.jpg', 'tag' => 'Strategy & Consulting', 'badge_txt' => 'Walk-In Drive'],
      ['id' => 'wc_11', 'name' => 'Nordic Ice Blue Corporate', 'bg' => '#f0f9ff', 'header_bg' => '#0369a1', 'header_color' => '#ffffff', 'badge_bg' => '#0284c7', 'badge_color' => '#ffffff', 'title_color' => '#0c4a6e', 'accent_color' => '#0284c7', 'role_bg' => '#0369a1', 'role_color' => '#ffffff', 'sal_bg' => '#0284c7', 'sal_color' => '#ffffff', 'tile_bg' => '#ffffff', 'tile_border' => '#bae6fd', 'footer_bg' => '#0369a1', 'footer_color' => '#ffffff', 'cta_bg' => '#0284c7', 'cta_color' => '#ffffff', 'img' => 'skyscrapers_day.jpg', 'tag' => 'MNC Client', 'badge_txt' => 'Immediate Opening'],
      ['id' => 'wc_12', 'name' => 'Metropolitan Electric Blue', 'bg' => '#ffffff', 'header_bg' => '#1d4ed8', 'header_color' => '#ffffff', 'badge_bg' => '#ea580c', 'badge_color' => '#ffffff', 'title_color' => '#1e3a8a', 'accent_color' => '#ea580c', 'role_bg' => '#1e3a8a', 'role_color' => '#ffffff', 'sal_bg' => '#ea580c', 'sal_color' => '#ffffff', 'tile_bg' => '#eff6ff', 'tile_border' => '#bfdbfe', 'footer_bg' => '#1e3a8a', 'footer_color' => '#ffffff', 'cta_bg' => '#ea580c', 'cta_color' => '#ffffff', 'img' => 'exec_chair.jpg', 'tag' => 'Creative & Tech', 'badge_txt' => 'Direct Hiring'],
      ['id' => 'wc_13', 'name' => 'Corporate Bronze & Espresso', 'bg' => '#ffffff', 'header_bg' => '#292524', 'header_color' => '#ffffff', 'badge_bg' => '#b45309', 'badge_color' => '#ffffff', 'title_color' => '#292524', 'accent_color' => '#b45309', 'role_bg' => '#292524', 'role_color' => '#ffffff', 'sal_bg' => '#b45309', 'sal_color' => '#ffffff', 'tile_bg' => '#fafaf9', 'tile_border' => '#e7e5e4', 'footer_bg' => '#292524', 'footer_color' => '#ffffff', 'cta_bg' => '#b45309', 'cta_color' => '#ffffff', 'img' => 'corporate_desk.jpg', 'tag' => 'Management Talent', 'badge_txt' => 'Tier-1 Enterprise'],
      ['id' => 'wc_14', 'name' => 'Platinum Diamond Vanguard', 'bg' => '#0b192c', 'header_bg' => '#020617', 'header_color' => '#ffffff', 'badge_bg' => '#38bdf8', 'badge_color' => '#0b192c', 'title_color' => '#ffffff', 'accent_color' => '#38bdf8', 'role_bg' => '#1e3e62', 'role_color' => '#ffffff', 'sal_bg' => '#38bdf8', 'sal_color' => '#0b192c', 'tile_bg' => '#152942', 'tile_border' => '#23476e', 'footer_bg' => '#020617', 'footer_color' => '#ffffff', 'cta_bg' => '#38bdf8', 'cta_color' => '#0b192c', 'img' => 'trendy_handshake_deal.jpg', 'tag' => 'Key Partnership', 'badge_txt' => 'Executive Board'],
      ['id' => 'wc_15', 'name' => 'Pure Executive Flagship', 'bg' => '#ffffff', 'header_bg' => '#002b66', 'header_color' => '#ffffff', 'badge_bg' => '#f97316', 'badge_color' => '#ffffff', 'title_color' => '#002b66', 'accent_color' => '#f97316', 'role_bg' => '#002b66', 'role_color' => '#ffffff', 'sal_bg' => '#f97316', 'sal_color' => '#ffffff', 'tile_bg' => '#f8fafc', 'tile_border' => '#e2e8f0', 'footer_bg' => '#002b66', 'footer_color' => '#ffffff', 'cta_bg' => '#f97316', 'cta_color' => '#ffffff', 'img' => 'trendy_recruiter_girl_2.jpg', 'tag' => 'White Force Flagship', 'badge_txt' => 'Apply Now']
    ];

    // 15 BLUE-COLLAR TEMPLATES DEFINITIONS
    $blueCollarThemes = [
      ['id' => 'bc_1', 'name' => 'Hazard Yellow Logistics & Warehouse', 'bg' => '#000000', 'header_bg' => '#111827', 'header_color' => '#ffffff', 'badge_bg' => '#facc15', 'badge_color' => '#000000', 'title_color' => '#facc15', 'accent_color' => '#ffffff', 'role_bg' => '#facc15', 'role_color' => '#000000', 'sal_bg' => '#ffffff', 'sal_color' => '#000000', 'tile_bg' => '#1f2937', 'tile_border' => '#374151', 'footer_bg' => '#111827', 'footer_color' => '#ffffff', 'cta_bg' => '#facc15', 'cta_color' => '#000000', 'img' => 'blue_warehouse_worker.jpg', 'tag' => 'Warehouse & Supply', 'badge_txt' => 'Immediate Joining'],
      ['id' => 'bc_2', 'name' => 'Express Delivery & Courier Fleet', 'bg' => '#ffffff', 'header_bg' => '#dc2626', 'header_color' => '#ffffff', 'badge_bg' => '#1f2937', 'badge_color' => '#ffffff', 'title_color' => '#dc2626', 'accent_color' => '#1f2937', 'role_bg' => '#dc2626', 'role_color' => '#ffffff', 'sal_bg' => '#1f2937', 'sal_color' => '#ffffff', 'tile_bg' => '#fef2f2', 'tile_border' => '#fecaca', 'footer_bg' => '#dc2626', 'footer_color' => '#ffffff', 'cta_bg' => '#1f2937', 'cta_color' => '#ffffff', 'img' => 'blue_delivery_rider.jpg', 'tag' => 'Delivery Partner', 'badge_txt' => 'Daily / Weekly Payout'],
      ['id' => 'bc_3', 'name' => 'Factory Machine Operator & Tech', 'bg' => '#ffffff', 'header_bg' => '#1e3a8a', 'header_color' => '#ffffff', 'badge_bg' => '#ea580c', 'badge_color' => '#ffffff', 'title_color' => '#1e3a8a', 'accent_color' => '#ea580c', 'role_bg' => '#1e3a8a', 'role_color' => '#ffffff', 'sal_bg' => '#ea580c', 'sal_color' => '#ffffff', 'tile_bg' => '#eff6ff', 'tile_border' => '#bfdbfe', 'footer_bg' => '#1e3a8a', 'footer_color' => '#ffffff', 'cta_bg' => '#ea580c', 'cta_color' => '#ffffff', 'img' => 'blue_factory_technician.jpg', 'tag' => 'Industrial Plant', 'badge_txt' => 'PF + ESIC + OT'],
      ['id' => 'bc_4', 'name' => 'High-Vis Safety Green Production', 'bg' => '#ffffff', 'header_bg' => '#14532d', 'header_color' => '#ffffff', 'badge_bg' => '#22c55e', 'badge_color' => '#ffffff', 'title_color' => '#14532d', 'accent_color' => '#15803d', 'role_bg' => '#14532d', 'role_color' => '#ffffff', 'sal_bg' => '#22c55e', 'sal_color' => '#052e16', 'tile_bg' => '#f0fdf4', 'tile_border' => '#bbf7d0', 'footer_bg' => '#14532d', 'footer_color' => '#ffffff', 'cta_bg' => '#22c55e', 'cta_color' => '#052e16', 'img' => 'blue_construction_eng.jpg', 'tag' => 'Production Assembly', 'badge_txt' => 'Free Food & Stay'],
      ['id' => 'bc_5', 'name' => 'Automotive Mechanic & Service', 'bg' => '#ffffff', 'header_bg' => '#334155', 'header_color' => '#ffffff', 'badge_bg' => '#f59e0b', 'badge_color' => '#000000', 'title_color' => '#1e293b', 'accent_color' => '#d97706', 'role_bg' => '#334155', 'role_color' => '#ffffff', 'sal_bg' => '#f59e0b', 'sal_color' => '#000000', 'tile_bg' => '#f8fafc', 'tile_border' => '#e2e8f0', 'footer_bg' => '#334155', 'footer_color' => '#ffffff', 'cta_bg' => '#f59e0b', 'cta_color' => '#000000', 'img' => 'blue_mechanic.jpg', 'tag' => 'Automobile Workshop', 'badge_txt' => 'ITI / Experienced'],
      ['id' => 'bc_6', 'name' => 'Tactical Security Officer Force', 'bg' => '#020617', 'header_bg' => '#090d16', 'header_color' => '#ffffff', 'badge_bg' => '#eab308', 'badge_color' => '#000000', 'title_color' => '#ffffff', 'accent_color' => '#eab308', 'role_bg' => '#1e293b', 'role_color' => '#ffffff', 'sal_bg' => '#eab308', 'sal_color' => '#000000', 'tile_bg' => '#0f172a', 'tile_border' => '#1e293b', 'footer_bg' => '#090d16', 'footer_color' => '#ffffff', 'cta_bg' => '#eab308', 'cta_color' => '#000000', 'img' => 'blue_security_guard.jpg', 'tag' => 'Corporate Security', 'badge_txt' => 'Direct Joining'],
      ['id' => 'bc_7', 'name' => 'Heavy Logistics Transport Driver', 'bg' => '#ffffff', 'header_bg' => '#0f172a', 'header_color' => '#ffffff', 'badge_bg' => '#0284c7', 'badge_color' => '#ffffff', 'title_color' => '#0f172a', 'accent_color' => '#0284c7', 'role_bg' => '#0f172a', 'role_color' => '#ffffff', 'sal_bg' => '#0284c7', 'sal_color' => '#ffffff', 'tile_bg' => '#f0f9ff', 'tile_border' => '#bae6fd', 'footer_bg' => '#0f172a', 'footer_color' => '#ffffff', 'cta_bg' => '#0284c7', 'cta_color' => '#ffffff', 'img' => 'blue_logistics_truck.jpg', 'tag' => 'Commercial Driver', 'badge_txt' => 'TR License Req'],
      ['id' => 'bc_8', 'name' => 'Retail Store Executive & Cashier', 'bg' => '#ffffff', 'header_bg' => '#4338ca', 'header_color' => '#ffffff', 'badge_bg' => '#f59e0b', 'badge_color' => '#000000', 'title_color' => '#312e81', 'accent_color' => '#4338ca', 'role_bg' => '#4338ca', 'role_color' => '#ffffff', 'sal_bg' => '#f59e0b', 'sal_color' => '#000000', 'tile_bg' => '#eef2ff', 'tile_border' => '#c7d2fe', 'footer_bg' => '#4338ca', 'footer_color' => '#ffffff', 'cta_bg' => '#f59e0b', 'cta_color' => '#000000', 'img' => 'blue_warehouse_worker.jpg', 'tag' => 'Supermarket Staff', 'badge_txt' => '10th / 12th Pass'],
      ['id' => 'bc_9', 'name' => 'Electrician & Maintenance Hub', 'bg' => '#ffffff', 'header_bg' => '#0369a1', 'header_color' => '#ffffff', 'badge_bg' => '#f97316', 'badge_color' => '#ffffff', 'title_color' => '#0c4a6e', 'accent_color' => '#f97316', 'role_bg' => '#0369a1', 'role_color' => '#ffffff', 'sal_bg' => '#f97316', 'sal_color' => '#ffffff', 'tile_bg' => '#f0f9ff', 'tile_border' => '#bae6fd', 'footer_bg' => '#0369a1', 'footer_color' => '#ffffff', 'cta_bg' => '#f97316', 'cta_color' => '#ffffff', 'img' => 'blue_factory_technician.jpg', 'tag' => 'Electrical Maintenance', 'badge_txt' => 'Free Tool Kit'],
      ['id' => 'bc_10', 'name' => 'Construction Site Supervisor', 'bg' => '#ffffff', 'header_bg' => '#c2410c', 'header_color' => '#ffffff', 'badge_bg' => '#1c1917', 'badge_color' => '#ffffff', 'title_color' => '#9a3412', 'accent_color' => '#c2410c', 'role_bg' => '#c2410c', 'role_color' => '#ffffff', 'sal_bg' => '#1c1917', 'sal_color' => '#ffffff', 'tile_bg' => '#fff7ed', 'tile_border' => '#fed7aa', 'footer_bg' => '#c2410c', 'footer_color' => '#ffffff', 'cta_bg' => '#1c1917', 'cta_color' => '#ffffff', 'img' => 'blue_construction_eng.jpg', 'tag' => 'Civil & Infra', 'badge_txt' => 'Monthly Bonus'],
      ['id' => 'bc_11', 'name' => 'Quick Commerce Biker Fleet', 'bg' => '#ffffff', 'header_bg' => '#b91c1c', 'header_color' => '#ffffff', 'badge_bg' => '#facc15', 'badge_color' => '#000000', 'title_color' => '#991b1b', 'accent_color' => '#dc2626', 'role_bg' => '#b91c1c', 'role_color' => '#ffffff', 'sal_bg' => '#facc15', 'sal_color' => '#000000', 'tile_bg' => '#fef2f2', 'tile_border' => '#fecaca', 'footer_bg' => '#b91c1c', 'footer_color' => '#ffffff', 'cta_bg' => '#facc15', 'cta_color' => '#000000', 'img' => 'blue_delivery_rider.jpg', 'tag' => 'Instant Delivery', 'badge_txt' => 'Joining Bonus ₹3000'],
      ['id' => 'bc_12', 'name' => 'Assembly Line Helper & Operator', 'bg' => '#ffffff', 'header_bg' => '#0f766e', 'header_color' => '#ffffff', 'badge_bg' => '#14b8a6', 'badge_color' => '#ffffff', 'title_color' => '#115e59', 'accent_color' => '#0f766e', 'role_bg' => '#0f766e', 'role_color' => '#ffffff', 'sal_bg' => '#14b8a6', 'sal_color' => '#ffffff', 'tile_bg' => '#f0fdfa', 'tile_border' => '#99f6e4', 'footer_bg' => '#0f766e', 'footer_color' => '#ffffff', 'cta_bg' => '#14b8a6', 'cta_color' => '#ffffff', 'img' => 'blue_factory_technician.jpg', 'tag' => 'Manufacturing Unit', 'badge_txt' => 'Overtime (OT) 2X'],
      ['id' => 'bc_13', 'name' => 'E-Commerce Hub Picker & Packer', 'bg' => '#0f172a', 'header_bg' => '#020617', 'header_color' => '#ffffff', 'badge_bg' => '#f97316', 'badge_color' => '#ffffff', 'title_color' => '#ffffff', 'accent_color' => '#f97316', 'role_bg' => '#1e293b', 'role_color' => '#ffffff', 'sal_bg' => '#f97316', 'sal_color' => '#ffffff', 'tile_bg' => '#1e293b', 'tile_border' => '#334155', 'footer_bg' => '#020617', 'footer_color' => '#ffffff', 'cta_bg' => '#f97316', 'cta_color' => '#ffffff', 'img' => 'blue_warehouse_worker.jpg', 'tag' => 'E-Commerce Hub', 'badge_txt' => 'No Interview / Direct'],
      ['id' => 'bc_14', 'name' => 'Automobile Painter & Denter', 'bg' => '#ffffff', 'header_bg' => '#1e293b', 'header_color' => '#ffffff', 'badge_bg' => '#eab308', 'badge_color' => '#000000', 'title_color' => '#0f172a', 'accent_color' => '#eab308', 'role_bg' => '#1e293b', 'role_color' => '#ffffff', 'sal_bg' => '#eab308', 'sal_color' => '#000000', 'tile_bg' => '#f8fafc', 'tile_border' => '#e2e8f0', 'footer_bg' => '#1e293b', 'footer_color' => '#ffffff', 'cta_bg' => '#eab308', 'cta_color' => '#000000', 'img' => 'blue_mechanic.jpg', 'tag' => 'Body Shop Staff', 'badge_txt' => 'Salary On Time'],
      ['id' => 'bc_15', 'name' => 'Industrial Prime Staffing Force', 'bg' => '#ffffff', 'header_bg' => '#09090b', 'header_color' => '#ffffff', 'badge_bg' => '#ea580c', 'badge_color' => '#ffffff', 'title_color' => '#09090b', 'accent_color' => '#ea580c', 'role_bg' => '#09090b', 'role_color' => '#ffffff', 'sal_bg' => '#ea580c', 'sal_color' => '#ffffff', 'tile_bg' => '#f4f4f5', 'tile_border' => '#e4e4e7', 'footer_bg' => '#09090b', 'footer_color' => '#ffffff', 'cta_bg' => '#ea580c', 'cta_color' => '#ffffff', 'img' => 'blue_logistics_truck.jpg', 'tag' => 'Blue-Collar Prime', 'badge_txt' => 'Apply In 1-Min']
    ];
  @endphp

  <!-- REAL-TIME LIVE CUSTOMIZER TOOLBAR -->
  <div class="poster-customizer-card p-3 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary px-3 py-2 fs-6" style="background-color: #0f2b5c !important;"><i class="fa fa-sliders me-1"></i> Live Poster Customizer</span>
        <span class="text-muted small">Update any detail below &bull; All 30 posters instantly sync in real-time!</span>
      </div>
      <div>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-reset-fields">
          <i class="fa fa-undo me-1"></i> Reset Defaults
        </button>
      </div>
    </div>

    <div class="row g-2">
      <div class="col-md-3 col-sm-6">
        <label class="form-label small fw-bold text-dark mb-1">Job Title / Role</label>
        <input type="text" class="form-control form-control-sm live-input" id="inp-role" value="{{ $posName }}">
      </div>
      <div class="col-md-2 col-sm-6">
        <label class="form-label small fw-bold text-dark mb-1">Salary / CTC</label>
        <input type="text" class="form-control form-control-sm live-input" id="inp-ctc" value="{{ $salaryDisplay }}">
      </div>
      <div class="col-md-2 col-sm-6">
        <label class="form-label small fw-bold text-dark mb-1">Experience</label>
        <input type="text" class="form-control form-control-sm live-input" id="inp-exp" value="{{ $expDisplay }}">
      </div>
      <div class="col-md-2 col-sm-6">
        <label class="form-label small fw-bold text-dark mb-1">Location</label>
        <input type="text" class="form-control form-control-sm live-input" id="inp-loc" value="{{ $locCity }}">
      </div>
      <div class="col-md-3 col-sm-6">
        <label class="form-label small fw-bold text-dark mb-1">Qualification</label>
        <input type="text" class="form-control form-control-sm live-input" id="inp-qual" value="{{ $qualDisplay }}">
      </div>
      <div class="col-md-3 col-sm-6">
        <label class="form-label small fw-bold text-dark mb-1">WhatsApp / Phone</label>
        <input type="text" class="form-control form-control-sm live-input" id="inp-phone" value="{{ $recruiterMobile }}">
      </div>
      <div class="col-md-3 col-sm-6">
        <label class="form-label small fw-bold text-dark mb-1">Contact Email</label>
        <input type="text" class="form-control form-control-sm live-input" id="inp-email" value="{{ $recruiterEmail }}">
      </div>
    </div>
  </div>

  <!-- FILTER TABS -->
  <div class="d-flex justify-content-center mb-4">
    <ul class="nav nav-pills nav-pills-custom gap-2" id="poster-filter-tabs">
      <li class="nav-item">
        <button class="nav-link active filter-btn" data-filter="all">All Posters (30)</button>
      </li>
      <li class="nav-item">
        <button class="nav-link filter-btn" data-filter="white-collar"><i class="fa fa-briefcase me-1"></i> White-Collar Jobs (15)</button>
      </li>
      <li class="nav-item">
        <button class="nav-link filter-btn" data-filter="blue-collar"><i class="fa fa-truck me-1"></i> Blue-Collar Jobs (15)</button>
      </li>
    </ul>
  </div>

  <!-- POSTERS GRID -->
  <div class="poster-grid-container" id="posters-main-grid">

    <!-- ====================================================
         RENDER 15 WHITE-COLLAR POSTERS (Strict Fixed Grid)
         ==================================================== -->
    @foreach($whiteCollarThemes as $index => $t)
    <div class="poster-card-wrapper" data-category="white-collar">
      <div class="poster-canvas" id="poster-canvas-{{ $t['id'] }}" style="background-color: {{ $t['bg'] }};">
        
        <!-- ZONE 1: HEADER -->
        <div class="p-zone-header" style="background-color: {{ $t['header_bg'] }}; color: {{ $t['header_color'] }};">
          <div class="brand-logo-box">
            <img src="{{ $wfLogo }}" alt="White Force">
          </div>
          <div class="header-badge" style="background-color: {{ $t['badge_bg'] }}; color: {{ $t['badge_color'] }};">
            <i class="fa fa-star"></i> {{ $t['badge_txt'] }}
          </div>
        </div>

        <!-- ZONE 2: HEADLINE -->
        <div class="p-zone-headline">
          <div class="eyebrow" style="color: {{ $t['accent_color'] }};">WHITE FORCE CAREER NETWORK</div>
          <h2 class="main-title" style="color: {{ $t['title_color'] }};">
            WE ARE <span style="color: {{ $t['accent_color'] }};">HIRING</span>
          </h2>
        </div>

        <!-- ZONE 3: ROLE & SALARY -->
        <div class="p-zone-role-salary">
          <div class="role-title-box" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
            <small style="opacity: 0.85;">OPEN POSITION</small>
            <strong class="dyn-role">{{ $posName }}</strong>
          </div>
          <div class="salary-pill" style="background-color: {{ $t['sal_bg'] }}; color: {{ $t['sal_color'] }};">
            <i class="fa fa-money-bill-wave"></i> CTC: <span class="dyn-ctc">{{ $salaryDisplay }}</span>
          </div>
        </div>

        <!-- ZONE 4: PHOTO -->
        <div class="p-zone-photo">
          <img src="{{ $assetPath . $t['img'] }}" alt="{{ $t['name'] }}">
          <div class="photo-tag" style="background-color: {{ $t['header_bg'] }}; color: {{ $t['header_color'] }};">
            <i class="fa fa-check-circle text-warning"></i> {{ $t['tag'] }}
          </div>
        </div>

        <!-- ZONE 5: 4-BOX SPECS GRID -->
        <div class="p-zone-specs">
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-briefcase"></i>
            </div>
            <div class="text-wrap">
              <small>Experience</small>
              <strong class="dyn-exp">{{ $expDisplay }}</strong>
            </div>
          </div>
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-map-marker-alt"></i>
            </div>
            <div class="text-wrap">
              <small>Location</small>
              <strong class="dyn-loc">{{ $locCity }}</strong>
            </div>
          </div>
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-graduation-cap"></i>
            </div>
            <div class="text-wrap">
              <small>Education</small>
              <strong class="dyn-qual">{{ $qualDisplay }}</strong>
            </div>
          </div>
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-award"></i>
            </div>
            <div class="text-wrap">
              <small>Work Mode</small>
              <strong>Full-Time Role</strong>
            </div>
          </div>
        </div>

        <!-- ZONE 6: FOOTER -->
        <div class="p-zone-footer" style="background-color: {{ $t['footer_bg'] }}; color: {{ $t['footer_color'] }};">
          <div class="contact-info">
            <div class="contact-item">
              <i class="fab fa-whatsapp text-success"></i> <span class="dyn-phone">{{ $recruiterMobile }}</span>
            </div>
            <div class="contact-item">
              <i class="fa fa-envelope text-warning"></i> <span class="dyn-email">{{ $recruiterEmail }}</span>
            </div>
          </div>
          <div class="cta-qr-group">
            <div class="qr-box">
              <img src="{{ $qrCodeUrl }}" alt="Scan QR">
            </div>
            <button type="button" class="btn-cta" style="background-color: {{ $t['cta_bg'] }}; color: {{ $t['cta_color'] }};">
              APPLY NOW <i class="fa fa-arrow-right"></i>
            </button>
          </div>
        </div>

      </div>

      <div class="poster-actions">
        <span class="badge bg-light text-dark border">White-Collar #{{ $index + 1 }} &bull; {{ $t['name'] }}</span>
        <button class="btn btn-sm btn-primary btn-download" style="background-color: {{ $t['header_bg'] }}; border-color: {{ $t['accent_color'] }};" data-target="poster-canvas-{{ $t['id'] }}" data-name="Poster_WhiteCollar_{{ $index + 1 }}_{{ $position->id }}">
          <i class="fa fa-download me-1"></i> 3x HD Download
        </button>
      </div>
    </div>
    @endforeach

    <!-- ====================================================
         RENDER 15 BLUE-COLLAR POSTERS (Strict Fixed Grid)
         ==================================================== -->
    @foreach($blueCollarThemes as $index => $t)
    <div class="poster-card-wrapper" data-category="blue-collar">
      <div class="poster-canvas" id="poster-canvas-{{ $t['id'] }}" style="background-color: {{ $t['bg'] }};">
        
        <!-- ZONE 1: HEADER -->
        <div class="p-zone-header" style="background-color: {{ $t['header_bg'] }}; color: {{ $t['header_color'] }};">
          <div class="brand-logo-box">
            <img src="{{ $wfLogo }}" alt="White Force">
          </div>
          <div class="header-badge" style="background-color: {{ $t['badge_bg'] }}; color: {{ $t['badge_color'] }};">
            <i class="fa fa-bolt"></i> {{ $t['badge_txt'] }}
          </div>
        </div>

        <!-- ZONE 2: HEADLINE -->
        <div class="p-zone-headline">
          <div class="eyebrow" style="color: {{ $t['accent_color'] }};">URGENT BLUE-COLLAR HIRING</div>
          <h2 class="main-title" style="color: {{ $t['title_color'] }};">
            WE ARE <span style="color: {{ $t['accent_color'] }};">HIRING!</span>
          </h2>
        </div>

        <!-- ZONE 3: ROLE & SALARY -->
        <div class="p-zone-role-salary">
          <div class="role-title-box" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
            <small style="opacity: 0.85;">JOB VACANCY</small>
            <strong class="dyn-role">{{ $posName }}</strong>
          </div>
          <div class="salary-pill" style="background-color: {{ $t['sal_bg'] }}; color: {{ $t['sal_color'] }};">
            <i class="fa fa-wallet"></i> SALARY: <span class="dyn-ctc">{{ $salaryDisplay }}</span>
          </div>
        </div>

        <!-- ZONE 4: PHOTO -->
        <div class="p-zone-photo">
          <img src="{{ $assetPath . $t['img'] }}" alt="{{ $t['name'] }}">
          <div class="photo-tag" style="background-color: {{ $t['header_bg'] }}; color: {{ $t['header_color'] }};">
            <i class="fa fa-shield-alt text-warning"></i> {{ $t['tag'] }}
          </div>
        </div>

        <!-- ZONE 5: 4-BOX SPECS GRID -->
        <div class="p-zone-specs">
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-briefcase"></i>
            </div>
            <div class="text-wrap">
              <small>Experience</small>
              <strong class="dyn-exp">{{ $expDisplay }}</strong>
            </div>
          </div>
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-map-marker-alt"></i>
            </div>
            <div class="text-wrap">
              <small>Job Location</small>
              <strong class="dyn-loc">{{ $locCity }}</strong>
            </div>
          </div>
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-graduation-cap"></i>
            </div>
            <div class="text-wrap">
              <small>Qualification</small>
              <strong class="dyn-qual">{{ $qualDisplay }}</strong>
            </div>
          </div>
          <div class="spec-tile" style="background-color: {{ $t['tile_bg'] }}; border: 1px solid {{ $t['tile_border'] }};">
            <div class="icon-wrap" style="background-color: {{ $t['role_bg'] }}; color: {{ $t['role_color'] }};">
              <i class="fa fa-gift"></i>
            </div>
            <div class="text-wrap">
              <small>Extra Benefits</small>
              <strong>PF + ESIC + OT</strong>
            </div>
          </div>
        </div>

        <!-- ZONE 6: FOOTER -->
        <div class="p-zone-footer" style="background-color: {{ $t['footer_bg'] }}; color: {{ $t['footer_color'] }};">
          <div class="contact-info">
            <div class="contact-item">
              <i class="fab fa-whatsapp text-success"></i> <span class="dyn-phone">{{ $recruiterMobile }}</span>
            </div>
            <div class="contact-item">
              <i class="fa fa-envelope text-warning"></i> <span class="dyn-email">{{ $recruiterEmail }}</span>
            </div>
          </div>
          <div class="cta-qr-group">
            <div class="qr-box">
              <img src="{{ $qrCodeUrl }}" alt="Scan QR">
            </div>
            <button type="button" class="btn-cta" style="background-color: {{ $t['cta_bg'] }}; color: {{ $t['cta_color'] }};">
              CALL / APPLY <i class="fa fa-phone"></i>
            </button>
          </div>
        </div>

      </div>

      <div class="poster-actions">
        <span class="badge bg-light text-dark border">Blue-Collar #{{ $index + 1 }} &bull; {{ $t['name'] }}</span>
        <button class="btn btn-sm btn-dark btn-download" style="background-color: {{ $t['header_bg'] }}; border-color: {{ $t['badge_bg'] }};" data-target="poster-canvas-{{ $t['id'] }}" data-name="Poster_BlueCollar_{{ $index + 1 }}_{{ $position->id }}">
          <i class="fa fa-download me-1"></i> 3x HD Download
        </button>
      </div>
    </div>
    @endforeach

  </div> <!-- /poster-grid-container -->
</div>

<div class="modal-footer bg-light border-top d-flex justify-content-between">
  <div class="text-muted small">
    <i class="fa fa-check-circle text-success me-1"></i> <strong>30 Strict Grid Posters Ready</strong> (15 White-Collar + 15 Blue-Collar) &bull; Zero layout shifting &bull; Ultra HD 3x Scale Download ready.
  </div>
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>

<!-- JAVASCRIPT LOGIC -->
<script>
  (function() {
    // 1. Real-time Live Customizer binding
    const defaultData = {
      role: @json($posName),
      ctc: @json($salaryDisplay),
      exp: @json($expDisplay),
      loc: @json($locCity),
      qual: @json($qualDisplay),
      phone: @json($recruiterMobile),
      email: @json($recruiterEmail)
    };

    function updateLivePosters() {
      const role = document.getElementById('inp-role').value || defaultData.role;
      const ctc = document.getElementById('inp-ctc').value || defaultData.ctc;
      const exp = document.getElementById('inp-exp').value || defaultData.exp;
      const loc = document.getElementById('inp-loc').value || defaultData.loc;
      const qual = document.getElementById('inp-qual').value || defaultData.qual;
      const phone = document.getElementById('inp-phone').value || defaultData.phone;
      const email = document.getElementById('inp-email').value || defaultData.email;

      document.querySelectorAll('.dyn-role').forEach(el => el.textContent = role);
      document.querySelectorAll('.dyn-ctc').forEach(el => el.textContent = ctc);
      document.querySelectorAll('.dyn-exp').forEach(el => el.textContent = exp);
      document.querySelectorAll('.dyn-loc').forEach(el => el.textContent = loc);
      document.querySelectorAll('.dyn-qual').forEach(el => el.textContent = qual);
      document.querySelectorAll('.dyn-phone').forEach(el => el.textContent = phone);
      document.querySelectorAll('.dyn-email').forEach(el => el.textContent = email);
    }

    document.querySelectorAll('.live-input').forEach(input => {
      input.addEventListener('input', updateLivePosters);
    });

    const resetBtn = document.getElementById('btn-reset-fields');
    if (resetBtn) {
      resetBtn.addEventListener('click', function() {
        document.getElementById('inp-role').value = defaultData.role;
        document.getElementById('inp-ctc').value = defaultData.ctc;
        document.getElementById('inp-exp').value = defaultData.exp;
        document.getElementById('inp-loc').value = defaultData.loc;
        document.getElementById('inp-qual').value = defaultData.qual;
        document.getElementById('inp-phone').value = defaultData.phone;
        document.getElementById('inp-email').value = defaultData.email;
        updateLivePosters();
      });
    }

    // 2. Category Filter Tabs
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        const filter = this.getAttribute('data-filter');
        document.querySelectorAll('.poster-card-wrapper').forEach(card => {
          if (filter === 'all' || card.getAttribute('data-category') === filter) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    // 3. High-Resolution Crystal Clear HTML2Canvas Download (Scale 3x ~ 1200x1600+ Ultra HD)
    document.querySelectorAll('.btn-download').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('data-target');
        const filename = (this.getAttribute('data-name') || 'Job_Poster') + '.png';
        const canvasElement = document.getElementById(targetId);

        if (!canvasElement) {
          alert('Poster element not found!');
          return;
        }

        const originalBtnText = this.innerHTML;
        this.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Generating HD...';
        this.disabled = true;

        html2canvas(canvasElement, {
          scale: 3, // 3x ultra-high resolution
          useCORS: true,
          allowTaint: true,
          backgroundColor: null,
          logging: false
        }).then(canvas => {
          const link = document.createElement('a');
          link.download = filename;
          link.href = canvas.toDataURL('image/png', 1.0);
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);

          this.innerHTML = '<i class="fa fa-check me-1"></i> Downloaded!';
          setTimeout(() => {
            this.innerHTML = originalBtnText;
            this.disabled = false;
          }, 2000);
        }).catch(err => {
          console.error('Download error:', err);
          alert('Could not export poster. Please try again.');
          this.innerHTML = originalBtnText;
          this.disabled = false;
        });
      });
    });
  })();
</script>
