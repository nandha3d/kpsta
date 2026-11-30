import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../core/constants/api_constants.dart';
import '../../../../core/constants/app_colors.dart';
import '../../../../core/widgets/app_network_image.dart';
import '../../../../core/widgets/app_top_bar.dart';
import '../../../../core/widgets/empty_state.dart';
import '../../../../core/widgets/error_state.dart';
import '../../../../core/widgets/kpsta_footer.dart';
import '../../../auth/presentation/auth_providers.dart';

final editorialBoardProvider =
    FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final client = ref.watch(apiClientProvider);
  final response = await client.get(
    ApiConstants.editorialBoard,
    cacheDuration: const Duration(minutes: 5),
  );
  return response['data'] as List<dynamic>? ?? [];
});

/// Reusable Editorial Board Card List used on both Contact Us and EditorialBoardScreen.
class EditorialBoardSection extends StatelessWidget {
  final List<dynamic> members;

  const EditorialBoardSection({
    super.key,
    required this.members,
  });

  Future<void> _makeCall(String phone) async {
    final uri = Uri.parse('tel:${phone.replaceAll(RegExp(r'[^0-9+]'), '')}');
    if (await canLaunchUrl(uri)) await launchUrl(uri);
  }

  Future<void> _sendEmail(String email) async {
    final uri = Uri.parse('mailto:$email');
    if (await canLaunchUrl(uri)) await launchUrl(uri);
  }

  @override
  Widget build(BuildContext context) {
    if (members.isEmpty) {
      return const SizedBox.shrink();
    }

    return Container(
      decoration: BoxDecoration(
        color: AppColors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppColors.border),
        boxShadow: [
          BoxShadow(
            color: AppColors.primaryDark.withValues(alpha: 0.05),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 13),
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                colors: [Color(0xFF0F2C33), Color(0xFF016D77)],
              ),
              borderRadius: BorderRadius.vertical(top: Radius.circular(13)),
            ),
            child: const Row(
              children: [
                Icon(Icons.edit_note_rounded, color: Colors.white, size: 22),
                SizedBox(width: 8),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Editorial Board Members',
                        style: TextStyle(
                          fontSize: 15.5,
                          fontWeight: FontWeight.w800,
                          color: Colors.white,
                        ),
                      ),
                      Text(
                        'പത്രാധിപ സമിതി · Adhyapaka Sabdham',
                        style: TextStyle(
                          fontSize: 11,
                          color: Color(0xFFBAE6FD),
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          ListView.separated(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            itemCount: members.length,
            separatorBuilder: (_, _) =>
                const Divider(height: 16, color: Color(0xFFE2E8F0)),
            itemBuilder: (ctx, idx) {
              final raw = members[idx];
              if (raw is! Map) return const SizedBox.shrink();
              final m = Map<String, dynamic>.from(raw);
              final rawName = m['name']?.toString().trim() ?? '';
              final displayName =
                  (rawName.isEmpty || rawName == '.') ? 'KPSTA Editorial' : rawName;
              final desig = m['designation']?.toString().trim() ?? 'Member';
              final phone = m['phone']?.toString().trim() ?? '';
              final email = m['email']?.toString().trim() ?? '';
              final photoUrl = m['photo_url']?.toString();

              return Row(
                children: [
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(
                      color: const Color(0xFFE8F7F8),
                      shape: BoxShape.circle,
                      border: Border.all(
                        color: AppColors.primary.withValues(alpha: 0.25),
                      ),
                    ),
                    child: ClipOval(
                      child: (photoUrl != null && photoUrl.isNotEmpty)
                          ? AppNetworkImage(
                              imageUrl: photoUrl,
                              fit: BoxFit.cover,
                              width: 40,
                              height: 40,
                              errorWidget: const Icon(
                                Icons.edit_outlined,
                                color: AppColors.primary,
                                size: 20,
                              ),
                            )
                          : const Icon(
                              Icons.edit_outlined,
                              color: AppColors.primary,
                              size: 20,
                            ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Container(
                          padding: const EdgeInsets.symmetric(
                            horizontal: 8,
                            vertical: 2,
                          ),
                          decoration: BoxDecoration(
                            color: const Color(0xFFF05A22).withValues(alpha: 0.12),
                            borderRadius: BorderRadius.circular(6),
                          ),
                          child: Text(
                            desig,
                            style: const TextStyle(
                              fontSize: 10.5,
                              fontWeight: FontWeight.w700,
                              color: Color(0xFFC2410C),
                            ),
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          displayName,
                          style: const TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w700,
                            color: AppColors.textDark,
                          ),
                        ),
                        if (phone.isNotEmpty || email.isNotEmpty) ...[
                          const SizedBox(height: 4),
                          Wrap(
                            spacing: 12,
                            runSpacing: 4,
                            children: [
                              if (phone.isNotEmpty)
                                InkWell(
                                  onTap: () => _makeCall(phone),
                                  child: Row(
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      const Icon(Icons.call_outlined,
                                          size: 13, color: AppColors.primary),
                                      const SizedBox(width: 4),
                                      Text(
                                        phone,
                                        style: const TextStyle(
                                          fontSize: 11.5,
                                          fontWeight: FontWeight.w600,
                                          color: AppColors.primary,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              if (email.isNotEmpty)
                                InkWell(
                                  onTap: () => _sendEmail(email),
                                  child: Row(
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      const Icon(Icons.mail_outline,
                                          size: 13, color: AppColors.indigo),
                                      const SizedBox(width: 4),
                                      Text(
                                        email,
                                        style: const TextStyle(
                                          fontSize: 11.5,
                                          fontWeight: FontWeight.w600,
                                          color: AppColors.indigo,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                            ],
                          ),
                        ],
                      ],
                    ),
                  ),
                ],
              );
            },
          ),
        ],
      ),
    );
  }
}

/// Dedicated Editorial Board Screen accessible from More Menu & Adayapaka
class EditorialBoardScreen extends ConsumerWidget {
  const EditorialBoardScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final boardAsync = ref.watch(editorialBoardProvider);

    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: const AppTopBar(title: 'Editorial Board'),
      body: boardAsync.when(
        loading: () => const Center(
          child: CircularProgressIndicator(color: AppColors.primary),
        ),
        error: (err, stack) => ErrorState(
          message: err.toString().replaceAll('ApiException: ', ''),
          onRetry: () => ref.refresh(editorialBoardProvider),
        ),
        data: (members) {
          if (members.isEmpty) {
            return const EmptyState(
              title: 'No Editorial Board Members Found',
              message: 'Editorial board information will appear here once published.',
              icon: Icons.edit_note_rounded,
            );
          }

          return RefreshIndicator(
            color: AppColors.primary,
            onRefresh: () async => ref.refresh(editorialBoardProvider),
            child: ListView(
              padding: const EdgeInsets.fromLTRB(16, 16, 16, 90),
              children: [
                EditorialBoardSection(members: members),
                const SizedBox(height: 24),
                const KpstaFooter(),
              ],
            ),
          );
        },
      ),
    );
  }
}
