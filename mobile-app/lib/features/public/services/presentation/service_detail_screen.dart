import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../core/constants/api_constants.dart';
import '../../../../core/constants/app_colors.dart';
import '../../../../core/widgets/app_top_bar.dart';
import '../../../../core/widgets/empty_state.dart';
import '../../../../core/widgets/error_state.dart';
import '../../../../core/widgets/whatsapp_share_button.dart';
import '../../../auth/presentation/auth_providers.dart';

final serviceDetailProvider =
    FutureProvider.family.autoDispose<Map<String, dynamic>, String>(
        (ref, id) async {
  final client = ref.watch(apiClientProvider);
  final response = await client.get('${ApiConstants.services}/$id');
  return response['data'] as Map<String, dynamic>;
});

class ServiceDetailScreen extends ConsumerWidget {
  final String id;

  const ServiceDetailScreen({super.key, required this.id});

  Future<void> _openFormLink(String url) async {
    final uri = Uri.parse(url);
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
    }
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final serviceAsync = ref.watch(serviceDetailProvider(id));

    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: const AppTopBar(title: 'Service Corner Details'),
      body: serviceAsync.when(
        loading: () => const Center(
          child: CircularProgressIndicator(color: AppColors.primary),
        ),
        error: (err, stack) => ErrorState(
          message: err.toString().replaceAll('ApiException: ', ''),
          onRetry: () => ref.refresh(serviceDetailProvider(id)),
        ),
        data: (data) {
          final service = (data['service'] is Map)
              ? Map<String, dynamic>.from(data['service'] as Map)
              : data;
          final rules = data['rules'] as List<dynamic>? ?? [];

          final title = service['title']?.toString() ?? 'Service';
          final desc = service['description']?.toString() ?? '';

          return RefreshIndicator(
            color: AppColors.primary,
            onRefresh: () async => ref.refresh(serviceDetailProvider(id)),
            child: ListView(
              padding: const EdgeInsets.fromLTRB(16, 18, 16, 80),
              children: [
                Container(
                  padding: const EdgeInsets.all(18),
                  decoration: BoxDecoration(
                    gradient: const LinearGradient(
                      colors: [Color(0xFF015E67), Color(0xFF017A85)],
                    ),
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        title,
                        style: const TextStyle(
                          fontSize: 19,
                          fontWeight: FontWeight.w800,
                          color: Colors.white,
                        ),
                      ),
                      if (desc.isNotEmpty) ...[
                        const SizedBox(height: 8),
                        Text(
                          desc.replaceAll(RegExp(r'<[^>]*>'), '').trim(),
                          style: TextStyle(
                            fontSize: 13.5,
                            color: Colors.white.withValues(alpha: 0.9),
                            height: 1.5,
                          ),
                        ),
                      ],
                    ],
                  ),
                ),
                const SizedBox(height: 14),
                Align(
                  alignment: Alignment.centerLeft,
                  child: WhatsAppShareButton(
                    isPill: true,
                    shareText:
                        '*KPSTA - Service Corner*\n*$title*\n${desc.replaceAll(RegExp(r'<[^>]*>'), '').trim()}\nhttps://animazon.in/kpsta/service-corner',
                  ),
                ),
                const SizedBox(height: 18),
                if (rules.isNotEmpty) ...[
                  const Text(
                    'Service Rules & Guidelines',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w700,
                      color: AppColors.primaryDark,
                    ),
                  ),
                  const SizedBox(height: 10),
                  ...rules.asMap().entries.map((entry) {
                    final idx = entry.key;
                    final rule = Map<String, dynamic>.from(entry.value as Map);
                    final ruleNum = rule['rule_number']?.toString().trim();
                    final headingNum =
                        (ruleNum != null && ruleNum.isNotEmpty) ? ruleNum : '${idx + 1}';
                    final rTitle = rule['title']?.toString() ?? '';
                    final rContent =
                        (rule['content'] ?? rule['description'] ?? '')
                            .toString()
                            .replaceAll(RegExp(r'<[^>]*>'), '')
                            .trim();
                    final fileUrl = rule['file_url']?.toString();

                    return Card(
                      margin: const EdgeInsets.only(bottom: 10),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Theme(
                        data: Theme.of(context).copyWith(
                          dividerColor: Colors.transparent,
                        ),
                        child: ExpansionTile(
                          initiallyExpanded: idx == 0,
                          tilePadding: const EdgeInsets.symmetric(
                              horizontal: 14, vertical: 4),
                          childrenPadding:
                              const EdgeInsets.fromLTRB(14, 0, 14, 14),
                          title: Text(
                            '$headingNum. $rTitle',
                            style: const TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w700,
                              color: AppColors.primaryDark,
                            ),
                          ),
                          children: [
                            if (rContent.isNotEmpty)
                              Align(
                                alignment: Alignment.centerLeft,
                                child: Text(
                                  rContent,
                                  style: const TextStyle(
                                    fontSize: 13.5,
                                    color: AppColors.text,
                                    height: 1.55,
                                  ),
                                ),
                              ),
                            if (fileUrl != null && fileUrl.isNotEmpty) ...[
                              const SizedBox(height: 10),
                              Align(
                                alignment: Alignment.centerLeft,
                                child: OutlinedButton.icon(
                                  onPressed: () => _openFormLink(fileUrl),
                                  icon: const Icon(Icons.download_rounded,
                                      size: 18),
                                  label: const Text('Download Related Form'),
                                ),
                              ),
                            ],
                          ],
                        ),
                      ),
                    );
                  }),
                ] else ...[
                  const EmptyState(
                    title: 'No Rules Added Yet',
                    message:
                        'Specific rules and guidelines for this service category will appear here once updated.',
                    icon: Icons.rule_folder_outlined,
                  ),
                ],
              ],
            ),
          );
        },
      ),
    );
  }
}
