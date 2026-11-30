import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../core/constants/api_constants.dart';
import '../../../../core/constants/app_colors.dart';
import '../../../../core/widgets/app_top_bar.dart';
import '../../../../core/widgets/error_state.dart';
import '../../../auth/presentation/auth_providers.dart';
import '../../organization/presentation/editorial_board_screen.dart';

final contactInfoProvider =
    FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final client = ref.watch(apiClientProvider);
  final response = await client.get(ApiConstants.contact);
  return response['data'] as Map<String, dynamic>;
});

class ContactScreen extends ConsumerStatefulWidget {
  const ContactScreen({super.key});

  @override
  ConsumerState<ContactScreen> createState() => _ContactScreenState();
}

class _ContactScreenState extends ConsumerState<ContactScreen> {
  final _formKey = GlobalKey<FormState>();
  final _nameController = TextEditingController();
  final _emailController = TextEditingController();
  final _phoneController = TextEditingController();
  final _subjectController = TextEditingController();
  final _messageController = TextEditingController();
  bool _isSubmitting = false;

  @override
  void dispose() {
    _nameController.dispose();
    _emailController.dispose();
    _phoneController.dispose();
    _subjectController.dispose();
    _messageController.dispose();
    super.dispose();
  }

  Future<void> _submitEnquiry() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _isSubmitting = true);

    try {
      final client = ref.read(apiClientProvider);
      await client.post(
        ApiConstants.contactEnquiry,
        data: {
          'name': _nameController.text.trim(),
          'email': _emailController.text.trim(),
          'phone': _phoneController.text.trim(),
          'subject': _subjectController.text.trim(),
          'message': _messageController.text.trim(),
        },
      );

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Your message has been sent successfully!'),
            backgroundColor: AppColors.success,
          ),
        );
        _formKey.currentState!.reset();
        _nameController.clear();
        _emailController.clear();
        _phoneController.clear();
        _subjectController.clear();
        _messageController.clear();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(
              e.toString().replaceAll('ApiException: ', ''),
            ),
            backgroundColor: AppColors.error,
          ),
        );
      }
    } finally {
      if (mounted) setState(() => _isSubmitting = false);
    }
  }

  Future<void> _makeCall(String phone) async {
    final uri = Uri.parse('tel:$phone');
    if (await canLaunchUrl(uri)) await launchUrl(uri);
  }

  Future<void> _sendMail(String email) async {
    final uri = Uri.parse('mailto:$email');
    if (await canLaunchUrl(uri)) await launchUrl(uri);
  }

  @override
  Widget build(BuildContext context) {
    final contactAsync = ref.watch(contactInfoProvider);

    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppTopBar(
        title: 'Contact Us',
        showBackButton: Navigator.of(context).canPop(),
      ),
      body: contactAsync.when(
        loading: () => const Center(
          child: CircularProgressIndicator(color: AppColors.primary),
        ),
        error: (err, stack) => ErrorState(
          message: err.toString().replaceAll('ApiException: ', ''),
          onRetry: () => ref.refresh(contactInfoProvider),
        ),
        data: (contact) {
          final hq = contact['headquarters'] is Map<String, dynamic>
              ? contact['headquarters'] as Map<String, dynamic>
              : (contact['headquarters'] is Map
                  ? Map<String, dynamic>.from(contact['headquarters'] as Map)
                  : <String, dynamic>{});
          final address = (hq['address'] ?? contact['address'])?.toString() ??
              'KPSTA BHAVAN, Chinmaya School Lane, Kunnumpuram, Trivandrum -1';
          final phone =
              (hq['phone'] ?? contact['phone'])?.toString() ?? '0471 - 2575797';
          final email = (hq['email'] ?? contact['email'])?.toString() ??
              'kpsta.in@gmail.com';
          final recognition = hq['recognition']?.toString() ?? '';
          final annexOffices = (hq['annex_offices'] as List<dynamic>? ?? const [])
              .map((e) => e.toString())
              .where((s) => s.isNotEmpty)
              .toList();
          final centreOfficeRaw = hq['centre_office'];
          final centreOffice = centreOfficeRaw is Map
              ? Map<String, dynamic>.from(centreOfficeRaw)
              : null;
          final editorialMembers =
              contact['editorial_board'] as List<dynamic>? ?? const [];

          return SingleChildScrollView(
            padding: const EdgeInsets.fromLTRB(20, 20, 20, 120),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                // Association Info Card
                Container(
                  padding: const EdgeInsets.all(18),
                  decoration: BoxDecoration(
                    color: AppColors.white,
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: AppColors.border),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'State Committee Office',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: AppColors.primaryDark,
                        ),
                      ),
                      if (recognition.isNotEmpty) ...[
                        const SizedBox(height: 4),
                        Text(
                          recognition,
                          style: const TextStyle(
                            fontSize: 11.5,
                            color: AppColors.textMuted,
                            height: 1.35,
                          ),
                        ),
                      ],
                      const SizedBox(height: 12),
                      Row(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Icon(Icons.location_on_outlined,
                              color: AppColors.primary, size: 20),
                          const SizedBox(width: 10),
                          Expanded(
                            child: Text(
                              address,
                              style: const TextStyle(
                                fontSize: 13,
                                color: AppColors.text,
                                height: 1.4,
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),
                      InkWell(
                        onTap: () => _makeCall(phone),
                        child: Row(
                          children: [
                            const Icon(Icons.phone_outlined,
                                color: AppColors.green, size: 20),
                            const SizedBox(width: 10),
                            Text(
                              phone,
                              style: const TextStyle(
                                fontSize: 13,
                                color: AppColors.green,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 12),
                      InkWell(
                        onTap: () => _sendMail(email),
                        child: Row(
                          children: [
                            const Icon(Icons.email_outlined,
                                color: AppColors.indigo, size: 20),
                            const SizedBox(width: 10),
                            Text(
                              email,
                              style: const TextStyle(
                                fontSize: 13,
                                color: AppColors.indigo,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ],
                        ),
                      ),
                      if (annexOffices.isNotEmpty) ...[
                        const SizedBox(height: 14),
                        const Divider(height: 1),
                        const SizedBox(height: 12),
                        const Text(
                          'Office Annexes',
                          style: TextStyle(
                            fontSize: 13.5,
                            fontWeight: FontWeight.w700,
                            color: AppColors.primaryDark,
                          ),
                        ),
                        const SizedBox(height: 6),
                        ...annexOffices.map(
                          (annex) => Padding(
                            padding: const EdgeInsets.only(bottom: 6),
                            child: Row(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const Icon(Icons.apartment_outlined,
                                    color: AppColors.primary, size: 17),
                                const SizedBox(width: 8),
                                Expanded(
                                  child: Text(
                                    annex,
                                    style: const TextStyle(
                                      fontSize: 12.5,
                                      color: AppColors.text,
                                      height: 1.35,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      ],
                      if (centreOffice != null &&
                          (centreOffice['address']?.toString().isNotEmpty ??
                              false)) ...[
                        const SizedBox(height: 12),
                        const Divider(height: 1),
                        const SizedBox(height: 12),
                        Text(
                          centreOffice['name']?.toString() ?? 'Centre Office',
                          style: const TextStyle(
                            fontSize: 13.5,
                            fontWeight: FontWeight.w700,
                            color: AppColors.primaryDark,
                          ),
                        ),
                        const SizedBox(height: 6),
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Icon(Icons.location_city_outlined,
                                color: AppColors.primary, size: 17),
                            const SizedBox(width: 8),
                            Expanded(
                              child: Text(
                                centreOffice['address'].toString(),
                                style: const TextStyle(
                                  fontSize: 12.5,
                                  color: AppColors.text,
                                  height: 1.35,
                                ),
                              ),
                            ),
                          ],
                        ),
                        if (centreOffice['phone']?.toString().isNotEmpty ??
                            false) ...[
                          const SizedBox(height: 6),
                          InkWell(
                            onTap: () =>
                                _makeCall(centreOffice['phone'].toString()),
                            child: Row(
                              children: [
                                const Icon(Icons.phone_outlined,
                                    color: AppColors.green, size: 17),
                                const SizedBox(width: 8),
                                Text(
                                  centreOffice['phone'].toString(),
                                  style: const TextStyle(
                                    fontSize: 12.5,
                                    color: AppColors.green,
                                    fontWeight: FontWeight.w600,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ],
                    ],
                  ),
                ),

                if (editorialMembers.isNotEmpty) ...[
                  const SizedBox(height: 22),
                  EditorialBoardSection(members: editorialMembers),
                ],

                const SizedBox(height: 28),

                // Enquiry Form
                const Text(
                  'Send Us a Message',
                  style: TextStyle(
                    fontSize: 17,
                    fontWeight: FontWeight.w700,
                    color: AppColors.textDark,
                  ),
                ),
                const SizedBox(height: 6),
                const Text(
                  'Have an inquiry or feedback? Complete the form below and state officials will get in touch.',
                  style: TextStyle(fontSize: 13, color: AppColors.textMuted),
                ),
                const SizedBox(height: 18),

                Form(
                  key: _formKey,
                  child: Column(
                    children: [
                      TextFormField(
                        controller: _nameController,
                        decoration:
                            const InputDecoration(hintText: 'Full Name *'),
                        validator: (v) =>
                            v == null || v.isEmpty ? 'Name is required' : null,
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _phoneController,
                        keyboardType: TextInputType.phone,
                        decoration: const InputDecoration(
                            hintText: 'Mobile / Contact No *'),
                        validator: (v) => v == null || v.length < 10
                            ? 'Valid mobile number required'
                            : null,
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _emailController,
                        keyboardType: TextInputType.emailAddress,
                        decoration:
                            const InputDecoration(hintText: 'Email Address'),
                        validator: (v) {
                          final val = v?.trim() ?? '';
                          if (val.isEmpty) return null;
                          if (!val.contains('@') || !val.contains('.')) {
                            return 'Enter a valid email address';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _subjectController,
                        decoration: const InputDecoration(
                            hintText: 'Subject / Topic *'),
                        validator: (v) => v == null || v.isEmpty
                            ? 'Subject is required'
                            : null,
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _messageController,
                        maxLines: 4,
                        decoration:
                            const InputDecoration(hintText: 'Your Message *'),
                        validator: (v) => v == null || v.isEmpty
                            ? 'Message is required'
                            : null,
                      ),
                      const SizedBox(height: 20),
                      ElevatedButton(
                        onPressed: _isSubmitting ? null : _submitEnquiry,
                        child: _isSubmitting
                            ? const SizedBox(
                                height: 20,
                                width: 20,
                                child: CircularProgressIndicator(
                                  strokeWidth: 2,
                                  color: Colors.white,
                                ),
                              )
                            : const Text('Submit Message'),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}
