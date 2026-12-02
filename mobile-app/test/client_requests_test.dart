import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kpsta_app/features/public/home/presentation/home_screen.dart';
import 'package:kpsta_app/features/public/home/presentation/widgets/quick_menu_widget.dart';
import 'package:kpsta_app/features/public/home/presentation/widgets/reaction_gallery_popup_dialog.dart';
import 'package:kpsta_app/features/public/organization/presentation/chronicle_screen.dart';
import 'package:kpsta_app/features/public/organization/presentation/editorial_board_screen.dart';
import 'package:kpsta_app/features/public/organization/presentation/former_leaders_screen.dart';
import 'package:kpsta_app/features/public/organization/presentation/history_screen.dart';
import 'package:kpsta_app/features/public/organization/presentation/organization_screen.dart';
import 'package:kpsta_app/features/public/circulars/presentation/circulars_screen.dart';
import 'package:kpsta_app/features/public/contact/presentation/contact_screen.dart';
import 'package:kpsta_app/features/public/downloads/presentation/downloads_screen.dart';
import 'package:kpsta_app/features/public/services/presentation/adayapaka_screen.dart';
import 'package:kpsta_app/features/public/services/presentation/services_screen.dart';
import 'package:kpsta_app/core/widgets/whatsapp_share_button.dart';
import 'package:kpsta_app/core/widgets/app_top_bar.dart';
import 'package:kpsta_app/core/widgets/flag_background_wrapper.dart';
import 'package:kpsta_app/core/widgets/modern_pill_tab_bar.dart';
import 'package:kpsta_app/core/widgets/search_field.dart';
import 'package:kpsta_app/core/widgets/news_ticker_bar.dart';
import 'package:kpsta_app/features/public/home/presentation/more_menu_screen.dart';

void main() {
  testWidgets('HomeScreen displays Chronicle of KPSTA instead of Office Bearers and shows KPSTA Services & Portals', (tester) async {
    tester.view.physicalSize = const Size(800, 1600);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    final mockHome = {
      'sliders': [
        {'id': 1, 'image_url': '', 'title': 'KPSTA Slider'}
      ],
      'flash_news': [
        {'id': 1, 'title': 'Flash Announcement'}
      ],
      'latest_news': [
        {'id': 1, 'title': 'Latest News Title', 'published_at': '2026-11-13'}
      ],
      'circulars': [
        {'id': 1, 'title': 'Circular 1', 'category': 'General'}
      ],
      'office_bearers': [
        {'id': 1, 'name': 'PK Aravindan', 'designation': 'PRESIDENT'}
      ],
      'reaction_gallery': [],
      'gallery_highlights': [],
      'services': [],
      'reaction_popup': {'enabled': false},
    };

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          homeDataProvider.overrideWith((ref) async => mockHome),
        ],
        child: const MaterialApp(
          home: HomeScreen(),
        ),
      ),
    );

    await tester.pump();
    await tester.pump(const Duration(milliseconds: 150));

    expect(find.text('Chronicle of KPSTA'), findsOneWidget);
    expect(find.text('13 Nov 2026'), findsOneWidget);
    expect(find.byType(WhatsAppShareButton), findsWidgets);
    expect(find.text('Office Bearers'), findsNothing);
    expect(find.text('PK Aravindan'), findsOneWidget);
    expect(find.text('More Office Bearers'), findsOneWidget);
    expect(find.text('History'), findsNWidgets(2));
    expect(find.text('Website Directory'), findsOneWidget);
    expect(find.text('10 Services'), findsNothing);
    expect(find.byIcon(Icons.person_rounded), findsNothing);

    final newsSectionContainer = tester.widget<Container>(
      find.ancestor(
        of: find.text('News Window'),
        matching: find.byType(Container),
      ).first,
    );
    expect(newsSectionContainer.color, const Color(0xFF83C4BE));
  });

  testWidgets('QuickMenuWidget expands and displays all 10 client-requested services', (tester) async {
    tester.view.physicalSize = const Size(800, 1600);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      const MaterialApp(
        home: Scaffold(
          body: SingleChildScrollView(
            child: QuickMenuWidget(isAuthenticated: false),
          ),
        ),
      ),
    );

    expect(find.text('Website Directory'), findsOneWidget);

    await tester.tap(find.text('Website Directory'));
    await tester.pumpAndSettle();

    const expectedMenus = [
      'Membership & Adyapaka Sabdham',
      'Representation (Memorandum)',
      'Notice & Posters',
      'Forms',
      'Software Tools',
      'Melakal',
      'Service Corner',
      'Academic Corner',
      'Online Links',
      'Contact Us',
    ];

    for (final label in expectedMenus) {
      expect(find.text(label), findsOneWidget, reason: 'Expected service menu item: $label');
    }
  });

  testWidgets('ChronicleScreen renders organizational heritage and pillars', (tester) async {
    tester.view.physicalSize = const Size(800, 1600);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          formerLeadersProvider.overrideWith((ref) async => []),
        ],
        child: const MaterialApp(
          home: ChronicleScreen(),
        ),
      ),
    );

    await tester.pump();
    await tester.pump(const Duration(milliseconds: 100));

    expect(find.text('CHRONICLE OF KPSTA'), findsOneWidget);
    expect(find.text('1958 KAPTU'), findsOneWidget);
    expect(find.text('1939 PSTA'), findsOneWidget);
    expect(find.text('1991 GSTU'), findsOneWidget);
    expect(find.text('National & International Affiliations'), findsOneWidget);
    expect(find.textContaining('KPSTA Bhavan'), findsWidgets);
  });

  testWidgets('ReactionGalleryPopupDialog switches between Reaction Poster and News Window', (tester) async {
    tester.view.physicalSize = const Size(800, 1400);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    final popupItems = [
      {
        'type': 'reaction',
        'id': 1,
        'title': 'State Conference Poster',
        'image_url': '',
        'route': '/reaction-gallery',
      },
      {
        'type': 'news',
        'id': 42,
        'title': 'Important Transfer Circular News',
        'description': 'Official statement regarding transfer guidelines.',
        'image_url': '',
        'route': '/news/42',
        'published_at': '2026-11-13T10:00:00+05:30',
      },
    ];

    await tester.pumpWidget(
      MaterialApp(
        home: Scaffold(
          body: ReactionGalleryPopupDialog(items: popupItems),
        ),
      ),
    );

    expect(find.text('KPSTA Reaction Poster'), findsOneWidget);
    expect(find.text('Reaction Gallery →'), findsOneWidget);

    await tester.tap(find.text('News Window'));
    await tester.pumpAndSettle();

    expect(find.text('KPSTA News Bulletin'), findsOneWidget);
    expect(find.text('Important Transfer Circular News'), findsOneWidget);
    expect(find.text('Read News →'), findsOneWidget);
  });

  testWidgets('DownloadsScreen renders ModernPillTabBar and Melakal Select Category hub before category documents', (tester) async {
    tester.view.physicalSize = const Size(420, 900);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          downloadCategoriesFamilyProvider('melakal').overrideWith((ref) async => [
                {'id': 21, 'name': 'Kalolsavam'},
                {'id': 22, 'name': 'Sasthrolsavam'},
              ]),
          downloadListFamilyProvider(
            const DownloadQueryParam(type: 'softwares', search: ''),
          ).overrideWith((ref) async => []),
          downloadListFamilyProvider(
            const DownloadQueryParam(
              type: 'melakal',
              search: '',
              categoryId: '21',
            ),
          ).overrideWith((ref) async => [
                {
                  'id': 11,
                  'title': 'State Kalolsavam Manual',
                  'category': 'Melakal',
                  'date': '13-11-2026',
                }
              ]),
        ],
        child: const MaterialApp(
          home: DownloadsScreen(initialTab: 'melakal'),
        ),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.byType(ModernPillTabBar), findsOneWidget);
    expect(find.text('Forms'), findsOneWidget);
    expect(find.text('Service Corner'), findsOneWidget);
    expect(find.text('Academic Corner'), findsOneWidget);
    expect(find.text('Software Tools'), findsOneWidget);
    expect(find.text('Melakal'), findsWidgets);
    expect(find.text('Select Category'), findsOneWidget);
    expect(find.text('Kalolsavam'), findsOneWidget);
    expect(find.text('Sasthrolsavam'), findsOneWidget);
    expect(find.text('Memorandums'), findsNothing);
    expect(find.text('State Kalolsavam Manual'), findsNothing);

    await tester.tap(find.text('Kalolsavam'));
    await tester.pumpAndSettle();

    expect(find.text('Categories'), findsOneWidget);
    expect(find.text('State Kalolsavam Manual'), findsOneWidget);

    await tester.tap(find.text('Categories'));
    await tester.pumpAndSettle();

    expect(find.text('Select Category'), findsOneWidget);
    expect(find.text('State Kalolsavam Manual'), findsNothing);
  });

  testWidgets('DownloadsScreen shows Select Category hubs for Forms and Academic Corner, plus Service Corner Hub', (tester) async {
    tester.view.physicalSize = const Size(800, 1000);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          downloadCategoriesFamilyProvider('forms').overrideWith((ref) async => [
                {'id': 1, 'name': 'For New Appointment'},
                {'id': 2, 'name': 'Group Insurance Scheme'},
              ]),
          downloadCategoriesFamilyProvider('academic_corner').overrideWith((ref) async => [
                {'id': 31, 'name': 'Academic Calendar'},
                {'id': 32, 'name': 'Education Policy'},
              ]),
          servicesListProvider.overrideWith((ref) async => [
                {'id': 6, 'title': 'Teacher Transfer Guidelines'},
              ]),
        ],
        child: const MaterialApp(
          home: DownloadsScreen(initialTab: 'forms'),
        ),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.text('Select Category'), findsOneWidget);
    expect(find.text('For New Appointment'), findsOneWidget);
    expect(find.text('Group Insurance Scheme'), findsOneWidget);

    await tester.ensureVisible(find.text('Service Corner'));
    await tester.tap(find.text('Service Corner'));
    await tester.pumpAndSettle();
    expect(find.text('Teacher Transfer Guidelines'), findsOneWidget);

    await tester.ensureVisible(find.text('Academic Corner'));
    await tester.tap(find.text('Academic Corner'));
    await tester.pumpAndSettle();
    expect(find.text('Academic Calendar'), findsOneWidget);
    expect(find.text('Education Policy'), findsOneWidget);
  });

  testWidgets('ContactScreen displays headquarters offices and Editorial Board members', (tester) async {
    tester.view.physicalSize = const Size(420, 1200);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    final mockMembers = [
      {
        'id': 1,
        'name': 'K Abdul Majeed',
        'designation': 'Chief Editor',
        'phone': '9447100001',
        'email': 'editor@kpsta.in',
      },
    ];

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          contactInfoProvider.overrideWith((ref) async => {
                'address': 'KPSTA BHAVAN, Kunnumpuram, Trivandrum -1',
                'phone': '0471 - 2575797',
                'email': 'kpsta.in@gmail.com',
                'headquarters': {
                  'address': 'KPSTA BHAVAN, Kunnumpuram, Trivandrum -1',
                  'phone': '0471 - 2575797',
                  'email': 'kpsta.in@gmail.com',
                  'annex_offices': ['KPSTA BHAVAN, Pulimoodu, Unni Lane, Tvm-1'],
                  'centre_office': {
                    'name': 'Centre Office',
                    'address': 'KPSTA Centre Office, Carrier Station Road, Kochi -16',
                    'phone': '0484 - 2375817',
                  },
                },
                'editorial_board': mockMembers,
              }),
        ],
        child: const MaterialApp(home: ContactScreen()),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.text('State Committee Office'), findsOneWidget);
    expect(find.text('Office Annexes'), findsOneWidget);
    expect(find.text('Centre Office'), findsOneWidget);
    expect(find.text('Editorial Board Members'), findsOneWidget);
    expect(find.text('K Abdul Majeed'), findsOneWidget);
  });

  testWidgets('EditorialBoardScreen displays members from editorialBoardProvider', (tester) async {
    tester.view.physicalSize = const Size(420, 900);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    final mockMembers = [
      {
        'id': 1,
        'name': 'K Abdul Majeed',
        'designation': 'Chief Editor',
        'phone': '9447100001',
        'email': 'editor@kpsta.in',
      },
    ];

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          editorialBoardProvider.overrideWith((ref) async => mockMembers),
        ],
        child: const MaterialApp(home: EditorialBoardScreen()),
      ),
    );

    await tester.pumpAndSettle();
    expect(find.text('Editorial Board'), findsAtLeastNWidgets(1));
    expect(find.text('Editorial Board Members'), findsOneWidget);
    expect(find.text('Chief Editor'), findsOneWidget);
    expect(find.text('K Abdul Majeed'), findsOneWidget);
  });

  testWidgets('FormerLeadersView displays multiple positions cleanly in year order', (tester) async {
    tester.view.physicalSize = const Size(420, 900);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          formerLeadersProvider.overrideWith((ref) async => [
                {
                  'id': 10,
                  'name': 'M Salahudeen',
                  'designation': 'General Secretary',
                  'year': '2016-2019',
                  'position': 1,
                  'positions': [
                    {'designation': 'General Secretary', 'year': '2016-2019'},
                    {'designation': 'President', 'year': '2019-2022'},
                  ],
                },
              ]),
        ],
        child: const MaterialApp(home: FormerLeadersScreen()),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.text('M Salahudeen'), findsOneWidget);
    expect(find.textContaining('General Secretary (2016-2019)'), findsOneWidget);
    expect(find.textContaining('President (2019-2022)'), findsOneWidget);

    await tester.tap(find.text('M Salahudeen'));
    await tester.pumpAndSettle();
    expect(find.text('Positions Held'), findsOneWidget);
    expect(find.text('1. General Secretary (2016-2019)'), findsOneWidget);
    expect(find.text('2. President (2019-2022)'), findsOneWidget);
  });

  testWidgets('AdayapakaScreen shows Membership & Adhyapaka Sabdham portal cards and cover gallery without external links', (tester) async {
    tester.view.physicalSize = const Size(480, 1400);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          adayapakaListProvider.overrideWith((ref) async => [
                {
                  'id': 1,
                  'title': 'November 2026 Edition',
                  'created_date': 'Nov 2026',
                  'image_url': '',
                  'file_url': 'https://animazon.in/kpsta/uploads/adayapaka_sabham/file/nov.pdf',
                },
                {
                  'id': 2,
                  'title': 'October 2026 Edition',
                  'created_date': 'Oct 2026',
                  'image_url': '',
                  'file_url': null,
                },
              ]),
        ],
        child: const MaterialApp(home: AdayapakaScreen()),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.text('Membership & Magazine'), findsOneWidget);
    expect(find.text('Membership'), findsOneWidget);
    expect(find.text('Go to Membership'), findsOneWidget);
    expect(find.text('ADHYAPAKA SABDHAM'), findsOneWidget);
    expect(find.text('View Monthly Cover Pages'), findsOneWidget);
    expect(find.text('Download Issues (Where Available)'), findsNothing);
    expect(find.text('Monthly Magazine Cover Pages'), findsNWidgets(2));
    expect(find.text('November 2026 Edition'), findsOneWidget);
    expect(find.text('October 2026 Edition'), findsOneWidget);
    expect(find.text('Nov 2026'), findsOneWidget);
    expect(find.byType(WhatsAppShareButton), findsNWidgets(2));

    await tester.ensureVisible(find.text('View Monthly Cover Pages'));
    await tester.tap(find.text('View Monthly Cover Pages'));
    await tester.pumpAndSettle();

    await tester.scrollUntilVisible(
      find.text('November 2026 Edition'),
      250,
      scrollable: find.byType(Scrollable).first,
    );
    await tester.pumpAndSettle();
    await tester.tap(find.text('November 2026 Edition'));
    await tester.pumpAndSettle();

    expect(find.text('Close'), findsOneWidget);
    expect(find.text('Read Issue PDF'), findsNothing);
  });

  testWidgets('AdayapakaScreen keeps Membership & ADHYAPAKA SABDHAM cards visible when cover archive is empty', (tester) async {
    tester.view.physicalSize = const Size(480, 1400);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          adayapakaListProvider.overrideWith((ref) async => []),
        ],
        child: const MaterialApp(home: AdayapakaScreen()),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.text('Membership'), findsOneWidget);
    expect(find.text('Go to Membership'), findsOneWidget);
    expect(find.text('ADHYAPAKA SABDHAM'), findsOneWidget);
    expect(find.text('View Monthly Cover Pages'), findsOneWidget);
    expect(find.text('Monthly Cover Pages Coming Soon'), findsOneWidget);
  });

  testWidgets('CircularsScreen unifies orders & circulars with Year, Month, and Label filters', (tester) async {
    tester.view.physicalSize = const Size(480, 900);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          circularCategoriesProvider.overrideWith((ref) async => [
                {'id': 1, 'name': 'Census'},
                {'id': 2, 'name': 'Transfer'},
              ]),
          circularListFamilyProvider(const CircularQueryParam()).overrideWith(
            (ref) async => const CircularListResult(
              items: [
                {
                  'id': 1,
                  'title': 'Unified Order Circular',
                  'category_name': 'Census',
                  'date': '2026-06-30',
                }
              ],
              years: [2026, 2025],
            ),
          ),
        ],
        child: const MaterialApp(home: CircularsScreen()),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.text('Orders & Circulars'), findsOneWidget);
    expect(find.text('General Education'), findsNothing);
    expect(find.text('Year'), findsOneWidget);
    expect(find.text('Month'), findsOneWidget);
    expect(find.text('Label'), findsOneWidget);
    expect(find.text('Unified Order Circular'), findsOneWidget);
  });

  testWidgets('OrganizationScreen includes Representations and Notices & Posters tabs', (tester) async {
    tester.view.physicalSize = const Size(800, 900);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          officeBearersProvider.overrideWith((ref) async => {'sections': <String, dynamic>{}}),
        ],
        child: const MaterialApp(home: OrganizationScreen()),
      ),
    );

    await tester.pumpAndSettle();

    expect(find.text('State Bearers'), findsOneWidget);
    expect(find.text('Districts'), findsOneWidget);
    expect(find.text('Former Leaders'), findsOneWidget);
    expect(find.text('Representations'), findsOneWidget);
    expect(find.text('Notices & Posters'), findsOneWidget);
  });

  testWidgets('AppTopBar title and ModernPillTabBar are centered, SearchField clears query, and FlagBackgroundWrapper wraps cleanly', (tester) async {
    tester.view.physicalSize = const Size(760, 900);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    String latestQuery = '';
    final tabController = TabController(length: 3, vsync: const TestVSync());
    addTearDown(tabController.dispose);

    await tester.pumpWidget(
      MaterialApp(
        home: FlagBackgroundWrapper(
          child: Scaffold(
            backgroundColor: Colors.transparent,
            appBar: AppTopBar(
              title: 'KPSTA Organization',
              showBackButton: false,
              bottom: ModernPillTabBar(
                controller: tabController,
                tabs: const [
                  ModernPillTab(label: 'State Bearers', icon: Icons.groups_rounded),
                  ModernPillTab(label: 'Districts', icon: Icons.location_city_rounded),
                  ModernPillTab(label: 'Former Leaders', icon: Icons.history_edu_rounded),
                ],
              ),
            ),
            body: Column(
              children: [
                SearchField(
                  hintText: 'Search order number or subject...',
                  onChanged: (q) => latestQuery = q,
                ),
              ],
            ),
          ),
        ),
      ),
    );

    await tester.pumpAndSettle();

    // AppTopBar title should be horizontally centered around x = 380
    final titleCenterX = tester.getCenter(find.text('KPSTA Organization')).dx;
    expect((titleCenterX - 380.0).abs(), lessThan(2.0));

    // Pill group outer bounds (from first AnimatedContainer pill to last) should be centered around x = 380
    final firstPill = find.ancestor(
      of: find.text('State Bearers'),
      matching: find.byType(AnimatedContainer),
    );
    final lastPill = find.ancestor(
      of: find.text('Former Leaders'),
      matching: find.byType(AnimatedContainer),
    );
    final firstLeft = tester.getTopLeft(firstPill).dx;
    final lastRight = tester.getTopRight(lastPill).dx;
    final pillsGroupCenter = (firstLeft + lastRight) / 2;
    expect((pillsGroupCenter - 380.0).abs(), lessThan(2.0));

    // SearchField input & clear button behavior
    await tester.enterText(find.byType(TextField), 'Transfer');
    await tester.pumpAndSettle();
    expect(latestQuery, 'Transfer');
    expect(find.byIcon(Icons.close_rounded), findsOneWidget);

    await tester.tap(find.byIcon(Icons.close_rounded));
    await tester.pumpAndSettle();
    expect(latestQuery, '');
  });

  testWidgets('MoreMenuScreen and NewsTickerBar match updated specifications', (tester) async {
    tester.view.physicalSize = const Size(800, 3000);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    // 1. Verify NewsTickerBar renders without errors with speed property
    await tester.pumpWidget(
      const MaterialApp(
        home: Scaffold(
          body: NewsTickerBar(
            items: ['Headline 1', 'Headline 2'],
            speed: 80.0,
          ),
        ),
      ),
    );
    await tester.pump();
    expect(find.text('KPSTA NEWS'), findsOneWidget);

    // 2. Verify MoreMenuScreen items
    await tester.pumpWidget(
      const ProviderScope(
        child: MaterialApp(
          home: MoreMenuScreen(),
        ),
      ),
    );
    await tester.pumpAndSettle();

    expect(find.text('OFFICIAL PORTALS'), findsOneWidget);
    expect(find.text('Quick Department Links'), findsOneWidget);
    expect(find.text('Official Exam Results'), findsNothing);
    expect(find.text('KPSTA Teachers Welfare & Donation'), findsNothing);
    expect(find.text('Contact Us'), findsOneWidget);
    expect(find.text('Editorial Board'), findsOneWidget);
    expect(find.text('KPSTA History'), findsOneWidget);
    expect(find.text('Admin Login'), findsAtLeastNWidgets(1));
  });

  testWidgets('HistoryScreen displays full KPSTA history eras, font controls, chapter index sheet, and WhatsApp share', (tester) async {
    tester.view.physicalSize = const Size(800, 1800);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);

    await tester.pumpWidget(
      const MaterialApp(
        home: HistoryScreen(),
      ),
    );
    await tester.pumpAndSettle();

    expect(find.text('History of KPSTA'), findsOneWidget);
    expect(find.text('അദ്ധ്യാപക സംഘടനചരിത്രവും കെ.പി.എസ്.ടി.എ. യുടെ ആവിർഭാവവും'), findsOneWidget);
    expect(find.text('1817 – 1943 · പ്രാരംഭ സമരങ്ങൾ'), findsOneWidget);
    expect(find.text('PSTA · തിരുകൊച്ചി'), findsOneWidget);
    expect(find.text('GSTU · ആഗസ്റ്റ് 14'), findsOneWidget);
    expect(find.textContaining('1991 അഗസ്റ്റ് 14 ന് ലയിച്ച് ജി.എസ്.ടി.യു. (GSTU)'), findsOneWidget);
    expect(find.byType(WhatsAppShareButton), findsAtLeastNWidgets(2));

    // Verify font size toggle A+
    await tester.tap(find.text('A+'));
    await tester.pump();

    // Verify Chapters bottom sheet opens cleanly with chapters
    await tester.tap(find.text('Chapters (22)'));
    await tester.pumpAndSettle();
    expect(find.text('അദ്ധ്യായ സൂചിക · Chapters'), findsOneWidget);
    expect(find.text('കെ.പി.എസ്.ടി.എ. KPSTA'), findsWidgets);
  });
}

