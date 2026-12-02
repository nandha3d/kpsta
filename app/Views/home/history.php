  <!-- Top Hairline Reading Progress -->
  <div class="hx-progress-rail" aria-hidden="true">
    <div class="hx-progress-fill" id="hxProgressFill"></div>
  </div>

  <!-- Standard Slim KPSTA Inner Page Banner -->
  <section class="hero-banner hx-hero">
    <div class="container">
      <h1 class="hero-title">History</h1>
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
        KPSTA സംസ്ഥാന ഭാരവാഹികളുടെ സത്യപ്രതിജ്ഞ @ എറണാകുളം 22.02.2026
      <?php } ?>
    </marquee>
  </div>

  <!-- Uses KPSTA main bg.png + mint wash directly with ZERO gray overlay box -->
  <main class="hx-page" lang="ml">
    <div class="container hx-container">

      <!-- Unboxed Broadsheet Utility Header -->
      <div class="hx-masthead-topbar">
        <div class="page-breadcrumb-wrap" style="margin-bottom: 0;">
          <ol class="page-breadcrumb">
            <li><a href="<?php echo base_url(); ?>"><span class="material-symbols-outlined">home</span> Home</a></li>
            <li class="separator">/</li>
            <li><a href="<?php echo base_url('OfficeBearer'); ?>">Organization</a></li>
            <li class="separator">/</li>
            <li class="current">History</li>
          </ol>
        </div>

        <div class="hx-toolbar">
          <div class="hx-search-box" role="search">
            <span class="material-symbols-outlined">search</span>
            <input type="search" id="hxSearchInput" placeholder="തിരയുക (1931, AMETU, പാരിറ്റി...)" aria-label="Search KPSTA history">
            <span class="hx-search-status" id="hxSearchStatus"></span>
            <button type="button" class="hx-search-nav" id="hxSearchPrev" title="Previous match" hidden aria-label="Previous search match">
              <span class="material-symbols-outlined">keyboard_arrow_up</span>
            </button>
            <button type="button" class="hx-search-nav" id="hxSearchNext" title="Next match" hidden aria-label="Next search match">
              <span class="material-symbols-outlined">keyboard_arrow_down</span>
            </button>
            <button type="button" class="hx-search-clear" id="hxSearchClear" title="Clear search" hidden aria-label="Clear search">&times;</button>
          </div>

          <div class="hx-font-control" role="group" aria-label="Font size">
            <button type="button" class="hx-font-btn" data-size="15.5" title="Compact text">A-</button>
            <button type="button" class="hx-font-btn active" data-size="17" title="Default text">A</button>
            <button type="button" class="hx-font-btn" data-size="19.5" title="Large text">A+</button>
          </div>

          <a href="https://api.whatsapp.com/send?text=<?php echo rawurlencode("*അദ്ധ്യാപക സംഘടനചരിത്രവും കെ.പി.എസ്.ടി.എ. യുടെ ആവിർഭാവവും*\nKPSTA History:\n" . base_url('history')); ?>" target="_blank" rel="noopener noreferrer" class="btn-whatsapp-pill">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.15c-1.38 0-2.74-.35-3.94-1.06l-.29-.17-3.12.82.83-3.04-.19-.31a8.19 8.19 0 0 1-1.25-4.48c0-4.54 3.69-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.82c0 4.54-3.7 8.24-8.24 8.24zm4.51-6.17c-.25-.12-1.47-.72-1.7-.8-.23-.08-.4-.12-.56.12-.17.25-.64.8-.79.97-.14.16-.29.19-.53.07-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.22-1.46-1.36-1.7-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.16.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.83-.2-.48-.4-.42-.56-.43h-.48c-.16 0-.43.06-.65.3-.23.25-.87.85-.87 2.07s.89 2.4 1.01 2.56c.13.17 1.74 2.66 4.22 3.73.59.25 1.05.4 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.11-.23-.17-.48-.29z"/>
            </svg>
            <span>Share</span>
          </a>
        </div>
      </div>

      <!-- Unboxed Open Broadsheet Masthead (Direct typography on light KPSTA canvas — ZERO gray overlay!) -->
      <header class="hx-broadsheet-head" id="ch-intro">
        <div class="hx-edition-meta">
          <span class="hx-meta-brand">KERALA PRADESH SCHOOL TEACHERS' ASSOCIATION</span>
          <span class="hx-meta-sep" aria-hidden="true">/</span>
          <span class="hx-meta-span">HISTORICAL ARCHIVE · 1817 – PRESENT</span>
          <span class="hx-meta-chapters">22 CHAPTERS · 4 ERAS</span>
        </div>

        <div class="hx-title-grid">
          <div class="hx-headline-col">
            <h2 class="hx-main-title">അദ്ധ്യാപക സംഘടനചരിത്രവും കെ.പി.എസ്.ടി.എ. യുടെ ആവിർഭാവവും</h2>
            <p class="hx-headline-lead">Uniting teachers across Malabar, Cochin, and Travancore into a single democratic movement for public education and the dignity of teaching.</p>
          </div>

          <div class="hx-prolog-col">
            <p class="hx-dropcap">ദേശീയ പ്രസ്ഥാന കാലഘട്ടം മുതൽ ഇന്ത്യയിലെ അധ്യാപക മേഖല സംഘടിക്കാനുള്ള ശ്രമങ്ങൾ ആരംഭിച്ചിരുന്നു. ഇന്ത്യൻ സ്വാതന്ത്യസമര പ്രസ്ഥാനം വിദ്യാഭ്യാസ രംഗത്ത് ശ്രദ്ധചെലുത്താൻ തുടങ്ങിയതോടെ അധ്യാപകമേഖലയിൽ പുത്തനുണർവ് പ്രകടമായി.</p>
            <p>1885 ൽ ഇന്ത്യൻ നാഷണൽ കോൺഗ്രസ് രൂപീകരിക്കപ്പെടുകയും ദേശീയ പ്രസ്ഥാനം ശക്തിപ്പെടുകയും ചെയ്തു. 1906 ൽ കൽക്കത്തയിൽ വെച്ചുനടന്ന കോൺഗ്രസ്സ് സമ്മേളനത്തിൽ അതിൻ്റെ ലക്ഷ്യം സ്വരാജ് ആണെന്നു പ്രഖ്യാപിക്കുകയും ദേശീയ വിദ്യാഭ്യാസ പ്രചാരണം മുഖ്യ അജണ്ടയായി ഏറ്റെടുക്കുകയും ചെയ്തു. ആ വർഷം തന്നെ ഒരു വിദ്യാഭ്യാസ സമിതി രൂപീകരിച്ച് കോൺഗ്രസ്സ് അതിൻ്റെ കൃത്യം നിർവ്വഹിക്കുകയും ചെയ്തു.</p>
          </div>
        </div>
      </header>

      <!-- Interactive Heritage Chronology Dial (Clean Architectural Track + Live Spotlight Explorer) -->
      <section class="hx-dial-section" aria-label="Interactive Milestone Chronology">
        <div class="hx-dial-top">
          <div class="hx-dial-heading">
            <span class="hx-dial-kicker">INTERACTIVE CHRONOLOGY · ചരിത്ര നാഴികക്കല്ലുകൾ</span>
            <span class="hx-dial-hint">ഏതെങ്കിലും വർഷത്തിൽ ക്ലിക്ക് ചെയ്യൂ · Click a year to inspect</span>
          </div>
          <div class="hx-dial-arrows">
            <button type="button" class="hx-dial-step-btn" id="hxDialPrev" aria-label="Previous milestone">
              <span class="material-symbols-outlined">west</span>
            </button>
            <span class="hx-dial-counter" id="hxDialCounter">1 / 7</span>
            <button type="button" class="hx-dial-step-btn" id="hxDialNext" aria-label="Next milestone">
              <span class="material-symbols-outlined">east</span>
            </button>
          </div>
        </div>

        <div class="hx-dial-track" role="tablist" aria-label="Major milestones">
          <button type="button" class="hx-dial-node active" role="tab" aria-selected="true" data-idx="0">
            <span class="node-yr">1931</span>
            <span class="node-dot" aria-hidden="true"></span>
            <span class="node-name">MAETU · മണപ്പുറം</span>
          </button>
          <button type="button" class="hx-dial-node" role="tab" aria-selected="false" data-idx="1">
            <span class="node-yr">1936</span>
            <span class="node-dot" aria-hidden="true"></span>
            <span class="node-name">AMETU · വടകര</span>
          </button>
          <button type="button" class="hx-dial-node" role="tab" aria-selected="false" data-idx="2">
            <span class="node-yr">1958</span>
            <span class="node-dot" aria-hidden="true"></span>
            <span class="node-name">KAPTU · ജനുവരി 1</span>
          </button>
          <button type="button" class="hx-dial-node" role="tab" aria-selected="false" data-idx="3">
            <span class="node-yr">1939</span>
            <span class="node-dot" aria-hidden="true"></span>
            <span class="node-name">PSTA · തിരുകൊച്ചി</span>
          </button>
          <button type="button" class="hx-dial-node" role="tab" aria-selected="false" data-idx="4">
            <span class="node-yr">1991</span>
            <span class="node-dot" aria-hidden="true"></span>
            <span class="node-name">GSTU · ആഗസ്റ്റ് 14</span>
          </button>
          <button type="button" class="hx-dial-node" role="tab" aria-selected="false" data-idx="5">
            <span class="node-yr">2010</span>
            <span class="node-dot" aria-hidden="true"></span>
            <span class="node-name">KPSTU · മലപ്പുറം</span>
          </button>
          <button type="button" class="hx-dial-node is-kpsta" role="tab" aria-selected="false" data-idx="6">
            <span class="node-yr">2016</span>
            <span class="node-dot" aria-hidden="true"></span>
            <span class="node-name">KPSTA · കോഴിക്കോട്</span>
          </button>
        </div>

        <div class="hx-dial-spotlight" id="hxDialSpotlight" role="tabpanel">
          <div class="spotlight-badge" id="hxSpotDate">1931 നവംബർ 16</div>
          <div class="spotlight-body">
            <h3 id="hxSpotTitle">മണപ്പുറം എയ്ഡഡ് എലിമെൻ്ററി സ്കൂൾ അദ്ധ്യാപക യൂണിയൻ (MAETU)</h3>
            <p id="hxSpotDesc">പൊന്നാനി താലൂക്കിലെ നാട്ടിക ഫർക്കയിൽ മണപ്പുറം എന്ന സ്ഥലത്ത് 16 അദ്ധ്യാപകർ പങ്കെടുത്ത ആദ്യയോഗത്തിൽ കേരളത്തിലെ ആദ്യത്തെ അധ്യാപക സംഘടന ജന്മമെടുത്തു.</p>
          </div>
          <a href="#ch-first-union" class="spotlight-jump" id="hxSpotLink">
            <span>അദ്ധ്യായം വായിക്കുക</span>
            <span class="material-symbols-outlined">south_east</span>
          </a>
        </div>
      </section>

      <!-- Interactive Era Filter Bar -->
      <nav class="hx-era-bar" aria-label="Filter Chronicle by Era">
        <button type="button" class="hx-era-tab active" data-era="all">
          <span class="era-code">ALL</span>
          <span>മുഴുവൻ ചരിത്രവും (22)</span>
        </button>
        <button type="button" class="hx-era-tab" data-era="era1">
          <span class="era-code">1817–1943</span>
          <span>പ്രാരംഭ സമരങ്ങൾ (01–07)</span>
        </button>
        <button type="button" class="hx-era-tab" data-era="era2">
          <span class="era-code">1942–2016</span>
          <span>സംഘടനാ ഏകോപനം (08–13)</span>
        </button>
        <button type="button" class="hx-era-tab" data-era="era3">
          <span class="era-code">1956–1997</span>
          <span>ആദ്യ ശമ്പളവും നേട്ടങ്ങളും (14–16)</span>
        </button>
        <button type="button" class="hx-era-tab" data-era="era4">
          <span class="era-code">1959–2016</span>
          <span>സമരങ്ങളും പാക്കേജും (17–22)</span>
        </button>
      </nav>

      <!-- Mobile Compact Chapter Drawer -->
      <div class="hx-mobile-index">
        <button type="button" class="hx-mobile-toggle" id="hxMobileIdxBtn" aria-expanded="false">
          <span id="hxMobileCurrentLabel">അദ്ധ്യായ സൂചിക · 22 അദ്ധ്യായങ്ങൾ</span>
          <span class="material-symbols-outlined">expand_more</span>
        </button>
        <div class="hx-mobile-list" id="hxMobileDrawer">
          <a href="#ch-origins">01 · അദ്ധ്യാപക സംഘടനകൾ ഉടലെടുക്കുന്നു</a>
          <a href="#ch-first-union">02 · കേരളത്തിലെ ആദ്യത്തെ അധ്യാപക സംഘടന</a>
          <a href="#ch-ametu">03 · AMETU (1936)</a>
          <a href="#ch-struggles">04 · സമരതീഷ്ണമായ നാളുകൾ</a>
          <a href="#ch-political">05 · അദ്ധ്യാപകർക്ക് രാഷ്ട്രീയസ്വാതന്ത്ര്യം</a>
          <a href="#ch-gurujana">06 · ഗുരുജനസമാജ ബഹിഷ്കരണം</a>
          <a href="#ch-mouthpiece">07 · യൂണിയൻ മുഖപത്രം</a>
          <a href="#ch-pension">08 · പെൻഷൻ അനുവദിക്കുന്നു</a>
          <a href="#ch-kaptu">09 · കെ.എ.പി.ടി. യൂണിയൻ (KAPTU)</a>
          <a href="#ch-psta">10 · പി.എസ്.ടി.എ.</a>
          <a href="#ch-kpstu">11 · കെ.പി.എസ്.ടി.യു. വിൻ്റെ ആവിർഭാവം</a>
          <a href="#ch-gstu">12 · സർക്കാർ സ്കൂൾ സംഘടന (ജി.എസ്.ടി.യു.)</a>
          <a href="#ch-kpsta">13 · കെ.പി.എസ്.ടി.എ. KPSTA</a>
          <a href="#ch-after-state">14 · സംസ്ഥാനരൂപീകരണത്തിനു ശേഷമുള്ള നേട്ടങ്ങൾ</a>
          <a href="#ch-first-pay">15 · ആദ്യ ശമ്പള നിരക്കുകൾ</a>
          <a href="#ch-achievements">16 · കൈവരിച്ച നേട്ടങ്ങൾ (1958–1997)</a>
          <a href="#ch-ker">17 · കേരള വിദ്യാഭ്യാസ നിയമവും സ്കൂളടപ്പു സമരവും</a>
          <a href="#ch-retirement">18 · വിരാമാനുകൂല്യങ്ങൾ നേടുന്നു</a>
          <a href="#ch-parity">19 · തുല്യതക്കുവേണ്ടിയുള്ള സമരം അഥവാ പാരിറ്റി സമരം</a>
          <a href="#ch-protection">20 · ജോലി സ്ഥിരത</a>
          <a href="#ch-patrika">21 · യൂണിയൻ പത്രിക &amp; അദ്ധ്യാപകശബ്ദം</a>
          <a href="#ch-package">22 · വിദ്യാഭ്യാസ പാക്കേജ്</a>
        </div>
      </div>

      <!-- Wide 1425px Two-Column Reader (Architectural Spine Index + Crisp Pure-White Reading Surface) -->
      <div class="hx-reader-grid">

        <!-- Minimalist Sticky Spine Sidebar (No AI box-in-box, clean architectural rail) -->
        <aside class="hx-spine-rail" aria-label="Chapter Index">
          <div class="hx-spine-header">
            <span class="hx-spine-kicker">INDEX · അദ്ധ്യായ സൂചിക</span>
            <span class="hx-spine-pct" id="hxReadPct">0% read</span>
          </div>

          <nav class="hx-spine-nav" id="hxSpineNav">
            <a href="#ch-origins" class="spine-link active" data-target="ch-origins" data-era="era1"><span class="sp-dot"></span><span class="sp-yr">1817</span><span class="sp-lbl">അദ്ധ്യാപക സംഘടനകൾ ഉടലെടുക്കുന്നു</span></a>
            <a href="#ch-first-union" class="spine-link" data-target="ch-first-union" data-era="era1"><span class="sp-dot"></span><span class="sp-yr">1931</span><span class="sp-lbl">കേരളത്തിലെ ആദ്യത്തെ അധ്യാപക സംഘടന</span></a>
            <a href="#ch-ametu" class="spine-link" data-target="ch-ametu" data-era="era1"><span class="sp-dot"></span><span class="sp-yr">1936</span><span class="sp-lbl">AMETU രൂപീകരണം</span></a>
            <a href="#ch-struggles" class="spine-link" data-target="ch-struggles" data-era="era1"><span class="sp-dot"></span><span class="sp-yr">04</span><span class="sp-lbl">സമരതീഷ്ണമായ നാളുകൾ</span></a>
            <a href="#ch-political" class="spine-link" data-target="ch-political" data-era="era1"><span class="sp-dot"></span><span class="sp-yr">05</span><span class="sp-lbl">രാഷ്ട്രീയസ്വാതന്ത്ര്യം</span></a>
            <a href="#ch-gurujana" class="spine-link" data-target="ch-gurujana" data-era="era1"><span class="sp-dot"></span><span class="sp-yr">1939</span><span class="sp-lbl">ഗുരുജനസമാജ ബഹിഷ്കരണം</span></a>
            <a href="#ch-mouthpiece" class="spine-link" data-target="ch-mouthpiece" data-era="era1"><span class="sp-dot"></span><span class="sp-yr">1943</span><span class="sp-lbl">യൂണിയൻ മുഖപത്രം</span></a>
            <a href="#ch-pension" class="spine-link" data-target="ch-pension" data-era="era2"><span class="sp-dot"></span><span class="sp-yr">1955</span><span class="sp-lbl">പെൻഷൻ അനുവദിക്കുന്നു</span></a>
            <a href="#ch-kaptu" class="spine-link" data-target="ch-kaptu" data-era="era2"><span class="sp-dot"></span><span class="sp-yr">1958</span><span class="sp-lbl">കെ.എ.പി.ടി. യൂണിയൻ (KAPTU)</span></a>
            <a href="#ch-psta" class="spine-link" data-target="ch-psta" data-era="era2"><span class="sp-dot"></span><span class="sp-yr">1939</span><span class="sp-lbl">പി.എസ്.ടി.എ.</span></a>
            <a href="#ch-kpstu" class="spine-link" data-target="ch-kpstu" data-era="era2"><span class="sp-dot"></span><span class="sp-yr">2010</span><span class="sp-lbl">കെ.പി.എസ്.ടി.യു. ആവിർഭാവം</span></a>
            <a href="#ch-gstu" class="spine-link" data-target="ch-gstu" data-era="era2"><span class="sp-dot"></span><span class="sp-yr">1991</span><span class="sp-lbl">സർക്കാർ സ്കൂൾ സംഘടന (GSTU)</span></a>
            <a href="#ch-kpsta" class="spine-link" data-target="ch-kpsta" data-era="era2"><span class="sp-dot"></span><span class="sp-yr">2016</span><span class="sp-lbl">കെ.പി.എസ്.ടി.എ. KPSTA</span></a>
            <a href="#ch-after-state" class="spine-link" data-target="ch-after-state" data-era="era3"><span class="sp-dot"></span><span class="sp-yr">14</span><span class="sp-lbl">സംസ്ഥാനരൂപീകരണത്തിനു ശേഷമുള്ള നേട്ടങ്ങൾ</span></a>
            <a href="#ch-first-pay" class="spine-link" data-target="ch-first-pay" data-era="era3"><span class="sp-dot"></span><span class="sp-yr">1956</span><span class="sp-lbl">ആദ്യ ശമ്പള നിരക്കുകൾ</span></a>
            <a href="#ch-achievements" class="spine-link" data-target="ch-achievements" data-era="era3"><span class="sp-dot"></span><span class="sp-yr">58–97</span><span class="sp-lbl">കൈവരിച്ച നേട്ടങ്ങൾ</span></a>
            <a href="#ch-ker" class="spine-link" data-target="ch-ker" data-era="era4"><span class="sp-dot"></span><span class="sp-yr">1959</span><span class="sp-lbl">കേരള വിദ്യാഭ്യാസ നിയമവും സ്കൂളടപ്പു സമരവും</span></a>
            <a href="#ch-retirement" class="spine-link" data-target="ch-retirement" data-era="era4"><span class="sp-dot"></span><span class="sp-yr">1960</span><span class="sp-lbl">വിരാമാനുകൂല്യങ്ങൾ നേടുന്നു</span></a>
            <a href="#ch-parity" class="spine-link" data-target="ch-parity" data-era="era4"><span class="sp-dot"></span><span class="sp-yr">1964</span><span class="sp-lbl">പാരിറ്റി സമരം</span></a>
            <a href="#ch-protection" class="spine-link" data-target="ch-protection" data-era="era4"><span class="sp-dot"></span><span class="sp-yr">1969</span><span class="sp-lbl">ജോലി സ്ഥിരത</span></a>
            <a href="#ch-patrika" class="spine-link" data-target="ch-patrika" data-era="era4"><span class="sp-dot"></span><span class="sp-yr">1975</span><span class="sp-lbl">യൂണിയൻ പത്രിക &amp; അദ്ധ്യാപകശബ്ദം</span></a>
            <a href="#ch-package" class="spine-link" data-target="ch-package" data-era="era4"><span class="sp-dot"></span><span class="sp-yr">2011</span><span class="sp-lbl">വിദ്യാഭ്യാസ പാക്കേജ്</span></a>
          </nav>

          <div class="hx-spine-footer">
            <a href="<?php echo base_url('OfficeBearer'); ?>">State Office Bearers →</a>
            <a href="<?php echo base_url('former-leaders'); ?>">Former Leaders →</a>
            <a href="<?php echo base_url('membership-magazine'); ?>">Adhyapaka Sabdham →</a>
          </div>
        </aside>

        <!-- Wide Editorial Chronicle Columns -->
        <div class="hx-manuscript" id="historyManuscript">

          <!-- ERA 1 -->
          <section class="hx-era-band" data-era="era1">
            <div class="hx-era-divider">
              <span class="hx-era-num">ERA I</span>
              <h2>1817 – 1943 · പ്രാരംഭ സമരങ്ങൾ</h2>
            </div>

            <!-- Chapter 01 -->
            <article class="hx-chapter" id="ch-origins">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">01</span>
                <span class="hx-ch-date">1817 – 1929</span>
                <span class="hx-ch-loc">ആഗോള - ദേശീയ പശ്ചാത്തലം</span>
              </div>
              <div class="hx-ch-body">
                <h3>അദ്ധ്യാപക സംഘടനകൾ ഉടലെടുക്കുന്നു</h3>
                <p>ദേശീയ പ്രസ്ഥാനം വിദ്യാഭ്യാസ രംഗത്ത് ശ്രദ്ധചെലുത്തി തുടങ്ങിയതോടെ അദ്ധ്യാപകരിൽ പുത്തനുണർവ്വ് ഉണ്ടാകുകയും അവർ ദേശീയ പ്രസ്ഥാനത്തിലേക്ക് സ്വാധീനിക്കപ്പെടുകയും ചെയ്തു. ഇതേ തുടർന്ന് മദിരാശി നഗരത്തിൽ ' മദ്രാസ് ടീച്ചേഴ്സ് ഗിൽഡ് ' എന്ന പേരിൽ ഒരു അദ്ധ്യാപക സംഘടന രൂപപ്പെടുകയും പിൽക്കാലത്ത് ദക്ഷിണേന്ത്യയിലും മലബാറിലും പ്രവർത്തനങ്ങൾ നടത്തുകയുമുണ്ടായി. എന്നാൽ ഇവ പ്രൈമറി മേഖലയിൽ ഇടപെട്ടതായി രേഖപ്പെടുത്തലുകളൊന്നുമില്ല.</p>
                <p>അദ്ധ്യാപക സംഘടന ചരിത്രത്തിൽ സൂര്യതേജസ്സോടെ തലയുയർത്തി നിൽക്കുന്ന, അദ്ധ്യാപക സമൂഹത്തിന് എക്കാലത്തും ആവേശം പകരുന്ന അധ്യായമാണ് 1857 ൽ അമേരിക്കയിലെ ചിക്കാഗോവിന്റെ തെരുവുകളിൽ 200 അദ്ധ്യാപകർ നാഷണൽ എഡ്യൂക്കേഷണൽ അസോസിയേഷൻ എന്ന സംഘടനയുടെ പേരിൽ വിളക്കുതെളിച്ചു പ്രകടനം നടത്തി എന്നത്. ലോക കമ്മ്യൂണിസ്റ്റ് പ്രസ്ഥാനത്തിന്റെ ആവിർഭാവത്തിന് നിദാനമായി അറിയപ്പെടുന്ന 1887 മെയ്ദിനത്തിലെ രക്ത രൂക്ഷിത സംഭവത്തിനും 30 വർഷങ്ങൾക്കു മുമ്പ് അദ്ധ്യാപക സംഘടനകൾ ആവിർഭാവം ചെയ്തിരുന്നു എന്നതാണ് ചരിത്രസത്യം.</p>
                <p>1817 ലെ റാണി ഗൗരിപാർവ്വതി ഭായിയുടെ പരിഷ്കാരങ്ങളും 1894 ലെ ട്രാവൻകൂർ എഡ്യൂക്കേഷൻ റൂളും 1910 ലെ ട്രാവൻകൂർ എഡ്യൂക്കേഷൻ കോഡും 1929 ലെ മദിരാശി വിദ്യാഭ്യാസ നിയമവും ഒക്കെ അക്കാലത്തെ വിദ്യാഭ്യാസ പ്രവർത്തനങ്ങൾക്ക് ബലമേകിയെങ്കിലും അദ്ധ്യാപകരുടെ സേവനവേതനകാര്യങ്ങളിൽ സംതൃപ്തി നൽകാൻ ഉതകുന്നതായിരുന്നില്ല. അക്കാലത്ത് മലബാറിലെ എയ്ഡഡ് ലോവർ ട്രയിൻഡ് ടീച്ചേഴ്സിന് 9 രൂപയും ബോർഡ് സ്കൂളിലെ അദ്ധ്യാപകർക്ക് 15 രൂപയുമായിരുന്നു ശമ്പളം നിജപ്പെടുത്തിയിരുന്നത്. സെക്കണ്ടറി ട്രെയിൻഡ് ടീച്ചേഴ്സിന് 16 രൂപയും ബോർഡ് സ്കൂളിലാണെങ്കിൽ 25 രൂപയും ലഭിക്കാൻ വ്യവസ്ഥയുണ്ടായിരുന്നു. വർഷാവർഷം മാനേജർക്കു നൽകുന്ന ഗ്രാൻ്റിൽ നിന്നാണ് ഈ ശമ്പളം നൽകിവരുന്നത്. എന്നാൽ ബഹുഭൂരിപക്ഷ മാനേജർമാരും പ്രൈമറി ടീച്ചേഴ്സിന് 2 രൂപയാണ് നൽകി വന്നത്. അതുതന്നെ യഥാസമയം നൽകിയിരുന്നുമില്ല. ശമ്പളം ആവശ്യപ്പെടുന്നവരേയും തങ്ങളുടെ ദാസ്യവേല ചെയ്യാത്തവരേയും ജോലിയിൽ നിന്ന് പിരിച്ചുവിടുകയും തങ്ങളുടെ ഇംഗിതത്തിനു വഴങ്ങാത്ത അദ്ധ്യാപികമാരെ പീഡിപ്പിക്കുകയും ചെയ്ത സ്കൂൾ മാനേജർമാരും അക്കാലത്ത് ധാരാളമുണ്ടായിരുന്നു. 9 രൂപ ശമ്പളം കൈപ്പറ്റി ശരാശരി 2 രൂപ മാത്രമാണ് മാനേജർമാർ നൽകിവന്നത്. വിദ്യാഭ്യാസ അധികാരികളും മാനേജർമാർ നൽകുന്ന 'സൽക്കാരങ്ങളിൽ' മയങ്ങുന്നവരായിരുന്നു.</p>
              </div>
            </article>

            <!-- Chapter 02 -->
            <article class="hx-chapter" id="ch-first-union">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">02</span>
                <span class="hx-ch-date">1931 നവംബർ 16</span>
                <span class="hx-ch-loc">മണപ്പുറം · പൊന്നാനി</span>
              </div>
              <div class="hx-ch-body">
                <h3>കേരളത്തിലെ ആദ്യത്തെ അധ്യാപക സംഘടന</h3>
                <p>പൊന്നാനി താലൂക്കിലെ നാട്ടിക ഫർക്കയിൽ മണപ്പുറം എന്ന സ്ഥലത്താണ് ആദ്യമായി ഒരു അദ്ധ്യാപക സംഘടന ജന്മമെടുത്തത്. 'മണപ്പുറം എയ്ഡഡ് എലിമെൻ്ററി സ്കൂൾ അദ്ധ്യാപക യൂണിയൻ' (MAETU) എന്നായിരുന്നു 1931 നവംബർ 16 ന് രൂപീകരിച്ച ഈ സംഘടനയുടെ പേര്. 16 പേരായിരുന്നു ആദ്യയോഗത്തിൽ പങ്കെടുത്തത്. 1933 ഏപ്രിൽ മാസത്തിൽ പള്ളിപ്പുറം ജി.എ.സി.എം. സ്കൂൾ മൈതാനിയിൽ ശ്രീനാരായണ വളണ്ടിയർമാരുടെ വാർഷികത്തിന് കെട്ടിയുണ്ടാക്കിയ ശ്രീനാരായണ നഗറിൽ വെച്ച് നടന്ന ഒന്നാം വാർഷിക സമ്മേളനത്തിൽ വെച്ച് 'പൊന്നാനി താലൂക്ക് എയ്ഡഡ് എലിമെന്ററി സ്കൂൾ അദ്ധ്യാപക യൂണിയൻ ആയി രൂപപ്പെടുകയും ചെയ്തു. ഇതിനുശേഷം മറ്റു താലൂക്കുകളിലും സംഘടനകൾ രൂപം കൊണ്ടു തുടങ്ങി. 1934 ൽ ചിറയ്ക്കൽ താലൂക്കിലും കുറുമ്പ്രനാട് താലൂക്കിലും തുടർന്ന് വള്ളുവനാട്, ഏറനാട് താലൂക്കുകളിൽ യൂണിയൻ രൂപംകൊണ്ടു. വിവിധ താലൂക്കുകളിലും യൂണിയൻ രൂപം കൊണ്ടു തുടങ്ങിയപ്പോൾ മലബാർ അടിസ്ഥാന ത്തിൽ സംഘടനകളെ ഏകോപിപ്പിക്കാൻ ശ്രമങ്ങൾ നടന്നുവന്നു.</p>
              </div>
            </article>

            <!-- Chapter 03 -->
            <article class="hx-chapter" id="ch-ametu">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">03</span>
                <span class="hx-ch-date">1936 ഏപ്രിൽ 5–6</span>
                <span class="hx-ch-loc">വടകര സമ്മേളനം</span>
              </div>
              <div class="hx-ch-body">
                <h3>'അഖില മലബാർ എയ്ഡഡ് എലിമെന്റ്റി ടീച്ചേഴ്സ് യൂണിയൻ' (AMETU)</h3>
                <p>1936 ഏപ്രിൽ 5, 6 തിയ്യതികളിൽ മലബാറിലെ അദ്ധ്യാപകർ വടകരയിൽ യോഗം ചേർന്ന് താലൂക്ക് യൂണിയനുകളെ സംയോജിപ്പിച്ച് അഖില മലബാർ എയ്ഡഡ് എലിമെന്ററി ടീച്ചേഴ്സ് യൂണിയൻ എന്ന സംഘടന ഔദ്യോഗികമായി പ്രഖ്യാപിക്കപ്പെട്ടു. പി.എം. കുഞ്ഞിരാമൻ നമ്പ്യാർ പ്രസിഡന്റും, പി.ആർ. നമ്പ്യാർ ജനറൽ സെക്രട്ടറിയുമായിരുന്നു. ആദ്യസമ്മേളനം അംഗീകരിച്ച പ്രമേയങ്ങളിൽ പ്രധാനപ്പെട്ടവ ഇവയായിരുന്നു.</p>

                <ol class="hx-manifesto-list">
                  <li>
                    <span class="mf-num">01</span>
                    <span>1 . മാനേജർമാരുടെ പിടിച്ചുപറി അവസാനിപ്പിച്ച് സർക്കാർ നൽകുന്ന മുഴുവൻ തുകയും വേതനമായി നൽകുക.</span>
                  </li>
                  <li>
                    <span class="mf-num">02</span>
                    <span>2 . അദ്ധ്യാപകർക്ക് ജോലിസ്ഥിരത നൽകുക.</span>
                  </li>
                  <li>
                    <span class="mf-num">03</span>
                    <span>3 . ശമ്പളം കൃത്യമായി നൽകുക.</span>
                  </li>
                  <li>
                    <span class="mf-num">04</span>
                    <span>4 . സ്വകാര്യ മാനേജ്മെൻ്റ് സമ്പ്രദായം അവസാനിപ്പിക്കുക.</span>
                  </li>
                </ol>

                <p>അവകാശബോധത്തെടെ അദ്ധ്യാപകർ സംഘടിച്ചു മുന്നേറാൻ തുടങ്ങിയതോടെ മാനേജർമാരും പരിശോധന ഉദ്യോഗസ്ഥന്മാരും യൂണിയൻ പ്രവർത്തനത്തെ നിരുത്സാഹപ്പെടുത്താനും നേതാക്കളെ ദുർബ്ബ ലപ്പെടുത്താനും ശ്രമങ്ങളാരംഭിച്ചു. മാനേജർമാരുടെയും ഉദ്യോഗസ്ഥന്മാരുടെയും അപ്രമാദിത്തത്തിൽ നിന്നും രക്ഷയേകുന്നതിന് നടപടികൾ ആരംഭിച്ചത് മദ്രാസ് പൊതുവിദ്യാഭ്യാസ ഡയറക്ടറായ ആർ.എം. സ്റ്റത്താമായിരുന്നു എന്നത് അക്കാലത്തെ നേതാക്കൾ ചൂണ്ടിക്കാട്ടിയിട്ടുണ്ട്.</p>
                <p>സംഘടനയുടെ ഇടപെടൽ കാരണം 1939 മുതൽ എയ്ഡഡ് അദ്ധ്യാപകർക്ക് സർവ്വീസ് രജിസ്റ്റർ ഉണ്ടാക്കുകയും മാസത്തിൽ ഗ്രാന്റ് കൊടുക്കാൻ നടപടികൾ ആവുകയും ചെയ്തു.</p>
              </div>
            </article>

            <!-- Chapter 04 -->
            <article class="hx-chapter" id="ch-struggles">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">04</span>
                <span class="hx-ch-date">ചെറുത്തുനിൽപ്പ്</span>
                <span class="hx-ch-loc">സർക്കാർ ഇടപെടൽ</span>
              </div>
              <div class="hx-ch-body">
                <h3>സമരതീഷ്ണമായ നാളുകൾ</h3>
                <p>മറ്റു തൊഴിലാളി പ്രസ്ഥാനങ്ങളുടേതുപോലെ തന്നെ അദ്ധ്യാപകസംഘടനകളും സമരതീഷ്ണമായ ഇന്നലകളിലൂടെയാണ് കടന്നുവന്നത്. നോട്ടീസ് നൽകാതെ അദ്ധ്യാപകരെ പിരിച്ചുവിടുന്നതിനെതിരെ നിരന്തരപോരാട്ടങ്ങളാണ് അക്കാലത്ത് നടന്നത്. കണ്ണാടിപറമ്പ് ഹയർ എലിമെൻ്ററി സ്കൂളിലെ ഹെഡ്മാസ്റ്ററും യൂണിയൻ നേതാവുമായ ടി.സി.നാരായണൻ നമ്പ്യാരെ പിരിച്ചുവിടുന്നതിനെതിരെ നടത്തിയ സമരത്തിന്റെ വിജയം അദ്ധ്യാപകരിൽ ആവേശം ജനിപ്പിച്ചു. ഇത്തരം പിരിച്ചുവിടലുകൾക്കെതിരെ എല്ലാ താലൂക്കുകളിലും അദ്ധ്യാപകരുടെ ചെറുത്തുനിൽപുണ്ടാവുകയും ഇന്ത്യൻ നാഷണൽ കോൺഗ്രസ്സ് ഈ സമരങ്ങൾക്ക് നൽകിയ പിന്തുണയും എടുത്തുപറയേണ്ടതാണ്. യൂണിയൻ ശാഖകൾ രൂപീകരിച്ചതിന്റെ പേരിൽ കുറുമ്പനാട് കെ.പി.പത്മനാഭൻ മാസ്റ്ററെ പിരിച്ചുവിട്ടതും സമരം വിജയിപ്പിച്ച് സ്വന്തം സ്കൂളിൽ എത്തിയപ്പോൾ സംഘടനയുടെ ജനറൽ സെക്രട്ടറി പി.അർ.നമ്പ്യാരെ കാത്ത് പിരിച്ചുവിടൽ നോട്ടീസ് കാത്തുകിടന്നതും സംഘടനയുടെ മറക്കാൻ പാടില്ലാത്ത ഏടുകളാണ്. എയ്ഡഡ് എലിമെൻ്ററി സ്കൂളുകളുടെ ചരിത്രത്തിലാദ്യമായി അദ്ധ്യാപകരെ പിരിച്ചുവിട്ടതിൽ സർക്കാർ ഇടപെട്ടത് ഈ പ്രശ്നത്തിലായിരുന്നു. മാനേജർ പിരിച്ച് വിട്ടത് തെറ്റാണെന്ന് സർക്കാർ ഉത്തരവിടുകയും ശിക്ഷയായി മാനേജരുടെ ഗ്രാൻ്റ് വെട്ടിക്കുറയ്ക്കുകയും ചെയ്തു.</p>
              </div>
            </article>

            <!-- Chapter 05 -->
            <article class="hx-chapter" id="ch-political">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">05</span>
                <span class="hx-ch-date">പൗരാവകാശം</span>
                <span class="hx-ch-loc">കെ.പി.സി.സി. ഇടപെടൽ</span>
              </div>
              <div class="hx-ch-body">
                <h3>അദ്ധ്യാപകർക്ക് രാഷ്ട്രീയസ്വാതന്ത്ര്യം</h3>
                <p>അദ്ധ്യാപകർ തെരഞ്ഞെടുപ്പിൽ മത്സരിക്കുകയോ രാഷ്ട്രീയപ്രവർത്തനത്തിൽ ഇടപെടാനോ പാടില്ലെന്ന് കാണിച്ച് രാജാജി സർക്കാർ ഇറക്കിയ ഉത്തരവിൻ്റെ മറവിൽ രാഷ്ട്രീയ പ്രവർത്തകരായ അദ്ധ്യാപകരെ പിരിച്ചുവിടുന്ന നടപടി മാനേജർമാർ ആരംഭിക്കുകയും സംഘടന വിട്ടുവീഴ്ചയില്ലാത്ത പോരാട്ടം നടത്തുകയും ചെയ്തു. ഈ വിഷയത്തിൽ കെ.പി.സി.സി. പ്രസിഡൻ്റ് മുഹമ്മദ് അബ്ദുറഹ്മാൻ സാഹിബ് ഇടപെടുകയും ഉത്തരവ് തിരുത്തി നടപടികാളാവുകയും ചെയ്തു.</p>
              </div>
            </article>

            <!-- Chapter 06 -->
            <article class="hx-chapter" id="ch-gurujana">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">06</span>
                <span class="hx-ch-date">1939</span>
                <span class="hx-ch-loc">പ്രക്ഷോഭവും വിജയവും</span>
              </div>
              <div class="hx-ch-body">
                <h3>ഗുരുജനസമാജ ബഹിഷ്കരണം</h3>
                <p>1939 ജനുവരി 22 ന് യൂണിയന്റെ അംഗീകാരത്തിനുവേണ്ടി യൂണിയൻ ദിനം ആചരിക്കുകയും 1939 ഫെബ്രുവരി 24 ന് അംഗീകാരം നൽകുകയും ചെയ്തു. മാസത്തിൽ ഒരു ശനിയാഴ്ച എല്ലാ അദ്ധ്യാപകന്മാരും റേഞ്ച് അടിസ്ഥാനത്തിൽ സമ്മേളിച്ച് ഗുരജനസമാജം നടത്തണമെന്ന് നിർദ്ദേശം വന്നു. ഹാസ്യ സാഹിത്യകാരൻ സഞ്ജയൻ ശനിയൻസഭ എന്നാണ് ഇതിനെ വിളിച്ചിരുന്നത്. ലീവെടുക്കാതെ ഏതെങ്കിലും അദ്ധ്യാപകൻ സമാജത്തിന് എത്തിയില്ലെങ്കിൽ നടപടികൾ ഉണ്ടാവുമായിരുന്നു. രണ്ട് കാര്യങ്ങളാണ് സമാജത്തിൽ നടന്നു വന്നത്.</p>

                <div class="hx-rule-callout">
                  <p>1) ഒരു അദ്ധ്യാപകൻ ഒരു പാഠമെടുക്കും മറ്റുള്ളവർ അഭിപ്രായം പറയും.</p>
                  <p>2) ഡിപ്പാർട്ട്മെന്റ് സർക്കുലർ വായിച്ചു കേൾപ്പിക്കും</p>
                </div>

                <p>സമാജശേഷം ചില താലൂക്കുകളിൽ യൂണിയൻ മീറ്റിംഗുകൾ വിളിച്ചു ചേർക്കുക പതിവായിരുന്നു.</p>

                <!-- Broadsheet Statistical Ledger Strip (Clean hairline separation, NO AI KPI boxes) -->
                <div class="hx-stat-ledger" aria-label="1939 Struggle Impact">
                  <div class="ledger-col">
                    <strong>7000+</strong>
                    <span>അദ്ധ്യാപകരെ പിരിച്ചുവിട്ടു</span>
                  </div>
                  <div class="ledger-col">
                    <strong>123</strong>
                    <span>നേതാക്കൾ അറസ്റ്റിലായി</span>
                  </div>
                  <div class="ledger-col">
                    <strong>79</strong>
                    <span>സർട്ടിഫിക്കറ്റുകൾ സസ്പെൻഡ് ചെയ്തു</span>
                  </div>
                  <div class="ledger-col is-triumph">
                    <strong>85%</strong>
                    <span>ഗ്രാൻ്റ് അക്വിറ്റൻസ് വിജയം</span>
                  </div>
                </div>

                <p>അദ്ധ്യാപകർക്കെതിരെ പല തരത്തിലുള്ള ശിക്ഷാനടപടികളും മാനേജർമാരുടെ പീഡനങ്ങളും നടന്നിരുന്ന സാഹചര്യത്തിൽ അദ്ധ്യാപകർ ഗുരുജനസമാജം ബഹിഷ്കരിച്ചുകൊണ്ട് പ്രതിഷേധസമരം നടത്തുകയുണ്ടായി. സമാജം നടത്തുന്ന സ്കൂളുകൾ സംഘടന പ്രവർത്തകർ പിക്കറ്റ് ചെയ്തു. ഗുരുജന സമാജ ബഹിഷ്കരണത്തിന്റെ പേരിൽ സംഘടനയുടെ അംഗീകാരം എടുത്തു കളഞ്ഞു. 7000 ത്തോളം അദ്ധ്യാപകരെ പിരിച്ചുവിട്ടു. 123 നേതാക്കൾ അറസ്റ്റിലായി. 79 പേരുടെ സർട്ടിഫിക്കറ്റുകൾ സസ്പെൻഡ് ചെയ്തു. 800 പേർക്ക് ജോലി നഷ്ടപ്പെട്ടു. ഈ ഘട്ടത്തിൽ വിദ്യാഭ്യസ ഡയറക്ടർ ആർ.എം. സ്റ്റത്താം മലബാർ സന്ദർശിച്ചു. അദ്ദേഹം കണ്ണൂരിലെത്തിയ ദിവസം 2000 ലധികം പ്രവർത്തകർ പങ്കെടുത്ത പ്രകടനം നടത്തുകയുണ്ടായി. കെ.കേളപ്പൻ്റെ നേതൃത്വത്തിൽ പ്രമുഖരുടെ യോഗം ചേരുകയും അദ്ധ്യാപക ദ്രോഹനടപടികൾ അവസാനിപ്പിക്കണമെന്ന് ആവശ്യപ്പെടുകയും മലബാർ കളക്ടറുടെ നേതൃത്വത്തിൽ പ്രശ്നപരിഹാരം ഉണ്ടാവുകയും ചെയ്തു. ഇതോടെ മാനേജർമാരുടെ അധികാര പ്രമത്തത അവസാനിക്കുകയും അദ്ധ്യാപകരുടെ ശമ്പളം വർദ്ധിക്കുകയും ഗ്രാൻ്റിൻ്റെ 85% അദ്ധ്യാപകർക്കു നൽകി അക്വിറ്റൻസ് ഉണ്ടാക്കാൻ തീരുമാനി ക്കുകയും ചെയ്തു.</p>
              </div>
            </article>

            <!-- Chapter 07 -->
            <article class="hx-chapter" id="ch-mouthpiece">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">07</span>
                <span class="hx-ch-date">1943</span>
                <span class="hx-ch-loc">പുഴാതി &amp; പ്രസിദ്ധീകരണം</span>
              </div>
              <div class="hx-ch-body">
                <h3>യൂണിയൻ മുഖപത്രം</h3>
                <p>അക്കാലത്ത് ഗുരുനാഥൻ, അദ്ധ്യാപകൻ എന്ന രണ്ട് മാസികകൾ സംഘടനയുടെ നേതൃത്വത്തിൽ ഇറക്കിയിരുന്നു. അദ്ധ്യാപകരുടെ പ്രശ്നങ്ങൾ അവതരിപ്പിക്കുന്ന യൂണിയൻ്റെ മുഖപത്രമായിരുന്നു അദ്ധ്യാപകൻ. വിദ്യാഭ്യാസത്തിന്റെ നിലവാരം ഉയർത്തുന്നതുമായി ബന്ധപ്പെട്ട വിഷയങ്ങളായിരുന്നു ഗുരുനാഥൻ കൈകാര്യം ചെയ്തത്. രണ്ടാംലോക മഹായുദ്ധകാലത്ത് കടലാസ് ക്ഷാമം അനുഭവപ്പെട്ടപ്പോൾ ഉപയോഗശൂന്യമായ കടലാസുകൾ ശേഖരിച്ച് പുഴാതി എലിമെൻ്ററി സ്കൂളിൽ വെച്ച് കടലാസ് നിർമ്മാണം നടത്തി അദ്ധ്യാപകൻ മാസിക മുടക്കം കൂടാതെ പുറത്തിറക്കി എന്നത് പുതുതലമുറയ്ക്ക് ചിന്തിക്കാൻ പോലും കഴിയാത്തതാണ്. യൂണിയൻ്റെ എല്ലാ ശാഖകളും ഒരു പ്രവർത്തനപരിപാടിയായി ഇതേറ്റെടുത്തിരുന്നു. 1943 ൽ ഒരു പബ്ലിഷിംഗ് യൂണിറ്റ് സ്ഥാപിക്കുകയും മഹാകവി വള്ളത്തോളിൻ്റെ 'ഇന്ത്യയുടെ കരച്ചിൽ ' എന്ന കവിതാസമാഹാരം പുറത്തിറക്കുകയും ചെയ്തിരുന്നു.</p>
              </div>
            </article>
          </section>

          <!-- ERA 2 -->
          <section class="hx-era-band" data-era="era2">
            <div class="hx-era-divider is-navy">
              <span class="hx-era-num">ERA II</span>
              <h2>1942 – 2016 · സംഘടനാ ഏകോപനം</h2>
            </div>

            <!-- Chapter 08 -->
            <article class="hx-chapter" id="ch-pension">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">08</span>
                <span class="hx-ch-date">1942 – 1956</span>
                <span class="hx-ch-loc">സേവന അവകാശങ്ങൾ</span>
              </div>
              <div class="hx-ch-body">
                <h3>പെൻഷൻ അനുവദിക്കുന്നു</h3>
                <p>1942 കാലം മുതൽ ക്ഷാമബത്ത അനുവദിച്ചു കിട്ടിയതും 1955 ആഗസ്റ്റ് 30ന് സ്വകാര്യ സ്കൂൾ അധ്യാപകർക്ക് പെൻഷൻ ഉത്തരവായതും അദ്ധ്യാപകരുടെ ചിരകാല അഭിലാഷത്തിൻ്റെ പൂർത്തീകരണമായിരുന്നു. 1956 ഒക്ടോബർ മാസം മുതൽ മദിരാശി സർക്കാർ പ്രഖ്യാപിച്ച ക്ഷാമബത്ത, നവംബർ 1 മുതൽ കേരളം നിലവിൽ വന്ന സാഹചര്യത്തിൽ മലബാറിലെ അദ്ധ്യാപകർക്ക് ലഭിച്ചില്ല. ക്ഷാമബത്ത വർദ്ധനവ് മലബാറിലെ അദ്ധ്യാപകർക്ക് ലഭ്യമാക്കുന്നതിന് സി.സി. നായരുടെ നേതൃത്വത്തിൽ കണ്ണൂരിൽ നിന്നും തിരുവനന്തപുരത്തേക്ക് ജാഥ പുറപ്പെട്ടു. ഈ ജാഥയാണ് പിൽക്കാലത്ത് 'കേരള എയ്ഡഡ് പ്രൈമറി ടീച്ചേഴ്സ് യൂണിയന്റെ' രൂപീകരണത്തിന് വഴിതെളിയിച്ചത്.</p>
              </div>
            </article>

            <!-- Chapter 09 -->
            <article class="hx-chapter" id="ch-kaptu">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">09</span>
                <span class="hx-ch-date">1958 ജനുവരി 1</span>
                <span class="hx-ch-loc">ഐക്യകേരളം</span>
              </div>
              <div class="hx-ch-body">
                <h3>കെ.എ.പി.ടി. യൂണിയൻ (KAPTU) രൂപീകരണം.</h3>
                <p>ഐക്യകേരളം എന്ന ചിരകാല ആശയം പ്രാവർത്തികമായപ്പോൾ കേരളത്തിലുൾപ്പെട്ട മലബാർ, കൊച്ചി, തിരുവിതാംകൂർ എന്നീ 3 പ്രദേശങ്ങളിലേയും പ്രൈമറി സ്കൂൾ അദ്ധ്യാപകരുടെ സംഘടനകളെ ഒന്നിപ്പിച്ച് ഒരൊറ്റ സംഘടനയെന്ന ആശയം രൂപപ്പെട്ടു തുടങ്ങി. തുടർന്ന് 'കൊച്ചിൻ എയ്ഡഡ് പ്രൈമറി ടീച്ചേഴ്സ് അസോസിയേഷനും', 'അഖില തിരുവിതാംകൂർ പ്രൈവറ്റ് പ്രൈമറി ടീച്ചേഴ്സ് അസോസിയേഷനും', 'തിരുവിതാംകൂർ എയ്ഡഡ് പ്രൈമറി ടീച്ചേഴ്സ് അസോസിയേഷനും', 'മലബാർ എയ്ഡഡ് എലിമെന്ററി ടീച്ചേഴ്സ് യൂണിയൻ' പ്രതിനിധികളും ഒത്തുചേർന്ന് കേരള എയ്ഡഡ് പ്രൈമറി ടീച്ചേഴ്സ് യൂണിയൻ (KAPTU) രൂപീകരിച്ചു. 1958 ജനുവരി 1 ന് നിലവിൽ വന്ന യൂണിയൻ്റെ ഔദ്യോഗിക ഉദ്ഘാടനം വിദ്യാഭ്യാസ മന്ത്രി ജോസഫ് മുണ്ടശ്ശേരിയാണ് നിർവ്വഹിച്ചത്.</p>
              </div>
            </article>

            <!-- Chapter 10 -->
            <article class="hx-chapter" id="ch-psta">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">10</span>
                <span class="hx-ch-date">1939 – 1962</span>
                <span class="hx-ch-loc">സെക്കൻ്ററി മേഖല</span>
              </div>
              <div class="hx-ch-body">
                <h3>പി.എസ്.ടി.എ.</h3>
                <p>വിവിധങ്ങളായ വിഷയങ്ങൾ കടന്നുവന്ന 1939 ൽ കോട്ടയം കേന്ദ്രമാക്കി ഉണ്ടാക്കിയ അദ്ധ്യാപകസംഘടനയായിരുന്നു 'ഇംഗ്ലീഷ് സ്കൂൾ ടീച്ചേഴ്സ് അസോസിയേഷൻ'. പ്രാദേശികമായി ഒതുങ്ങിയ സംഘടന കൊണ്ട് നേട്ടങ്ങൾ ഉണ്ടാക്കാൻ കഴിയില്ലെന്ന് ബോധ്യമായപ്പോഴാണ് തിരുവിതാംകൂറിലാകെ വ്യാപിപ്പിക്കാൻ കഴിയുന്ന സംഘടനയെന്ന ആശയവുമായി ഇംഗ്ലീഷ് ടീച്ചേഴ്സ് അസോസിയേഷൻ സെക്രട്ടറി ശ്രീ. ബി.ഐ.ജോസഫ് നേതൃത്വം കൊടുത്തുണ്ടാക്കിയ സംഘടനയാണ് 'അഖില തിരുവിതാംകൂർ സെക്കന്ററി സ്കൂൾ ടീച്ചേഴ്സ് അസോസിയേഷൻ' (എ.ടി.എസ്.എ.). 1948 ൽ ഈ സംഘടനക്ക് ഒരു ഭരണഘടന ഉണ്ടാവുകയും അദ്ധ്യാപക താൽപര്യം മുൻനിർത്തിയുള്ള നിരവധി പ്രവർത്തനങ്ങൾക്ക് നേതൃത്വം കൊടുക്കുകയും ചെയ്തു.</p>
                <p>അദ്ധ്യാപകർക്ക് ശമ്പളം കൊടുക്കുന്നതിൻ്റെയും ഫീസ് പിരിച്ചെടുത്ത് ഖജനാവിൽ അടവാക്കുന്നതിന്റെയും ഉത്തരവാദിത്തം സർക്കാർ ഏറ്റെടുക്കണമെന്ന ആവശ്യമുന്നയിച്ച് തിരുവിതാംകൂറിലെ വിദ്യാഭ്യാസ മന്ത്രിക്ക് നിവേദനം നൽകിയത് എ.ടി.എസ്.എ. ആയിരുന്നു. പനമ്പള്ളി മന്ത്രിയായപ്പോൾ ഈ നിവേദനമാണ് അംഗീകരിച്ചു നടപ്പാക്കിയത്.</p>
                <p>തിരുവിതാംകൂറും കൊച്ചിയും കൂടിച്ചേർന്ന് തിരുകൊച്ചി രൂപീകൃതമായപ്പോൾ 1954 ൽ എ.ടി.എസ്.എ. 'തിരുകൊച്ചി പ്രൈവറ്റ് സെക്കൻ്ററി സ്കൂൾ അസോസിയേഷൻ' (പി.എസ്.ടി.എ.) ആയിത്തീർന്നു. പനമ്പള്ളി ഗോവിന്ദമേനോൻ വിദ്യാഭ്യാസമന്ത്രിയായിരുന്നപ്പോൾ ആവിഷ്കരിച്ച പ്രൈവറ്റ് സെക്കന്ററി സ്കൂൾ സ്കീം അഥവാ പി.എസ്.എസ്. സ്കീം, ഗ്രേഡ്, ഇൻക്രിമെൻ്റ്, സർവ്വീസ് ലീവ് എന്നിവയ്ക്ക് ഈ സ്കീമിൽ വ്യവസ്ഥയുണ്ടായിരുന്നു. അദ്ധ്യാപകർക്ക് ആശ്വാസമായിരുന്ന സ്കീം നടപ്പാക്കാതിരിക്കാൻ മാനേജ്മെന്റുകൾ സമ്മർദ്ധം ചെലുത്തിയ കാരണം നടക്കാതെ പോയി. ഇതിനെതിരെ പി.എസ്.ടി.എ. കോടതിയെ സമീപിച്ചെങ്കിലും നിയമനിർമ്മാണസഭ അനുവാദം നൽകാത്തതുകൊണ്ട് നിയമപ്രാബല്യം നൽകാൻ ഹൈക്കോടതി സമ്മതിച്ചില്ല.</p>
                <p>കേരളസംസ്ഥാനം നിലവിൽ വന്നതോടെ പി.എസ്.ടി.എ. യുടെ പ്രവർത്തനപരിധി മലബാറിലേക്കും വ്യാപിപ്പിച്ചു. തിരുവിതാംകൂർ കൊച്ചി പ്രൈവറ്റ് സെക്കൻ്ററി സ്കൂൾ ടീച്ചേഴ്സ് അസോസിയേഷൻ 1962 മുതൽ കേരള പി.എസ്.ടി.എ. ആയി മാറി.</p>
              </div>
            </article>

            <!-- Chapter 11 -->
            <article class="hx-chapter" id="ch-kpstu">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">11</span>
                <span class="hx-ch-date">2009 – 2010</span>
                <span class="hx-ch-loc">മലപ്പുറം ടൗൺഹാൾ</span>
              </div>
              <div class="hx-ch-body">
                <h3>കെ.പി.എസ്.ടി.യു. വിൻ്റെ ആവിർഭാവം</h3>
                <p>കേരളത്തിൽ വിദ്യാഭ്യാസമേഖലയിൽ ഏകദേശം 8 പതിറ്റാണ്ടുകളുടെ പാരമ്പര്യം പേറുന്ന കെ.എ. പി.ടി. യൂണിയനും 6 പതിറ്റാണ്ടിൻ്റെ ചരിത്ര പിൻബലം കൈമുതലാക്കിയ കേരളാ പി.എസ്.ടി.എ. യും ഒന്നിച്ചു പ്രവർത്തിക്കാനുള്ള തീരുമാനം ഉണ്ടായത് 2009 ഒക്ടോബറിലാണ്. കെ.എ.പി.ടി. യൂണിയൻ പ്രസിഡന്റ് ഡി.എ. ഹരിഹരൻ ചെയർമാനും പി.എസ്.ടി.എ. ജനറൽ സെക്രട്ടറി എ.കെ. അബ്ദുൾ സമദ് ജനറൽ കൺവീനറായി ഒരു സംഘടനയിൽ നിന്നും 5 ഭാരവാഹികൾ വീതം അംഗങ്ങളായി 10 അംഗ അഡ്ഹോക്ക് സമിതിയെ തെരഞ്ഞെടുത്തു. അഡ്ഹോക്ക് സമിതിയുടെ ആഭിമുഖ്യത്തിൽ 2010 മാർച്ച് 3,4,5,6 തിയതികളിൽ മലബാറിലെ സ്വാതന്ത്യസമരചരിത്രത്തിലെ ഗർജ്ജിക്കുന്ന സിംഹമായി അറിയപ്പെടുന്ന വാരിയംകുന്നത്ത് കുഞ്ഞഹമ്മദ് ഹാജിയുടെ പേരിലുള്ള മലപ്പുറം ടൗൺഹാളിൽ വെച്ച് ലയനസമ്മേളനം നടന്നു. സംഘടനാ പ്രതിനിധികളുടെ ആവേശമുഖരിതമായ മുദ്രാവാക്യങ്ങൾക്കിടയിൽ സ്ഥാപക ചെയർമാൻ ഡി.എ. ഹരിഹരൻ കെ.പി.എസ്.ടി.യു. എന്ന് നാമകരണം ചെയ്ത പ്രസ്ഥാനത്തിൻ്റെ ദീപശിഖാങ്കിത മൂവർണ്ണക്കൊടി നഗരിയിലുയർത്തിയതോടെ സമ്മേളനം ആരംഭിച്ചു. കെ.പി.സി.സി. പ്രസിഡൻ്റ് രമേഷ് ചെന്നിത്തല ലയനസമ്മേളനം ഉദ്ഘാടനം ചെയ്തു. പതിനായിരത്തിലധികം അദ്ധ്യാപകർ പങ്കെടുത്ത ലയനസമ്മേളനത്തിൽ അന്നത്തെ പ്രതിപക്ഷ നേതാവ് ഉമ്മൻചാണ്ടി അടക്കം രാഷ്ട്രീയസാംസ്കാരിക രംഗത്തെ ഉന്നതർ പങ്കെടുത്തു. ആദ്യ പ്രസിഡൻ്റ് ആയി പി.ഹരിഗോവിന്ദനെയും ജനറൽ സെക്രട്ടറിയായി എ.കെ.അബ്ദുൾ സമദിനെയും സമ്മേളനം തെരഞ്ഞെടുത്തു.</p>
              </div>
            </article>

            <!-- Chapter 12 -->
            <article class="hx-chapter" id="ch-gstu">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">12</span>
                <span class="hx-ch-date">1919 – 2016</span>
                <span class="hx-ch-loc">പൊതുവിദ്യാഭ്യാസ മേഖല</span>
              </div>
              <div class="hx-ch-body">
                <h3>സർക്കാർ സ്കൂൾ സംഘടന (ജി.എസ്.ടി.യു.)</h3>
                <p>1919 കാലത്ത് വിദ്യാഭ്യാസം, ഗതാഗതം, ആരോഗ്യസംരക്ഷണം എന്നീ മേഖലകളിൽ പ്രവിശ്യ സർക്കാറിന്റെ ചുമതലയായി തീരുമാനിക്കപ്പെട്ടിരുന്നു. ആയതിൻ്റെ അടിസ്ഥാനത്തിൽ മദിരാശി സംസ്ഥാനത്ത് ജില്ലബോർഡുകളും തുടർന്ന് താലൂക്ക് ബോർഡുകളും രൂപീകരിച്ചിരുന്നു. ഇപ്രകാരം മലബാർ ജില്ലയിൽ രൂപീകരിച്ചിരുന്ന മലബാർ ഡിസ്ട്രക്ട് ബോർഡ് പിന്നോക്ക ജനവിഭാഗങ്ങൾക്കും പെൺകുട്ടികൾക്കും വിദ്യാഭ്യാസം നൽകാനുള്ള പദ്ധതി ആസൂത്രണം ചെയ്തിരുന്നു. മലബാറിലുണ്ടായിരുന്ന 4 താലൂക്ക് ബോർഡുകൾ (ചിറക്കൽ-കോട്ടയം, കോഴിക്കോട്-കുറുമ്പ്രനാട്, കോഴിക്കോട്-കുറുമ്പ്രനാട്, ഏറനാട്-വള്ളുവനാട്, പാലക്കാട് പൊന്നാനി) ഈ പ്രവർത്തനങ്ങൾ മികവുറ്റ രീതിയിൽ നടപ്പാക്കുന്നതിന് വ്യാപകമായി എലിമെൻ്ററി സ്കൂളുകൾ സ്ഥാപിച്ചിരുന്നു. ഹൈസ്കൂളുകൾ ഡിസ്ട്രിക്ട് ബോർഡിൻ്റെ കീഴിലായിരുന്നു. ഡിസ്ട്രിക്ട് ബോർഡു സ്കൂളുകളിൽ അദ്ധ്യാപകരെ ബോർഡ് പ്രസിഡൻ്റാണ് നിയമിച്ചിരുന്നത്. ഹെഡ്മാസ്റ്ററുടെ അപേക്ഷയോ പരിശോധന ഉദ്യോഗസ്ഥൻ്റെ ശുപാർശയോ ഉണ്ടെങ്കിൽ പ്രസിഡൻ്റിന് നിയമനം നടത്താമായിരുന്നു. റവന്യൂ വകുപ്പ് ഉദ്യോഗസ്ഥർ, ഗ്രാമത്തിലെ പൗരപ്രധാനികൾ എന്നിവർക്ക് സ്കൂൾ പരിശോധിക്കാൻ അധികാരമുണ്ടായിരുന്നു. ഈ സ്കൂളുകളിലെ അദ്ധ്യാപകർ നേരിട്ട പ്രധാന പ്രശ്നം സ്ഥലംമാറ്റമായിരുന്നു. സ്കൂൾ പരിശോധിക്കാൻ പലർക്കും അധികാരമുണ്ടായിരുന്നതിനാൽ ആർക്കെങ്കിലും ഇഷ്ടക്കേടുണ്ടായാൽ പ്രസിഡന്റിൽ സമ്മർദ്ധം ചെലുത്തി സ്ഥലംമാറ്റം നടത്തിയിരുന്നു. ഇത് വ്യാപകമായി നടന്നുവന്നു. എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകരെ അപേക്ഷിച്ച് ബോർഡ് സ്കൂളുകളിലെ അദ്ധ്യാപകരുടെ സേവനവേതന വ്യവസ്ഥകൾ മെച്ചപ്പെട്ടതായിരുന്നു. 30 കളുടെ ആദ്യകാലത്ത് എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകർ സംഘടിക്കുകയും ആവശ്യങ്ങൾ നേടിയെടുക്കുകയും ചെയ്തുവന്നപ്പോൾ ബോർഡ് സ്കൂൾ അദ്ധ്യാപകരിലും സംഘടനബോധം വളർന്നുവരികയും 'ബോർഡ് സ്കൂൾ അദ്ധ്യാപക യൂണിയൻ' രൂപപ്പെടുകയും ചെയ്തു. ഏറനാട് താലൂക്കിലെ ആദ്യ ബോർഡ് സ്കൂൾ അദ്ധ്യാപക യൂണിയൻ പ്രസിഡൻ്റ് കോൺഗ്രസ്സ് നേതാവായ മുഹമ്മദ് അബ്ദുറഹ്മാൻ സാഹിബായിരുന്നു. മലബാർ ജില്ലയിൽ സംഘടന രൂപപ്പെട്ടു വന്നപ്പോൾ ആദ്യ മലബാർ ജില്ല പ്രസിഡന്റും അദ്ദേഹമായിരുന്നു. മുൻ മന്ത്രി ടി.ആർ. കുറുപ്പും പിന്നീട് ജില്ല സെക്രട്ടറിയായിരുന്നിട്ടുണ്ട്. 1957 ൽ ഡിസ്ട്രിക്ട് ബോർഡ് പിരിച്ചുവിടപ്പെടുകയും ബോർഡിൻ്റെ കീഴിൽ പ്രവർത്തിച്ച സ്കൂളുകൾ സർക്കാർ ഏറ്റെടുക്കുകയും ചെയ്തു. അങ്ങനെ ബോർഡ് സ്കൂൾ അദ്ധ്യാപകർ സർക്കാർ സ്കൂൾ അദ്ധ്യാപകരായി. ഇതോടെ ബോർഡ് സ്കൂൾ അദ്ധ്യാപക സംഘടന 'ഗവൺമെൻ്റ് പ്രൈമറി സ്കൂൾ അദ്ധ്യാപക സംഘടന'യായി മാറി.</p>
                <p>മൂന്ന് ദശാബ്ദകാലം കേരളത്തിലെ സർക്കാർ സ്കൂൾ അദ്ധ്യാപകരുടെ ശബ്ദമായി മാറിയ കേരള ഗവൺമെൻറ് പ്രൈമറി ടീച്ചോഴ്സ് യൂണിയൻ (KGPTU), ഗവൺമെൻ്റ് ഗ്രാജുവേറ്റ് ടീച്ചേഴ്സ് ഓർഗനൈസേഷൻ (GGTO), സർക്കാർ സ്‌കൂൾ ഭാഷാധ്യാപക യുണിയൻ (SSBU ) എന്നീ സംഘടനകൾ 1991 അഗസ്റ്റ് 14 ന് ലയിച്ച് ജി.എസ്.ടി.യു. (GSTU) രൂപീകരിച്ചു കാൽനൂറ്റാണ്ടു കാലം സർക്കാർ സ്കൂൾ അദ്ധ്യാപകരുടെ പടയണിയായി വളർന്നു വന്നു.</p>
                <p>ജി.എസ്.ടി.യു. വും കേരളത്തിലെ എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകരുടെ സേവന വേതന കാര്യങ്ങളിലെ വികാസപരിണാമങ്ങളുടെ നിയന്താവായി മാറിയ കെ.പി.എസ്.ടി.യു. വും യോജിച്ച് പുതിയ സംഘടന രൂപീകരിക്കാൻ 2016 ൽ തീരുമാനമായി.</p>
              </div>
            </article>

            <!-- Interactive Organizational Lineage Diagram (Crisp White Editorial Canvas — ZERO gray overlay box!) -->
            <div class="hx-lineage-diagram" aria-label="Interactive Organizational Unification Tree">
              <div class="lineage-head">
                <div>
                  <span class="lineage-kicker">ORGANIZATIONAL LINEAGE · 1931 → 2016</span>
                  <h4>ചരിത്രപരമായ ഏകീകരണ രേഖാചിത്രം · Click any branch to inspect</h4>
                </div>
                <span class="lineage-note" id="hxLineageInfo">ഏതെങ്കിലും സംഘടനയിൽ ക്ലിക്ക് ചെയ്യൂ · Interactive Heritage Tree</span>
              </div>

              <div class="lineage-tracks">
                <div class="lineage-stream">
                  <button type="button" class="lin-node" data-note="1931 നവംബർ 16-ന് പൊന്നാനി മണപ്പുറത്ത് 16 അദ്ധ്യാപകരുമായി രൂപീകരിച്ച ആദ്യ സംഘടന (MAETU)." data-go="#ch-first-union">MAETU <span>1931</span></button>
                  <span class="lin-arrow">→</span>
                  <button type="button" class="lin-node" data-note="1936 ഏപ്രിൽ 5-6ന് വടകരയിൽ രൂപീകൃതമായി. പ്രസിഡൻ്റ്: പി.എം. കുഞ്ഞിരാമൻ നമ്പ്യാർ, സെക്രട്ടറി: പി.ആർ. നമ്പ്യാർ." data-go="#ch-ametu">AMETU <span>1936</span></button>
                  <span class="lin-arrow">→</span>
                  <button type="button" class="lin-node" data-note="1958 ജനുവരി 1-ന് മലബാർ-കൊച്ചി-തിരുവിതാംകൂർ പ്രൈമറി സംഘടനകൾ ചേർന്ന് KAPTU രൂപീകരിച്ചു." data-go="#ch-kaptu">KAPTU <span>1958</span></button>
                  <span class="lin-arrow">+</span>
                  <button type="button" class="lin-node" data-note="1939 ATSA → 1954 തിരുകൊച്ചി PSTA → 1962 കേരള PSTA." data-go="#ch-psta">PSTA <span>1939</span></button>
                  <span class="lin-arrow">→</span>
                  <button type="button" class="lin-node is-orange" data-note="2010 മാർച്ച് 3-6ന് മലപ്പുറത്ത് KAPTU-വും PSTA-യും ലയിച്ച് KPSTU രൂപംകൊണ്ടു." data-go="#ch-kpstu">KPSTU <span>2010</span></button>
                </div>

                <div class="lineage-stream">
                  <button type="button" class="lin-node" data-note="മലബാർ ജില്ലാ ബോർഡ് സ്കൂൾ അദ്ധ്യാപകരെ സംഘടിപ്പിച്ച ബോർഡ് സ്കൂൾ അദ്ധ്യാപക യൂണിയൻ (മുഹമ്മദ് അബ്ദുറഹ്മാൻ സാഹിബ്)." data-go="#ch-gstu">Board Union</button>
                  <span class="lin-arrow">→</span>
                  <button type="button" class="lin-node" data-note="1991 ആഗസ്റ്റ് 14-ന് KGPTU, GGTO, SSBU എന്നീ സർക്കാർ അദ്ധ്യാപക സംഘടനകൾ ലയിച്ച് ജി.എസ്.ടി.യു. പിറന്നു." data-go="#ch-gstu">KGPTU · GGTO · SSBU</button>
                  <span class="lin-arrow">→</span>
                  <button type="button" class="lin-node is-orange" data-note="1991 ആഗസ്റ്റ് 14-ന് രൂപീകരിച്ച് കാൽനൂറ്റാണ്ടുകാലം സർക്കാർ സ്കൂൾ അദ്ധ്യാപകരുടെ ശബ്ദമായി വളർന്ന സംഘടന (GSTU)." data-go="#ch-gstu">GSTU <span>1991</span></button>
                  <span class="lin-arrow">=</span>
                  <button type="button" class="lin-node is-green" data-note="2016 മാർച്ച് 3-5 കോഴിക്കോട് സമ്മേളനത്തിൽ KPSTU + GSTU ലയിച്ച് KPSTA രൂപീകരിച്ചു." data-go="#ch-kpsta">കെ.പി.എസ്.ടി.എ. KPSTA <span>2016</span></button>
                </div>
              </div>
            </div>

            <!-- Chapter 13 -->
            <article class="hx-chapter" id="ch-kpsta">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal is-green">13</span>
                <span class="hx-ch-date is-green">2016 മാർച്ച് 3–5</span>
                <span class="hx-ch-loc">കോഴിക്കോട്</span>
              </div>
              <div class="hx-ch-body">
                <h3>കെ.പി.എസ്.ടി.എ. KPSTA</h3>
                <p>എയ്ഡഡ് മേഖലയിൽ ജോലി ചെയ്യുന്ന അദ്ധ്യാപകരുടെ വലിയ വിഭാഗത്തിനെ പ്രതിനിധാനം ചെയ്യുന്ന കെ.പി.എസ്.ടി.യു (KPSTU) വും സർക്കാർ മേഖലയിൽ പ്രവർത്തിച്ചുവന്ന ജി.എസ്.ടി.യു. GSTU വും അദ്ധ്യാപക വർഗ്ഗ താൽപര്യങ്ങൾ മുൻനിർത്തിയും കേരള വിദ്യാഭ്യാസഭൂമികയിൽ ജനാധിപത്യചേരിയിലെ അദ്ധ്യാപക രുടെ സംഘടിത ശക്തി അനിവാര്യമാണ് എന്ന ബോധ്യത്തിൻ്റെയും അടിസ്ഥാനത്തിൽ 2016 മാർച്ച് മാസം 3 മുതൽ 5 വരെ കോഴിക്കോട് ആശീർവ്വാദ് ലോൺസിൽ നടന്ന സമ്മേളനത്തിൽവെച്ച് ഒന്നായി കെ.പി.എസ്. ടി.എ. (KPSTA) രൂപീകരിച്ചു. 2016 മാർച്ച് 3 ന് കേരള മുഖ്യമന്ത്രി ഉമ്മൻചാണ്ടി സംഘടനക്ക് നാമകരണം നടത്തി. ലയന സമ്മേളനം കെ.പി.സി.സി. പ്രസിഡൻ്റ് വി.എം. സുധീരൻ ഉദ്ഘാടനം ചെയ്തു. മാർച്ച് 4 ന് കോഴിക്കോട് നടന്ന മഹാപ്രകടനം സംഘടനയുടെ സംഘടിതശക്തി വിളിച്ചോതുന്നതായിരുന്നു.</p>
                <p>എട്ടു പതിറ്റാണ്ടിൻ്റെ മഹിതമായ പാരമ്പര്യവും പേറി പുതിയ രൂപത്തിൽ, ഭാവത്തിൽ, നാമത്തിൽ കെ.പി.എസ്.ടി.എ. മുന്നേറുന്നു.<br>
                അദ്ധ്യാപകരുടെ അവകാശ സംരക്ഷണത്തിന് കണ്ണിമ ചിമ്മാതെ കാവൽനിന്നും കൂട്ടായ പരിശ്രമവും ക്രിയാത്മകമായ ഇടപെടൽ കൊണ്ടും കരുത്തുള്ള പ്രസ്ഥാനമായി നിലനിർത്തിക്കൊണ്ട് പോകാൻ കൂട്ടായി നമുക്ക് പരിശ്രമിക്കാം.</p>
              </div>
            </article>
          </section>

          <!-- ERA 3 -->
          <section class="hx-era-band" data-era="era3">
            <div class="hx-era-divider">
              <span class="hx-era-num">ERA III</span>
              <h2>1956 – 1997 · ആദ്യ ശമ്പളവും നേട്ടങ്ങളും</h2>
            </div>

            <!-- Chapter 14 -->
            <article class="hx-chapter" id="ch-after-state">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">14</span>
                <span class="hx-ch-date">കേരളപ്പിറവിക്ക് ശേഷം</span>
                <span class="hx-ch-loc">മുന്നേറ്റങ്ങൾ</span>
              </div>
              <div class="hx-ch-body">
                <h3>സംസ്ഥാനരൂപീകരണത്തിനു ശേഷമുള്ള നേട്ടങ്ങൾ</h3>
                <p>ഒരു കാലഘട്ടത്തിൽ ഹാസ്യ കഥാകൃത്തുക്കളും കവികളും അവരുടെ കലാസൃഷ്ടിക്കുള്ള അസംസ്കൃത വസ്തുക്കളായി കണ്ടിരുന്നത് എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകരെയായിരുന്നു. കഴിഞ്ഞ കാലത്തെ സംഭവബഹുലവും ത്യാഗ സമ്പൂർണ്ണവുമായ പ്രവർത്തനങ്ങളിലൂടെയാണ് കേരളത്തിലെ എയ്ഡഡ് അദ്ധ്യാപകരെ സമൂഹത്തിൽ മാന്യന്മാരാക്കിത്തീർത്തത്. ഈ കാലയളവിൽ ഈ സംഘടനയെ നയിച്ചു ത്യാഗധനരായ മുൻകാല നേതാക്കൾ നടത്തിയ ഐതിഹാസിക സമരങ്ങളിലൂടെ മാത്രമാണ് അദ്ധ്യാപക വർഗ്ഗത്തിന് നേട്ടങ്ങൾ ഉണ്ടാക്കാൻ കഴിഞ്ഞത്.</p>
              </div>
            </article>

            <!-- Chapter 15 -->
            <article class="hx-chapter" id="ch-first-pay">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">15</span>
                <span class="hx-ch-date">1956 – 1958</span>
                <span class="hx-ch-loc">ശമ്പള ഏകീകരണം</span>
              </div>
              <div class="hx-ch-body">
                <h3>ആദ്യ ശമ്പള നിരക്കുകൾ</h3>
                <p>കേരളസംസ്ഥാനം നിലവിൽ വരുമ്പോൾ മലബാർ പ്രദേശത്ത് എയ്ഡഡ് പ്രൈമറി സ്കൂളുകളിൽ സെക്കന്ററി ട്രെയിൻഡ് അദ്ധ്യാപകർക്ക് 40-1-48 രൂപ തോതിലും, ഹയർ ട്രെയിൻഡ് അദ്ധ്യാപകർക്ക് 30-1 / 2-33 രൂപ തോതിലും, ലോവർ ട്രയിൻഡ് അദ്ധ്യാപകർക്ക് 20 രൂപ തോതിലുമായിരുന്നു പ്രതിമാസ ശമ്പളം. അവിടെത്തന്നെ അന്നത്തെ മദിരാശി ഗവൺമെൻ്റിൻ്റെ ബേസിക് കോംപാക്ട് ഏരിയകളിലെ ബേസിക് ട്രയിൻഡ് അദ്ധ്യാപകർക്കും, സീനിയർ ബേസിക് റീ-ട്രയിൻഡ് അദ്ധ്യാപകർക്കും 45-3-90 രൂപ തോതിലുമായിരുന്നു ശമ്പളം നൽകിയിരുന്നത്. തിരുവിതാംകൂർ, കൊച്ചി പ്രദേശത്ത് എയ്ഡഡ് പ്രൈമറി അദ്ധ്യാപകർക്ക് പെൻഷനും വീതവരി അടിസ്ഥാനത്തിലുള്ള പ്രൊവിഡൻ്റ് ഫണ്ടും അനുവദിച്ചിരുന്നു. എന്നാൽ കൊച്ചി പ്രദേശത്തുള്ളവർക്ക് പ്രൊവിഡൻ്റ് ഫണ്ട് മാത്രമെ അനുവദിച്ചിരുന്നുള്ളൂ. തിരുവിതാംകൂർ പ്രദേശത്തുള്ളവർക്ക് യാതൊരുവിധ ആനുകൂല്യങ്ങളും ലഭിച്ചിരുന്നില്ല. കേരളപ്പിറവിക്കുശേഷം സർവ്വീസിൽ പ്രവേശിച്ചവർക്ക് ഏതു പ്രദേശത്തായാലും ഈ ആനുകൂല്യങ്ങൾക്ക് ഒന്നിനും അർഹതയില്ലായിരുന്നു. 1957 ഏപ്രിൽ 1 മുതൽ പ്രൈമറി അദ്ധ്യാപകരുടെ ശമ്പളം പൊതുവെ 40-3-35-4-75 ഇബി -5-120 രൂപ എന്ന തോതിൽ പരിഷ്കരിച്ചപ്പോഴും മലബാർ പ്രദേശത്തെ എയ്ഡഡ് പ്രൈമറി വിദ്യാലയങ്ങളിലെ സെക്കൻ്ററി ട്രയിൻഡ് അല്ലാത്ത അദ്ധ്യാപകർക്ക് 35-3-80 രൂപ നിരക്ക് മാത്രമേ അനുവദിച്ചിരുന്നുള്ളൂ. മലബാർ ഭാഗത്തെ പതിനേഴായിരത്തോളം വരുന്ന അത്തരം അദ്ധ്യാപകരെ അവഗണിച്ചുകൊണ്ടുള്ള സർക്കാർ നടപടി അദ്ധ്യാപകസമൂഹത്തിന്റെ കടുത്ത എതിർപ്പിനുകാരണമായി. യൂണിയൻ്റെ ശക്തമായ സമ്മർദ്ധത്തിന്റെ ഫലമായി 1958 ഏപ്രിൽ 1 മുതൽക്കുണ്ടായ ശമ്പളപരിഷ്കരണത്തിൽ പ്രൈമറി അദ്ധ്യാപകരുടെ ശമ്പളം പൊതുവെ 40-4-60-5-120 രൂപ നിരക്കിലാക്കി ഏകീകരിച്ചു. തസ്തിക നഷ്ടപ്പെടുന്ന അദ്ധ്യാപകർക്ക് യാതൊരുവിധ സംരക്ഷണവും അക്കാലത്ത് ഉണ്ടായിരുന്നില്ല. മാനേജ്മെന്റിന്റെ ശിക്ഷാനടപടികൾക്കതിരെയുള്ള പരിരക്ഷാവ്യവസ്ഥകളും അപര്യാപ്തമായിരുന്നു. മാനേജ്മെൻ്റിൻ്റെ അപ്രീതിക്ക് പാത്രമാകുന്ന അദ്ധ്യാപകർക്ക് ജോലിയിൽ നിന്നും പുറത്തുപോകുകയല്ലാതെ ഗത്യന്തരമുണ്ടായിരുന്നില്ല.</p>
              </div>
            </article>

            <!-- Chapter 16 Interactive Decade-Filterable Achievements Ledger -->
            <article class="hx-chapter" id="ch-achievements">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal is-green">16</span>
                <span class="hx-ch-date is-green">1958 – 1997</span>
                <span class="hx-ch-loc">നാഴികക്കല്ലുകൾ</span>
              </div>
              <div class="hx-ch-body">
                <h3>സംഘടനയുടെ ആവിർഭാവത്തിനുശേഷം കൈവരിച്ച നേട്ടങ്ങൾ</h3>

                <div class="hx-decade-filter" role="group" aria-label="Filter milestones by decade">
                  <button type="button" class="dec-pill active" data-decade="all">എല്ലാം (17)</button>
                  <button type="button" class="dec-pill" data-decade="1950-60">1958 – 1969</button>
                  <button type="button" class="dec-pill" data-decade="1970">1971 – 1978</button>
                  <button type="button" class="dec-pill" data-decade="1980-90">1984 – 1997</button>
                </div>

                <div class="hx-milestone-ledger" id="hxMilestoneLedger">
                  <div class="ml-row" data-dec="1950-60"><span class="ml-yr">1958</span><p>ശമ്പളകാര്യത്തിൽ മലബാർ പ്രദേശത്തും, തിരുവിതാംകൂർ-കൊച്ചി പ്രദേശത്തും ഉണ്ടായിരുന്ന വിവേചനം അവസാനിച്ചു. (1958);</p></div>
                  <div class="ml-row" data-dec="1950-60"><span class="ml-yr">1959</span><p>കേരള വിദ്യാഭ്യാസ വ്യവസ്ഥകളും (1959);</p></div>
                  <div class="ml-row" data-dec="1950-60"><span class="ml-yr">1960</span><p>എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകർക്കും പെൻഷൻ ആനുകൂല്യം (1960);</p></div>
                  <div class="ml-row" data-dec="1950-60"><span class="ml-yr">1961</span><p>എല്ലാ എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകർക്കും പ്രൊവിഡൻ്റ് ഫണ്ട് (1961);</p></div>
                  <div class="ml-row" data-dec="1950-60"><span class="ml-yr">1964</span><p>ശമ്പളം, ബത്ത, വിരാമ ആനുകൂല്യങ്ങൾ, ചികിത്സ സൗജന്യങ്ങൾ എന്നീ കാര്യങ്ങലിൽ സർക്കാർ സ്കൂൾ അദ്ധ്യാപകരുമായി തുല്യത (1964);</p></div>
                  <div class="ml-row" data-dec="1950-60"><span class="ml-yr">1966</span><p>അദ്ധ്യാപകരുടെ തൊഴിൽപരമായ അധിക യോഗ്യത കണക്കിലെടുത്ത് എൻ.ജി.ഒ. മാരേക്കാൾ ഉയർന്ന തോതിലുള്ള ശമ്പളത്തിനുള്ള അർഹതാനിരക്കുകൾ (1966); അദ്ധ്യാപകർക്ക് സർവ്വീസ് അടിസ്ഥാനത്തിലുള്ള ഹയർ ഗ്രേഡ് (1966); പാർട്ട് ടൈം അദ്ധ്യാപകർക്കും ക്ഷാമ ബത്ത (1966);</p></div>
                  <div class="ml-row" data-dec="1950-60"><span class="ml-yr">1969</span><p>തസ്തിക നഷ്ടപ്പെടുന്ന അദ്ധ്യാപകർക്ക് സംരക്ഷണം (1969);</p></div>
                  <div class="ml-row" data-dec="1970"><span class="ml-yr">1971</span><p>നിലവിലുണ്ടായിരുന്ന പാർട്ട് ടൈം സ്പെഷ്യലിസ്റ്റ് അദ്ധ്യാപകർക്ക് ഫുൾടൈം ആനുകൂല്യം (1971);</p></div>
                  <div class="ml-row" data-dec="1970"><span class="ml-yr">1973</span><p>മൊത്തം സർവ്വീസ് അടിസ്ഥാന ത്തിൽ ഹയർ ഗ്രേഡ്; പ്രൈമറി സ്കൂൾ ഹെഡ്മാസ്റ്റർമാർക്ക് പ്രത്യേക ശമ്പള സ്കെയിൽ; 5 വർഷത്തെ സർവ്വീസുള്ള സംരക്ഷിത അദ്ധ്യാപകർക്ക് സർക്കാർ സ്കൂളിൽ ജോലിക്ക് നിയോഗിക്കപ്പെടുന്നതുവരെ മാതൃവിദ്യാലയത്തിൽ നിലനിർത്തിക്കൊണ്ടുള്ള സംരക്ഷണം; ആഴ്ച്ചയിൽ 8 പിരീഡും, 5 വർഷത്തെ സർവ്വീസുള്ള പാർട്ട് ടൈം ഭാഷ അദ്ധ്യാപകർക്ക് ഫുൾ ടൈം ആനുകൂല്യങ്ങൾ മുതലായവ (1973);</p></div>
                  <div class="ml-row" data-dec="1970"><span class="ml-yr">1978</span><p>സീനിയർ ഗ്രേഡ്; പെൻഷൻകാർക്കും ക്ഷാമബത്ത, ഗ്രാറ്റുവിറ്റി തോത് പരമാവധി അവസാന ശമ്പളത്തിൻ്റെ 16.5 മാസത്തേക്കായി ഉയർത്തൽ; ഉത്സവ ബത്ത മുതലായവ (1978);</p></div>
                  <div class="ml-row" data-dec="1980-90"><span class="ml-yr">1984</span><p>ബോണസ് അനുവദിച്ചു (1984);</p></div>
                  <div class="ml-row" data-dec="1980-90"><span class="ml-yr">1985</span><p>മൊത്തം സർവ്വീസ് അടിസ്ഥാനത്തിൽ സീനിയർ ഗ്രേഡ്; ഹയർ സീനിയർ ഗ്രേഡുകളുടെ കാലദൈർഘ്യം യഥാക്രമം 10, 20 വര്ഷങ്ങളാക്കി ചുരുക്കി (1985);</p></div>
                  <div class="ml-row" data-dec="1980-90"><span class="ml-yr">1988</span><p>അദ്ധ്യാപകർക്ക് 25 വർഷത്തെ മൊത്തം സർവ്വീസ് അടിസ്ഥാനത്തിൽ സെലക്ഷൻ ഗ്രേഡ് (1988); പ്രൈമറി സ്കൂൾ ഹെഡ്മാസ്റ്റർമാർക്കും യഥാക്രമം 30, 20 വർഷത്തെ മൊത്തം സർവ്വീസ് അടിസ്ഥാനത്തിൽ ഗ്രേഡ് (1988);</p></div>
                  <div class="ml-row" data-dec="1980-90"><span class="ml-yr">1991</span><p>ബോണസ് ഒരു മാസത്തെ വേതനമാക്കി വർദ്ധിപ്പിച്ചു (1991);</p></div>
                  <div class="ml-row" data-dec="1980-90"><span class="ml-yr">1992</span><p>നിലവിലുള്ള എല്ലാ ആനുകൂല്യങ്ങളും നിലനിർത്തിക്കൊണ്ടുതന്നെ കേന്ദ്രനിരക്കിന് തൊട്ടുതാഴെയുള്ള ശമ്പളനിരക്ക് (1992);</p></div>
                  <div class="ml-row" data-dec="1980-90"><span class="ml-yr">1996</span><p>1984 നു ശേഷം അടഞ്ഞ അദ്ധ്യായമെന്ന് വിശേഷിപ്പിക്കപ്പെട്ട പ്രൊട്ടക്ഷൻ ആനുകൂല്യം 1995 ജൂലായ് 15 നു മുമ്പ് 7 വർഷം സർവ്വീസ് പൂർത്തിയാക്കിവർക്കുകൂടി അനുവദിച്ചു (1996);</p></div>
                  <div class="ml-row" data-dec="1980-90"><span class="ml-yr">1997</span><p>തസ്തിക നഷ്ടപ്പെടുന്ന അവസരങ്ങളിൽ മാത്രമായിട്ടാണെങ്കിലും അദ്ധ്യാപക വിദ്യാർത്ഥി അനുവാദം 1:45 എന്നത് 1:40 എന്നാക്കി (1997); എന്നിവ പറയത്തക്ക നേട്ടങ്ങളാണ്.</p></div>
                </div>
              </div>
            </article>
          </section>

          <!-- ERA 4 -->
          <section class="hx-era-band" data-era="era4">
            <div class="hx-era-divider is-navy">
              <span class="hx-era-num">ERA IV</span>
              <h2>1959 – 2016 · സമരങ്ങളും പാക്കേജും</h2>
            </div>

            <!-- Chapter 17 -->
            <article class="hx-chapter" id="ch-ker">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">17</span>
                <span class="hx-ch-date">1959 – 1965</span>
                <span class="hx-ch-loc">KER ചരിത്രം</span>
              </div>
              <div class="hx-ch-body">
                <h3>കേരള വിദ്യാഭ്യാസ നിയമവും ചട്ടങ്ങളും സ്കൂളടപ്പു സമരവും</h3>
                <p>കേരളപ്പിറവിക്കുശേഷം സംസ്ഥാനത്തിൽ വന്ന കമ്മ്യൂണിസ്റ്റ് മന്ത്രിസഭയിൽ വിദ്യാഭ്യാസമന്ത്രിയാ യിരുന്ന പ്രൊഫ. ജോസഫ് മുണ്ടശ്ശേരി അദ്ധ്യാപകസംഘടനകളും മറ്റുമായി പലവട്ടം ചർച്ചചെയ്തശേഷം അന്തിമരൂപം നൽകി നിയമസഭയിൽ പാസ്സാക്കിയെടുത്തു നടപ്പാക്കിയതാണ് കേരള വിദ്യാഭ്യാസ നിയമവും ചട്ടങ്ങളും, അദ്ധ്യാപകരെ പൂർണ്ണമായി തൃപ്തിപ്പെടുത്തിയില്ലെങ്കിൽ തന്നെയും എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകരുടെ അവകാശങ്ങളെ വലിയൊരളവോളം അംഗീകരിക്കുന്ന അവകാശരേഖ എന്ന നിലയിൽ യൂണിയൻ അതിനെ പൂർണ്ണമായി പിൻതാങ്ങുകയുണ്ടായി. എന്നാൽ വിദ്യാഭ്യാസ നിയമത്തോടും ചട്ടങ്ങളോടും കടുത്ത എതിർപ്പുണ്ടായിരുന്ന മാനേജർമാർ 1959 ജൂൺ 1 -ാം തിയ്യതി സ്കൂൾ തുറക്കാതിരിക്കുവാൻ തീരുമാനിച്ചത് വിദ്യാഭ്യാസ രംഗത്ത് വലിയ കുഴപ്പത്തിനുകാരണമായി. സ്കൂളടച്ചു സമരമെന്ന പ്രഖ്യാപിതരൂപം വിട്ട് അതൊരു വിമോചനസമരമായി മാറി. അദ്ധ്യാപക താൽപര്യത്തിനെതിരായ ഒരു പ്രക്ഷോഭമെന്ന നിലയിൽ സ്കൂളടപ്പുസമരത്തെ അതിൻ്റെ ആരംഭം മുതൽ തന്നെ യൂണിയൻ എതിർത്തിരുന്നു. സ്കൂളടപ്പു സമരത്തിനെതിരെ പൊതുജനാഭിപ്രായം സൃഷ്ടിക്കുന്നതിനു അദ്ധ്യാപകരെ അണിനിരത്തുന്നതിനുമായി യൂണിയന്റെ ആഹ്വാനമനുസരിച്ച് 1959 മെയ് 30 ന് സംസ്ഥാനമൊട്ടുക്ക് വിദ്യാഭ്യാസദിനം ആചരിക്കപ്പെട്ടു. പതിവുപോലെ ജൂൺ 1 ന് സ്കൂൾ തുറക്കുവാൻ സർക്കാർ തയ്യാറായില്ല. അന്നത്തെ കണ്ണൂർ, കോഴിക്കോട്, പാലക്കാട് റവന്യൂ ജില്ലകളിൽ മാത്രം വിദ്യാലയങ്ങൾ ജൂൺ 11 ന് തുറക്കപ്പെട്ടു. മറ്റു ജില്ലകളിൽ വിദ്യാലയങ്ങൾ തുറന്നത് ആഗസ്റ്റ് 5 നാണ്. പിക്കറ്റിംഗ് മൂലവും മറ്റ് പല സ്ഥലങ്ങളിലും വിദ്യാലയങ്ങൾ അടക്കുവാൻ അദ്ധ്യാപകർ നിർബന്ധിതരായി. അവർക്ക് ശമ്പളം നൽകുവാൻ സർക്കാർ തയ്യാറായില്ല. ഈ നടപടി അദ്ധ്യാപകരെ കൂടുതൽ ക്ഷോഭിപ്പിച്ചു. വിമോചനസമരത്തെ തുടർന്ന് ജൂലായ് 31 ന് കേരള മന്ത്രിസഭ പിരിച്ചുവിട്ട് രാഷ്ട്രപതി ഭരണം ഏറ്റെടുത്തു. തുടർന്ന് അധികാരമേറ്റെടുത്ത അഡ്വൈസർ ഗവൺമെൻ്റ് ആഗസ്റ്റ് 10 ന് അദ്ധ്യാപകരുടെ സ്കൂളടപ്പുകാലത്തെ ശമ്പളം നൽകി. വിദ്യാഭ്യാസ നിയമത്തിനും ചട്ടങ്ങൽക്കും പിന്തുണ നൽകുന്നതിലുപരി യൂണിയന്റെ പ്രഖ്യാപിത നയത്തിനും ശൈലിക്കും വിരുദ്ധമായി സർക്കാരിനെ കണ്ണുമടച്ചു പിന്താങ്ങുന്ന ഒരു പ്രസ്ഥാനമാക്കി യൂണിയനെ മാറ്റാൻ അന്നത്തെ നേതാക്കൾ തയ്യാറായില്ല. അതിനെത്തുടർന്ന് 1959 അവസാനത്തോടെ രാഷ്ട്രീയത്തിൻ്റെ അലതല്ലൽ യൂണിയൻ രംഗത്തും അനുഭവപ്പെട്ടു തുടങ്ങി. ഒരു വിഭാഗം അദ്ധ്യാപകർ കേരള പ്രൈവറ്റ് സ്കൂൾ ടീച്ചേഴ്സ് ഫെഡറേഷൻ (കെ.പി.ടി.എഫ്.) എന്ന പേരിൽ ഒരു എതിർ സംഘടനക്ക് രൂപം നൽകി. അദ്ധ്യാപക താൽപ്പര്യം മാത്രം മുന്നിൽക്കണ്ടുകൊണ്ട് ശക്തിയായി മുന്നേറിയ യൂണിയന് അതിനെ അതിജീവിക്കുവാൻ കഴിഞ്ഞു. പാരിറ്റി സമരത്തിനുശേഷം 1965 ൽ കെ.പി.ടി.എഫ്. പിരി ച്ചുവിടുകയും അതിൽ അംഗങ്ങളായിരുന്നവർ മാതൃസംഘടനയിലേക്ക് തിരിച്ചുവരികയും ചെയ്തു.</p>
              </div>
            </article>

            <!-- Chapter 18 -->
            <article class="hx-chapter" id="ch-retirement">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">18</span>
                <span class="hx-ch-date">1960 – 1964</span>
                <span class="hx-ch-loc">പെൻഷൻ &amp; PF</span>
              </div>
              <div class="hx-ch-body">
                <h3>വിരാമാനുകൂല്യങ്ങൾ നേടുന്നു</h3>
                <p>പെൻഷൻ, പ്രൊവിഡൻ്റ് ഫണ്ട് എന്നീ ആനുകൂല്യങ്ങൾ ലഭിക്കുന്നതിനുവേണ്ടി യൂണിയൻ അതിന്റെ ആവിർഭാവകാലം മുതൽ തന്നെ ശബ്ദം ഉയർത്തുവാൻ തുടങ്ങിയിരുന്നു. തൽഫലമായി 1961 മെയ് 30 ലെ ഗസറ്റ് വിജ്ഞാപനം മുഖേന കേരള വിദ്യാഭ്യാസ ചട്ടങ്ങളിൽ ആവശ്യമായി വ്യവസ്ഥകൾ ഉൾക്കൊള്ളിച്ചു കൊണ്ട് പെൻഷൻ ആനുകൂല്യങ്ങൾ 1960 ഡിസംബർ 27 മുതൽ പ്രാബല്യത്തോടെ നടപ്പാക്കി. 1961 ജൂലായ് 1 മുതൽ പ്രാബല്യത്തോടെ പ്രൊവിഡൻ്റ് ഫണ്ട് പദ്ധതിയും നടപ്പിലാക്കി. 1964 ഒക്ടോബർ 1 മുതൽ പാരിറ്റി ആനുകൂല്യങ്ങൾ നടപ്പിലാക്കിയതോടെ ഈ വ്യവസ്ഥകൾ കെ.ഇ.ആർ. 14 (ബി) ചട്ടങ്ങൾ സ്വീകരിച്ചവർക്കു മാത്രമായി പരിമിതപ്പെടുത്തി.</p>
                <p>അത്തരം അദ്ധ്യാപകർ ആരും തന്നെ സർവ്വീസിൽ ഇല്ലാതായി കഴിഞ്ഞതിനാൽ മേൽപറഞ്ഞ ചട്ടങ്ങളുടെ പ്രസക്തിയും നഷ്ടപ്പെട്ടിരിക്കുന്നു.</p>
              </div>
            </article>

            <!-- Chapter 19 -->
            <article class="hx-chapter" id="ch-parity">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">19</span>
                <span class="hx-ch-date">1961 – 1965</span>
                <span class="hx-ch-loc">ഐതിഹാസിക സമരം</span>
              </div>
              <div class="hx-ch-body">
                <h3>തുല്യതക്കുവേണ്ടിയുള്ള സമരം അഥവാ പാരിറ്റി സമരം</h3>
                <p>1961 മുതൽ 5 രൂപ തോതിലും പിന്നീട് 1962 ഏപ്രിൽ മുതൽ 7 രൂപ തോതിലും സർക്കാർ ജീവന ക്കാർക്ക് അനുവദിച്ചിരുന്ന വീട്ടുവാടകബത്ത പല തൊട്ടുന്യായങ്ങളും പറഞ്ഞും എയ്ഡഡ് സ്കൂൾ ജീവനക്കാർക്ക് അനുവദിക്കാതിരുന്നതിനെതിരെ ആരംഭിച്ച സമരമാണ് പാരിറ്റി സമരമായി വളർന്നുവന്നത്. 1962 ജൂൺ 22-ാം തിയ്യതി യൂണിയൻ അംഗങ്ങൾക്കിടയിൽ നടത്തിയ പണിമുടക്കു ബാലറ്റിൽ യൂണിയന്റെ 90.4% അംഗങ്ങളും പണിമുക്കിന്നനുകൂലമായിരുന്നു. അന്നത്തെ പ്രത്യേക ദേശീയകാരണങ്ങളാൽ പണിമുടക്കു സംരംഭം തൽക്കാലം നിർത്തിവെയ്ക്കപ്പെട്ടു. ദീർഘകാലത്തെ കാത്തിരിപ്പിനുശേഷം യൂണിയൻ്റെ ആഭിമു ഖ്യത്തിൽ 1964 ഏപ്രിൽ മാസത്തിൽ കാസർഗോഡു നിന്നും സി.ഐ.ചെറിയാന്റെ നേതൃത്വത്തിൽ ആരംഭിച്ച കാൽനട സമരപ്രചരണജാഥ പണ്ഡിറ്റ് ജവഹർലാലിൻ്റെ അകാലനിര്യാണതെത്തുടർന്ന് കൊട്ടാരക്കര വെച്ച് നിർത്തി വെയ്ക്കപ്പെട്ടു. പിന്നീട് കെ.എ.പി.ടി. യൂണിയൻ, പി.എസ്.ടി.എ., കെ.പി.ടി.എഫ്. എന്നീ സംഘടനകളുടെ സംയുക്താഭിമുഖ്യത്തിൽ 1964 ആഗസ്റ്റ് 5 ന് പണിമുടക്ക് നടത്തുവാൻ തീരുമാനിച്ചു. അഖിലേന്ത്യ അദ്ധ്യാപക ഫെഡറേഷൻ മുഖേന കേന്ദ്രവിദ്യാഭ്യാസമന്ത്രി എം.സി. ഛഗ്ലയുമായും മറ്റും യൂണിയൻ നടത്തിയ ചർച്ചകളെ തുടർന്ന് അന്നത്തെ മുഖ്യമന്ത്രി ആർ. ശങ്കർ എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകർക്ക് പാരിറ്റി അനുവദിക്കുവാൻ സന്നദ്ധനായി. എന്നാൽ ഇക്കാര്യത്തിൽ ഉത്തരവാക്കുന്നതിനു മുമ്പ് അദ്ദേഹം മുഖ്യമന്ത്രി സ്ഥാനം രാജിവെച്ചു. തുടർന്ന് വന്ന അഡ്വൈസർ ഭരണകാലത്ത് 1965 ഫെബ്രുവരി 17 മുതൽ അനിശ്ചിതകാല പണിമുടക്കുനടത്തുവാൻ അദ്ധ്യാപകരുടെ കോഡിനേഷൻ കമ്മിറ്റി തീരുമാനി ച്ചു. 1965 ജനുവരി 16 ന് തിരുവനന്തപുരത്തു നടത്തിയ ശക്തിപ്രകടനത്തെ തുടർന്ന് അഡ്വൈസർ ഗോവിന്ദ നാരായണനുമായി ചർച്ച നടത്തുകയും 1964 ഒക്ടോബർ 1 മുതൽ പ്രാബല്യത്തോടെ 1965 ജനുവരി 16 ന് സർക്കാർ ഉത്തരവിറക്കുകയും ചെയ്തു. എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകർക്ക് പിന്നീടുണ്ടായ പല നേട്ടങ്ങളുടേയും അടിസ്ഥാനം ഈ പാരിറ്റി ആനുകൂല്യങ്ങളാണ്.</p>
              </div>
            </article>

            <!-- Chapter 20 -->
            <article class="hx-chapter" id="ch-protection">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">20</span>
                <span class="hx-ch-date">1969 – 1995</span>
                <span class="hx-ch-loc">തൊഴിൽ സംരക്ഷണം</span>
              </div>
              <div class="hx-ch-body">
                <h3>ജോലി സ്ഥിരത</h3>
                <p>ചട്ടങ്ങളനുസരിച്ച് തസ്തിക നഷ്ടപ്പെടുന്ന സാഹചര്യത്തിൽ അദ്ധ്യാപകർക്കുണ്ടായിരുന്ന സൂപ്പർ ന്യൂമററി ആനുകൂല്യം 1956 ജൂൺ 1 ന് മുമ്പ് സ്ഥിരപ്പെട്ടവർക്കുമാത്രമായി പരിമിതപ്പെടുത്തിയിരുന്നു. പിന്നീട് നിയമിക്കപ്പെട്ടവർക്ക് പുറത്തുപോകുന്ന അവസ്ഥ സംജാതമായ കാലഘട്ടത്തിൽ യൂണിയൻ നടത്തിയ ദീർഘകാലത്തെ നിരന്തര സമരത്തിൻ്റെ ഫലമായി ആദ്യമായി പ്രൊട്ടക്ഷൻ ഉത്തരവ് പുറപ്പെടുവിച്ചത് 1969 മാർച്ച് 6 നാണ്. 2 കൊല്ലം സേവനം പൂർത്തിയാക്കിയവർക്ക് തസ്തിക നഷ്ടപ്പെടുന്ന സാഹചര്യത്തിൽ സർക്കാർ സ്കൂളുകളിൽ ലഭ്യമായ ഒഴിവുകളിൽ ജോലിക്ക് നിയമിക്കുവാനായിരുന്നു പ്രസ്തുത ഉത്തരവ്. 1973 ലെ സമരത്തിൻ്റെ ഫലമായി 5 വർഷത്തിലേറെ സർവ്വീസുള്ള അദ്ധ്യാപകർക്ക് സർക്കാർ സ്കൂളുകളിൽ നിയമനം ലഭിക്കുന്നതുവരെ മാതൃവിദ്യാലയങ്ങളിൽ നിലനിർത്തി ശമ്പളം നൽകുവാൻ ഉത്തരവിറക്കി. 1982 ൽ യൂണിയൻ നടത്തിയ ശക്തമായ സമരത്തിൻ്റെ ഫലമായി മാതൃവിദ്യാലയത്തിൽ തന്നെ സംരക്ഷണം നൽകാനുള്ള ഉത്തരവുണ്ടായി. എന്നാൽ 1984 ജൂലായ് 15 ന് സംരക്ഷണത്തിന് അർഹത നേടുന്നവർക്കുമാത്രമായി 1969 ലെ ഉത്തരവ് പരിമിതപ്പെടുത്തി. അതിനർത്ഥം 1984 ജൂൺ 31-നു ശേഷം നിയമിക്കപ്പെട്ട അദ്ധ്യാപകർക്ക് പ്രൊട്ടക്ഷൻ ലഭിക്കാതായി. യൂണിയൻ നിരന്തരമായ സമരരംഗത്തായിരുന്നിട്ടു പോലും മാറി മാറി വന്ന സർക്കാരുകൾ ഇക്കാര്യത്തിൽ വിട്ടുവീഴ്ച്ചക്കു തയ്യാറായില്ല. ഒരു അന്തിമസമരത്തിന് തുടക്കം കുറിച്ചുകൊണ്ട് ഒരു മാസക്കാലം നീണ്ടുനിന്ന സംസ്ഥാനതലസമര പ്രചരണജാഥ നടത്തി. ആയിരക്കണക്കിന് അദ്ധ്യാപകരുടെ സെക്രട്ടേറിയറ്റ് പിക്കറ്റിംഗോടെയാണ് ജാഥ തിരുവനന്തപുരത്ത് സമാപിച്ചത്. പ്രൊട്ടക്ഷൻ അനുവദിക്കാം എന്ന സർക്കാർ വാക്കു പറഞ്ഞതല്ലാതെ ഉത്തരവിറക്കാൻ തയ്യാറാകാത്തതിൽ പ്രതിഷേധിച്ച് യൂണിയൻ കലാകായിക മേളകളിൽ ബഹിഷ്കരിക്കുവാൻ തീരുമാനിച്ചു. ഭരണാധികാരികൾ ഈ പ്രശ്നം ഗൗരവമായി എടുത്തുകൊണ്ട് പ്രൊട്ടക്ഷൻ നൽകുന്ന കാര്യം തത്വത്തിൽ അംഗീകരിച്ചു കൊണ്ട് മന്ത്രിസഭ തീരുമാനമുണ്ടായതിനാൽ ബഹിഷ്കരണസമരം പിൻവലിച്ചു. ഉത്തരവിറക്കാൻ അനന്തമായ കാലതാമസമുണ്ടായതിനെത്തുടർന്ന് യൂണിയൻ നേതൃത്വം നൽകുന്ന സംയുക്ത അദ്ധ്യാപക സമിതിയുടെ ആഭിമുഖ്യത്തിൽ സെക്രട്ടറിയേറ്റ് പടിക്കൽ അനിശ്ചിതകാല നിരാഹാര സത്യാഗ്രഹം ആരംഭിച്ചു. 7 വർഷത്തെ സർവ്വീസ് പൂർത്തിയാക്കുന്നവർക്ക് സംരക്ഷണം നൽകുമെന്ന മന്ത്രിസഭാ തീരുമാനത്തെത്തു ടർന്നാണ് നിരാഹാര സത്യാഗ്രഹം അവസാനിപ്പിച്ചത്. പൊതുതെരഞ്ഞെടുപ്പിൻ്റെ തൊട്ടു മുമ്പായി ഇറക്കിയ ഉത്തരവിൽ ആയത് 1995 ജൂലായ് 15 നു മുമ്പ് 7 വർഷം സർവ്വീസ് പൂർത്തിയാക്കിയവർക്ക് മാത്രമായി പരിമിതപ്പെടുത്തി. എങ്കിലും അടഞ്ഞ അധ്യായമായ പ്രൊട്ടക്ഷൻ വീണ്ടും അനുവദിപ്പിക്കുവാൻ കഴിഞ്ഞത് വിട്ടുവീഴ്ചയില്ലാത്ത സമരത്തിൻ്റെ ഫലമായായണ്. ഇക്കാര്യത്തിൽ നിയമനാധികാരം ലഭിച്ച മുഴുവൻ എയ്ഡഡ് സ്കൂൾ അദ്ധ്യാപകർക്കും ജോലി സംരക്ഷണം ലഭിക്കുക എന്നതാണ് യൂണിയൻ്റെ നയം.</p>
              </div>
            </article>

            <!-- Chapter 21 -->
            <article class="hx-chapter" id="ch-patrika">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal">21</span>
                <span class="hx-ch-date">1975 മുതൽ</span>
                <span class="hx-ch-loc">മുഖപത്രം &amp; സ്മരണ</span>
              </div>
              <div class="hx-ch-body">
                <h3>യൂണിയൻ പത്രിക &amp; അദ്ധ്യാപകശബ്ദം</h3>
                <p>1975 മുതൽ പ്രസിദ്ധീകരിച്ചു തുടങ്ങിയ കെ.എ.പി.ടി. യൂണിയൻ പത്രിക എന്ന പേരിലുള്ള യൂണി യൻ മുഖപത്രം അദ്ധ്യാപകർക്ക് അത്യാവശ്യം അറിഞ്ഞിരിക്കേണ്ടതായ ഉത്തരവുകളും ചോദ്യോത്തരങ്ങളും യൂണിയൻ വാർത്തകളും കൊണ്ട് സമ്പുഷ്ടമാണ്. ജി.എസ്.ടി.യു. വിൻ്റെ നേതൃത്വത്തിൽ ഉണ്ടാക്കിയ അദ്ധ്യാപകശബ്ദവും അദ്ധ്യാപകപക്ഷ നിലപാടുകളുടെ ജിഹ്വയാണ്.</p>
                <p>ഇക്കാലമത്രയും നേടിയെടുത്ത വിലപ്പെട്ട ആനുകൂല്യങ്ങളുടെയും അവകാശങ്ങളുടെയും പിന്നിൽ നമ്മുടെ മുൻകാല നേതാക്കളുടെയും ആയിരക്കണക്കിന് സംഘടനാ പ്രവർത്തകരുടെയും ത്യാഗോജ്ജ്വലവും ക്ലേശപൂർണ്ണവുമായ പ്രവർത്തനങ്ങൾ ഉണ്ടായിട്ടുണ്ട് എന്നുള്ള കാര്യം ഒരിക്കലും വിസ്മരിക്കുവാൻ കഴിയുകയില്ല. തികഞ്ഞ ലക്ഷ്യബോധത്തോടെ യഥാകാലം പ്രായോഗികമായ കർമ്മ പരിപാടികൾ ആവിഷ്കരിച്ച് പ്രവർത്തനത്തിന് നേതൃത്വം നൽകിയ സംഘടനാ നേതാക്കളെയും സംഘടനയുടെ കൊടിക്കീഴിൽ അണിനിരന്നുകൊണ്ട് കർമ്മ പരിപാടികൾ വിജയിപ്പിക്കുവാൻ അക്ഷീണപരിശ്രമം നടത്തിയ എണ്ണമറ്റ സംഘടനാപ്രവർത്തകരെയും കഴിഞ്ഞ കാലങ്ങളിൽ സംഘടനാപ്രവർത്തനങ്ങളിൽ പരിപൂർണ്ണമായ സഹകരണം നൽകിയവരെയും കൃതജ്ഞതാപൂർവ്വം സ്മരിക്കുന്നു.</p>
              </div>
            </article>

            <!-- Chapter 22 -->
            <article class="hx-chapter" id="ch-package">
              <div class="hx-ch-aside">
                <span class="hx-ch-ordinal is-green">22</span>
                <span class="hx-ch-date is-green">2010 – 2016</span>
                <span class="hx-ch-loc">സമഗ്ര പരിവർത്തനം</span>
              </div>
              <div class="hx-ch-body">
                <h3>വിദ്യാഭ്യാസ പാക്കേജ്</h3>
                <p>കെ.പി.എസ്.ടി.യു. രൂപീകൃതമായതോടെ കേരളത്തിലെ അദ്ധ്യാപക മേഖലയിൽ പുത്തൻ ഉണർവുണ്ടായി. പൊതു വിദ്യാഭ്യാസ സംരക്ഷണത്തിലൂടെ സംതൃപ്തമായ അദ്ധ്യാപകസമൂഹം സൃഷ്ടിക്കുക എന്നതായിരുന്നു സംഘടനയുടെ പ്രഖ്യാപിത ലക്ഷ്യം. എയ്ഡഡ് അദ്ധ്യാപകരുടെ നിലനിൽപിനു വേണ്ടി നടത്തിയ എണ്ണമറ്റ പോരാട്ടങ്ങൾക്കൊടുവിൽ 2010 നവംബർ 19 മുതൽ 30 വരെ കാസർകോഡ് നിന്ന് തിരുവനന്തപുരത്തേക്ക് നടത്തിയ പൊതുവിദ്യാഭ്യാസ സംരക്ഷണജാഥയും തുടർന്ന് സെക്രട്ടറിയേറ്റ് വളയലും നടത്തി. കേരളത്തിലെ പൊതുസമൂഹം അക്ഷരാർത്ഥത്തിൽ ജാഥയുടെ സന്ദേശം ഉൾക്കൊള്ളുകയും പൊതുവിദ്യാഭ്യാസ സംരക്ഷണം ഒരു വികാരമായി ഉൾക്കൊണ്ട് ജനമനസ്സുകൾ അതിൻ്റെ തുടർ പ്രക്രിയക്ക് രൂപവും ഭാവവും നൽകുകയും ചെയ്തു. ഇടതുഭരണത്തിന്റെ ഇരുളടഞ്ഞ ഇടനാഴികളിലൂടെ നമ്മുടെ വിദ്യാഭ്യാസ മേഖല കടന്നുപോയപ്പോൾ തകർന്നടിഞ്ഞ അതിന്റെ വിശ്വാസ്യത വീണ്ടെടുക്കാനുള്ള ബാധ്യതയും ഉത്തരവാദിത്വവും കെ.പി.എസ്.ടി.യു. ഏറ്റെടുത്തു. തുടർന്ന് ഐക്യജനാധിപത്യ മുന്നണിയുടെ പ്രകടന പത്രിക രൂപപ്പെടുത്തുമ്പോൾ നാം നടത്തിയ സമാനതകളില്ലാത്ത ഇടപെടലുകളാണ് വിദ്യാഭ്യാസ പാക്കേജിന് രൂപവും ഭാവവും നൽകിയത്. പ്രകടന പത്രിക തയ്യാറാക്കുന്നതിനു വേണ്ടി രൂപീകരിച്ച കർമ്മസമിതി യിൽ കെ.പി.എസ്.ടി.യു. പ്രസിഡൻ്റിനെയും ജനറൽ സെക്രട്ടറിയെയും അംഗങ്ങളാക്കി. പ്രകടന പത്രിക യിൽ ജോലിസ്ഥിരതയും കേന്ദ്രനിരക്കും ഉൾപ്പെടുത്താൻ നമുക്കു കഴിഞ്ഞു. തുടർന്ന് വിദ്യാഭ്യാസ മേഖലയെ സംസ്കരിച്ച് ശുദ്ധീകരിക്കാൻ പോന്ന 32 നിർദ്ദേശങ്ങൾ അടങ്ങിയ അവകാശ പത്രികയാണ് 2011 ജൂൺ 22 ന് മുഖ്യമന്ത്രിക്ക് സമർപ്പിച്ചത്. പ്രസ്തുത നിർദ്ദേശങ്ങളാണ് അദ്ധ്യാപകപാക്കേജായി പുറത്തു വന്നത്.</p>

                <blockquote class="hx-pull-quote">
                  <cite>10.08.2011 · HISTORICAL ANNOUNCEMENT</cite>
                  <p>"ഗുണമേന്മയുള്ള വിദ്യാഭ്യാസം സംതൃപ്തമായ അദ്ധ്യാപകസമൂഹം"</p>
                </blockquote>

                <p>കേരളചരിത്രത്തിൽ സമാനതകളില്ലാത്ത നിർദ്ദേശങ്ങളും പ്രശ്നപരിഹാരവുമാണ് 10.08.2011 ന് മുഖ്യമന്ത്രി ഉമ്മൻ ചാണ്ടി "ഗുണമേന്മയുള്ള വിദ്യാഭ്യാസം സംതൃപ്തമായ അദ്ധ്യാപകസമൂഹം" എന്ന പാക്കേജിലൂടെ പ്രഖ്യാപിച്ചത്. 2006 മുതൽ നിയമനാംഗീകാരം ലഭിക്കാത്ത മുഴുവൻ അദ്ധ്യാപകർക്കും അംഗീകാരം ലഭിക്കുകയും 1997 മുതൽ 2011 വരെ കാലത്ത് തൊഴിൽ നഷ്ടപ്പെട്ട് ജീവിതത്തിന്റെ പിന്നാമ്പുറങ്ങളിലേക്ക് തള്ളപ്പെട്ട നമ്മുടെ സഹോദരങ്ങളെ തിരിച്ചുവിളിച്ച് ജോലിയും ശമ്പളവും നൽകി ഉന്നതമായ മാനുഷിക ഭാവം പ്രകടിപ്പിച്ചു എന്നതുകൂടിയാണ് ഇതിന്റെ പ്രത്യേകത. 2010-2011 വർഷത്തിൽ ജോലി ചെയ്തിരുന്ന മുഴുവൻ അദ്ധ്യാപക തസ്തികകളും നിജപ്പെടുത്തി, തൊഴിൽ സുരക്ഷയും ശമ്പളവും ഉറപ്പുവരുത്തുകയും ചെയ്തു. എയ്ഡഡ് സ്കൂളുകളിലെ ഹെഡ്മാസ്റ്റർമാരെ സെൽഫ്ഡ്രോയിങ്ങ് ഓഫീസർമാരാക്കി ഉത്തരവിറക്കിയതും പ്രത്യേകത തന്നെ. കുട്ടികളുടെ എണ്ണം കണക്കിലെടുത്ത് അദ്ധ്യാപക തസ്തിക നിശ്ചയിച്ചിരുന്ന നൂറ്റാണ്ടുകളായി നിലനിന്നിരുന്ന സമ്പ്രദായമായ 'തലയെണ്ണൽ' ഇല്ലാതാക്കി എന്നതാണ് ഈ പാക്കേജിൻ്റെ ഏറ്റവും വലിയ പ്രത്യേകത. അദ്ധ്യാപകരുടെ ആത്മവിശ്വാസം വർദ്ധിപ്പിക്കുന്നതിനും ഗുണമേന്മയുള്ള വിദ്യാഭ്യാസം ഉറപ്പുവരുത്തുന്നതിനും സംതൃപ്തമായ അദ്ധ്യാപകസമൂഹം കെട്ടിപ്പടുക്കുന്നതിനും പാക്കേജ് വഴിതെളിയിച്ചു. 2015-16 വരെ ജോലിയിൽ പ്രവേശിച്ച മുഴുവൻ പേർക്കും ജോലിസംരക്ഷണവും അദ്ധ്യാപകവിദ്യാർത്ഥി അനുപാതം 1:30, 1:35 ആയതും നമ്മുടെ നേട്ടങ്ങളാണ്.</p>

                <!-- Clean Ivory & Deep Teal Closing Declaration (ZERO gray overlay) -->
                <div class="hx-closing-pledge">
                  <div class="pledge-mark" aria-hidden="true"></div>
                  <p>കേരളത്തിന്റെ വിദ്യാഭ്യാസ മേഖലയിൽ ഏകീകൃത സിലബസ് നടപ്പിലാക്കുന്നതിനും കാര്യക്ഷമ മായ വിദ്യാഭ്യാസ പ്രവർത്തവങ്ങൾ ഉറപ്പുവരുത്തുന്നതിനും ബഹുദൂരം നമുക്ക് സഞ്ചരിക്കാനുണ്ട്. കൂട്ടായ പരിശ്രമവും സംഘടിത പ്രസ്ഥാനമായി കെ.പി.എസ്.ടി.എ. യെ നിലനിർത്തിക്കൊണ്ടുപോകുകയും ചെയ്തെങ്കിലേ ജീവത്യാഗം ചെയ്ത മുൻകാല പ്രവർത്തകരുടെ സ്വപ്നങ്ങൾ പൂവണിയുകയുള്ളൂ. അതിനു വേണ്ടി നമുക്ക് ഒത്തൊരുമിച്ച് പ്രവർത്തിക്കാം. പൊതുവിദ്യാഭ്യാസം സംരക്ഷിച്ചുകൊണ്ട് സംതൃപ്തമായ അദ്ധ്യാപകസമൂഹം സൃഷ്ടിക്കുക എന്നതാണ് നമ്മുടെ ലക്ഷ്യം. അദ്ധ്യാപകപക്ഷനിലപാടുകളുമായി നമുക്ക് അതിനായി യത്നിക്കാം.</p>
                </div>
              </div>
            </article>
          </section>

          <!-- Bottom Actions -->
          <div class="hx-bottom-bar">
            <a href="<?php echo base_url('former-leaders'); ?>" class="hx-nav-cta primary">Former Leaders →</a>
            <a href="<?php echo base_url('OfficeBearer'); ?>" class="hx-nav-cta orange">State Office Bearers →</a>
            <button type="button" class="hx-nav-cta ghost" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">↑ Back to Top</button>
          </div>

        </div>
      </div>
    </div>
  </main>

  <style>
    /* Reading Hairline */
    .hx-progress-rail {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 3px;
      z-index: 9999;
      pointer-events: none;
    }
    .hx-progress-fill {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, #ee6a2a, #016d77 55%, #2e9e14);
      transition: width 0.08s linear;
    }

    /* Slim Hero */
    .hx-hero {
      padding: 28px 0;
    }

    /* Page canvas keeps native styles.css bg.png + mint gradient wash completely clean */
    main.hx-page {
      padding: 28px 0 88px;
      --hx-size: 17px;
      color: #1e293b;
    }
    .hx-container {
      max-width: var(--container-width) !important;
      width: 100%;
    }

    /* Top Utility Bar */
    .hx-masthead-topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      padding-bottom: 18px;
      border-bottom: 2px solid #015159;
    }
    .hx-toolbar {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .hx-search-box {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #ffffff;
      border: 1.5px solid #cbd9da;
      border-radius: 6px;
      padding: 4px 8px 4px 10px;
      transition: border-color 0.18s ease;
    }
    .hx-search-box:focus-within {
      border-color: #016d77;
    }
    .hx-search-box .material-symbols-outlined {
      font-size: 18px;
      color: #016d77;
    }
    .hx-search-box input {
      border: none;
      outline: none;
      background: transparent;
      width: 220px;
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 13px;
      color: #0f172a;
    }
    .hx-search-status {
      font-family: var(--font-sans);
      font-size: 11px;
      font-weight: 700;
      color: #016d77;
      white-space: nowrap;
    }
    .hx-search-nav,
    .hx-search-clear {
      width: 24px;
      height: 24px;
      border-radius: 4px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #334155;
      font-size: 16px;
    }
    .hx-search-nav:hover,
    .hx-search-clear:hover {
      background: #eaf4f5;
      color: #015159;
    }
    .hx-search-nav[hidden],
    .hx-search-clear[hidden] {
      display: none;
    }
    .hx-font-control {
      display: inline-flex;
      border: 1.5px solid #cbd9da;
      background: #ffffff;
      border-radius: 6px;
      overflow: hidden;
    }
    .hx-font-btn {
      font-family: var(--font-sans);
      font-size: 12.5px;
      font-weight: 700;
      color: #334155;
      padding: 6px 11px;
      border-right: 1px solid #e2ecec;
      transition: background 0.15s ease, color 0.15s ease;
    }
    .hx-font-btn:last-child {
      border-right: none;
    }
    .hx-font-btn:hover {
      background: #f0f8f9;
      color: #016d77;
    }
    .hx-font-btn.active {
      background: #016d77;
      color: #ffffff;
    }

    /* Unboxed Editorial Broadsheet Masthead (NO gray overlay, NO heavy container card!) */
    .hx-broadsheet-head {
      padding: 26px 0 30px;
      border-bottom: 1px solid #c8dbdd;
    }
    .hx-edition-meta {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      font-family: var(--font-sans);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.11em;
      color: #016d77;
      margin-bottom: 16px;
    }
    .hx-meta-sep {
      color: #ee6a2a;
    }
    .hx-meta-span {
      color: #ee6a2a;
    }
    .hx-meta-chapters {
      margin-left: auto;
      color: #015159;
      border-bottom: 2px solid #2e9e14;
      padding-bottom: 1px;
    }
    .hx-title-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.05fr) minmax(0, 1.15fr);
      gap: 44px;
      align-items: start;
    }
    .hx-main-title {
      font-family: 'Noto Serif Malayalam', 'Noto Sans Malayalam', serif;
      font-size: 36px;
      font-weight: 700;
      line-height: 1.36;
      color: #01424a;
      margin: 0 0 14px;
      letter-spacing: -0.01em;
    }
    .hx-headline-lead {
      font-family: var(--font-sans);
      font-size: 15.5px;
      line-height: 1.65;
      color: #334155;
      padding-top: 12px;
      border-top: 2px solid #ee6a2a;
      display: inline-block;
      margin: 0;
    }
    .hx-prolog-col {
      background: #ffffff;
      border-left: 3px solid #016d77;
      border-top: 1px solid #d5e4e5;
      border-right: 1px solid #d5e4e5;
      border-bottom: 1px solid #d5e4e5;
      padding: 22px 26px;
    }
    .hx-prolog-col p {
      font-family: 'Noto Sans Malayalam', sans-serif;
      font-size: var(--hx-size);
      line-height: 1.88;
      color: #0f172a;
      margin: 0 0 12px;
    }
    .hx-prolog-col p:last-child {
      margin-bottom: 0;
    }
    .hx-prolog-col p:first-child {
      font-weight: 500;
    }

    /* Interactive Milestone Chronology Dial */
    .hx-dial-section {
      background: #ffffff;
      border: 1px solid #d5e4e5;
      border-top: 3px solid #015159;
      margin-top: 28px;
      padding: 20px 26px 22px;
    }
    .hx-dial-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
    }
    .hx-dial-heading {
      display: flex;
      align-items: baseline;
      flex-wrap: wrap;
      gap: 12px;
    }
    .hx-dial-kicker {
      font-family: var(--font-sans);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.1em;
      color: #016d77;
    }
    .hx-dial-hint {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 12px;
      color: #64748b;
    }
    .hx-dial-arrows {
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .hx-dial-step-btn {
      width: 32px;
      height: 32px;
      border: 1px solid #cbd9da;
      border-radius: 6px;
      background: #ffffff;
      color: #015159;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.15s ease;
    }
    .hx-dial-step-btn:hover {
      background: #016d77;
      border-color: #016d77;
      color: #ffffff;
    }
    .hx-dial-step-btn .material-symbols-outlined {
      font-size: 18px;
    }
    .hx-dial-counter {
      font-family: var(--font-sans);
      font-size: 12px;
      font-weight: 800;
      color: #334155;
      min-width: 34px;
      text-align: center;
    }
    .hx-dial-track {
      position: relative;
      display: grid;
      grid-template-columns: repeat(7, minmax(0, 1fr));
      gap: 6px;
      padding: 6px 0 18px;
    }
    .hx-dial-track::before {
      content: '';
      position: absolute;
      left: 8%;
      right: 8%;
      top: 40px;
      height: 2px;
      background: #d5e4e5;
      z-index: 0;
    }
    .hx-dial-node {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      padding: 6px 4px;
      text-align: center;
      cursor: pointer;
    }
    .hx-dial-node .node-yr {
      font-family: var(--font-sans);
      font-size: 18px;
      font-weight: 800;
      color: #475569;
      transition: color 0.18s ease, transform 0.18s ease;
    }
    .hx-dial-node .node-dot {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: #ffffff;
      border: 3px solid #94b8bc;
      transition: all 0.2s ease;
    }
    .hx-dial-node .node-name {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 12.5px;
      font-weight: 600;
      color: #475569;
    }
    .hx-dial-node:hover .node-yr {
      color: #016d77;
    }
    .hx-dial-node.active .node-yr {
      color: #ee6a2a;
      transform: scale(1.08);
    }
    .hx-dial-node.active .node-dot {
      background: #ee6a2a;
      border-color: #ffffff;
      box-shadow: 0 0 0 3px #ee6a2a;
      transform: scale(1.18);
    }
    .hx-dial-node.is-kpsta.active .node-yr {
      color: #2e9e14;
    }
    .hx-dial-node.is-kpsta.active .node-dot {
      background: #2e9e14;
      box-shadow: 0 0 0 3px #2e9e14;
    }
    .hx-dial-node.active .node-name {
      color: #01424a;
      font-weight: 700;
    }
    .hx-dial-spotlight {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      padding: 16px 20px;
      background: #f6fbfb;
      border-left: 4px solid #ee6a2a;
    }
    .spotlight-badge {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 13px;
      font-weight: 800;
      color: #ffffff;
      background: #015159;
      padding: 6px 12px;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .spotlight-body {
      flex: 1;
      min-width: 0;
    }
    .spotlight-body h3 {
      font-family: 'Noto Serif Malayalam', var(--font-sans);
      font-size: 16px;
      font-weight: 700;
      color: #01424a;
      margin: 0 0 4px;
    }
    .spotlight-body p {
      font-family: 'Noto Sans Malayalam', sans-serif;
      font-size: 13.5px;
      line-height: 1.65;
      color: #334155;
      margin: 0;
    }
    .spotlight-jump {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 14px;
      background: #ee6a2a;
      color: #ffffff;
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 13px;
      font-weight: 700;
      white-space: nowrap;
      flex-shrink: 0;
      transition: background 0.15s ease;
    }
    .spotlight-jump:hover {
      background: #d5561a;
    }
    .spotlight-jump .material-symbols-outlined {
      font-size: 16px;
    }

    /* Interactive Era Tabs Strip */
    .hx-era-bar {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 8px;
      margin-top: 22px;
    }
    .hx-era-tab {
      background: #ffffff;
      border: 1px solid #d5e4e5;
      border-bottom: 3px solid transparent;
      padding: 11px 14px;
      text-align: left;
      display: flex;
      flex-direction: column;
      gap: 2px;
      transition: all 0.18s ease;
    }
    .hx-era-tab .era-code {
      font-family: var(--font-sans);
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.08em;
      color: #016d77;
    }
    .hx-era-tab span:last-child {
      font-family: 'Noto Sans Malayalam', sans-serif;
      font-size: 13px;
      font-weight: 700;
      color: #1e293b;
    }
    .hx-era-tab:hover {
      border-bottom-color: #016d77;
      background: #f7fbfb;
    }
    .hx-era-tab.active {
      background: #015159;
      border-color: #015159;
      border-bottom-color: #ee6a2a;
    }
    .hx-era-tab.active .era-code {
      color: #ffd5bd;
    }
    .hx-era-tab.active span:last-child {
      color: #ffffff;
    }

    /* Mobile Chapter Drawer */
    .hx-mobile-index {
      display: none;
      margin-top: 16px;
      background: #ffffff;
      border: 1px solid #d5e4e5;
    }
    .hx-mobile-toggle {
      width: 100%;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 13.5px;
      font-weight: 700;
      color: #015159;
    }
    .hx-mobile-list {
      display: none;
      border-top: 1px solid #e2ecec;
      padding: 6px 14px 12px;
    }
    .hx-mobile-index.open .hx-mobile-list {
      display: flex;
      flex-direction: column;
    }
    .hx-mobile-list a {
      font-family: 'Noto Sans Malayalam', sans-serif;
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      padding: 7px 0;
      border-bottom: 1px solid #f1f5f9;
    }

    /* Wide Two-Column Reader Grid */
    .hx-reader-grid {
      display: grid;
      grid-template-columns: 280px minmax(0, 1fr);
      gap: 32px;
      align-items: start;
      margin-top: 26px;
    }

    /* Minimalist Architectural Chronology Spine (Left Rail) */
    .hx-spine-rail {
      position: sticky;
      top: 98px;
      background: #ffffff;
      border: 1px solid #d5e4e5;
      border-top: 3px solid #ee6a2a;
      padding: 16px 14px 14px;
    }
    .hx-spine-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 10px;
      margin-bottom: 10px;
      border-bottom: 1px solid #e2ecec;
    }
    .hx-spine-kicker {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.06em;
      color: #015159;
    }
    .hx-spine-pct {
      font-family: var(--font-sans);
      font-size: 11px;
      font-weight: 700;
      color: #ee6a2a;
    }
    .hx-spine-nav {
      position: relative;
      max-height: calc(100vh - 330px);
      min-height: 240px;
      overflow-y: auto;
      padding-left: 6px;
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .spine-link {
      position: relative;
      display: grid;
      grid-template-columns: 12px 40px minmax(0, 1fr);
      gap: 6px;
      align-items: baseline;
      padding: 6px 6px;
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 12px;
      font-weight: 600;
      line-height: 1.42;
      color: #475569;
      border-radius: 4px;
      transition: all 0.15s ease;
    }
    .spine-link[hidden] {
      display: none;
    }
    .sp-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #cbd9da;
      align-self: center;
      transition: all 0.15s ease;
    }
    .sp-yr {
      font-family: var(--font-sans);
      font-size: 10.5px;
      font-weight: 800;
      color: #016d77;
      font-variant-numeric: tabular-nums;
    }
    .spine-link:hover {
      background: #f2f9f9;
      color: #01424a;
    }
    .spine-link.active {
      background: #ebf6f7;
      color: #01424a;
      font-weight: 700;
    }
    .spine-link.active .sp-dot {
      background: #ee6a2a;
      transform: scale(1.35);
    }
    .spine-link.active .sp-yr {
      color: #ee6a2a;
    }
    .hx-spine-footer {
      margin-top: 12px;
      padding-top: 10px;
      border-top: 1px solid #e2ecec;
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .hx-spine-footer a {
      font-family: var(--font-sans);
      font-size: 12px;
      font-weight: 700;
      color: #016d77;
      padding: 3px 4px;
    }
    .hx-spine-footer a:hover {
      color: #ee6a2a;
    }

    /* Crisp Pure-White Editorial Manuscript Column */
    .hx-manuscript {
      min-width: 0;
    }
    .hx-era-band {
      background: #ffffff;
      border: 1px solid #d5e4e5;
      padding: 30px 38px 36px;
      margin-bottom: 28px;
    }
    .hx-era-band[hidden] {
      display: none;
    }
    .hx-era-divider {
      display: flex;
      align-items: center;
      gap: 14px;
      padding-bottom: 18px;
      border-bottom: 2px solid #015159;
      margin-bottom: 8px;
    }
    .hx-era-divider.is-navy {
      border-bottom-color: #2a2d96;
    }
    .hx-era-num {
      font-family: var(--font-sans);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.12em;
      color: #ffffff;
      background: #ee6a2a;
      padding: 4px 10px;
      flex-shrink: 0;
    }
    .hx-era-divider.is-navy .hx-era-num {
      background: #015159;
    }
    .hx-era-divider h2 {
      font-family: 'Noto Serif Malayalam', var(--font-sans);
      font-size: 20px;
      font-weight: 700;
      color: #01424a;
      margin: 0;
    }

    /* Individual Asymmetric Chapters (Ordinal Metadata Rail + Rich Text) */
    .hx-chapter {
      display: grid;
      grid-template-columns: 150px minmax(0, 1fr);
      gap: 28px;
      padding: 28px 0;
      border-bottom: 1px solid #e2ecec;
      scroll-margin-top: 105px;
      transition: background-color 0.45s ease;
    }
    .hx-chapter:last-child {
      padding-bottom: 0;
      border-bottom: none;
    }
    .hx-chapter.is-flash {
      background-color: #fff9f2;
    }
    .hx-ch-aside {
      display: flex;
      flex-direction: column;
      gap: 3px;
      padding-top: 2px;
      border-right: 1px solid #e2ecec;
      padding-right: 16px;
    }
    .hx-ch-ordinal {
      font-family: var(--font-sans);
      font-size: 26px;
      font-weight: 800;
      line-height: 1;
      color: #016d77;
      margin-bottom: 4px;
    }
    .hx-ch-ordinal.is-green {
      color: #2e9e14;
    }
    .hx-ch-date {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 12px;
      font-weight: 700;
      color: #ee6a2a;
    }
    .hx-ch-date.is-green {
      color: #2e9e14;
    }
    .hx-ch-loc {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 11.5px;
      color: #64748b;
    }
    .hx-ch-body h3 {
      font-family: 'Noto Serif Malayalam', 'Noto Sans Malayalam', serif;
      font-size: 23px;
      font-weight: 700;
      color: #01424a;
      line-height: 1.4;
      margin: 0 0 14px;
    }
    .hx-ch-body p {
      font-family: 'Noto Sans Malayalam', sans-serif;
      font-size: var(--hx-size);
      line-height: 1.9;
      color: #1e293b;
      margin: 0 0 14px;
    }
    .hx-ch-body p:last-child {
      margin-bottom: 0;
    }

    /* AMETU Archival Manifesto List */
    .hx-manifesto-list {
      margin: 16px 0 20px;
      padding: 0;
      border-top: 1px solid #cbd9da;
    }
    .hx-manifesto-list li {
      display: grid;
      grid-template-columns: 44px minmax(0, 1fr);
      gap: 12px;
      align-items: baseline;
      padding: 11px 0;
      border-bottom: 1px solid #e2ecec;
      font-family: 'Noto Sans Malayalam', sans-serif;
      font-size: var(--hx-size);
      font-weight: 600;
      color: #0f2c33;
      line-height: 1.75;
    }
    .mf-num {
      font-family: var(--font-sans);
      font-size: 13px;
      font-weight: 800;
      color: #ee6a2a;
    }

    /* Gurujana Procedures Callout + Statistical Ledger */
    .hx-rule-callout {
      border-left: 3px solid #ee6a2a;
      background: #fffaf5;
      padding: 12px 18px;
      margin: 14px 0 16px;
    }
    .hx-rule-callout p {
      margin: 0 0 4px !important;
      font-weight: 600;
      color: #7c2d12;
    }
    .hx-rule-callout p:last-child {
      margin-bottom: 0 !important;
    }
    .hx-stat-ledger {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      border-top: 2px solid #015159;
      border-bottom: 2px solid #015159;
      margin: 18px 0;
    }
    .ledger-col {
      padding: 14px 12px;
      text-align: center;
      border-right: 1px solid #d5e4e5;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .ledger-col:last-child {
      border-right: none;
    }
    .ledger-col strong {
      font-family: var(--font-sans);
      font-size: 25px;
      font-weight: 800;
      color: #015159;
      line-height: 1.1;
    }
    .ledger-col.is-triumph strong {
      color: #2e9e14;
    }
    .ledger-col span {
      font-family: 'Noto Sans Malayalam', sans-serif;
      font-size: 12.5px;
      font-weight: 600;
      color: #475569;
    }

    /* Interactive Lineage Tree (Clean Architectural White — ZERO gray overlay!) */
    .hx-lineage-diagram {
      background: #f8fbfb;
      border: 1px solid #cbe0e2;
      border-left: 4px solid #2e9e14;
      padding: 20px 24px;
      margin: 10px 0;
    }
    .lineage-head {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
      padding-bottom: 14px;
      border-bottom: 1px solid #dbe9ea;
      margin-bottom: 14px;
    }
    .lineage-kicker {
      display: block;
      font-family: var(--font-sans);
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.1em;
      color: #016d77;
    }
    .lineage-head h4 {
      font-family: 'Noto Serif Malayalam', var(--font-sans);
      font-size: 16px;
      color: #01424a;
      margin: 2px 0 0;
    }
    .lineage-note {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 12.5px;
      font-weight: 600;
      color: #ee6a2a;
      max-width: 520px;
    }
    .lineage-tracks {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .lineage-stream {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
    }
    .lin-node {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 12.5px;
      font-weight: 700;
      background: #ffffff;
      color: #015159;
      border: 1.5px solid #9cc2c6;
      padding: 6px 12px;
      transition: all 0.15s ease;
    }
    .lin-node span {
      font-size: 11px;
      opacity: 0.8;
      margin-left: 3px;
    }
    .lin-node:hover,
    .lin-node.active {
      background: #015159;
      border-color: #015159;
      color: #ffffff;
    }
    .lin-node.is-orange {
      background: #fff4ee;
      border-color: #ee6a2a;
      color: #9a3412;
    }
    .lin-node.is-orange:hover,
    .lin-node.is-orange.active {
      background: #ee6a2a;
      color: #ffffff;
    }
    .lin-node.is-green {
      background: #f0fdf4;
      border-color: #2e9e14;
      color: #166534;
    }
    .lin-node.is-green:hover,
    .lin-node.is-green.active {
      background: #2e9e14;
      color: #ffffff;
    }
    .lin-arrow {
      font-weight: 800;
      color: #64748b;
    }

    /* Interactive 1958–1997 Decade Filter & Ledger */
    .hx-decade-filter {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 12px 0 18px;
    }
    .dec-pill {
      font-family: 'Noto Sans Malayalam', var(--font-sans);
      font-size: 12.5px;
      font-weight: 700;
      padding: 6px 14px;
      background: #ffffff;
      border: 1px solid #cbd9da;
      color: #334155;
      transition: all 0.15s ease;
    }
    .dec-pill:hover {
      border-color: #016d77;
      color: #016d77;
    }
    .dec-pill.active {
      background: #016d77;
      border-color: #016d77;
      color: #ffffff;
    }
    .hx-milestone-ledger {
      border-top: 2px solid #016d77;
    }
    .ml-row {
      display: grid;
      grid-template-columns: 74px minmax(0, 1fr);
      gap: 16px;
      padding: 13px 0;
      border-bottom: 1px solid #e2ecec;
      align-items: baseline;
    }
    .ml-row[hidden] {
      display: none;
    }
    .ml-yr {
      font-family: var(--font-sans);
      font-size: 15px;
      font-weight: 800;
      color: #016d77;
      font-variant-numeric: tabular-nums;
    }
    .ml-row p {
      margin: 0 !important;
      line-height: 1.8;
    }

    /* Quote + Closing Declaration (Clean Ivory — NO gray overlay!) */
    .hx-pull-quote {
      margin: 22px 0;
      padding: 18px 24px;
      background: #f5fbf6;
      border-left: 4px solid #2e9e14;
    }
    .hx-pull-quote cite {
      display: block;
      font-style: normal;
      font-family: var(--font-sans);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.08em;
      color: #166534;
      margin-bottom: 4px;
    }
    .hx-pull-quote p {
      font-family: 'Noto Serif Malayalam', sans-serif !important;
      font-size: 21px !important;
      font-weight: 700;
      color: #01424a !important;
      margin: 0 !important;
    }
    .hx-closing-pledge {
      margin-top: 22px;
      padding: 22px 26px;
      background: #fffdf8;
      border-top: 2px solid #015159;
      border-bottom: 2px solid #ee6a2a;
    }
    .hx-closing-pledge p {
      margin: 0 !important;
      font-weight: 500;
      color: #0f172a;
    }

    /* Search Highlight */
    mark.hx-hit {
      background: #fde047;
      color: #0f172a;
      padding: 0 2px;
    }
    mark.hx-hit.current-hit {
      background: #ee6a2a;
      color: #ffffff;
    }

    /* Bottom Action Links */
    .hx-bottom-bar {
      display: flex;
      justify-content: flex-end;
      flex-wrap: wrap;
      gap: 12px;
    }
    .hx-nav-cta {
      font-family: var(--font-sans);
      font-size: 14px;
      font-weight: 700;
      padding: 11px 20px;
      transition: all 0.18s ease;
    }
    .hx-nav-cta.primary {
      background: #016d77;
      color: #ffffff;
    }
    .hx-nav-cta.primary:hover {
      background: #015159;
    }
    .hx-nav-cta.orange {
      background: #ee6a2a;
      color: #ffffff;
    }
    .hx-nav-cta.orange:hover {
      background: #d5561a;
    }
    .hx-nav-cta.ghost {
      background: #ffffff;
      color: #015159;
      border: 1.5px solid #cbd9da;
    }

    /* Responsive Rules */
    @media (max-width: 1120px) {
      .hx-title-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      .hx-era-bar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
      .hx-reader-grid {
        grid-template-columns: 1fr;
      }
      .hx-spine-rail {
        display: none;
      }
      .hx-mobile-index {
        display: block;
      }
    }
    @media (max-width: 768px) {
      main.hx-page {
        padding: 18px 0 60px;
        --hx-size: 16px;
      }
      .hx-search-box input {
        width: 150px;
      }
      .hx-main-title {
        font-size: 24px;
      }
      .hx-prolog-col {
        padding: 16px 18px;
      }
      .hx-dial-section {
        padding: 16px;
      }
      .hx-dial-track {
        grid-template-columns: repeat(7, minmax(96px, 1fr));
        overflow-x: auto;
      }
      .hx-dial-spotlight {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        padding: 14px;
      }
      .hx-era-bar {
        grid-template-columns: 1fr;
      }
      .hx-era-band {
        padding: 20px 18px 24px;
      }
      .hx-chapter {
        grid-template-columns: 1fr;
        gap: 10px;
        padding: 22px 0;
        scroll-margin-top: 90px;
      }
      .hx-ch-aside {
        flex-direction: row;
        align-items: center;
        gap: 10px;
        border-right: none;
        padding-right: 0;
        border-bottom: 1px dashed #d5e4e5;
        padding-bottom: 8px;
      }
      .hx-ch-ordinal {
        font-size: 20px;
        margin-bottom: 0;
      }
      .hx-ch-body h3 {
        font-size: 19.5px;
      }
      .hx-stat-ledger {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
      .ledger-col:nth-child(2n) {
        border-right: none;
      }
      .ledger-col:nth-child(1),
      .ledger-col:nth-child(2) {
        border-bottom: 1px solid #d5e4e5;
      }
      .ml-row {
        grid-template-columns: 58px minmax(0, 1fr);
        gap: 10px;
      }
      .hx-pull-quote p {
        font-size: 17px !important;
      }
      .hx-bottom-bar {
        flex-direction: column;
      }
      .hx-nav-cta {
        text-align: center;
      }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var page = document.querySelector('main.hx-page');
      var progressFill = document.getElementById('hxProgressFill');
      var readPct = document.getElementById('hxReadPct');
      var spineLinks = document.querySelectorAll('#hxSpineNav .spine-link');
      var chapters = document.querySelectorAll('.hx-chapter');

      // 1. Interactive Milestone Dial Data & Controls
      var milestones = [
        {
          date: '1931 നവംബർ 16',
          title: 'മണപ്പുറം എയ്ഡഡ് എലിമെൻ്ററി സ്കൂൾ അദ്ധ്യാപക യൂണിയൻ (MAETU)',
          desc: 'പൊന്നാനി താലൂക്കിലെ നാട്ടിക ഫർക്കയിൽ മണപ്പുറം എന്ന സ്ഥലത്ത് 16 അദ്ധ്യാപകർ പങ്കെടുത്ത ആദ്യയോഗത്തിൽ കേരളത്തിലെ ആദ്യത്തെ അധ്യാപക സംഘടന ജന്മമെടുത്തു.',
          target: '#ch-first-union'
        },
        {
          date: '1936 ഏപ്രിൽ 5–6',
          title: 'അഖില മലബാർ എയ്ഡഡ് എലിമെൻ്ററി ടീച്ചേഴ്സ് യൂണിയൻ (AMETU)',
          desc: 'വടകരയിൽ താലൂക്ക് യൂണിയനുകളെ സംയോജിപ്പിച്ച് പി.എം. കുഞ്ഞിരാമൻ നമ്പ്യാർ പ്രസിഡന്റും പി.ആർ. നമ്പ്യാർ ജനറൽ സെക്രട്ടറിയുമായി രൂപീകരിച്ചു.',
          target: '#ch-ametu'
        },
        {
          date: '1958 ജനുവരി 1',
          title: 'കേരള എയ്ഡഡ് പ്രൈമറി ടീച്ചേഴ്സ് യൂണിയൻ (KAPTU)',
          desc: 'മലബാർ, കൊച്ചി, തിരുവിതാംകൂർ പ്രൈമറി സംഘടനകളെ ഒന്നിപ്പിച്ച് വിദ്യാഭ്യാസ മന്ത്രി ജോസഫ് മുണ്ടശ്ശേരി ഉദ്ഘാടനം ചെയ്തു.',
          target: '#ch-kaptu'
        },
        {
          date: '1939 · കോട്ടയം / തിരുകൊച്ചി',
          title: 'പി.എസ്.ടി.എ. (ATSA → PSTA)',
          desc: '1939-ൽ കോട്ടയത്ത് രൂപംകൊണ്ട് ബി.ഐ. ജോസഫിന്റെ നേതൃത്വത്തിൽ ATSA ആയി വളർന്ന് 1954-ൽ PSTA-യും 1962-ൽ കേരള പി.എസ്.ടി.എ.-യും ആയി മാറി.',
          target: '#ch-psta'
        },
        {
          date: '1991 ആഗസ്റ്റ് 14',
          title: 'ഗവൺമെൻ്റ് സ്കൂൾ ടീച്ചേഴ്സ് യൂണിയൻ (GSTU)',
          desc: 'മൂന്ന് ദശാബ്ദക്കാലം സർക്കാർ സ്കൂൾ അദ്ധ്യാപകരുടെ ശബ്ദമായിരുന്ന KGPTU, GGTO, SSBU എന്നീ സംഘടനകൾ ലയിച്ച് ജി.എസ്.ടി.യു. രൂപീകരിച്ചു.',
          target: '#ch-gstu'
        },
        {
          date: '2010 മാർച്ച് 3–6',
          title: 'കെ.പി.എസ്.ടി.യു. വിൻ്റെ ആവിർഭാവം (KPSTU)',
          desc: 'മലപ്പുറം ടൗൺഹാളിൽ KAPTU-വും PSTA-യും ലയിച്ച് പി. ഹരിഗോവിന്ദൻ പ്രസിഡന്റും എ.കെ. അബ്ദുൾ സമദ് ജനറൽ സെക്രട്ടറിയുമായി രൂപംകൊണ്ടു.',
          target: '#ch-kpstu'
        },
        {
          date: '2016 മാർച്ച് 3–5',
          title: 'കെ.പി.എസ്.ടി.എ. രൂപീകരണം (KPSTA)',
          desc: 'കോഴിക്കോട് ആശീർവ്വാദ് ലോൺസിൽ KPSTU-വും GSTU-വും ലയിച്ച് എട്ടു പതിറ്റാണ്ടിൻ്റെ പാരമ്പര്യവുമായി കെ.പി.എസ്.ടി.എ. പിറന്നു.',
          target: '#ch-kpsta'
        }
      ];

      var dialNodes = document.querySelectorAll('.hx-dial-node');
      var spotDate = document.getElementById('hxSpotDate');
      var spotTitle = document.getElementById('hxSpotTitle');
      var spotDesc = document.getElementById('hxSpotDesc');
      var spotLink = document.getElementById('hxSpotLink');
      var dialCounter = document.getElementById('hxDialCounter');
      var activeDialIdx = 0;

      function setDialIndex(idx) {
        activeDialIdx = (idx + milestones.length) % milestones.length;
        var item = milestones[activeDialIdx];
        dialNodes.forEach(function(n, i) {
          var isOn = i === activeDialIdx;
          n.classList.toggle('active', isOn);
          n.setAttribute('aria-selected', isOn ? 'true' : 'false');
        });
        if (spotDate) spotDate.textContent = item.date;
        if (spotTitle) spotTitle.textContent = item.title;
        if (spotDesc) spotDesc.textContent = item.desc;
        if (spotLink) spotLink.setAttribute('href', item.target);
        if (dialCounter) dialCounter.textContent = (activeDialIdx + 1) + ' / ' + milestones.length;
      }

      dialNodes.forEach(function(node) {
        node.addEventListener('click', function() {
          setDialIndex(parseInt(this.getAttribute('data-idx'), 10) || 0);
        });
      });

      var prevDialBtn = document.getElementById('hxDialPrev');
      var nextDialBtn = document.getElementById('hxDialNext');
      if (prevDialBtn) prevDialBtn.addEventListener('click', function() { setDialIndex(activeDialIdx - 1); });
      if (nextDialBtn) nextDialBtn.addEventListener('click', function() { setDialIndex(activeDialIdx + 1); });

      // Smooth jump from spotlight or any hash link + brief visual flash on target chapter
      document.querySelectorAll('a[href^="#ch-"]').forEach(function(link) {
        link.addEventListener('click', function() {
          var id = this.getAttribute('href').slice(1);
          var el = document.getElementById(id);
          if (el) {
            if (el.closest('.hx-era-band') && el.closest('.hx-era-band').hidden) {
              setActiveEra('all');
            }
            el.classList.add('is-flash');
            setTimeout(function() { el.classList.remove('is-flash'); }, 1100);
          }
        });
      });

      // 2. Era Filter Switcher
      var eraTabs = document.querySelectorAll('.hx-era-tab');
      var eraBands = document.querySelectorAll('.hx-era-band');

      function setActiveEra(eraKey) {
        eraTabs.forEach(function(tab) {
          tab.classList.toggle('active', tab.getAttribute('data-era') === eraKey);
        });
        eraBands.forEach(function(band) {
          band.hidden = (eraKey !== 'all' && band.getAttribute('data-era') !== eraKey);
        });
        spineLinks.forEach(function(sl) {
          sl.hidden = (eraKey !== 'all' && sl.getAttribute('data-era') !== eraKey);
        });
        syncScroll();
      }

      eraTabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
          setActiveEra(this.getAttribute('data-era'));
        });
      });

      // 3. Interactive Font Size Buttons
      document.querySelectorAll('.hx-font-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
          document.querySelectorAll('.hx-font-btn').forEach(function(b) { b.classList.remove('active'); });
          this.classList.add('active');
          if (page) {
            page.style.setProperty('--hx-size', this.getAttribute('data-size') + 'px');
          }
        });
      });

      // 4. Interactive Lineage Nodes
      var lineageInfo = document.getElementById('hxLineageInfo');
      document.querySelectorAll('.lin-node').forEach(function(btn) {
        btn.addEventListener('click', function() {
          document.querySelectorAll('.lin-node').forEach(function(b) { b.classList.remove('active'); });
          this.classList.add('active');
          if (lineageInfo) {
            lineageInfo.textContent = this.getAttribute('data-note');
          }
          var goSelector = this.getAttribute('data-go');
          var targetEl = goSelector ? document.querySelector(goSelector) : null;
          if (targetEl) {
            targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            targetEl.classList.add('is-flash');
            setTimeout(function() { targetEl.classList.remove('is-flash'); }, 1100);
          }
        });
      });

      // 5. Interactive Decade Filter for Achievements
      var decPills = document.querySelectorAll('.dec-pill');
      var mlRows = document.querySelectorAll('#hxMilestoneLedger .ml-row');
      decPills.forEach(function(pill) {
        pill.addEventListener('click', function() {
          var dec = this.getAttribute('data-decade');
          decPills.forEach(function(p) { p.classList.remove('active'); });
          this.classList.add('active');
          mlRows.forEach(function(row) {
            row.hidden = (dec !== 'all' && row.getAttribute('data-dec') !== dec);
          });
        });
      });

      // 6. Live Text Search & Match Cycling inside Manuscript
      var searchInput = document.getElementById('hxSearchInput');
      var searchStatus = document.getElementById('hxSearchStatus');
      var searchPrev = document.getElementById('hxSearchPrev');
      var searchNext = document.getElementById('hxSearchNext');
      var searchClear = document.getElementById('hxSearchClear');
      var manuscript = document.getElementById('historyManuscript');
      var hitElements = [];
      var hitIndex = -1;

      function clearHighlights() {
        if (!manuscript) return;
        var marks = manuscript.querySelectorAll('mark.hx-hit');
        marks.forEach(function(m) {
          var parent = m.parentNode;
          parent.replaceChild(document.createTextNode(m.textContent), m);
          parent.normalize();
        });
        hitElements = [];
        hitIndex = -1;
        if (searchStatus) searchStatus.textContent = '';
        if (searchPrev) searchPrev.hidden = true;
        if (searchNext) searchNext.hidden = true;
        if (searchClear) searchClear.hidden = true;
      }

      function focusHit(idx) {
        if (!hitElements.length) return;
        hitIndex = (idx + hitElements.length) % hitElements.length;
        hitElements.forEach(function(m, i) { m.classList.toggle('current-hit', i === hitIndex); });
        hitElements[hitIndex].scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (searchStatus) searchStatus.textContent = (hitIndex + 1) + '/' + hitElements.length;
      }

      function runSearch(query) {
        clearHighlights();
        var q = (query || '').trim();
        if (q.length < 2 || !manuscript) return;
        setActiveEra('all');
        var qLower = q.toLowerCase();
        var walker = document.createTreeWalker(manuscript, NodeFilter.SHOW_TEXT, {
          acceptNode: function(node) {
            if (!node.parentNode) return NodeFilter.FILTER_REJECT;
            var tag = node.parentNode.nodeName;
            if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'BUTTON' || tag === 'MARK') {
              return NodeFilter.FILTER_REJECT;
            }
            return node.nodeValue.toLowerCase().indexOf(qLower) !== -1
              ? NodeFilter.FILTER_ACCEPT
              : NodeFilter.FILTER_SKIP;
          }
        });
        var textNodes = [];
        var curr;
        while ((curr = walker.nextNode())) textNodes.push(curr);

        textNodes.forEach(function(tn) {
          var text = tn.nodeValue;
          var lower = text.toLowerCase();
          var frag = document.createDocumentFragment();
          var start = 0;
          var pos;
          while ((pos = lower.indexOf(qLower, start)) !== -1) {
            if (pos > start) frag.appendChild(document.createTextNode(text.slice(start, pos)));
            var mark = document.createElement('mark');
            mark.className = 'hx-hit';
            mark.textContent = text.slice(pos, pos + q.length);
            frag.appendChild(mark);
            hitElements.push(mark);
            start = pos + q.length;
          }
          if (start < text.length) frag.appendChild(document.createTextNode(text.slice(start)));
          tn.parentNode.replaceChild(frag, tn);
        });

        if (searchClear) searchClear.hidden = false;
        if (hitElements.length) {
          if (searchPrev) searchPrev.hidden = false;
          if (searchNext) searchNext.hidden = false;
          focusHit(0);
        } else if (searchStatus) {
          searchStatus.textContent = '0';
        }
      }

      if (searchInput) {
        var debounceTimer;
        searchInput.addEventListener('input', function() {
          clearTimeout(debounceTimer);
          var val = this.value;
          debounceTimer = setTimeout(function() { runSearch(val); }, 180);
        });
      }
      if (searchPrev) searchPrev.addEventListener('click', function() { focusHit(hitIndex - 1); });
      if (searchNext) searchNext.addEventListener('click', function() { focusHit(hitIndex + 1); });
      if (searchClear) searchClear.addEventListener('click', function() {
        if (searchInput) searchInput.value = '';
        clearHighlights();
      });

      // 7. Mobile Index Drawer
      var mobileBtn = document.getElementById('hxMobileIdxBtn');
      var mobileWrap = document.querySelector('.hx-mobile-index');
      if (mobileBtn && mobileWrap) {
        mobileBtn.addEventListener('click', function() {
          var isOpen = mobileWrap.classList.toggle('open');
          mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.querySelectorAll('#hxMobileDrawer a').forEach(function(a) {
          a.addEventListener('click', function() {
            mobileWrap.classList.remove('open');
            mobileBtn.setAttribute('aria-expanded', 'false');
          });
        });
      }

      // 8. Scroll Spy + Live Reading Progress
      function syncScroll() {
        var top = window.pageYOffset || document.documentElement.scrollTop;
        var h = document.documentElement.scrollHeight - window.innerHeight;
        var pct = h > 0 ? Math.min(100, Math.max(0, Math.round((top / h) * 100))) : 0;
        if (progressFill) progressFill.style.width = pct + '%';
        if (readPct) readPct.textContent = pct + '% read';

        var visibleChapters = [];
        chapters.forEach(function(ch) {
          if (!ch.closest('.hx-era-band').hidden) visibleChapters.push(ch);
        });
        if (visibleChapters.length) {
          var activeId = visibleChapters[0].id;
          visibleChapters.forEach(function(ch) {
            if (ch.getBoundingClientRect().top <= 160) activeId = ch.id;
          });
          spineLinks.forEach(function(sl) {
            sl.classList.toggle('active', sl.getAttribute('data-target') === activeId);
          });
        }
      }

      window.addEventListener('scroll', syncScroll, { passive: true });
      syncScroll();
    });
  </script>
