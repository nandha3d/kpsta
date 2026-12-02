import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kpsta_app/core/widgets/app_top_bar.dart';
import 'package:kpsta_app/features/public/circulars/presentation/circulars_screen.dart';
import 'package:kpsta_app/features/public/downloads/presentation/downloads_screen.dart';
import 'package:kpsta_app/features/public/home/presentation/home_screen.dart';
import 'package:kpsta_app/features/public/news/presentation/news_screen.dart';
import 'package:kpsta_app/features/public/organization/presentation/editorial_board_screen.dart';
import 'package:kpsta_app/features/public/organization/presentation/history_screen.dart';
import 'package:kpsta_app/features/public/organization/presentation/organization_screen.dart';
import 'package:kpsta_app/features/public/services/presentation/adayapaka_screen.dart';
import 'package:kpsta_app/features/public/services/presentation/services_screen.dart';
import 'package:kpsta_app/router/app_router.dart';

void main() {
  testWidgets(
    'All pages pop one level back per back press down to Home, and Home back press leaves app',
    (tester) async {
      tester.view.physicalSize = const Size(500, 1000);
      tester.view.devicePixelRatio = 1.0;
      addTearDown(tester.view.resetPhysicalSize);

      final container = ProviderContainer(
        overrides: [
          homeDataProvider.overrideWith((ref) async => {
                'sliders': [],
                'flash_news': [],
                'latest_news': [],
                'circulars': [],
                'office_bearers': [],
                'reaction_gallery': [],
                'gallery_highlights': [],
                'services': [],
                'reaction_popup': {'enabled': false},
              }),
          downloadCategoriesFamilyProvider('forms').overrideWith((ref) async => [
                {'id': 1, 'name': 'For New Appointment'},
              ]),
          downloadCategoriesFamilyProvider('academic_corner')
              .overrideWith((ref) async => [
                    {'id': 2, 'name': 'Academic Calendar'},
                  ]),
          downloadCategoriesFamilyProvider('melakal')
              .overrideWith((ref) async => []),
          downloadListFamilyProvider(
            const DownloadQueryParam(
                type: 'forms', search: '', categoryId: '1'),
          ).overrideWith((ref) async => [
                {
                  'id': 10,
                  'title': 'Appointment Form PDF',
                  'category_name': 'For New Appointment',
                }
              ]),
          downloadListFamilyProvider(
            const DownloadQueryParam(type: 'softwares', search: ''),
          ).overrideWith((ref) async => []),
          downloadListFamilyProvider(
            const DownloadQueryParam(type: 'memorandums', search: ''),
          ).overrideWith((ref) async => []),
          downloadListFamilyProvider(
            const DownloadQueryParam(type: 'notice_poster', search: ''),
          ).overrideWith((ref) async => []),
          officeBearersProvider.overrideWith((ref) async => <String, dynamic>{
                'sections': <String, dynamic>{},
              }),
          circularCategoriesProvider.overrideWith((ref) async => []),
          circularListFamilyProvider(const CircularQueryParam()).overrideWith(
            (ref) async => const CircularListResult(items: [], years: [2026]),
          ),
          servicesListProvider.overrideWith((ref) async => []),
          newsListFamilyProvider('').overrideWith((ref) async => []),
          adayapakaListProvider.overrideWith((ref) async => []),
          editorialBoardProvider.overrideWith((ref) async => [
                {
                  'id': 1,
                  'name': 'Chief Editor',
                  'designation': 'Chief Editor',
                }
              ]),
        ],
      );
      addTearDown(container.dispose);

      final router = container.read(routerProvider);

      await tester.pumpWidget(
        UncontrolledProviderScope(
          container: container,
          child: MaterialApp.router(
            routerConfig: router,
          ),
        ),
      );

      await tester.pumpAndSettle();

      // Starts at /home
      expect(find.text('Chronicle of KPSTA'), findsOneWidget);
      expect(find.text('Website Directory'), findsOneWidget);

      // Expand Website Directory and tap Forms (was context.go, now context.push)
      await tester.ensureVisible(find.text('Website Directory'));
      await tester.tap(find.text('Website Directory'));
      await tester.pumpAndSettle();
      await tester.ensureVisible(find.text('Forms'));
      await tester.tap(find.text('Forms'));
      await tester.pumpAndSettle();

      // 1 level deep: Forms Category Hub
      expect(find.text('Select Category'), findsOneWidget);
      expect(find.text('For New Appointment'), findsOneWidget);
      // AppTopBar shows back arrow because Forms was pushed onto stack
      expect(
        find.descendant(
          of: find.byType(AppTopBar),
          matching: find.byIcon(Icons.arrow_back_ios_new),
        ),
        findsOneWidget,
      );

      // 2 levels deep: tap For New Appointment category
      await tester.tap(find.text('For New Appointment'));
      await tester.pumpAndSettle();
      expect(find.text('Appointment Form PDF'), findsOneWidget);

      // Back press #1 -> back to Select Category (still on Forms!)
      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('Select Category'), findsOneWidget);
      expect(find.text('For New Appointment'), findsOneWidget);

      // Back press #2 -> back to /home
      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('Chronicle of KPSTA'), findsOneWidget);

      // Test bottom nav chain: Home -> Organization -> Downloads -> More -> Back x3 -> Home
      await tester.tap(find.text('Organization'));
      await tester.pumpAndSettle();
      expect(find.text('KPSTA Organization'), findsOneWidget);

      await tester.tap(find.text('Downloads'));
      await tester.pumpAndSettle();
      expect(find.text('Downloads & Resources'), findsOneWidget);

      await tester.tap(find.text('More'));
      await tester.pumpAndSettle();
      expect(find.text('KPSTA Navigation & Menus'), findsOneWidget);

      // Push KPSTA History from More -> HistoryScreen -> Back -> More
      await tester.scrollUntilVisible(
        find.text('KPSTA History'),
        150,
        scrollable: find.byType(Scrollable).first,
      );
      await tester.tap(find.text('KPSTA History'));
      await tester.pumpAndSettle();
      expect(find.byType(HistoryScreen), findsOneWidget);

      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('KPSTA Navigation & Menus'), findsOneWidget);

      // Push Editorial Board from More (scroll safely above floating bottom nav bar)
      await tester.scrollUntilVisible(
        find.text('Editorial Board'),
        300,
        scrollable: find.byType(Scrollable).first,
      );
      await tester.drag(find.byType(Scrollable).first, const Offset(0, -180));
      await tester.pumpAndSettle();
      await tester.tap(find.text('Editorial Board'));
      await tester.pumpAndSettle();
      expect(find.byType(EditorialBoardScreen), findsOneWidget);

      // Back from Editorial Board -> More
      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('KPSTA Navigation & Menus'), findsOneWidget);

      // Back from More -> Downloads
      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('Downloads & Resources'), findsOneWidget);

      // Back from Downloads -> Organization
      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('KPSTA Organization'), findsOneWidget);

      // Back from Organization -> Home
      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('Chronicle of KPSTA'), findsOneWidget);

      // Back at Home: route delegate returns false (tells Android to leave application)
      final handledAtHome = await router.routerDelegate.popRoute();
      expect(handledAtHome, isFalse);
    },
  );

  testWidgets(
    'Shell route navigated via Footer from a root route pushes cleanly on top and backs out one level at a time',
    (tester) async {
      tester.view.physicalSize = const Size(500, 1000);
      tester.view.devicePixelRatio = 1.0;
      addTearDown(tester.view.resetPhysicalSize);

      final container = ProviderContainer(
        overrides: [
          homeDataProvider.overrideWith((ref) async => {
                'sliders': [],
                'flash_news': [],
                'latest_news': [],
                'circulars': [],
                'office_bearers': [],
                'reaction_gallery': [],
                'gallery_highlights': [],
                'services': [],
                'reaction_popup': {'enabled': false},
              }),
          downloadCategoriesFamilyProvider('forms').overrideWith((ref) async => [
                {'id': 1, 'name': 'For New Appointment'},
              ]),
          downloadListFamilyProvider(
            const DownloadQueryParam(type: 'softwares', search: ''),
          ).overrideWith((ref) async => []),
          editorialBoardProvider.overrideWith((ref) async => [
                {
                  'id': 1,
                  'name': 'Chief Editor',
                  'designation': 'Chief Editor',
                }
              ]),
        ],
      );
      addTearDown(container.dispose);

      final router = container.read(routerProvider);

      await tester.pumpWidget(
        UncontrolledProviderScope(
          container: container,
          child: MaterialApp.router(routerConfig: router),
        ),
      );
      await tester.pumpAndSettle();

      // Push /editorial-board (root route outside ShellRoute)
      router.push('/editorial-board');
      await tester.pumpAndSettle();
      expect(find.byType(EditorialBoardScreen), findsOneWidget);

      // Tap Official Forms link in Footer -> must appear visible on screen AND back pops to EditorialBoardScreen!
      await tester.scrollUntilVisible(
        find.text('Official Forms'),
        300,
        scrollable: find.byType(Scrollable).first,
      );
      await tester.tap(find.text('Official Forms'));
      await tester.pumpAndSettle();
      expect(find.text('Select Category'), findsOneWidget);

      // Back press returns to EditorialBoardScreen, then back returns to Home!
      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.byType(EditorialBoardScreen), findsOneWidget);

      await tester.binding.handlePopRoute();
      await tester.pumpAndSettle();
      expect(find.text('Chronicle of KPSTA'), findsOneWidget);
    },
  );
}
