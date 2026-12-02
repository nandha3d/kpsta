import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/constants/app_colors.dart';
import '../../../../core/widgets/app_top_bar.dart';
import '../../../../core/widgets/kpsta_footer.dart';
import '../../../../core/widgets/ribbon_header.dart';
import '../../../../core/widgets/whatsapp_share_button.dart';
import 'history_data.dart';

/// Complete Malayalam History Archive of KPSTA matching the live website's
/// 4-era ribbon layout, rich visual blocks, and KPSTA theme palette.
class HistoryScreen extends StatefulWidget {
  final String? initialSection;

  const HistoryScreen({super.key, this.initialSection});

  @override
  State<HistoryScreen> createState() => _HistoryScreenState();
}

class _HistoryScreenState extends State<HistoryScreen> {
  final ScrollController _scrollController = ScrollController();
  late final Map<String, GlobalKey> _chapterKeys;
  double _bodyFontSize = 15.5;

  static const String _shareUrl = 'https://animazon.in/kpsta/history';
  static const String _sharePayload =
      '*$kpstaHistoryMainTitle*\nKPSTA History Archive:\n$_shareUrl';

  @override
  void initState() {
    super.initState();
    _chapterKeys = {
      for (final era in kpstaHistoryEras)
        for (final ch in era.chapters) ch.id: GlobalKey(),
    };

    if (widget.initialSection != null && widget.initialSection!.isNotEmpty) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        _jumpToChapter(widget.initialSection!);
      });
    }
  }

  @override
  void dispose() {
    _scrollController.dispose();
    super.dispose();
  }

  void _jumpToChapter(String chapterId) {
    final targetCtx = _chapterKeys[chapterId]?.currentContext;
    if (targetCtx != null) {
      Scrollable.ensureVisible(
        targetCtx,
        duration: const Duration(milliseconds: 420),
        curve: Curves.easeOutCubic,
        alignment: 0.04,
      );
    }
  }

  void _openChapterPicker(BuildContext context) {
    showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(22)),
      ),
      builder: (sheetCtx) {
        return DraggableScrollableSheet(
          expand: false,
          initialChildSize: 0.68,
          minChildSize: 0.4,
          maxChildSize: 0.9,
          builder: (_, listScroll) {
            return Column(
              children: [
                const SizedBox(height: 10),
                Container(
                  width: 42,
                  height: 4,
                  decoration: BoxDecoration(
                    color: AppColors.border,
                    borderRadius: BorderRadius.circular(2),
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.fromLTRB(18, 14, 18, 10),
                  child: Row(
                    children: [
                      const Icon(
                        Icons.auto_stories_rounded,
                        color: AppColors.primary,
                      ),
                      const SizedBox(width: 10),
                      const Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'അദ്ധ്യായ സൂചിക · Chapters',
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w800,
                                color: AppColors.primaryDark,
                              ),
                            ),
                            Text(
                              'Tap any chapter to jump directly',
                              style: TextStyle(
                                fontSize: 11.5,
                                color: AppColors.textMuted,
                              ),
                            ),
                          ],
                        ),
                      ),
                      IconButton(
                        icon: const Icon(Icons.close_rounded),
                        onPressed: () => Navigator.of(sheetCtx).pop(),
                      ),
                    ],
                  ),
                ),
                const Divider(height: 1),
                Expanded(
                  child: ListView(
                    controller: listScroll,
                    padding: const EdgeInsets.fromLTRB(14, 10, 14, 24),
                    children: [
                      for (final era in kpstaHistoryEras) ...[
                        Padding(
                          padding: const EdgeInsets.fromLTRB(6, 10, 6, 6),
                          child: Text(
                            era.ribbonTitle,
                            style: TextStyle(
                              fontSize: 12,
                              fontWeight: FontWeight.w800,
                              color: era.isNavyRibbon
                                  ? AppColors.indigo
                                  : AppColors.primary,
                            ),
                          ),
                        ),
                        for (final ch in era.chapters)
                          InkWell(
                            onTap: () {
                              Navigator.of(sheetCtx).pop();
                              WidgetsBinding.instance.addPostFrameCallback((_) {
                                _jumpToChapter(ch.id);
                              });
                            },
                            borderRadius: BorderRadius.circular(10),
                            child: Container(
                              margin: const EdgeInsets.only(bottom: 6),
                              padding: const EdgeInsets.symmetric(
                                horizontal: 12,
                                vertical: 10,
                              ),
                              decoration: BoxDecoration(
                                color: const Color(0xFFF6FAFA),
                                borderRadius: BorderRadius.circular(10),
                                border: Border.all(
                                  color: const Color(0xFFDCEBEC),
                                ),
                              ),
                              child: Row(
                                children: [
                                  Container(
                                    width: 48,
                                    padding: const EdgeInsets.symmetric(
                                      vertical: 3,
                                    ),
                                    decoration: BoxDecoration(
                                      color: AppColors.primary.withValues(
                                        alpha: 0.1,
                                      ),
                                      borderRadius: BorderRadius.circular(6),
                                    ),
                                    alignment: Alignment.center,
                                    child: Text(
                                      ch.shortYear,
                                      style: const TextStyle(
                                        fontSize: 11,
                                        fontWeight: FontWeight.w800,
                                        color: AppColors.primaryDark,
                                      ),
                                    ),
                                  ),
                                  const SizedBox(width: 10),
                                  Expanded(
                                    child: Text(
                                      ch.shortIndexLabel,
                                      style: const TextStyle(
                                        fontSize: 13.5,
                                        fontWeight: FontWeight.w600,
                                        color: AppColors.textDark,
                                      ),
                                    ),
                                  ),
                                  const Icon(
                                    Icons.arrow_forward_ios_rounded,
                                    size: 13,
                                    color: AppColors.textMuted,
                                  ),
                                ],
                              ),
                            ),
                          ),
                      ],
                    ],
                  ),
                ),
              ],
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppTopBar(
        title: 'History of KPSTA',
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 10),
            child: WhatsAppShareButton(
              shareText: _sharePayload,
              circleSize: 32,
            ),
          ),
        ],
      ),
      body: SingleChildScrollView(
        controller: _scrollController,
        physics: const BouncingScrollPhysics(),
        padding: EdgeInsets.zero,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Padding(
              padding: const EdgeInsets.fromLTRB(14, 14, 14, 24),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  // Reader Utilities Bar (Text Scale + Chapters + WhatsApp Share)
                  _ReaderUtilityBar(
                    bodyFontSize: _bodyFontSize,
                    onSizeChanged: (size) =>
                        setState(() => _bodyFontSize = size),
                    onOpenChapters: () => _openChapterPicker(context),
                    shareText: _sharePayload,
                  ),
                  const SizedBox(height: 14),

                  // Textured Welcome-Style Heritage Showcase Card
                  _HistoryWelcomeShowcase(
                    bodyFontSize: _bodyFontSize,
                    onMilestoneTap: _jumpToChapter,
                  ),
                  const SizedBox(height: 16),

                  // 4 Historical Eras with RibbonHeader + Paper Era Sheet
                  for (final era in kpstaHistoryEras) ...[
                    RibbonHeader(
                      title: era.ribbonTitle,
                      color:
                          era.isNavyRibbon ? AppColors.indigo : AppColors.primary,
                      isCentered: false,
                    ),
                    const SizedBox(height: 8),
                    _EraPaperSheet(
                      era: era,
                      bodyFontSize: _bodyFontSize,
                      chapterKeys: _chapterKeys,
                    ),
                    const SizedBox(height: 20),
                  ],

                  // Bottom Navigation Actions
                  _HistoryBottomActions(
                    onScrollToTop: () {
                      _scrollController.animateTo(
                        0,
                        duration: const Duration(milliseconds: 450),
                        curve: Curves.easeOutCubic,
                      );
                    },
                  ),
                ],
              ),
            ),
            const KpstaFooter(),
          ],
        ),
      ),
    );
  }
}

class _ReaderUtilityBar extends StatelessWidget {
  final double bodyFontSize;
  final ValueChanged<double> onSizeChanged;
  final VoidCallback onOpenChapters;
  final String shareText;

  const _ReaderUtilityBar({
    required this.bodyFontSize,
    required this.onSizeChanged,
    required this.onOpenChapters,
    required this.shareText,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.94),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFFD5E4E5)),
        boxShadow: [
          BoxShadow(
            color: AppColors.primaryDark.withValues(alpha: 0.06),
            blurRadius: 10,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: Wrap(
        alignment: WrapAlignment.spaceBetween,
        crossAxisAlignment: WrapCrossAlignment.center,
        spacing: 8,
        runSpacing: 8,
        children: [
          InkWell(
            onTap: onOpenChapters,
            borderRadius: BorderRadius.circular(20),
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 6),
              decoration: BoxDecoration(
                color: const Color(0xFFEAF5F6),
                borderRadius: BorderRadius.circular(20),
                border: Border.all(color: const Color(0xFFBFDFE2)),
              ),
              child: const Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(
                    Icons.toc_rounded,
                    size: 16,
                    color: AppColors.primaryDark,
                  ),
                  SizedBox(width: 5),
                  Text(
                    'Chapters (22)',
                    style: TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.w800,
                      color: AppColors.primaryDark,
                    ),
                  ),
                ],
              ),
            ),
          ),
          Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              _FontScaleChip(
                label: 'A-',
                selected: bodyFontSize <= 14.2,
                onTap: () => onSizeChanged(14.0),
              ),
              const SizedBox(width: 4),
              _FontScaleChip(
                label: 'A',
                selected: bodyFontSize > 14.2 && bodyFontSize < 17.0,
                onTap: () => onSizeChanged(15.5),
              ),
              const SizedBox(width: 4),
              _FontScaleChip(
                label: 'A+',
                selected: bodyFontSize >= 17.0,
                onTap: () => onSizeChanged(17.5),
              ),
              const SizedBox(width: 8),
              WhatsAppShareButton(
                shareText: shareText,
                isPill: true,
                label: 'Share',
              ),
            ],
          ),
        ],
      ),
    );
  }
}

class _FontScaleChip extends StatelessWidget {
  final String label;
  final bool selected;
  final VoidCallback onTap;

  const _FontScaleChip({
    required this.label,
    required this.selected,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(14),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 5),
        decoration: BoxDecoration(
          color: selected ? AppColors.primary : const Color(0xFFF1F5F9),
          borderRadius: BorderRadius.circular(14),
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 11.5,
            fontWeight: FontWeight.w800,
            color: selected ? Colors.white : AppColors.text,
          ),
        ),
      ),
    );
  }
}

class _HistoryWelcomeShowcase extends StatelessWidget {
  final double bodyFontSize;
  final ValueChanged<String> onMilestoneTap;

  const _HistoryWelcomeShowcase({
    required this.bodyFontSize,
    required this.onMilestoneTap,
  });

  @override
  Widget build(BuildContext context) {
    const milestones = [
      ('1931', 'MAETU · മണപ്പുറം', 'ch-first-union', false),
      ('1936', 'AMETU · വടകര', 'ch-ametu', false),
      ('1958', 'KAPTU · ജനുവരി 1', 'ch-kaptu', false),
      ('1939', 'PSTA · തിരുകൊച്ചി', 'ch-psta', false),
      ('1991', 'GSTU · ആഗസ്റ്റ് 14', 'ch-gstu', false),
      ('2010', 'KPSTU · മലപ്പുറം', 'ch-kpstu', false),
      ('2016', 'KPSTA · കോഴിക്കോട്', 'ch-kpsta', true),
    ];

    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF104562), Color(0xFF016D77), Color(0xFF0B7262)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: AppColors.primaryDark.withValues(alpha: 0.24),
            blurRadius: 16,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(14),
          border: Border.all(
            color: Colors.white.withValues(alpha: 0.24),
          ),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  width: 50,
                  height: 50,
                  padding: const EdgeInsets.all(4),
                  decoration: const BoxDecoration(
                    color: Colors.white,
                    shape: BoxShape.circle,
                  ),
                  child: Image.asset(
                    'assets/images/logo.png',
                    fit: BoxFit.contain,
                    errorBuilder: (_, _, _) => const Icon(
                      Icons.history_edu_rounded,
                      color: AppColors.primary,
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                const Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'KERALA PRADESH SCHOOL TEACHERS\' ASSOCIATION',
                        style: TextStyle(
                          fontSize: 9.5,
                          fontWeight: FontWeight.w700,
                          color: Color(0xFFFFD5BD),
                          letterSpacing: 0.5,
                        ),
                      ),
                      SizedBox(height: 2),
                      Text(
                        'CHRONICLE · 1931 — PRESENT',
                        style: TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w800,
                          color: Colors.white,
                          letterSpacing: 0.6,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 14),
            const Text(
              kpstaHistoryMainTitle,
              style: TextStyle(
                fontSize: 18.5,
                fontWeight: FontWeight.w800,
                color: Colors.white,
                height: 1.4,
              ),
            ),
            const SizedBox(height: 12),
            Container(
              padding: const EdgeInsets.fromLTRB(14, 14, 14, 14),
              decoration: BoxDecoration(
                color: Colors.white.withValues(alpha: 0.96),
                borderRadius: BorderRadius.circular(12),
                border: const Border(
                  left: BorderSide(color: AppColors.orange, width: 4),
                ),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  for (int i = 0; i < kpstaHistoryPrologue.length; i++) ...[
                    Text(
                      kpstaHistoryPrologue[i],
                      style: TextStyle(
                        fontSize: bodyFontSize,
                        height: 1.8,
                        color: AppColors.primaryDark,
                      ),
                    ),
                    if (i < kpstaHistoryPrologue.length - 1)
                      const SizedBox(height: 10),
                  ],
                ],
              ),
            ),
            const SizedBox(height: 14),
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: milestones.map((m) {
                final (year, label, targetId, isHighlight) = m;
                return InkWell(
                  onTap: () => onMilestoneTap(targetId),
                  borderRadius: BorderRadius.circular(10),
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 10,
                      vertical: 8,
                    ),
                    decoration: BoxDecoration(
                      color: isHighlight
                          ? AppColors.green.withValues(alpha: 0.36)
                          : Colors.white.withValues(alpha: 0.14),
                      borderRadius: BorderRadius.circular(10),
                      border: Border.all(
                        color: isHighlight
                            ? const Color(0xFFA7F3D0)
                            : Colors.white.withValues(alpha: 0.28),
                      ),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          year,
                          style: TextStyle(
                            fontSize: 13.5,
                            fontWeight: FontWeight.w800,
                            color: isHighlight
                                ? const Color(0xFFBBF7D0)
                                : const Color(0xFFFFD5BD),
                          ),
                        ),
                        Text(
                          label,
                          style: const TextStyle(
                            fontSize: 11.5,
                            fontWeight: FontWeight.w600,
                            color: Colors.white,
                          ),
                        ),
                      ],
                    ),
                  ),
                );
              }).toList(),
            ),
          ],
        ),
      ),
    );
  }
}

class _EraPaperSheet extends StatelessWidget {
  final HistoryEraGroup era;
  final double bodyFontSize;
  final Map<String, GlobalKey> chapterKeys;

  const _EraPaperSheet({
    required this.era,
    required this.bodyFontSize,
    required this.chapterKeys,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.fromLTRB(16, 18, 16, 18),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.96),
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFD5E4E5)),
        boxShadow: [
          BoxShadow(
            color: AppColors.primaryDark.withValues(alpha: 0.06),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          for (int idx = 0; idx < era.chapters.length; idx++) ...[
            if (idx > 0)
              const Padding(
                padding: EdgeInsets.symmetric(vertical: 18),
                child: Divider(height: 1, color: Color(0xFFE2ECEC)),
              ),
            _ChapterBlock(
              key: chapterKeys[era.chapters[idx].id],
              chapter: era.chapters[idx],
              bodyFontSize: bodyFontSize,
            ),
            if (era.chapters[idx].showUnityBannerAfter) ...[
              const SizedBox(height: 18),
              const _UnityConvergenceCard(),
            ],
          ],
        ],
      ),
    );
  }
}

class _ChapterBlock extends StatelessWidget {
  final HistoryChapterData chapter;
  final double bodyFontSize;

  const _ChapterBlock({
    super.key,
    required this.chapter,
    required this.bodyFontSize,
  });

  @override
  Widget build(BuildContext context) {
    final bool greenEyebrow =
        chapter.id == 'ch-kpsta' ||
        chapter.id == 'ch-achievements' ||
        chapter.id == 'ch-package';

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          chapter.eyebrow,
          style: TextStyle(
            fontSize: 11.5,
            fontWeight: FontWeight.w800,
            color: greenEyebrow ? AppColors.green : AppColors.orange,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          chapter.title,
          style: const TextStyle(
            fontSize: 18.5,
            fontWeight: FontWeight.w800,
            color: AppColors.primaryDark,
            height: 1.4,
          ),
        ),
        const SizedBox(height: 12),

        // Opening paragraphs
        for (int i = 0; i < chapter.paragraphs.length; i++) ...[
          Text(
            chapter.paragraphs[i],
            style: TextStyle(
              fontSize: bodyFontSize,
              height: 1.82,
              color: AppColors.text,
            ),
          ),
          if (i < chapter.paragraphs.length - 1 ||
              chapter.resolutions.isNotEmpty ||
              chapter.samajamNotes.isNotEmpty ||
              chapter.pullQuote != null)
            const SizedBox(height: 12),
        ],

        // AMETU Resolutions
        if (chapter.resolutions.isNotEmpty) ...[
          for (final res in chapter.resolutions)
            Container(
              width: double.infinity,
              margin: const EdgeInsets.only(bottom: 8),
              padding: const EdgeInsets.symmetric(horizontal: 13, vertical: 11),
              decoration: BoxDecoration(
                color: const Color(0xFFF2F9F9),
                borderRadius: BorderRadius.circular(10),
                border: const Border(
                  left: BorderSide(color: AppColors.primary, width: 3.5),
                ),
              ),
              child: Text(
                res,
                style: TextStyle(
                  fontSize: bodyFontSize - 0.5,
                  fontWeight: FontWeight.w700,
                  color: AppColors.primaryDark,
                  height: 1.65,
                ),
              ),
            ),
          const SizedBox(height: 6),
        ],

        // Gurujana Samajam Procedures
        if (chapter.samajamNotes.isNotEmpty) ...[
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(13),
            decoration: BoxDecoration(
              color: const Color(0xFFFFF9F4),
              borderRadius: BorderRadius.circular(10),
              border: const Border(
                left: BorderSide(color: AppColors.orange, width: 3.5),
              ),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                for (int i = 0; i < chapter.samajamNotes.length; i++) ...[
                  Text(
                    chapter.samajamNotes[i],
                    style: TextStyle(
                      fontSize: bodyFontSize - 0.5,
                      fontWeight: FontWeight.w700,
                      color: const Color(0xFF7C2D12),
                      height: 1.65,
                    ),
                  ),
                  if (i < chapter.samajamNotes.length - 1)
                    const SizedBox(height: 6),
                ],
              ],
            ),
          ),
          const SizedBox(height: 12),
        ],

        // Impact Stats 2x2 Grid
        if (chapter.impactStats.isNotEmpty) ...[
          GridView.builder(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            itemCount: chapter.impactStats.length,
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 2,
              crossAxisSpacing: 8,
              mainAxisSpacing: 8,
              childAspectRatio: 1.85,
            ),
            itemBuilder: (_, idx) {
              final stat = chapter.impactStats[idx];
              return Container(
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  color: stat.isSuccess
                      ? const Color(0xFFF0FDF4)
                      : const Color(0xFFF6FBFB),
                  borderRadius: BorderRadius.circular(10),
                  border: Border.all(
                    color: stat.isSuccess
                        ? const Color(0xFFBBF7D0)
                        : const Color(0xFFD5E4E5),
                  ),
                ),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Text(
                      stat.figure,
                      style: TextStyle(
                        fontSize: 19,
                        fontWeight: FontWeight.w900,
                        color: stat.isSuccess
                            ? const Color(0xFF166534)
                            : AppColors.primaryDark,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      stat.caption,
                      textAlign: TextAlign.center,
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.w600,
                        color: AppColors.textMuted,
                      ),
                    ),
                  ],
                ),
              );
            },
          ),
          const SizedBox(height: 12),
        ],

        // Milestones List (1958-1997)
        if (chapter.milestones.isNotEmpty) ...[
          for (final item in chapter.milestones)
            Container(
              width: double.infinity,
              margin: const EdgeInsets.only(bottom: 10),
              padding: const EdgeInsets.all(13),
              decoration: BoxDecoration(
                color: item.isWide
                    ? const Color(0xFFEEF7F8)
                    : const Color(0xFFF7FBFB),
                borderRadius: BorderRadius.circular(10),
                border: Border.all(
                  color: item.isWide
                      ? const Color(0xFFB7DCE0)
                      : const Color(0xFFD5E4E5),
                ),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 9,
                      vertical: 3,
                    ),
                    decoration: BoxDecoration(
                      color: AppColors.primary,
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(
                      item.year,
                      style: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                      ),
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    item.text,
                    style: TextStyle(
                      fontSize: bodyFontSize - 0.5,
                      height: 1.72,
                      color: AppColors.text,
                    ),
                  ),
                ],
              ),
            ),
        ],

        // Pull Quote Banner (10.08.2011)
        if (chapter.pullQuote != null) ...[
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [Color(0xFFEDF7F8), Color(0xFFF2FAEF)],
              ),
              borderRadius: BorderRadius.circular(12),
              border: const Border(
                left: BorderSide(color: AppColors.green, width: 4),
              ),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (chapter.pullQuoteBadge != null) ...[
                  Text(
                    chapter.pullQuoteBadge!,
                    style: const TextStyle(
                      fontSize: 10.5,
                      fontWeight: FontWeight.w800,
                      color: Color(0xFF166534),
                      letterSpacing: 0.6,
                    ),
                  ),
                  const SizedBox(height: 4),
                ],
                Text(
                  chapter.pullQuote!,
                  style: const TextStyle(
                    fontSize: 16.5,
                    fontWeight: FontWeight.w800,
                    color: AppColors.primaryDark,
                    height: 1.45,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),
        ],

        // Trailing paragraphs
        for (int i = 0; i < chapter.trailingParagraphs.length; i++) ...[
          Text(
            chapter.trailingParagraphs[i],
            style: TextStyle(
              fontSize: bodyFontSize,
              height: 1.82,
              color: AppColors.text,
            ),
          ),
          if (i < chapter.trailingParagraphs.length - 1 ||
              chapter.closingPledge != null)
            const SizedBox(height: 12),
        ],

        // Closing Heritage Pledge Card
        if (chapter.closingPledge != null)
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [Color(0xFF104562), Color(0xFF016D77)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Text(
              chapter.closingPledge!,
              style: TextStyle(
                fontSize: bodyFontSize,
                height: 1.82,
                color: const Color(0xFFF4FBFB),
                fontWeight: FontWeight.w500,
              ),
            ),
          ),
      ],
    );
  }
}

class _UnityConvergenceCard extends StatelessWidget {
  const _UnityConvergenceCard();

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF013F47), Color(0xFF016D77)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        children: [
          const Text(
            'ചരിത്രപരമായ ഏകീകരണം · THE GRAND UNIFICATION',
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w800,
              color: Color(0xFFFFD5BD),
              letterSpacing: 0.5,
            ),
          ),
          const SizedBox(height: 12),
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: Colors.white.withValues(alpha: 0.24)),
            ),
            child: const Wrap(
              alignment: WrapAlignment.center,
              crossAxisAlignment: WrapCrossAlignment.center,
              spacing: 5,
              runSpacing: 5,
              children: [
                _UnityText('MAETU (1931)'),
                _UnityArrow('→'),
                _UnityText('AMETU (1936)'),
                _UnityArrow('→'),
                _UnityText('KAPTU (1958)'),
                _UnityArrow('+'),
                _UnityText('Kerala PSTA (1939)'),
                _UnityArrow('→'),
                _UnityBadge('KPSTU (2010)'),
              ],
            ),
          ),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 4),
            child: Text(
              '+',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.w900,
                color: Color(0xFFFFD5BD),
              ),
            ),
          ),
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: Colors.white.withValues(alpha: 0.24)),
            ),
            child: const Wrap(
              alignment: WrapAlignment.center,
              crossAxisAlignment: WrapCrossAlignment.center,
              spacing: 5,
              runSpacing: 5,
              children: [
                _UnityText('Board Teachers Union'),
                _UnityArrow('→'),
                _UnityText('KGPTU · GGTO · SSBU'),
                _UnityArrow('→'),
                _UnityBadge('GSTU (1991)'),
              ],
            ),
          ),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 4),
            child: Text(
              '=',
              style: TextStyle(
                fontSize: 17,
                fontWeight: FontWeight.w900,
                color: Color(0xFFFFD5BD),
              ),
            ),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 9),
            decoration: BoxDecoration(
              color: AppColors.green,
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: Colors.white.withValues(alpha: 0.45)),
            ),
            child: const Column(
              children: [
                Text(
                  'MARCH 3–5, 2016 · KOZHIKODE',
                  style: TextStyle(
                    fontSize: 9.5,
                    fontWeight: FontWeight.w800,
                    color: Color(0xFFDCFCE7),
                    letterSpacing: 0.6,
                  ),
                ),
                Text(
                  'കെ.പി.എസ്.ടി.എ. KPSTA',
                  style: TextStyle(
                    fontSize: 14.5,
                    fontWeight: FontWeight.w800,
                    color: Colors.white,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _UnityText extends StatelessWidget {
  final String text;
  const _UnityText(this.text);

  @override
  Widget build(BuildContext context) {
    return Text(
      text,
      style: const TextStyle(
        fontSize: 11.5,
        fontWeight: FontWeight.w700,
        color: Colors.white,
      ),
    );
  }
}

class _UnityArrow extends StatelessWidget {
  final String symbol;
  const _UnityArrow(this.symbol);

  @override
  Widget build(BuildContext context) {
    return Text(
      symbol,
      style: const TextStyle(
        fontSize: 12,
        fontWeight: FontWeight.w800,
        color: Color(0xFF93D5DC),
      ),
    );
  }
}

class _UnityBadge extends StatelessWidget {
  final String label;
  const _UnityBadge(this.label);

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
      decoration: BoxDecoration(
        color: AppColors.orange,
        borderRadius: BorderRadius.circular(6),
      ),
      child: Text(
        label,
        style: const TextStyle(
          fontSize: 11.5,
          fontWeight: FontWeight.w800,
          color: Colors.white,
        ),
      ),
    );
  }
}

class _HistoryBottomActions extends StatelessWidget {
  final VoidCallback onScrollToTop;

  const _HistoryBottomActions({required this.onScrollToTop});

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        Row(
          children: [
            Expanded(
              child: ElevatedButton.icon(
                icon: const Icon(Icons.workspace_premium_outlined, size: 17),
                label: const Text(
                  'Former Leaders',
                  style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700),
                ),
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppColors.primary,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 12),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                onPressed: () => context.push('/organization/former-leaders'),
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: ElevatedButton.icon(
                icon: const Icon(Icons.groups_outlined, size: 17),
                label: const Text(
                  'Office Bearers',
                  style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700),
                ),
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppColors.orange,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 12),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                onPressed: () => context.push('/organization'),
              ),
            ),
          ],
        ),
        const SizedBox(height: 10),
        OutlinedButton.icon(
          icon: const Icon(Icons.arrow_upward_rounded, size: 17),
          label: const Text(
            'Back to Top',
            style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700),
          ),
          style: OutlinedButton.styleFrom(
            foregroundColor: AppColors.primaryDark,
            backgroundColor: Colors.white.withValues(alpha: 0.92),
            side: const BorderSide(color: Color(0xFFCBD9DA)),
            padding: const EdgeInsets.symmetric(vertical: 11),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(12),
            ),
          ),
          onPressed: onScrollToTop,
        ),
      ],
    );
  }
}
