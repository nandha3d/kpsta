import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/constants/api_constants.dart';
import '../../../../core/constants/app_colors.dart';
import '../../../../core/widgets/app_top_bar.dart';
import '../../../../core/widgets/document_row.dart';
import '../../../../core/widgets/empty_state.dart';
import '../../../../core/widgets/error_state.dart';
import '../../../../core/widgets/modern_pill_tab_bar.dart';
import '../../../../core/widgets/search_field.dart';
import '../../../auth/presentation/auth_providers.dart';
import '../../services/presentation/services_screen.dart';

class DownloadQueryParam {
  final String type;
  final String search;
  final String? categoryId;

  const DownloadQueryParam({
    required this.type,
    required this.search,
    this.categoryId,
  });

  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      other is DownloadQueryParam &&
          runtimeType == other.runtimeType &&
          type == other.type &&
          search == other.search &&
          categoryId == other.categoryId;

  @override
  int get hashCode => type.hashCode ^ search.hashCode ^ categoryId.hashCode;
}

final downloadCategoriesFamilyProvider =
    FutureProvider.family<List<dynamic>, String>((ref, type) async {
  final client = ref.watch(apiClientProvider);
  final response = await client.get(
    ApiConstants.downloadCategories,
    cacheDuration: const Duration(minutes: 5),
    queryParameters: {'type': type},
  );
  return response['data'] as List<dynamic>? ?? [];
});

final downloadListFamilyProvider =
    FutureProvider.family<List<dynamic>, DownloadQueryParam>(
        (ref, param) async {
  final client = ref.watch(apiClientProvider);
  final response = await client.get(
    ApiConstants.downloads,
    cacheDuration: const Duration(minutes: 5),
    queryParameters: {
      if (param.type != 'all') 'type': param.type,
      if (param.categoryId != null && param.categoryId!.isNotEmpty)
        'category': param.categoryId,
      if (param.search.isNotEmpty) 'q': param.search,
      if (param.search.isNotEmpty) 'search': param.search,
      'per_page': 100,
    },
  );
  return response['data'] as List<dynamic>? ?? [];
});

/// DownloadsScreen with swipable submenus across Forms, Service Corner, Academic Corner,
/// Software Tools, and Melakal — including full Category Hub & Festival category tabs.
class DownloadsScreen extends ConsumerStatefulWidget {
  final String? initialTab;

  const DownloadsScreen({super.key, this.initialTab});

  @override
  ConsumerState<DownloadsScreen> createState() => _DownloadsScreenState();
}

class _DownloadsScreenState extends ConsumerState<DownloadsScreen>
    with SingleTickerProviderStateMixin {
  late final TabController _tabController;
  String _searchQuery = '';
  int _activeTabIndex = 0;

  static const List<Map<String, dynamic>> downloadTypes = [
    {'id': 'forms', 'label': 'Forms', 'icon': Icons.file_copy_outlined},
    {
      'id': 'service_corner',
      'label': 'Service Corner',
      'icon': Icons.volunteer_activism_outlined
    },
    {
      'id': 'academic_corner',
      'label': 'Academic Corner',
      'icon': Icons.school_outlined
    },
    {'id': 'softwares', 'label': 'Software Tools', 'icon': Icons.terminal_rounded},
    {'id': 'melakal', 'label': 'Melakal', 'icon': Icons.emoji_events_outlined},
  ];

  int _resolveTabIndex(String? tab) {
    if (tab == null || tab.isEmpty) return 0;
    final idx = downloadTypes.indexWhere((t) => t['id'] == tab);
    return idx >= 0 ? idx : 0;
  }

  void _handleTabChange() {
    if (_activeTabIndex != _tabController.index && mounted) {
      setState(() => _activeTabIndex = _tabController.index);
    }
  }

  @override
  void initState() {
    super.initState();
    _activeTabIndex = _resolveTabIndex(widget.initialTab);
    _tabController = TabController(
      length: downloadTypes.length,
      initialIndex: _activeTabIndex,
      vsync: this,
    );
    _tabController.addListener(_handleTabChange);
  }

  @override
  void didUpdateWidget(covariant DownloadsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (widget.initialTab != oldWidget.initialTab && widget.initialTab != null) {
      final idx = _resolveTabIndex(widget.initialTab);
      if (idx != _tabController.index) {
        _tabController.animateTo(idx);
      }
    }
  }

  @override
  void dispose() {
    _tabController.removeListener(_handleTabChange);
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppTopBar(
        title: 'Downloads & Resources',
        bottom: ModernPillTabBar(
          controller: _tabController,
          tabs: downloadTypes
              .map(
                (t) => ModernPillTab(
                  label: t['label'] as String,
                  icon: t['icon'] as IconData?,
                ),
              )
              .toList(),
        ),
      ),
      body: Column(
        children: [
          SearchField(
            hintText: 'Search forms, service rules, academic, melakal...',
            onChanged: (q) {
              setState(() => _searchQuery = q.trim());
            },
          ),
          Expanded(
            child: TabBarView(
              controller: _tabController,
              physics: const BouncingScrollPhysics(),
              children: List.generate(downloadTypes.length, (idx) {
                final typeId = downloadTypes[idx]['id'] as String;
                if (typeId == 'service_corner') {
                  return ServicesCategoryListView(searchQuery: _searchQuery);
                }
                return DownloadCategoryListView(
                  type: typeId,
                  searchQuery: _searchQuery,
                  isActiveTab: _activeTabIndex == idx,
                );
              }),
            ),
          ),
        ],
      ),
    );
  }
}

class DownloadCategoryListView extends ConsumerStatefulWidget {
  final String type;
  final String searchQuery;
  final bool isActiveTab;

  const DownloadCategoryListView({
    super.key,
    required this.type,
    required this.searchQuery,
    this.isActiveTab = true,
  });

  @override
  ConsumerState<DownloadCategoryListView> createState() =>
      _DownloadCategoryListViewState();
}

class _DownloadCategoryListViewState
    extends ConsumerState<DownloadCategoryListView> {
  String? _selectedCategoryId;
  String? _selectedCategoryName;
  bool _showAllItems = false;

  bool get _isCardHubType =>
      widget.type == 'forms' || widget.type == 'academic_corner';
  bool get _isChipTabType => widget.type == 'melakal';
  bool get _supportsCategories => _isCardHubType || _isChipTabType;

  @override
  Widget build(BuildContext context) {
    final categoriesAsync = _supportsCategories
        ? ref.watch(downloadCategoriesFamilyProvider(widget.type))
        : const AsyncValue<List<dynamic>>.data([]);

    final categories = categoriesAsync.maybeWhen(
      data: (list) => list,
      orElse: () => <dynamic>[],
    );

    if (_isCardHubType &&
        categoriesAsync.isLoading &&
        categories.isEmpty &&
        _selectedCategoryId == null &&
        !_showAllItems &&
        widget.searchQuery.isEmpty) {
      return const Center(
        child: CircularProgressIndicator(color: AppColors.primary),
      );
    }

    // For Forms & Academic Corner: display Website-style Category Selection Cards Hub first
    if (_isCardHubType &&
        categories.isNotEmpty &&
        _selectedCategoryId == null &&
        !_showAllItems &&
        widget.searchQuery.isEmpty) {
      return _buildCategoryHubCards(categories);
    }

    final param = DownloadQueryParam(
      type: widget.type,
      search: widget.searchQuery,
      categoryId: _selectedCategoryId,
    );
    final downloadsAsync = ref.watch(downloadListFamilyProvider(param));
    final shouldInterceptBack = _isCardHubType &&
        widget.isActiveTab &&
        (_selectedCategoryId != null || _showAllItems);

    return PopScope(
      canPop: !shouldInterceptBack,
      onPopInvokedWithResult: (didPop, _) {
        if (!didPop && shouldInterceptBack) {
          setState(() {
            _selectedCategoryId = null;
            _selectedCategoryName = null;
            _showAllItems = false;
          });
        }
      },
      child: Column(
        children: [
          // Category Navigation Header / Filter Bar
          if (_isCardHubType && categories.isNotEmpty)
            _buildSelectedCategoryBar(categories)
          else if (_isChipTabType && categories.isNotEmpty)
            _buildFestivalCategoryTabs(categories),

          Expanded(
            child: downloadsAsync.when(
              loading: () => const Center(
                child: CircularProgressIndicator(color: AppColors.primary),
              ),
              error: (err, stack) => ErrorState(
                message: err.toString().replaceAll('ApiException: ', ''),
                onRetry: () => ref.refresh(downloadListFamilyProvider(param)),
              ),
              data: (items) {
                if (items.isEmpty) {
                  return const EmptyState(
                    title: 'No documents found',
                    message: 'No files uploaded under this category yet.',
                    icon: Icons.file_download_off_outlined,
                  );
                }

                return RefreshIndicator(
                  color: AppColors.primary,
                  onRefresh: () async {
                    if (_supportsCategories) {
                      ref.invalidate(
                          downloadCategoriesFamilyProvider(widget.type));
                    }
                    ref.invalidate(downloadListFamilyProvider(param));
                  },
                  child: ListView.builder(
                    padding: const EdgeInsets.only(top: 4, bottom: 120),
                    itemCount: items.length,
                    itemBuilder: (ctx, idx) {
                      final item = items[idx];
                      return DocumentRow(
                        title: item['title']?.toString() ?? '',
                        date: (item['date'] ?? item['created_date'])?.toString(),
                        category: (item['category_name'] ??
                                item['category'] ??
                                item['type'])
                            ?.toString(),
                        fileUrl: item['file_url']?.toString(),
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

  /// Website-aligned "Select Category" cards hub (Forms & Academic Corner)
  Widget _buildCategoryHubCards(List<dynamic> categories) {
    return RefreshIndicator(
      color: AppColors.primary,
      onRefresh: () async =>
          ref.refresh(downloadCategoriesFamilyProvider(widget.type)),
      child: ListView.builder(
        padding: const EdgeInsets.fromLTRB(16, 10, 16, 120),
        itemCount: categories.length + 1,
        itemBuilder: (ctx, idx) {
          if (idx == 0) {
            return Padding(
              padding: const EdgeInsets.only(bottom: 14),
              child: Row(
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  const Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Select Category',
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w800,
                            color: AppColors.primaryDark,
                          ),
                        ),
                        SizedBox(height: 3),
                        Text(
                          'Choose a category below to view and download documents.',
                          style: TextStyle(
                            fontSize: 12.5,
                            color: AppColors.textMuted,
                          ),
                        ),
                      ],
                    ),
                  ),
                  TextButton(
                    onPressed: () => setState(() => _showAllItems = true),
                    child: const Text(
                      'View All',
                      style: TextStyle(
                        fontWeight: FontWeight.w700,
                        color: AppColors.primary,
                      ),
                    ),
                  ),
                ],
              ),
            );
          }

          final cat = Map<String, dynamic>.from(categories[idx - 1] as Map);
          final catId = cat['id']?.toString() ?? '';
          final catName = cat['name']?.toString() ?? '';

          return Container(
            margin: const EdgeInsets.only(bottom: 10),
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.92),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: const Color(0xFFE2E8F0), width: 1.5),
              boxShadow: [
                BoxShadow(
                  color: AppColors.primaryDark.withValues(alpha: 0.04),
                  blurRadius: 8,
                  offset: const Offset(0, 2),
                ),
              ],
            ),
            child: Material(
              color: Colors.transparent,
              child: InkWell(
                borderRadius: BorderRadius.circular(12),
                onTap: () {
                  setState(() {
                    _selectedCategoryId = catId;
                    _selectedCategoryName = catName;
                    _showAllItems = false;
                  });
                },
                child: Padding(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 16, vertical: 15),
                  child: Row(
                    children: [
                      Expanded(
                        child: Text(
                          catName,
                          style: const TextStyle(
                            fontSize: 15,
                            fontWeight: FontWeight.w700,
                            color: AppColors.primaryDark,
                          ),
                        ),
                      ),
                      const SizedBox(width: 10),
                      const Icon(
                        Icons.arrow_forward_rounded,
                        color: Color(0xFFEE6A2A),
                        size: 20,
                      ),
                    ],
                  ),
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  /// Header bar + horizontal category quick-chips after picking a category
  Widget _buildSelectedCategoryBar(List<dynamic> categories) {
    return Container(
      padding: const EdgeInsets.fromLTRB(14, 4, 14, 8),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              InkWell(
                borderRadius: BorderRadius.circular(8),
                onTap: () {
                  setState(() {
                    _selectedCategoryId = null;
                    _selectedCategoryName = null;
                    _showAllItems = false;
                  });
                },
                child: Container(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(8),
                    border: Border.all(color: const Color(0xFFCBD5E1)),
                  ),
                  child: const Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(Icons.arrow_back_rounded,
                          size: 16, color: AppColors.primaryDark),
                      SizedBox(width: 5),
                      Text(
                        'Categories',
                        style: TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w700,
                          color: AppColors.primaryDark,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Text(
                  _selectedCategoryName ?? 'All Categories',
                  style: const TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w800,
                    color: Color(0xFFEE6A2A),
                  ),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
          ),
          const SizedBox(height: 8),
          SizedBox(
            height: 36,
            child: ListView(
              scrollDirection: Axis.horizontal,
              children: [
                _buildCategoryPill(
                  label: 'All',
                  isSelected: _selectedCategoryId == null,
                  onTap: () => setState(() {
                    _selectedCategoryId = null;
                    _selectedCategoryName = null;
                    _showAllItems = true;
                  }),
                ),
                ...categories.map((c) {
                  final catId = c['id']?.toString() ?? '';
                  final catName = c['name']?.toString() ?? '';
                  return _buildCategoryPill(
                    label: catName,
                    isSelected: _selectedCategoryId == catId,
                    onTap: () => setState(() {
                      _selectedCategoryId = catId;
                      _selectedCategoryName = catName;
                      _showAllItems = false;
                    }),
                  );
                }),
              ],
            ),
          ),
        ],
      ),
    );
  }

  /// Joined festival category tabs for Melakal (Kalolsavam, Sasthrolsavam, etc.)
  Widget _buildFestivalCategoryTabs(List<dynamic> categories) {
    return Container(
      height: 44,
      margin: const EdgeInsets.only(top: 4, bottom: 8),
      child: ListView(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 14),
        children: [
          _buildFestivalPill(
            label: 'All',
            isSelected: _selectedCategoryId == null,
            onTap: () => setState(() {
              _selectedCategoryId = null;
              _selectedCategoryName = null;
            }),
          ),
          ...categories.map((c) {
            final catId = c['id']?.toString() ?? '';
            final catName = c['name']?.toString() ?? '';
            return _buildFestivalPill(
              label: catName,
              isSelected: _selectedCategoryId == catId,
              onTap: () => setState(() {
                _selectedCategoryId = catId;
                _selectedCategoryName = catName;
              }),
            );
          }),
        ],
      ),
    );
  }

  Widget _buildCategoryPill({
    required String label,
    required bool isSelected,
    required VoidCallback onTap,
  }) {
    return Padding(
      padding: const EdgeInsets.only(right: 8),
      child: ChoiceChip(
        label: Text(label),
        selected: isSelected,
        selectedColor: AppColors.primary,
        backgroundColor: Colors.white,
        labelStyle: TextStyle(
          color: isSelected ? Colors.white : AppColors.textDark,
          fontWeight: FontWeight.w600,
          fontSize: 12,
        ),
        onSelected: (_) => onTap(),
      ),
    );
  }

  Widget _buildFestivalPill({
    required String label,
    required bool isSelected,
    required VoidCallback onTap,
  }) {
    return Padding(
      padding: const EdgeInsets.only(right: 8),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(10),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
          decoration: BoxDecoration(
            color: isSelected ? const Color(0xFF015E67) : Colors.white,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(
              color: isSelected
                  ? const Color(0xFF015E67)
                  : const Color(0xFFCBD5E1),
              width: 1.2,
            ),
            boxShadow: isSelected
                ? [
                    BoxShadow(
                      color: const Color(0xFF016D77).withValues(alpha: 0.25),
                      blurRadius: 6,
                      offset: const Offset(0, 2),
                    ),
                  ]
                : null,
          ),
          child: Center(
            child: Text(
              label,
              style: TextStyle(
                color: isSelected ? Colors.white : const Color(0xFF0F1E24),
                fontWeight: FontWeight.w700,
                fontSize: 13,
              ),
            ),
          ),
        ),
      ),
    );
  }
}
