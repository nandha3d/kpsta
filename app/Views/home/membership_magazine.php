  <!-- Hero Section -->
  <section class="hero-banner">
    <div class="container">
      <h1 class="hero-title">Membership &amp; Magazine</h1>
    </div>
  </section>

  <!-- Marquee Ticker -->
  <div class="news-ticker-bar">
    <div class="ticker-badge">KPSTA NEWS</div>
    <marquee class="ticker-content" onmouseover="this.stop();" onmouseout="this.start();">
      <?php 
      $CI =& get_instance();
      $CI->load->model('FlashNews_model');
      $dynamic_news = $CI->FlashNews_model->getAll(array('isPublish' => TRUE, 'limit' => 25));
      if(!empty($dynamic_news)) { foreach($dynamic_news as $n) { 
          $link = !empty($n['url']) ? $n['url'] : (!empty($n['path']) ? $n['path'] : '');
          if(!empty($link)): ?>
            <a href="<?php echo htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>" style="color: inherit; text-decoration: none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'" target="_blank"><?php echo $n['description']; ?></a>
        <?php else: ?>
            <span><?php echo $n['description']; ?></span>
        <?php endif; ?>
        &nbsp; &nbsp; | &nbsp; &nbsp; 
      <?php } } else { ?>
        Welcome to Kerala Pradesh School Teachers' Association (KPSTA)
      <?php } ?>
    </marquee>
  </div>

  <main class="page-membership-magazine">
    <div class="container">
      <!-- Breadcrumbs -->
      <div class="page-breadcrumb-wrap">
        <ol class="page-breadcrumb">
          <li><a href="<?php echo base_url(); ?>"><span class="material-symbols-outlined">home</span> Home</a></li>
          <li class="separator">/</li>
          <li class="current">Membership &amp; Magazine</li>
        </ol>
      </div>

      <!-- Portal Options Grid -->
      <div class="portal-options-grid">
        <!-- Option 1: Membership -->
        <a href="<?php echo base_url('membership'); ?>" class="portal-option-card card-membership" id="optionMembership">
          <div class="card-accent-bar bar-orange"></div>
          <div class="card-inner">
            <div class="card-top">
              <div class="card-icon-badge icon-orange">
                <span class="material-symbols-outlined">badge</span>
              </div>
              <div class="card-tag">STATE PORTAL</div>
            </div>
            <div class="card-content">
              <h3 class="card-title">Membership</h3>
              <p class="card-desc">Official portal for KPSTA teachers association membership management, branch &amp; district records, teacher directory, verification, and administrative login.</p>
            </div>
            <ul class="card-feature-list">
              <li><span class="material-symbols-outlined check-icon">check_circle</span> Teacher &amp; School Membership</li>
              <li><span class="material-symbols-outlined check-icon">check_circle</span> District &amp; Sub-District Verification</li>
              <li><span class="material-symbols-outlined check-icon">check_circle</span> Member Directory &amp; Reports</li>
            </ul>
            <div class="card-footer">
              <span class="card-btn btn-membership">
                <span>Go to Membership</span>
                <span class="material-symbols-outlined arrow-icon">arrow_forward</span>
              </span>
            </div>
          </div>
        </a>

        <!-- Option 2: ADHYAPAKA SABDHAM (displays monthly cover pages on this page instead of broken external site) -->
        <a href="#adhyapaka-covers" class="portal-option-card card-magazine" id="optionAdhyapakaSabdham">
          <div class="card-accent-bar bar-teal"></div>
          <div class="card-inner">
            <div class="card-top">
              <div class="card-icon-badge icon-teal">
                <span class="material-symbols-outlined">auto_stories</span>
              </div>
              <div class="card-tag">OFFICIAL MAGAZINE</div>
            </div>
            <div class="card-content">
              <h3 class="card-title">ADHYAPAKA SABDHAM</h3>
              <p class="card-desc">The official monthly educational magazine of KPSTA. Browse the cover pages of every monthly issue on a single page below.</p>
            </div>
            <ul class="card-feature-list">
              <li><span class="material-symbols-outlined check-icon">check_circle</span> Monthly Magazine Cover Pages</li>
              <li><span class="material-symbols-outlined check-icon">check_circle</span> Single-Page Visual Archive</li>
              <li><span class="material-symbols-outlined check-icon">check_circle</span> Download Issues (Where Available)</li>
            </ul>
            <div class="card-footer">
              <span class="card-btn btn-magazine">
                <span>View Monthly Cover Pages</span>
                <span class="material-symbols-outlined arrow-icon">arrow_downward</span>
              </span>
            </div>
          </div>
        </a>
      </div>

      <!-- Adhyapaka Sabdham Monthly Cover Pages Showcase -->
      <?php
        $magazineList = isset($magazines) && is_array($magazines) ? $magazines : [];
        if (empty($magazineList) && isset($CI)) {
            $CI->load->model('AdayapakaSabham_model');
            $magazineList = $CI->AdayapakaSabham_model->getAll(['isPublish' => TRUE, 'limit' => 200, 'offset' => 0]) ?: [];
        }
      ?>
      <section id="adhyapaka-covers" class="adhyapaka-covers-section">
        <div class="adhyapaka-covers-header">
          <div>
            <h2 class="adhyapaka-covers-title">Adhyapaka Sabdham &mdash; Monthly Magazine Covers</h2>
            <p class="adhyapaka-covers-subtitle">Cover pages of every monthly edition in one place. Tap any cover to view full size.</p>
          </div>
        </div>

        <?php if (!empty($magazineList)) { ?>
          <div class="adhyapaka-covers-grid">
            <?php foreach ($magazineList as $row) {
              $coverSrc = !empty($row['image']) ? base_url(ADAYAPAKA_SABHAM_IMAGE . '/' . $row['image']) : base_url('public/images/logo.png');
              $uploadType = $row['upload_type'] ?? '';
              $rawPath = trim((string)($row['path'] ?? ''));
              $fileHref = '';
              if ($rawPath !== '') {
                  $fileHref = ($uploadType === 'file')
                      ? base_url(ADAYAPAKA_SABHAM_FILE . '/' . $rawPath)
                      : $rawPath;
              }
              $titleText = trim((string)($row['description'] ?? 'Adhyapaka Sabdham'));
              if ($titleText === '') {
                  $titleText = 'Adhyapaka Sabdham';
              }
              $issueDateRaw = trim((string)($row['date'] ?? ($row['created_at'] ?? '')));
              $issueMonth = ($issueDateRaw !== '' && $issueDateRaw !== '0000-00-00') ? date('M Y', strtotime($issueDateRaw)) : '';
              $shareUrl = $fileHref !== '' ? $fileHref : base_url('membership-magazine#adhyapaka-covers');
              $waText = "*KPSTA - Adhyapaka Sabdham*\n" . $titleText . ($issueMonth !== '' ? " ($issueMonth)" : '') . "\n" . $shareUrl;
              $waHref = 'https://api.whatsapp.com/send?text=' . rawurlencode($waText);
            ?>
              <article class="mag-cover-card">
                <button type="button" class="mag-cover-thumb-btn" onclick="openMagCoverPreview('<?php echo htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($fileHref, ENT_QUOTES, 'UTF-8'); ?>')" aria-label="View <?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?> cover">
                  <img src="<?php echo htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                  <?php if ($issueMonth !== '') { ?>
                    <span class="mag-month-pill"><?php echo htmlspecialchars($issueMonth, ENT_QUOTES, 'UTF-8'); ?></span>
                  <?php } ?>
                </button>
                <div class="mag-cover-body">
                  <h3 class="mag-cover-title" title="<?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?></h3>
                  <div class="mag-cover-actions">
                    <?php if ($fileHref !== '') { ?>
                      <a href="<?php echo htmlspecialchars($fileHref, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="mag-open-btn">
                        <span class="material-symbols-outlined" style="font-size:16px;">menu_book</span>
                        <span>Read Issue</span>
                      </a>
                    <?php } else { ?>
                      <button type="button" class="mag-open-btn mag-view-only" onclick="openMagCoverPreview('<?php echo htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?>', '')">
                        <span class="material-symbols-outlined" style="font-size:16px;">zoom_in</span>
                        <span>View Cover</span>
                      </button>
                    <?php } ?>
                    <a href="<?php echo $waHref; ?>" target="_blank" rel="noopener noreferrer" class="btn-whatsapp-circle" style="width:34px;height:34px;" title="Share on WhatsApp" aria-label="Share on WhatsApp">
                      <svg viewBox="0 0 24 24" width="18" height="18" fill="white" aria-hidden="true">
                        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.15c-1.38 0-2.74-.35-3.94-1.06l-.29-.17-3.12.82.83-3.04-.19-.31a8.19 8.19 0 0 1-1.25-4.48c0-4.54 3.69-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.82c0 4.54-3.7 8.24-8.24 8.24zm4.51-6.17c-.25-.12-1.47-.72-1.7-.8-.23-.08-.4-.12-.56.12-.17.25-.64.8-.79.97-.14.16-.29.19-.53.07-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.22-1.46-1.36-1.7-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.16.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.83-.2-.48-.4-.42-.56-.43h-.48c-.16 0-.43.06-.65.3-.23.25-.87.85-.87 2.07s.89 2.4 1.01 2.56c.13.17 1.74 2.66 4.22 3.73.59.25 1.05.4 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.11-.23-.17-.48-.29z"/>
                      </svg>
                    </a>
                  </div>
                </div>
              </article>
            <?php } ?>
          </div>
        <?php } else { ?>
          <div class="adhyapaka-empty-state">
            <span class="material-symbols-outlined">menu_book</span>
            <p>Monthly magazine cover pages will appear here once published from the KPSTA Admin panel.</p>
          </div>
        <?php } ?>
      </section>

      <!-- Magazine Cover Fullscreen Preview Modal -->
      <div id="magCoverModal" class="mag-cover-modal" aria-hidden="true" onclick="if(event.target===this) closeMagCoverPreview();">
        <div class="mag-cover-modal-card">
          <button type="button" class="mag-cover-close" onclick="closeMagCoverPreview();" aria-label="Close preview">&times;</button>
          <img id="magCoverModalImg" src="" alt="Magazine Cover">
          <div class="mag-cover-modal-footer">
            <h4 id="magCoverModalTitle"></h4>
            <a id="magCoverModalLink" href="#" target="_blank" rel="noopener noreferrer" class="mag-open-btn" style="display:none;">
              <span class="material-symbols-outlined" style="font-size:16px;">download</span>
              <span>Open Issue PDF</span>
            </a>
          </div>
        </div>
      </div>

      <style>
        .adhyapaka-covers-section {
          max-width: 1040px;
          margin: 44px auto 0;
          padding-top: 32px;
          border-top: 1px solid #e2e8f0;
        }
        .adhyapaka-covers-title {
          font-size: 24px;
          font-weight: 800;
          color: #0f2c33;
          margin: 0 0 6px;
        }
        .adhyapaka-covers-subtitle {
          font-size: 14.5px;
          color: #64748b;
          margin: 0 0 24px;
        }
        .adhyapaka-covers-grid {
          display: grid;
          grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
          gap: 22px;
        }
        .mag-cover-card {
          background: #ffffff;
          border: 1px solid #e2e8f0;
          border-radius: 14px;
          overflow: hidden;
          box-shadow: 0 4px 14px rgba(15, 44, 51, 0.06);
          display: flex;
          flex-direction: column;
          transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .mag-cover-card:hover {
          transform: translateY(-4px);
          box-shadow: 0 12px 26px rgba(1, 109, 119, 0.14);
        }
        .mag-cover-thumb-btn {
          position: relative;
          width: 100%;
          aspect-ratio: 300 / 410;
          padding: 0;
          border: none;
          background: #f1f5f9;
          cursor: pointer;
          overflow: hidden;
          display: block;
        }
        .mag-cover-thumb-btn img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
        }
        .mag-month-pill {
          position: absolute;
          top: 10px;
          right: 10px;
          background: rgba(15, 44, 51, 0.88);
          color: #ffffff;
          font-size: 11px;
          font-weight: 700;
          padding: 4px 9px;
          border-radius: 20px;
        }
        .mag-cover-body {
          padding: 12px 14px 14px;
          display: flex;
          flex-direction: column;
          gap: 10px;
          flex: 1;
          justify-content: space-between;
        }
        .mag-cover-title {
          font-size: 14px;
          font-weight: 700;
          color: #0f1e24;
          margin: 0;
          line-height: 1.35;
        }
        .mag-cover-actions {
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 8px;
        }
        .mag-open-btn {
          display: inline-flex;
          align-items: center;
          gap: 5px;
          padding: 6px 12px;
          border-radius: 8px;
          background: #016d77;
          color: #ffffff;
          font-size: 12.5px;
          font-weight: 600;
          text-decoration: none;
          border: none;
          cursor: pointer;
        }
        .mag-open-btn:hover { background: #01555e; color: #ffffff; }
        .adhyapaka-empty-state {
          background: #ffffff;
          border: 1px dashed #cbd5e1;
          border-radius: 14px;
          padding: 36px 20px;
          text-align: center;
          color: #64748b;
        }
        .adhyapaka-empty-state .material-symbols-outlined {
          font-size: 42px;
          color: #016d77;
          margin-bottom: 8px;
        }
        .mag-cover-modal {
          display: none;
          position: fixed;
          inset: 0;
          background: rgba(15, 23, 42, 0.82);
          z-index: 9999;
          align-items: center;
          justify-content: center;
          padding: 20px;
        }
        .mag-cover-modal.is-open { display: flex; }
        .mag-cover-modal-card {
          position: relative;
          background: #ffffff;
          border-radius: 16px;
          max-width: 520px;
          width: 100%;
          max-height: 90vh;
          overflow: hidden;
          display: flex;
          flex-direction: column;
        }
        .mag-cover-modal-card img {
          max-height: 72vh;
          width: 100%;
          object-fit: contain;
          background: #0f172a;
        }
        .mag-cover-close {
          position: absolute;
          top: 10px;
          right: 10px;
          width: 34px;
          height: 34px;
          border-radius: 50%;
          border: none;
          background: rgba(15, 23, 42, 0.78);
          color: #ffffff;
          font-size: 22px;
          line-height: 1;
          cursor: pointer;
        }
        .mag-cover-modal-footer {
          padding: 14px 18px;
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 12px;
        }
        .mag-cover-modal-footer h4 {
          margin: 0;
          font-size: 15px;
          font-weight: 700;
          color: #0f1e24;
        }
      </style>

      <script>
        function openMagCoverPreview(imgUrl, title, fileUrl) {
          var modal = document.getElementById('magCoverModal');
          document.getElementById('magCoverModalImg').src = imgUrl;
          document.getElementById('magCoverModalTitle').textContent = title || 'Adhyapaka Sabdham';
          var link = document.getElementById('magCoverModalLink');
          if (fileUrl) {
            link.href = fileUrl;
            link.style.display = 'inline-flex';
          } else {
            link.style.display = 'none';
          }
          modal.classList.add('is-open');
          modal.setAttribute('aria-hidden', 'false');
        }
        function closeMagCoverPreview() {
          var modal = document.getElementById('magCoverModal');
          modal.classList.remove('is-open');
          modal.setAttribute('aria-hidden', 'true');
        }
      </script>

      <!-- Support / Contact Card -->
      <div class="portal-help-box">
        <div class="help-icon"><span class="material-symbols-outlined">contact_support</span></div>
        <div class="help-text">
          <strong>Need Assistance?</strong> For any questions regarding Membership registration or Adhyapaka Sabdham magazine subscriptions, contact the KPSTA State Committee office at <strong>0471 - 2575797</strong> or email <strong>kpsta.in@gmail.com</strong>.
        </div>
      </div>
    </div>
  </main>
