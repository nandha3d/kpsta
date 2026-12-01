<section class="hero-banner">
  <div class="container">
    <h1 class="hero-title">ADHYAPAKA SABDHAM</h1>
  </div>
</section>

<main style="padding: 2.5rem 0 4.5rem;">
  <div class="container">
    <div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
      <div>
        <h2 style="font-size: 1.55rem; font-weight: 800; color: #0f2c33; margin: 0 0 4px;">Monthly Magazine Cover Pages</h2>
        <p style="color: #64748b; margin: 0; font-size: 0.95rem;">Browse every monthly edition of Adhyapaka Sabdham on a single page.</p>
      </div>
      <a href="<?php echo base_url('membership-magazine'); ?>" style="color: #016d77; font-weight: 700; text-decoration: none;">Membership &amp; Magazine &rarr;</a>
    </div>

    <?php if (!empty($content)) { ?>
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 22px;">
        <?php foreach ($content as $row) {
          $uploadType = $row['upload_type'] ?? '';
          $rawPath = trim((string)($row['path'] ?? ''));
          $fileHref = ($rawPath !== '') ? (($uploadType === 'file') ? base_url(ADAYAPAKA_SABHAM_FILE . '/' . $rawPath) : $rawPath) : '';
          $src = !empty($row['image']) ? base_url(ADAYAPAKA_SABHAM_IMAGE . '/' . $row['image']) : base_url('public/images/logo.png');
          $titleText = trim((string)($row['description'] ?? 'Adhyapaka Sabdham'));
          if ($titleText === '') $titleText = 'Adhyapaka Sabdham';
          $issueDateRaw = trim((string)($row['date'] ?? ($row['created_at'] ?? '')));
          $issueMonth = ($issueDateRaw !== '' && $issueDateRaw !== '0000-00-00') ? date('M Y', strtotime($issueDateRaw)) : '';
          $shareUrl = $fileHref !== '' ? $fileHref : base_url('adayapaka_sabham');
          $waHref = 'https://api.whatsapp.com/send?text=' . rawurlencode("*KPSTA - Adhyapaka Sabdham*\n" . $titleText . ($issueMonth !== '' ? " ($issueMonth)" : '') . "\n" . $shareUrl);
        ?>
          <article style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(15,44,51,.06);display:flex;flex-direction:column;">
            <a href="<?php echo htmlspecialchars($fileHref !== '' ? $fileHref : $src, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" style="position:relative;display:block;aspect-ratio:300/410;background:#f1f5f9;">
              <img src="<?php echo htmlspecialchars($src, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?>" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy">
              <?php if ($issueMonth !== '') { ?>
                <span style="position:absolute;top:10px;right:10px;background:rgba(15,44,51,.88);color:#fff;font-size:11px;font-weight:700;padding:4px 9px;border-radius:20px;"><?php echo htmlspecialchars($issueMonth, ENT_QUOTES, 'UTF-8'); ?></span>
              <?php } ?>
            </a>
            <div style="padding:12px 14px 14px;display:flex;flex-direction:column;gap:10px;flex:1;justify-content:space-between;">
              <h3 style="margin:0;font-size:14px;font-weight:700;color:#0f1e24;line-height:1.35;"><?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?></h3>
              <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                <a href="<?php echo htmlspecialchars($fileHref !== '' ? $fileHref : $src, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:8px;background:#016d77;color:#fff;font-size:12.5px;font-weight:600;text-decoration:none;">
                  <span><?php echo $fileHref !== '' ? 'Read Issue' : 'View Cover'; ?></span>
                </a>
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
      <div style="background:#fff;border:1px dashed #cbd5e1;border-radius:14px;padding:3rem;text-align:center;color:#64748b;">
        <p style="margin:0;font-size:1rem;">Monthly Adhyapaka Sabdham cover pages will appear here once uploaded from Admin.</p>
      </div>
    <?php } ?>
  </div>
</main>
