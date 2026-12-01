import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:url_launcher/url_launcher.dart';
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

/// Single-page Monthly Magazine Cover Gallery for Adhyapaka Sabdham (no broken external link).
class AdayapakaScreen extends ConsumerWidget {
  const AdayapakaScreen({super.key});

  Future<void> _openFile(String url) async {
    final uri = Uri.parse(url);
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
    }
  }

  void _showCoverPreview(
    BuildContext context, {
    required String title,
    required String monthLabel,
    String? imageUrl,
    String? fileUrl,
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
                    Wrap(
                      spacing: 10,
                      runSpacing: 10,
                      alignment: WrapAlignment.spaceBetween,
                      children: [
                        if (fileUrl != null && fileUrl.isNotEmpty)
                          ElevatedButton.icon(
                            onPressed: () => _openFile(fileUrl),
                            icon: const Icon(Icons.menu_book_outlined, size: 18),
                            label: const Text('Read Issue PDF'),
                          ),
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
  Widget build(BuildContext context, WidgetRef ref) {
    final listAsync = ref.watch(adayapakaListProvider);

    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppTopBar(
        title: 'Adhyapaka Sabdham',
        actions: [
          IconButton(
            icon: const Icon(Icons.groups_2_outlined),
            tooltip: 'Editorial Board',
            onPressed: () => context.push('/editorial-board'),
          ),
        ],
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 12, 16, 6),
            child: InkWell(
              onTap: () => context.push('/editorial-board'),
              borderRadius: BorderRadius.circular(12),
              child: Container(
                padding:
                    const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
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
            ),
          ),
          Expanded(
            child: listAsync.when(
              loading: () => const Center(
                child: CircularProgressIndicator(color: AppColors.primary),
              ),
              error: (err, stack) => ErrorState(
                message: err.toString().replaceAll('ApiException: ', ''),
                onRetry: () => ref.refresh(adayapakaListProvider),
              ),
              data: (items) {
                if (items.isEmpty) {
                  return RefreshIndicator(
                    color: AppColors.primary,
                    onRefresh: () async => ref.refresh(adayapakaListProvider),
                    child: ListView(
                      padding: const EdgeInsets.fromLTRB(16, 24, 16, 90),
                      children: const [
                        EmptyState(
                          title: 'Monthly Cover Pages Coming Soon',
                          message:
                              'Every month’s Adhyapaka Sabdham cover page will appear here in one single gallery.',
                          icon: Icons.menu_book_outlined,
                        ),
                        SizedBox(height: 24),
                        KpstaFooter(),
                      ],
                    ),
                  );
                }

                return RefreshIndicator(
                  color: AppColors.primary,
                  onRefresh: () async => ref.refresh(adayapakaListProvider),
                  child: LayoutBuilder(
                    builder: (context, constraints) {
                      final cols = constraints.maxWidth < 600
                          ? 2
                          : (constraints.maxWidth < 900 ? 3 : 4);
                      return ListView(
                        padding: const EdgeInsets.fromLTRB(14, 10, 14, 100),
                        children: [
                          const Padding(
                            padding: EdgeInsets.only(bottom: 10),
                            child: Text(
                              'Monthly Magazine Cover Pages',
                              style: TextStyle(
                                fontSize: 15.5,
                                fontWeight: FontWeight.w800,
                                color: AppColors.primaryDark,
                              ),
                            ),
                          ),
                          GridView.builder(
                            shrinkWrap: true,
                            physics: const NeverScrollableScrollPhysics(),
                            itemCount: items.length,
                            gridDelegate:
                                SliverGridDelegateWithFixedCrossAxisCount(
                              crossAxisCount: cols,
                              crossAxisSpacing: 12,
                              mainAxisSpacing: 14,
                              childAspectRatio: 0.62,
                            ),
                            itemBuilder: (ctx, idx) {
                              final item = Map<String, dynamic>.from(
                                  items[idx] as Map);
                              final title = item['title']?.toString().trim().isNotEmpty == true
                                  ? item['title'].toString().trim()
                                  : 'Adhyapaka Sabdham';
                              final month = item['created_date']?.toString() ?? '';
                              final imgUrl = item['image_url']?.toString();
                              final fileUrl = item['file_url']?.toString();
                              final shareLink = (fileUrl != null &&
                                      fileUrl.isNotEmpty)
                                  ? fileUrl
                                  : 'https://animazon.in/kpsta/membership-magazine#adhyapaka-covers';
                              final shareText =
                                  '*KPSTA - Adhyapaka Sabdham*\n$title${month.isNotEmpty ? ' ($month)' : ''}\n$shareLink';

                              return Container(
                                decoration: BoxDecoration(
                                  color: Colors.white,
                                  borderRadius: BorderRadius.circular(14),
                                  border: Border.all(color: AppColors.border),
                                  boxShadow: [
                                    BoxShadow(
                                      color: AppColors.primaryDark
                                          .withValues(alpha: 0.06),
                                      blurRadius: 10,
                                      offset: const Offset(0, 3),
                                    ),
                                  ],
                                ),
                                child: InkWell(
                                  borderRadius: BorderRadius.circular(14),
                                  onTap: () => _showCoverPreview(
                                    context,
                                    title: title,
                                    monthLabel: month,
                                    imageUrl: imgUrl,
                                    fileUrl: fileUrl,
                                    shareText: shareText,
                                  ),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.stretch,
                                    children: [
                                      Expanded(
                                        child: Stack(
                                          fit: StackFit.expand,
                                          children: [
                                            ClipRRect(
                                              borderRadius:
                                                  const BorderRadius.vertical(
                                                      top: Radius.circular(13)),
                                              child: AppNetworkImage(
                                                imageUrl: imgUrl,
                                                fit: BoxFit.cover,
                                                placeholder: Container(
                                                  color: AppColors.bgLight,
                                                ),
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
                                            if (month.isNotEmpty)
                                              Positioned(
                                                top: 8,
                                                right: 8,
                                                child: Container(
                                                  padding: const EdgeInsets
                                                      .symmetric(
                                                      horizontal: 8,
                                                      vertical: 3),
                                                  decoration: BoxDecoration(
                                                    color: const Color(0xFF0F2C33)
                                                        .withValues(alpha: 0.9),
                                                    borderRadius:
                                                        BorderRadius.circular(12),
                                                  ),
                                                  child: Text(
                                                    month,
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
                                        padding: const EdgeInsets.fromLTRB(
                                            10, 8, 8, 8),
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
                            },
                          ),
                          const SizedBox(height: 24),
                          const KpstaFooter(),
                        ],
                      );
                    },
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
