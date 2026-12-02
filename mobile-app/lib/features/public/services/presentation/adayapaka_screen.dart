import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/constants/api_constants.dart';
import '../../../../core/constants/app_colors.dart';
import '../../../../core/widgets/app_network_image.dart';
import '../../../../core/widgets/app_top_bar.dart';
import '../../../../core/widgets/empty_state.dart';
import '../../../../core/widgets/error_state.dart';
import '../../../../core/widgets/kpsta_footer.dart';
import '../../../../core/widgets/whatsapp_share_button.dart';
import '../../../auth/presentation/auth_providers.dart';

final adayapakaListProvider =
    FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final client = ref.watch(apiClientProvider);
  final response = await client.get(ApiConstants.adayapaka);
  return response['data'] as List<dynamic>? ?? [];
});

/// Membership Portal & Adhyapaka Sabdham Single-Page Cover Gallery (no external/PDF links).
class AdayapakaScreen extends ConsumerStatefulWidget {
  const AdayapakaScreen({super.key});

  @override
  ConsumerState<AdayapakaScreen> createState() => _AdayapakaScreenState();
}

class _AdayapakaScreenState extends ConsumerState<AdayapakaScreen> {
  final GlobalKey _coversSectionKey = GlobalKey();

  void _openMembershipPortal() {
    final authState = ref.read(authNotifierProvider);
    final user = authState.user;
    if (authState.status == AuthStatus.authenticated &&
        (user?.isMembership == true || user?.isAdmin == true)) {
      context.push('/membership/dashboard');
    } else {
      context.push('/login');
    }
  }

  void _scrollToCoversSection() {
    final targetContext = _coversSectionKey.currentContext;
    if (targetContext != null) {
      Scrollable.ensureVisible(
        targetContext,
        duration: const Duration(milliseconds: 420),
        curve: Curves.easeOutCubic,
      );
    }
  }

  void _showCoverPreview(
    BuildContext context, {
    required String title,
    required String monthLabel,
    String? imageUrl,
    required String shareText,
  }) {
    showDialog<void>(
      context: context,
      builder: (ctx) => Dialog(
        backgroundColor: Colors.white,
        insetPadding: const EdgeInsets.all(16),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              if (imageUrl != null && imageUrl.isNotEmpty)
                ClipRRect(
                  borderRadius:
                      const BorderRadius.vertical(top: Radius.circular(18)),
                  child: InteractiveViewer(
                    child: AppNetworkImage(
                      imageUrl: imageUrl,
                      fit: BoxFit.contain,
                      height: 380,
                      placeholder: Container(
                        height: 320,
                        color: AppColors.bgLight,
                        child: const Center(child: CircularProgressIndicator()),
                      ),
                      errorWidget: Container(
                        height: 220,
                        color: const Color(0xFFE5F3F4),
                        child: const Icon(
                          Icons.menu_book_rounded,
                          size: 64,
                          color: AppColors.primary,
                        ),
                      ),
                    ),
                  ),
                ),
              Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    if (monthLabel.isNotEmpty)
                      Container(
                        margin: const EdgeInsets.only(bottom: 6),
                        padding: const EdgeInsets.symmetric(
                            horizontal: 10, vertical: 4),
                        decoration: BoxDecoration(
                          color: AppColors.primary.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(16),
                        ),
                        child: Text(
                          monthLabel,
                          style: const TextStyle(
                            fontSize: 11.5,
                            fontWeight: FontWeight.w700,
                            color: AppColors.primaryDark,
                          ),
                        ),
                      ),
                    Text(
                      title,
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w800,
                        color: AppColors.primaryDark,
                      ),
                    ),
                    const SizedBox(height: 14),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        WhatsAppShareButton(
                          shareText: shareText,
                          isPill: true,
                        ),
                        TextButton(
                          onPressed: () => Navigator.of(ctx).pop(),
                          child: const Text('Close'),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final listAsync = ref.watch(adayapakaListProvider);

    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppTopBar(
        title: 'Membership & Magazine',
        actions: [
          IconButton(
            icon: const Icon(Icons.groups_2_outlined),
            tooltip: 'Editorial Board',
            onPressed: () => context.push('/editorial-board'),
          ),
        ],
      ),
      body: RefreshIndicator(
        color: AppColors.primary,
        onRefresh: () async => ref.refresh(adayapakaListProvider),
        child: ListView(
          padding: const EdgeInsets.fromLTRB(14, 14, 14, 100),
          children: [
            _PortalOptionCard(
              accentColor: AppColors.orange,
              icon: Icons.badge_outlined,
              tag: 'STATE PORTAL',
              title: 'Membership',
              description:
                  'Official portal for KPSTA teachers association membership management, branch & district records, teacher directory, verification, and administrative login.',
              features: const [
                'Teacher & School Membership',
                'District & Sub-District Verification',
                'Member Directory & Reports',
              ],
              buttonLabel: 'Go to Membership',
              buttonIcon: Icons.arrow_forward_rounded,
              onTap: _openMembershipPortal,
            ),
            const SizedBox(height: 16),
            _PortalOptionCard(
              accentColor: AppColors.primary,
              icon: Icons.auto_stories_outlined,
              tag: 'OFFICIAL MAGAZINE',
              title: 'ADHYAPAKA SABDHAM',
              description:
                  'The official monthly educational magazine of KPSTA. Browse the cover pages of every monthly issue on a single page below.',
              features: const [
                'Monthly Magazine Cover Pages',
                'Single-Page Visual Archive',
              ],
              buttonLabel: 'View Monthly Cover Pages',
              buttonIcon: Icons.arrow_downward_rounded,
              onTap: _scrollToCoversSection,
            ),
            const SizedBox(height: 16),
            _EditorialBoardBanner(
              onTap: () => context.push('/editorial-board'),
            ),
            const SizedBox(height: 20),
            Container(
              key: _coversSectionKey,
              child: const Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Monthly Magazine Cover Pages',
                    style: TextStyle(
                      fontSize: 16.5,
                      fontWeight: FontWeight.w800,
                      color: AppColors.primaryDark,
                    ),
                  ),
                  SizedBox(height: 4),
                  Text(
                    'Tap any cover to view full size on this page.',
                    style: TextStyle(
                      fontSize: 12.5,
                      color: AppColors.textMuted,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 12),
            listAsync.when(
              loading: () => const Padding(
                padding: EdgeInsets.symmetric(vertical: 40),
                child: Center(
                  child: CircularProgressIndicator(color: AppColors.primary),
                ),
              ),
              error: (err, stack) => ErrorState(
                message: err.toString().replaceAll('ApiException: ', ''),
                onRetry: () => ref.refresh(adayapakaListProvider),
              ),
              data: (items) {
                if (items.isEmpty) {
                  return Container(
                    padding: const EdgeInsets.symmetric(
                        horizontal: 14, vertical: 20),
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.92),
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(color: AppColors.border),
                    ),
                    child: const EmptyState(
                      title: 'Monthly Cover Pages Coming Soon',
                      message:
                          'Every month’s Adhyapaka Sabdham cover page will appear here in one single gallery.',
                      icon: Icons.menu_book_outlined,
                    ),
                  );
                }

                return LayoutBuilder(
                  builder: (context, constraints) {
                    final cols = constraints.maxWidth < 600
                        ? 2
                        : (constraints.maxWidth < 900 ? 3 : 4);
                    return GridView.builder(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: items.length,
                      gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                        crossAxisCount: cols,
                        crossAxisSpacing: 12,
                        mainAxisSpacing: 14,
                        childAspectRatio: 0.64,
                      ),
                      itemBuilder: (ctx, idx) {
                        final item = Map<String, dynamic>.from(items[idx] as Map);
                        final rawTitle = item['title']?.toString().trim() ?? '';
                        final title =
                            rawTitle.isNotEmpty ? rawTitle : 'Adhyapaka Sabdham';
                        final month = item['created_date']?.toString() ?? '';
                        final imgUrl = item['image_url']?.toString();
                        final shareText =
                            '*KPSTA - Adhyapaka Sabdham*\n$title${month.isNotEmpty ? ' ($month)' : ''}';

                        return _MagazineCoverCard(
                          title: title,
                          monthLabel: month,
                          imageUrl: imgUrl,
                          shareText: shareText,
                          onTap: () => _showCoverPreview(
                            context,
                            title: title,
                            monthLabel: month,
                            imageUrl: imgUrl,
                            shareText: shareText,
                          ),
                        );
                      },
                    );
                  },
                );
              },
            ),
            const SizedBox(height: 24),
            const KpstaFooter(),
          ],
        ),
      ),
    );
  }
}

class _PortalOptionCard extends StatelessWidget {
  final Color accentColor;
  final IconData icon;
  final String tag;
  final String title;
  final String description;
  final List<String> features;
  final String buttonLabel;
  final IconData buttonIcon;
  final VoidCallback onTap;

  const _PortalOptionCard({
    required this.accentColor,
    required this.icon,
    required this.tag,
    required this.title,
    required this.description,
    required this.features,
    required this.buttonLabel,
    required this.buttonIcon,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: AppColors.border, width: 1.2),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF0F172A).withValues(alpha: 0.06),
            blurRadius: 16,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      clipBehavior: Clip.antiAlias,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Container(
            height: 5,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [
                  accentColor,
                  accentColor.withValues(alpha: 0.72),
                ],
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(18),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Container(
                      width: 48,
                      height: 48,
                      decoration: BoxDecoration(
                        color: accentColor.withValues(alpha: 0.12),
                        borderRadius: BorderRadius.circular(14),
                      ),
                      child: Icon(icon, color: accentColor, size: 26),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 12, vertical: 5),
                      decoration: BoxDecoration(
                        color: const Color(0xFFF1F5F9),
                        borderRadius: BorderRadius.circular(20),
                        border: Border.all(color: const Color(0xFFE2E8F0)),
                      ),
                      child: Text(
                        tag,
                        style: const TextStyle(
                          fontSize: 10.5,
                          fontWeight: FontWeight.w800,
                          letterSpacing: 0.7,
                          color: Color(0xFF334155),
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 16),
                Text(
                  title,
                  style: const TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.w900,
                    color: AppColors.textDark,
                    letterSpacing: -0.2,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  description,
                  style: const TextStyle(
                    fontSize: 13.5,
                    height: 1.55,
                    color: AppColors.textMuted,
                  ),
                ),
                const SizedBox(height: 14),
                ...features.map(
                  (feature) => Padding(
                    padding: const EdgeInsets.only(bottom: 8),
                    child: Row(
                      crossAxisAlignment: CrossAxisAlignment.center,
                      children: [
                        Icon(
                          Icons.check_circle_outline_rounded,
                          size: 17,
                          color: accentColor,
                        ),
                        const SizedBox(width: 9),
                        Expanded(
                          child: Text(
                            feature,
                            style: const TextStyle(
                              fontSize: 13,
                              fontWeight: FontWeight.w600,
                              color: AppColors.text,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                const Divider(height: 1, color: AppColors.border),
                const SizedBox(height: 14),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: onTap,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: accentColor,
                      foregroundColor: Colors.white,
                      elevation: 0,
                      padding: const EdgeInsets.symmetric(
                          horizontal: 18, vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          buttonLabel,
                          style: const TextStyle(
                            fontSize: 14.5,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        Icon(buttonIcon, size: 19),
                      ],
                    ),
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

class _EditorialBoardBanner extends StatelessWidget {
  final VoidCallback onTap;

  const _EditorialBoardBanner({required this.onTap});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(12),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
        decoration: BoxDecoration(
          color: AppColors.primary.withValues(alpha: 0.08),
          borderRadius: BorderRadius.circular(12),
          border: Border.all(
            color: AppColors.primary.withValues(alpha: 0.25),
          ),
        ),
        child: const Row(
          children: [
            Icon(Icons.edit_note_rounded,
                color: AppColors.primaryDark, size: 22),
            SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Editorial Board · പത്രാധിപ സമിതി',
                    style: TextStyle(
                      fontSize: 13.5,
                      fontWeight: FontWeight.w700,
                      color: AppColors.primaryDark,
                    ),
                  ),
                  Text(
                    'View Adhyapaka Sabdham Editorial Board members',
                    style: TextStyle(
                      fontSize: 11.5,
                      color: AppColors.textMuted,
                    ),
                  ),
                ],
              ),
            ),
            Icon(Icons.arrow_forward_ios_rounded,
                size: 14, color: AppColors.primaryDark),
          ],
        ),
      ),
    );
  }
}

class _MagazineCoverCard extends StatelessWidget {
  final String title;
  final String monthLabel;
  final String? imageUrl;
  final String shareText;
  final VoidCallback onTap;

  const _MagazineCoverCard({
    required this.title,
    required this.monthLabel,
    required this.imageUrl,
    required this.shareText,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppColors.border),
        boxShadow: [
          BoxShadow(
            color: AppColors.primaryDark.withValues(alpha: 0.06),
            blurRadius: 10,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: InkWell(
        borderRadius: BorderRadius.circular(14),
        onTap: onTap,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Expanded(
              child: Stack(
                fit: StackFit.expand,
                children: [
                  ClipRRect(
                    borderRadius:
                        const BorderRadius.vertical(top: Radius.circular(13)),
                    child: AppNetworkImage(
                      imageUrl: imageUrl,
                      fit: BoxFit.cover,
                      placeholder: Container(color: AppColors.bgLight),
                      errorWidget: Container(
                        color: const Color(0xFFE5F3F4),
                        child: const Center(
                          child: Icon(
                            Icons.menu_book_rounded,
                            size: 42,
                            color: AppColors.primary,
                          ),
                        ),
                      ),
                    ),
                  ),
                  if (monthLabel.isNotEmpty)
                    Positioned(
                      top: 8,
                      right: 8,
                      child: Container(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 8, vertical: 3),
                        decoration: BoxDecoration(
                          color: const Color(0xFF0F2C33).withValues(alpha: 0.9),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Text(
                          monthLabel,
                          style: const TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.w700,
                            color: Colors.white,
                          ),
                        ),
                      ),
                    ),
                ],
              ),
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(10, 8, 8, 8),
              child: Row(
                children: [
                  Expanded(
                    child: Text(
                      title,
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w700,
                        color: AppColors.primaryDark,
                        height: 1.25,
                      ),
                    ),
                  ),
                  const SizedBox(width: 4),
                  WhatsAppShareButton(
                    shareText: shareText,
                    circleSize: 30,
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
