  <!-- Hero Section -->
  <section class="hero-banner">
    <div class="container">
      <h1 class="hero-title">LATEST NEWS</h1>
    </div>
  </section>

  <?php
    $newsDate = !empty($news['created_at']) ? display_date($news['created_at'], 'F d, Y') : '';
    $cleanHeading = trim(strip_tags((string)($news['heading'] ?? '')));
    $cleanSnippet = trim(preg_replace('/\s+/', ' ', strip_tags((string)($news['content'] ?? ''))));
    if (mb_strlen($cleanSnippet) > 160) {
        $cleanSnippet = mb_substr($cleanSnippet, 0, 157) . '...';
    }
    $newsUrl = base_url('news/view/' . (int)$news['id']);
    $newsShareText = "*KPSTA News*\n*" . $cleanHeading . "*\n\n" . ($cleanSnippet !== '' ? $cleanSnippet . "\n\n" : '') . $newsUrl;
    $waNewsUrl = 'https://api.whatsapp.com/send?text=' . rawurlencode($newsShareText);
  ?>

  <main style="padding: 2.5rem 0 4.5rem;">
    <div class="container" style="max-width: 880px;">
      <div style="margin-bottom: 18px;">
        <a href="<?php echo base_url('news'); ?>" style="display:inline-flex; align-items:center; gap:6px; color:#016D77; font-weight:700; text-decoration:none;">
          <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
          <span>All News</span>
        </a>
      </div>

      <article style="background:#ffffff; border-radius:16px; border:1px solid #e2e8f0; box-shadow:0 8px 24px rgba(15,30,36,0.08); overflow:hidden;">
        <?php if (!empty($news['image'])) { ?>
          <div style="background:#f8fafc; text-align:center; border-bottom:1px solid #f1f5f9;">
            <img src="<?php echo base_url('uploads/news/' . rawurlencode($news['image'])); ?>" alt="<?php echo htmlspecialchars($cleanHeading, ENT_QUOTES, 'UTF-8'); ?>" style="max-width:100%; max-height:520px; width:auto; height:auto; display:block; margin:0 auto;">
          </div>
        <?php } ?>

        <div style="padding: 1.75rem;">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
            <div style="color:#64748b; font-size:14px; font-weight:600; display:inline-flex; align-items:center; gap:6px;">
              <?php if ($newsDate !== '') { ?>
                <span class="material-symbols-outlined" style="font-size:17px;">calendar_month</span>
                <span><?php echo $newsDate; ?></span>
              <?php } ?>
            </div>
            <a href="<?php echo $waNewsUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn-whatsapp-pill" title="Share on WhatsApp" aria-label="Share on WhatsApp">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="white" aria-hidden="true">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.15c-1.38 0-2.74-.35-3.94-1.06l-.29-.17-3.12.82.83-3.04-.19-.31a8.19 8.19 0 0 1-1.25-4.48c0-4.54 3.69-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.82c0 4.54-3.7 8.24-8.24 8.24zm4.51-6.17c-.25-.12-1.47-.72-1.7-.8-.23-.08-.4-.12-.56.12-.17.25-.64.8-.79.97-.14.16-.29.19-.53.07-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.22-1.46-1.36-1.7-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.16.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.83-.2-.48-.4-.42-.56-.43h-.48c-.16 0-.43.06-.65.3-.23.25-.87.85-.87 2.07s.89 2.4 1.01 2.56c.13.17 1.74 2.66 4.22 3.73.59.25 1.05.4 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.11-.23-.17-.48-.29z"/>
              </svg>
              <span>Share on WhatsApp</span>
            </a>
          </div>

          <h2 style="margin:0 0 16px; color:#0f172a; font-size:clamp(20px, 2.6vw, 28px); line-height:1.35; font-weight:800;"><?php echo htmlspecialchars($cleanHeading, ENT_QUOTES, 'UTF-8'); ?></h2>

          <div style="color:#334155; font-size:15.5px; line-height:1.75; overflow-wrap:break-word;">
            <?php echo $news['content']; ?>
          </div>
        </div>
      </article>

      <?php if (!empty($recentNews)) { ?>
      <section style="margin-top: 2.5rem;">
        <h3 style="margin:0 0 14px; font-size:18px; font-weight:800; color:#0f172a;">More News</h3>
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(min(250px, 100%), 1fr)); gap:16px;">
          <?php foreach ($recentNews as $rn) { ?>
          <a href="<?php echo base_url('news/view/' . (int)$rn['id']); ?>" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:12px; text-decoration:none; display:flex; gap:12px; align-items:center;">
            <?php if (!empty($rn['image'])) { ?>
              <img src="<?php echo base_url('uploads/news/' . rawurlencode($rn['image'])); ?>" alt="" style="width:68px; height:68px; object-fit:cover; border-radius:8px; flex-shrink:0;">
            <?php } ?>
            <div style="min-width:0;">
              <div style="font-size:12px; color:#64748b; margin-bottom:4px;"><?php echo !empty($rn['created_at']) ? display_date($rn['created_at']) : ''; ?></div>
              <div style="font-size:14px; font-weight:700; color:#0f172a; line-height:1.35;"><?php echo htmlspecialchars(trim(strip_tags((string)($rn['heading'] ?? ''))), ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
          </a>
          <?php } ?>
        </div>
      </section>
      <?php } ?>
    </div>
  </main>
