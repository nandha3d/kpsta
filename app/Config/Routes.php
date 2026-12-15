<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Translated from the CodeIgniter 3 route table. Three CI3 behaviours are
 * preserved deliberately:
 *
 *  - CI3's ':any' matches a single segment, so it becomes '(:segment)' here.
 *    CI4's own '(:any)' means '.*' and would swallow following segments.
 *  - CI3's '?(:num)?' optional segment has no CI4 equivalent, so each one is
 *    written out as both the present and absent form.
 *  - Where the CI3 target did not reference a capture with $1, the value is
 *    not passed to the method; those controllers read it back off the URI.
 *    Declaration order is preserved, because first match wins in both.
 *
 * add() is used rather than get()/post() so every route stays verb-agnostic,
 * matching CI3.
 */

$routes->add('/', 'Home::index');

$routes->add('index', 'Home::index');
$routes->add('site_visitors', 'Home::siteVisitors');
$routes->add('contact', 'Contact::index');
$routes->add('Contact', 'Contact::index');
$routes->add('Contact/index', 'Contact::index');
$routes->add('contact/index', 'Contact::index');
$routes->add('service_corner', 'Home::service_corner');
$routes->add('service-corner', 'Home::service_corner');
$routes->add('Home/service_corner', 'Home::service_corner');
$routes->add('service_corner_details', 'Home::service_corner_details');
$routes->add('service_corner_details/(:num)', 'Home::service_corner_details/$1');
$routes->add('service-corner-details', 'Home::service_corner_details');
$routes->add('service-corner-details/(:num)', 'Home::service_corner_details/$1');
$routes->add('Home/service_corner_details', 'Home::service_corner_details');
$routes->add('Home/service_corner_details/(:num)', 'Home::service_corner_details/$1');
$routes->add('memorandums', 'Download::download');
$routes->add('memorandums/(:num)', 'Download::download');
$routes->add('Home/memorandums', 'Download::download');
$routes->add('Home/memorandums/(:num)', 'Download::download');
$routes->add('membership-magazine', 'Home::membership_magazine');
$routes->add('membership_magazine', 'Home::membership_magazine');
$routes->add('Home/membership_magazine', 'Home::membership_magazine');
$routes->add('MembershipMagazine', 'MembershipMagazine::index');
$routes->add('MembershipMagazine/index', 'MembershipMagazine::index');
$routes->add('membership-and-magazine', 'Home::membership_magazine');
$routes->add('order-circular', 'OrderCircular::index');
$routes->add('order-circular/(:segment)', 'OrderCircular::index');
$routes->add('order-circular/(:segment)/(:num)', 'OrderCircular::index');
$routes->add('melakal', 'Download::forms');
$routes->add('melakal/(:num)', 'Download::forms');
$routes->add('download/forms', 'Download::forms');
$routes->add('download/forms/(:num)', 'Download::forms');
$routes->add('download/act_rules', 'Download::download');
$routes->add('download/act_rules/(:num)', 'Download::download');
$routes->add('download/softwares', 'Download::download');
$routes->add('download/softwares/(:num)', 'Download::download');
$routes->add('download/fonts', 'Download::download');
$routes->add('download/fonts/(:num)', 'Download::download');
$routes->add('download/academic_corner', 'Download::forms');
$routes->add('download/academic_corner/(:num)', 'Download::forms');
$routes->add('notice_poster', 'Download::download');
$routes->add('notice_poster/(:num)', 'Download::download');
$routes->add('official_outlook', 'Download::download');
$routes->add('official_outlook/(:num)', 'Download::download');
$routes->add('former-leaders', 'Home::former_leaders');
$routes->add('former_leaders', 'Home::former_leaders');
$routes->add('Home/former_leaders', 'Home::former_leaders');
$routes->add('history', 'Home::history');
$routes->add('History', 'Home::history');
$routes->add('Home/history', 'Home::history');
$routes->add('office_bearer', 'OfficeBearer::index');
$routes->add('OfficeBearer', 'OfficeBearer::index');
$routes->add('OfficeBearer/index', 'OfficeBearer::index');
$routes->add('office_bearer/index', 'OfficeBearer::index');
$routes->add('adayapaka_sabham', 'AdayapakaSabham::index');
$routes->add('AdayapakaSabham', 'AdayapakaSabham::index');
$routes->add('gallery', 'Gallery::index');
$routes->add('Gallery', 'Gallery::index');
$routes->add('reaction-gallery', 'Gallery::reactionGallery');
$routes->add('reaction_gallery', 'Gallery::reactionGallery');
$routes->add('Gallery/reactionGallery', 'Gallery::reactionGallery');
$routes->add('gallery/singleAlbum/(:segment)', 'Gallery::singleAlbum/$1');
$routes->add('Gallery/singleAlbum/(:segment)', 'Gallery::singleAlbum/$1');
$routes->add('gallery/(:segment)', 'Gallery::singleAlbum/$1');
$routes->add('Gallery/(:segment)', 'Gallery::singleAlbum/$1');
$routes->add('news', 'News::index');
$routes->add('News', 'News::index');
$routes->add('news/view/(:num)', 'News::view/$1');
$routes->add('News/view/(:num)', 'News::view/$1');
$routes->add('news/(:num)', 'News::index');
$routes->add('district', 'District::index');
$routes->add('District', 'District::index');
$routes->add('District/index', 'District::index');
$routes->add('district/index', 'District::index');
$routes->add('quicklink', 'Quicklink::index');
$routes->add('Quicklink', 'Quicklink::index');
$routes->add('Quicklink/index', 'Quicklink::index');
$routes->add('quicklink/index', 'Quicklink::index');
$routes->add('online-links', 'Quicklink::index');
$routes->add('online_links', 'Quicklink::index');
$routes->add('results', 'Results::index');
$routes->add('Results', 'Results::index');
$routes->add('privacy-policy', 'Privacy::index');
$routes->add('admin', 'Admin\Authentication::login');
$routes->add('admin/login', 'Admin\Authentication::login');
$routes->add('admin/logout', 'Admin\Authentication::logout');
$routes->add('admin/home', 'Admin\Home::index');
$routes->add('admin/dashboard', 'Admin\Home::index');
$routes->add('admin/change_password', 'Admin\Home::changePassword');
$routes->add('admin/flashnews/save', 'Admin\Home::flashNewsSave');
$routes->add('admin/aauth/users', 'Admin\AauthUsers::index');
$routes->add('admin/aauthusers', 'Admin\AauthUsers::index');
$routes->add('admin/aauthusers/add', 'Admin\AauthUsers::add');
$routes->add('admin/aauthusers/edit', 'Admin\AauthUsers::edit');
$routes->add('admin/aauthusers/update', 'Admin\AauthUsers::update');
$routes->add('admin/aauth/aauthusers/add', 'Admin\AauthUsers::add');
$routes->add('admin/aauth/aauthusers/edit', 'Admin\AauthUsers::edit');
$routes->add('admin/aauth/aauthusers/update', 'Admin\AauthUsers::update');
$routes->add('admin/aauth/add', 'Admin\AauthUsers::add');
$routes->add('admin/aauth/create', 'Admin\AauthUsers::add');
$routes->add('admin/aauth/edit', 'Admin\AauthUsers::edit');
$routes->add('admin/aauth/update', 'Admin\AauthUsers::update');
$routes->add('admin/aauth/group', 'Admin\AauthGroup::index');
$routes->add('admin/aauth/group/add', 'Admin\AauthGroup::add');
$routes->add('admin/aauth/group/edit', 'Admin\AauthGroup::edit');
$routes->add('admin/aauth/group/edit/(:num)', 'Admin\AauthGroup::edit/$1');
$routes->add('admin/aauth/group/update', 'Admin\AauthGroup::update');
$routes->add('admin/aauth/group/update/(:num)', 'Admin\AauthGroup::update/$1');
$routes->add('admin/aauth/group/search', 'Admin\AauthGroup::search');
$routes->add('admin/aauth/group/search/(:num)', 'Admin\AauthGroup::search/$1');
$routes->add('admin/aauth/group/delete', 'Admin\AauthGroup::delete');
$routes->add('admin/aauth/group/delete/(:num)', 'Admin\AauthGroup::delete/$1');
$routes->add('admin/aauth/group/publish', 'Admin\AauthGroup::publish');
$routes->add('admin/group/add', 'Admin\AauthGroup::add');
$routes->add('admin/group/edit', 'Admin\AauthGroup::edit');
$routes->add('admin/group/edit/(:num)', 'Admin\AauthGroup::edit/$1');
$routes->add('admin/group/update', 'Admin\AauthGroup::update');
$routes->add('admin/group/update/(:num)', 'Admin\AauthGroup::update/$1');
$routes->add('admin/group/delete/(:num)', 'Admin\AauthGroup::delete/$1');
$routes->add('admin/aauth/group_to_menu', 'Admin\AauthGroupToMenu::index');
$routes->add('admin/aauth/group_to_menu/add', 'Admin\AauthGroupToMenu::add');
$routes->add('admin/aauth/group_to_menu/menu', 'Admin\AauthGroupToMenu::menu');
$routes->add('admin/news/add', 'Admin\News::add');
$routes->add('admin/news/edit', 'Admin\News::edit');
$routes->add('admin/news/edit/(:num)', 'Admin\News::edit');
$routes->add('admin/news/update', 'Admin\News::update');
$routes->add('admin/news/update/(:num)', 'Admin\News::update');
$routes->add('admin/news/delete', 'Admin\News::delete');
$routes->add('admin/news/delete/(:num)', 'Admin\News::delete');
$routes->add('admin/news/batch_delete', 'Admin\News::batchDelete');
$routes->add('admin/news/publish', 'Admin\News::publish');
$routes->add('admin/news/search', 'Admin\News::search');
$routes->add('admin/news/search/(:num)', 'Admin\News::search');
$routes->add('admin/news', 'Admin\News::index');
$routes->add('admin/news/(:num)', 'Admin\News::index');
$routes->add('admin/order-circular', 'Admin\OrderCircular::index');
$routes->add('admin/order_circular', 'Admin\OrderCircular::index');
$routes->add('admin/order_circular/(:any)', 'Admin\OrderCircular::$1');
$routes->add('admin/order-circular/category', 'Admin\OrderCircular::category');
$routes->add('admin/order-circular/category/add', 'Admin\OrderCircular::categoryAdd');
$routes->add('admin/order-circular/category/edit', 'Admin\OrderCircular::categoryEdit');
$routes->add('admin/order-circular/category/edit/(:num)', 'Admin\OrderCircular::categoryEdit');
$routes->add('admin/order-circular/category/update', 'Admin\OrderCircular::categoryUpdate');
$routes->add('admin/order-circular/category/update/(:num)', 'Admin\OrderCircular::categoryUpdate');
$routes->add('admin/order-circular/(:segment)/add', 'Admin\OrderCircular::add');
$routes->add('admin/order-circular/(:segment)/fileupload', 'Admin\OrderCircular::fileUpload');
$routes->add('admin/order-circular/(:segment)/fileremove', 'Admin\OrderCircular::fileRemove');
$routes->add('admin/order-circular/(:segment)/search', 'Admin\OrderCircular::search');
$routes->add('admin/order-circular/(:segment)/search/(:num)', 'Admin\OrderCircular::search');
$routes->add('admin/order-circular/(:segment)', 'Admin\OrderCircular::index');
$routes->add('admin/order-circular/(:segment)/(:num)', 'Admin\OrderCircular::index');
$routes->add('admin/order-circular/(:segment)/publish', 'Admin\OrderCircular::publish');
$routes->add('admin/order-circular/(:segment)/publish/(:num)', 'Admin\OrderCircular::publish');
$routes->add('admin/order-circular/(:segment)/edit', 'Admin\OrderCircular::edit');
$routes->add('admin/order-circular/(:segment)/edit/(:num)', 'Admin\OrderCircular::edit');
$routes->add('admin/order-circular/(:segment)/update', 'Admin\OrderCircular::update');
$routes->add('admin/order-circular/(:segment)/update/(:num)', 'Admin\OrderCircular::update');
$routes->add('admin/order-circular/(:segment)/delete', 'Admin\OrderCircular::delete');
$routes->add('admin/order-circular/(:segment)/delete/(:num)', 'Admin\OrderCircular::delete');
$routes->add('admin/order-circular/(:segment)/batch_delete', 'Admin\OrderCircular::batchDelete');
$routes->add('admin/gallery', 'Admin\Gallery::index');
$routes->add('admin/gallery/add', 'Admin\Gallery::add');
$routes->add('admin/gallery/edit', 'Admin\Gallery::edit');
$routes->add('admin/gallery/edit/(:num)', 'Admin\Gallery::edit');
$routes->add('admin/gallery/update', 'Admin\Gallery::update');
$routes->add('admin/gallery/update/(:num)', 'Admin\Gallery::update');
$routes->add('admin/gallery/(:segment)', 'Admin\Gallery::singleGallery');
$routes->add('admin/gallery/upload', 'Admin\Gallery::singleGalleryUpload');
$routes->add('admin/gallery/(:segment)/upload', 'Admin\Gallery::singleGalleryUpload');
$routes->add('admin/gallery/makecover', 'Admin\Gallery::makeAlbumCover');
$routes->add('admin/gallery/makecover/(:num)', 'Admin\Gallery::makeAlbumCover');
$routes->add('admin/gallery/(:segment)/makecover', 'Admin\Gallery::makeAlbumCover');
$routes->add('admin/gallery/(:segment)/makecover/(:num)', 'Admin\Gallery::makeAlbumCover');
$routes->add('admin/gallery/(:segment)/edit', 'Admin\Gallery::imageEdit');
$routes->add('admin/gallery/(:segment)/edit/(:num)', 'Admin\Gallery::imageEdit');
$routes->add('admin/gallery/(:segment)/update', 'Admin\Gallery::imageUpdate');
$routes->add('admin/gallery/(:segment)/update/(:num)', 'Admin\Gallery::imageUpdate');
$routes->add('admin/gallery/delete', 'Admin\Gallery::delete');
$routes->add('admin/gallery/delete/(:num)', 'Admin\Gallery::delete/$1');
$routes->add('admin/gallery/(:segment)/delete', 'Admin\Gallery::imageDelete');
$routes->add('admin/gallery/(:segment)/delete/(:num)', 'Admin\Gallery::imageDelete');
$routes->add('admin/adayapaka_sabham', 'Admin\AdayapakaSabham::index');
$routes->add('admin/adayapaka_sabham/(:num)', 'Admin\AdayapakaSabham::index');
$routes->add('admin/adayapaka_sabham/add', 'Admin\AdayapakaSabham::add');
$routes->add('admin/adayapaka_sabham/edit', 'Admin\AdayapakaSabham::edit');
$routes->add('admin/adayapaka_sabham/edit/(:num)', 'Admin\AdayapakaSabham::edit');
$routes->add('admin/adayapaka_sabham/update', 'Admin\AdayapakaSabham::update');
$routes->add('admin/adayapaka_sabham/update/(:num)', 'Admin\AdayapakaSabham::update');
$routes->add('admin/adayapaka_sabham/publish', 'Admin\AdayapakaSabham::publish');
$routes->add('admin/adayapaka_sabham/publish/(:num)', 'Admin\AdayapakaSabham::publish');
$routes->add('admin/adayapaka_sabham/delete', 'Admin\AdayapakaSabham::delete');
$routes->add('admin/adayapaka_sabham/delete/(:num)', 'Admin\AdayapakaSabham::delete');
$routes->add('admin/adayapaka_sabham/batch_delete', 'Admin\AdayapakaSabham::batchDelete');
$routes->add('admin/editorial_board', 'Admin\EditorialBoard::index');
$routes->add('admin/editorial_board/(:num)', 'Admin\EditorialBoard::index');
$routes->add('admin/editorial_board/add', 'Admin\EditorialBoard::add');
$routes->add('admin/editorial_board/edit', 'Admin\EditorialBoard::edit');
$routes->add('admin/editorial_board/edit/(:num)', 'Admin\EditorialBoard::edit/$1');
$routes->add('admin/editorial_board/update', 'Admin\EditorialBoard::update');
$routes->add('admin/editorial_board/update/(:num)', 'Admin\EditorialBoard::update/$1');
$routes->add('admin/editorial_board/publish', 'Admin\EditorialBoard::publish');
$routes->add('admin/editorial_board/publish/(:num)', 'Admin\EditorialBoard::publish/$1');
$routes->add('admin/editorial_board/delete', 'Admin\EditorialBoard::delete');
$routes->add('admin/editorial_board/delete/(:num)', 'Admin\EditorialBoard::delete/$1');
$routes->add('admin/editorial_board/batch_delete', 'Admin\EditorialBoard::batchDelete');
$routes->add('admin/download/category', 'Admin\Download::category');
$routes->add('admin/download/category/add', 'Admin\Download::categoryAdd');
$routes->add('admin/download/category/edit', 'Admin\Download::categoryEdit');
$routes->add('admin/download/category/edit/(:num)', 'Admin\Download::categoryEdit');
$routes->add('admin/download/category/update', 'Admin\Download::categoryUpdate');
$routes->add('admin/download/category/update/(:num)', 'Admin\Download::categoryUpdate');
$routes->add('admin/download/add', 'Admin\Download::add');
$routes->add('admin/download/(:segment)/add', 'Admin\Download::add');
$routes->add('admin/download/fileupload', 'Admin\Download::fileUpload');
$routes->add('admin/download/(:segment)/fileupload', 'Admin\Download::fileUpload');
$routes->add('admin/download/fileremove', 'Admin\Download::fileRemove');
$routes->add('admin/download/(:segment)/fileremove', 'Admin\Download::fileRemove');
$routes->add('admin/download', 'Admin\Download::index');
$routes->add('admin/download/(:num)', 'Admin\Download::index');
$routes->add('admin/download/(:segment)', 'Admin\Download::index');
$routes->add('admin/download/(:segment)/(:num)', 'Admin\Download::index');
$routes->add('admin/download/publish', 'Admin\Download::publish');
$routes->add('admin/download/publish/(:num)', 'Admin\Download::publish');
$routes->add('admin/download/(:segment)/publish', 'Admin\Download::publish');
$routes->add('admin/download/(:segment)/publish/(:num)', 'Admin\Download::publish');
$routes->add('admin/download/edit', 'Admin\Download::edit');
$routes->add('admin/download/edit/(:num)', 'Admin\Download::edit');
$routes->add('admin/download/(:segment)/edit', 'Admin\Download::edit');
$routes->add('admin/download/(:segment)/edit/(:num)', 'Admin\Download::edit');
$routes->add('admin/download/update', 'Admin\Download::update');
$routes->add('admin/download/update/(:num)', 'Admin\Download::update');
$routes->add('admin/download/(:segment)/update', 'Admin\Download::update');
$routes->add('admin/download/(:segment)/update/(:num)', 'Admin\Download::update');
$routes->add('admin/download/delete', 'Admin\Download::delete');
$routes->add('admin/download/delete/(:num)', 'Admin\Download::delete');
$routes->add('admin/download/(:segment)/delete', 'Admin\Download::delete');
$routes->add('admin/download/(:segment)/delete/(:num)', 'Admin\Download::delete');
$routes->add('admin/download/batch_delete', 'Admin\Download::batchDelete');
$routes->add('admin/download/(:segment)/batch_delete', 'Admin\Download::batchDelete');
$routes->add('admin/notice_poster/add', 'Admin\Download::add');
$routes->add('admin/notice_poster/fileupload', 'Admin\Download::fileUpload');
$routes->add('admin/notice_poster/fileremove', 'Admin\Download::fileRemove');
$routes->add('admin/notice_poster', 'Admin\Download::index');
$routes->add('admin/notice_poster/(:num)', 'Admin\Download::index');
$routes->add('admin/notice_poster/publish', 'Admin\Download::publish');
$routes->add('admin/notice_poster/publish/(:num)', 'Admin\Download::publish');
$routes->add('admin/notice_poster/edit', 'Admin\Download::edit');
$routes->add('admin/notice_poster/edit/(:num)', 'Admin\Download::edit');
$routes->add('admin/notice_poster/update', 'Admin\Download::update');
$routes->add('admin/notice_poster/update/(:num)', 'Admin\Download::update');
$routes->add('admin/notice_poster/delete', 'Admin\Download::delete');
$routes->add('admin/notice_poster/delete/(:num)', 'Admin\Download::delete');
$routes->add('admin/notice_poster/batch_delete', 'Admin\Download::batchDelete');
$routes->add('admin/melakal', 'Admin\Download::index');
$routes->add('admin/melakal/category', 'Admin\Download::category');
$routes->add('admin/melakal/category/add', 'Admin\Download::categoryAdd');
$routes->add('admin/melakal/category/edit', 'Admin\Download::categoryEdit');
$routes->add('admin/melakal/category/edit/(:num)', 'Admin\Download::categoryEdit');
$routes->add('admin/melakal/category/update', 'Admin\Download::categoryUpdate');
$routes->add('admin/melakal/category/update/(:num)', 'Admin\Download::categoryUpdate');
$routes->add('admin/melakal/add', 'Admin\Download::add');
$routes->add('admin/melakal/fileupload', 'Admin\Download::fileUpload');
$routes->add('admin/melakal/fileremove', 'Admin\Download::fileRemove');
$routes->add('admin/melakal/(:num)', 'Admin\Download::index');
$routes->add('admin/melakal/publish', 'Admin\Download::publish');
$routes->add('admin/melakal/publish/(:num)', 'Admin\Download::publish');
$routes->add('admin/melakal/edit', 'Admin\Download::edit');
$routes->add('admin/melakal/edit/(:num)', 'Admin\Download::edit');
$routes->add('admin/melakal/update', 'Admin\Download::update');
$routes->add('admin/melakal/update/(:num)', 'Admin\Download::update');
$routes->add('admin/melakal/delete', 'Admin\Download::delete');
$routes->add('admin/melakal/delete/(:num)', 'Admin\Download::delete');
$routes->add('admin/melakal/batch_delete', 'Admin\Download::batchDelete');
$routes->add('admin/memorandums/add', 'Admin\Download::add');
$routes->add('admin/memorandums/fileupload', 'Admin\Download::fileUpload');
$routes->add('admin/memorandums/fileremove', 'Admin\Download::fileRemove');
$routes->add('admin/memorandums', 'Admin\Download::index');
$routes->add('admin/memorandums/(:num)', 'Admin\Download::index');
$routes->add('admin/memorandums/publish', 'Admin\Download::publish');
$routes->add('admin/memorandums/publish/(:num)', 'Admin\Download::publish');
$routes->add('admin/memorandums/edit', 'Admin\Download::edit');
$routes->add('admin/memorandums/edit/(:num)', 'Admin\Download::edit');
$routes->add('admin/memorandums/update', 'Admin\Download::update');
$routes->add('admin/memorandums/update/(:num)', 'Admin\Download::update');
$routes->add('admin/memorandums/delete', 'Admin\Download::delete');
$routes->add('admin/memorandums/delete/(:num)', 'Admin\Download::delete');
$routes->add('admin/memorandums/batch_delete', 'Admin\Download::batchDelete');
$routes->add('admin/official_outlook/add', 'Admin\Download::add');
$routes->add('admin/official_outlook/fileupload', 'Admin\Download::fileUpload');
$routes->add('admin/official_outlook/fileremove', 'Admin\Download::fileRemove');
$routes->add('admin/official_outlook', 'Admin\Download::index');
$routes->add('admin/official_outlook/(:num)', 'Admin\Download::index');
$routes->add('admin/official_outlook/publish', 'Admin\Download::publish');
$routes->add('admin/official_outlook/publish/(:num)', 'Admin\Download::publish');
$routes->add('admin/official_outlook/edit', 'Admin\Download::edit');
$routes->add('admin/official_outlook/edit/(:num)', 'Admin\Download::edit');
$routes->add('admin/official_outlook/update', 'Admin\Download::update');
$routes->add('admin/official_outlook/update/(:num)', 'Admin\Download::update');
$routes->add('admin/official_outlook/delete', 'Admin\Download::delete');
$routes->add('admin/official_outlook/delete/(:num)', 'Admin\Download::delete');
$routes->add('admin/quicklink', 'Admin\Quicklink::index');
$routes->add('admin/quicklink/add', 'Admin\Quicklink::add');
$routes->add('admin/quicklink/edit', 'Admin\Quicklink::edit');
$routes->add('admin/quicklink/edit/(:num)', 'Admin\Quicklink::edit');
$routes->add('admin/quicklink/update', 'Admin\Quicklink::update');
$routes->add('admin/quicklink/update/(:num)', 'Admin\Quicklink::update');
$routes->add('admin/quicklink/publish', 'Admin\Quicklink::publish');
$routes->add('admin/quicklink/publish/(:num)', 'Admin\Quicklink::publish/$1');
$routes->add('admin/quicklink/delete', 'Admin\Quicklink::delete');
$routes->add('admin/quicklink/delete/(:num)', 'Admin\Quicklink::delete');
$routes->add('admin/result_link', 'Admin\ResultLink::index');
$routes->add('admin/result_link/add', 'Admin\ResultLink::add');
$routes->add('admin/result_link/edit', 'Admin\ResultLink::edit');
$routes->add('admin/result_link/edit/(:num)', 'Admin\ResultLink::edit');
$routes->add('admin/result_link/update', 'Admin\ResultLink::update');
$routes->add('admin/result_link/update/(:num)', 'Admin\ResultLink::update');
$routes->add('admin/result_link/publish', 'Admin\ResultLink::publish');
$routes->add('admin/result_link/publish/(:num)', 'Admin\ResultLink::publish/$1');
$routes->add('admin/result_link/delete', 'Admin\ResultLink::delete');
$routes->add('admin/result_link/delete/(:num)', 'Admin\ResultLink::delete');
$routes->add('admin/office_bearer/designation', 'Admin\OfficeBearer::designation');
$routes->add('admin/office_bearer/designation/add', 'Admin\OfficeBearer::designationAdd');
$routes->add('admin/office_bearer/designation/edit', 'Admin\OfficeBearer::designationEdit');
$routes->add('admin/office_bearer/designation/edit/(:num)', 'Admin\OfficeBearer::designationEdit/$1');
$routes->add('admin/office_bearer/designation/update', 'Admin\OfficeBearer::designationUpdate');
$routes->add('admin/office_bearer/designation/update/(:num)', 'Admin\OfficeBearer::designationUpdate/$1');
$routes->add('admin/office_bearer', 'Admin\OfficeBearer::index');
$routes->add('admin/office_bearer/add', 'Admin\OfficeBearer::add');
$routes->add('admin/office_bearer/check_person', 'Admin\OfficeBearer::check_person');
$routes->add('admin/office_bearer/edit', 'Admin\OfficeBearer::edit');
$routes->add('admin/office_bearer/edit/(:num)', 'Admin\OfficeBearer::edit');
$routes->add('admin/office_bearer/update', 'Admin\OfficeBearer::update');
$routes->add('admin/office_bearer/update/(:num)', 'Admin\OfficeBearer::update');
$routes->add('admin/office_bearer/publish', 'Admin\OfficeBearer::publish');
$routes->add('admin/office_bearer/publish/(:num)', 'Admin\OfficeBearer::publish');
$routes->add('admin/office_bearer/delete', 'Admin\OfficeBearer::delete');
$routes->add('admin/office_bearer/batch_delete', 'Admin\OfficeBearer::batchDelete');

// Dedicated separated admin pages for State Leaders, Former State Leaders, and District Leaders
$routes->add('admin/state_leaders', 'Admin\OfficeBearer::stateLeaders');
$routes->add('admin/state_leaders/add', 'Admin\OfficeBearer::sectionAdd/state');
$routes->add('admin/state_leaders/edit/(:num)', 'Admin\OfficeBearer::sectionEdit/state/$1');
$routes->add('admin/state_leaders/update/(:num)', 'Admin\OfficeBearer::sectionUpdate/state/$1');
$routes->add('admin/state_leaders/publish/(:num)', 'Admin\OfficeBearer::sectionPublish/state/$1');
$routes->add('admin/state_leaders/delete/(:num)', 'Admin\OfficeBearer::sectionDelete/state/$1');
$routes->add('admin/state_leaders/batch_delete', 'Admin\OfficeBearer::sectionBatchDelete/state');
$routes->add('admin/state_leaders/(:segment)', 'Admin\OfficeBearer::stateLeaders/$1');

$routes->add('admin/former_state_leaders', 'Admin\OfficeBearer::formerStateLeaders');
$routes->add('admin/former_state_leaders/add', 'Admin\OfficeBearer::sectionAdd/former');
$routes->add('admin/former_state_leaders/edit/(:num)', 'Admin\OfficeBearer::sectionEdit/former/$1');
$routes->add('admin/former_state_leaders/update/(:num)', 'Admin\OfficeBearer::sectionUpdate/former/$1');
$routes->add('admin/former_state_leaders/publish/(:num)', 'Admin\OfficeBearer::sectionPublish/former/$1');
$routes->add('admin/former_state_leaders/delete/(:num)', 'Admin\OfficeBearer::sectionDelete/former/$1');
$routes->add('admin/former_state_leaders/batch_delete', 'Admin\OfficeBearer::sectionBatchDelete/former');
$routes->add('admin/former_state_leaders/(:segment)', 'Admin\OfficeBearer::formerStateLeaders/$1');

$routes->add('admin/district_leaders', 'Admin\OfficeBearer::districtLeaders');
$routes->add('admin/district_leaders/add', 'Admin\OfficeBearer::sectionAdd/district');
$routes->add('admin/district_leaders/edit/(:num)', 'Admin\OfficeBearer::sectionEdit/district/$1');
$routes->add('admin/district_leaders/update/(:num)', 'Admin\OfficeBearer::sectionUpdate/district/$1');
$routes->add('admin/district_leaders/publish/(:num)', 'Admin\OfficeBearer::sectionPublish/district/$1');
$routes->add('admin/district_leaders/delete/(:num)', 'Admin\OfficeBearer::sectionDelete/district/$1');
$routes->add('admin/district_leaders/batch_delete', 'Admin\OfficeBearer::sectionBatchDelete/district');
$routes->add('admin/district_leaders/(:segment)', 'Admin\OfficeBearer::districtLeaders/$1');
$routes->add('admin/editorial_board', 'Admin\EditorialBoard::index');
$routes->add('admin/editorial_board/add', 'Admin\EditorialBoard::add');
$routes->add('admin/editorial_board/edit', 'Admin\EditorialBoard::edit');
$routes->add('admin/editorial_board/edit/(:num)', 'Admin\EditorialBoard::edit');
$routes->add('admin/editorial_board/update', 'Admin\EditorialBoard::update');
$routes->add('admin/editorial_board/update/(:num)', 'Admin\EditorialBoard::update');
$routes->add('admin/editorial_board/publish', 'Admin\EditorialBoard::publish');
$routes->add('admin/editorial_board/publish/(:num)', 'Admin\EditorialBoard::publish');
$routes->add('admin/editorial_board/delete', 'Admin\EditorialBoard::delete');
$routes->add('admin/editorial_board/delete/(:num)', 'Admin\EditorialBoard::delete');
$routes->add('admin/editorial_board/batch_delete', 'Admin\EditorialBoard::batchDelete');
$routes->add('admin/slider', 'Admin\Slider::index');
$routes->add('admin/slider/add', 'Admin\Slider::add');
$routes->add('admin/slider/edit', 'Admin\Slider::edit');
$routes->add('admin/slider/edit/(:num)', 'Admin\Slider::edit');
$routes->add('admin/slider/update', 'Admin\Slider::update');
$routes->add('admin/slider/update/(:num)', 'Admin\Slider::update');
$routes->add('admin/slider/publish', 'Admin\Slider::publish');
$routes->add('admin/slider/publish/(:num)', 'Admin\Slider::publish/$1');
$routes->add('admin/slider/delete', 'Admin\Slider::delete');
$routes->add('admin/slider/delete/(:num)', 'Admin\Slider::delete');

// Dedicated Popup Window Manager
$routes->add('admin/popup_window', 'Admin\PopupWindow::index');
$routes->add('admin/popup_window/save', 'Admin\PopupWindow::save');

$routes->add('admin/flash_news/publish', 'Admin\FlashNews::publish');
$routes->add('admin/flash_news/publish/(:num)', 'Admin\FlashNews::publish');
$routes->add('admin/flash_news', 'Admin\FlashNews::index');
$routes->add('admin/flash_news/(:segment)', 'Admin\FlashNews::index');
$routes->add('admin/flash_news/add', 'Admin\FlashNews::add');
$routes->add('admin/flash_news/(:segment)/add', 'Admin\FlashNews::add');
$routes->add('admin/flash_news/edit', 'Admin\FlashNews::edit');
$routes->add('admin/flash_news/edit/(:num)', 'Admin\FlashNews::edit');
$routes->add('admin/flash_news/(:segment)/edit', 'Admin\FlashNews::edit');
$routes->add('admin/flash_news/(:segment)/edit/(:num)', 'Admin\FlashNews::edit');
$routes->add('admin/flash_news/update', 'Admin\FlashNews::update');
$routes->add('admin/flash_news/update/(:num)', 'Admin\FlashNews::update');
$routes->add('admin/flash_news/(:segment)/update', 'Admin\FlashNews::update');
$routes->add('admin/flash_news/(:segment)/update/(:num)', 'Admin\FlashNews::update');
$routes->add('admin/flash_news/delete', 'Admin\FlashNews::delete');
$routes->add('admin/flash_news/delete/(:num)', 'Admin\FlashNews::delete');
$routes->add('admin/flash_news/(:segment)/delete', 'Admin\FlashNews::delete');
$routes->add('admin/flash_news/(:segment)/delete/(:num)', 'Admin\FlashNews::delete');
$routes->add('admin/district', 'Admin\District::index');
$routes->add('admin/district/add', 'Admin\District::add');
$routes->add('admin/district/edit', 'Admin\District::edit');
$routes->add('admin/district/edit/(:num)', 'Admin\District::edit');
$routes->add('admin/district/update', 'Admin\District::update');
$routes->add('admin/district/update/(:num)', 'Admin\District::update');
$routes->add('admin/district/publish', 'Admin\District::publish');
$routes->add('admin/district/publish/(:num)', 'Admin\District::publish');
$routes->add('admin/district/(:segment)', 'Admin\District::district');
$routes->add('admin/district/(:num)/add', 'Admin\District::addDistrictOfficeBearer');
$routes->add('admin/district/(:num)/edit', 'Admin\District::editDistrictOfficeBearer');
$routes->add('admin/district/(:num)/edit/(:num)', 'Admin\District::editDistrictOfficeBearer');
$routes->add('admin/district/(:num)/update', 'Admin\District::updateDistrictOfficeBearer');
$routes->add('admin/district/(:num)/update/(:num)', 'Admin\District::updateDistrictOfficeBearer');
$routes->add('admin/district/(:num)/publish', 'Admin\District::publishDistrictOfficeBearer');
$routes->add('admin/district/(:num)/publish/(:num)', 'Admin\District::publishDistrictOfficeBearer');
$routes->add('admin/district/delete', 'Admin\District::delete');
$routes->add('admin/district/delete/(:num)', 'Admin\District::delete/$1');
$routes->add('admin/district/(:num)/delete', 'Admin\District::deleteDistrictOfficeBearer');
$routes->add('admin/district/(:num)/delete/(:num)', 'Admin\District::deleteDistrictOfficeBearer');
$routes->add('admin/district/batch_delete', 'Admin\District::batchDeleteDistrictOfficeBearer');
$routes->add('admin/district/(:num)/batch_delete', 'Admin\District::batchDeleteDistrictOfficeBearer');
$routes->add('admin/reaction_gallery', 'Admin\ReactionGallery::index');
$routes->add('admin/reaction_gallery/add', 'Admin\ReactionGallery::add');
$routes->add('admin/reaction_gallery/edit', 'Admin\ReactionGallery::edit');
$routes->add('admin/reaction_gallery/edit/(:num)', 'Admin\ReactionGallery::edit');
$routes->add('admin/reaction_gallery/update', 'Admin\ReactionGallery::update');
$routes->add('admin/reaction_gallery/update/(:num)', 'Admin\ReactionGallery::update');
$routes->add('admin/reaction_gallery/publish', 'Admin\ReactionGallery::publish');
$routes->add('admin/reaction_gallery/publish/(:num)', 'Admin\ReactionGallery::publish/$1');
$routes->add('admin/reaction_gallery/delete', 'Admin\ReactionGallery::delete');
$routes->add('admin/reaction_gallery/delete/(:num)', 'Admin\ReactionGallery::delete');
$routes->add('admin/backup', 'Admin\Backup::index');
$routes->add('admin/backup/download_db', 'Admin\Backup::downloadDB');
$routes->add('admin/backup/kpsta_db', 'Admin\Backup::downloadDB');
$routes->add('admin/backup/website', 'Admin\Backup::index');
$routes->add('admin/ServiceCorner', 'Admin\ServiceCorner::index');
$routes->add('admin/ServiceCorner/add', 'Admin\ServiceCorner::add');
$routes->add('admin/ServiceCorner/edit/(:num)', 'Admin\ServiceCorner::edit/$1');
$routes->add('admin/ServiceCorner/publish/(:num)', 'Admin\ServiceCorner::publish/$1');
$routes->add('admin/ServiceCorner/deleteAction', 'Admin\ServiceCorner::deleteAction');
$routes->add('admin/ServiceCorner/rules/(:num)', 'Admin\ServiceCorner::rules/$1');
$routes->add('admin/ServiceCorner/add_rule/(:num)', 'Admin\ServiceCorner::add_rule/$1');
$routes->add('admin/ServiceCorner/edit_rule/(:num)', 'Admin\ServiceCorner::edit_rule/$1');
$routes->add('admin/ServiceCorner/delete_rule/(:num)', 'Admin\ServiceCorner::delete_rule/$1');
$routes->add('admin/settings', 'Admin\Settings::index');
$routes->add('admin/membership', 'Membership\Home::index');
$routes->add('admin/membership/(:any)', 'Membership\Home::index');
$routes->add('webservice/register_token', 'WebService::registerToken');
$routes->add('membership', 'Membership\Authentication::login');
$routes->add('membership/login', 'Membership\Authentication::login');
$routes->add('membership/logout', 'Membership\Authentication::logout');
$routes->add('membership/home', 'Membership\Home::index');
$routes->add('membership/home/membershipcount', 'Membership\Home::membershipcount');
$routes->add('membership/teacher', 'Membership\Teacher::index');
$routes->add('membership/teacher/add', 'Membership\Teacher::add');
$routes->add('membership/teacher/add_bulk', 'Membership\Teacher::addBulk');
$routes->add('membership/teacher/edit', 'Membership\Teacher::edit');
$routes->add('membership/teacher/edit/(:num)', 'Membership\Teacher::edit');
$routes->add('membership/teacher/update', 'Membership\Teacher::update');
$routes->add('membership/teacher/update/(:num)', 'Membership\Teacher::update');
$routes->add('membership/teacher/delete', 'Membership\Teacher::delete');
$routes->add('membership/teacher/delete/(:num)', 'Membership\Teacher::delete');
$routes->add('membership/teacher/view', 'Membership\Teacher::view');
$routes->add('membership/teacher/view/(:num)', 'Membership\Teacher::view');
$routes->add('membership/teacher/generate_pdf', 'Membership\Teacher::generatePdf');
$routes->add('membership/teacher/process', 'Membership\Teacher::process');
$routes->add('membership/teacher/consoliated', 'Membership\Teacher::consoliated');
$routes->add('membership/teacher/consolidation_report', 'Membership\Teacher::consolidationReport');
$routes->add('membership/teacher/designation_report', 'Membership\Teacher::designationWiseReport');
$routes->add('membership/aauth/users', 'Membership\AauthUsers::index');
$routes->add('membership/aauth/add', 'Membership\AauthUsers::add');
$routes->add('membership/aauth/edit', 'Membership\AauthUsers::edit');
$routes->add('membership/aauth/update', 'Membership\AauthUsers::update');
$routes->add('membership/aauth/update/(:num)', 'Membership\AauthUsers::update');
$routes->add('membership/aauth/getOffice', 'Membership\AauthUsers::getOffice');
$routes->add('membership/aauth/username', 'Membership\AauthUsers::generateUserName');
$routes->add('membership/main', 'Membership\Main::index');
$routes->add('membership/main/add', 'Membership\Main::add');
$routes->add('membership/main/edit', 'Membership\Main::edit');
$routes->add('membership/main/edit/(:num)', 'Membership\Main::edit');
$routes->add('membership/main/update', 'Membership\Main::update');
$routes->add('membership/main/update/(:num)', 'Membership\Main::update');
$routes->add('membership/main/delete', 'Membership\Main::delete');
$routes->add('membership/main/delete/(:num)', 'Membership\Main::delete');
$routes->add('membership/settings/change_password', 'Membership\Home::changePassword');
$routes->add('membership/settings/config', 'Membership\Home::config');
$routes->add('membership/settings/whats_new', 'Membership\WhatsNew::index');
$routes->add('membership/whats_new/add', 'Membership\WhatsNew::add');
$routes->add('membership/whats_new/edit', 'Membership\WhatsNew::edit');
$routes->add('membership/whats_new/edit/(:num)', 'Membership\WhatsNew::edit');
$routes->add('membership/whats_new/update', 'Membership\WhatsNew::update');
$routes->add('membership/whats_new/update/(:num)', 'Membership\WhatsNew::update');
$routes->add('membership/whats_new/publish', 'Membership\WhatsNew::publish');
$routes->add('membership/whats_new/publish/(:num)', 'Membership\WhatsNew::publish');
$routes->add('membership/whats_new/delete', 'Membership\WhatsNew::delete');
$routes->add('membership/whats_new/delete/(:num)', 'Membership\WhatsNew::delete');
$routes->add('membership/whats_new/fileremove', 'Membership\WhatsNew::fileRemove');
$routes->add('membership/whats_new/fileremove/(:num)', 'Membership\WhatsNew::fileRemove');
$routes->add('donation', 'Donation::index');
$routes->add('donation/pay', 'Donation::pay');
$routes->add('donation/payment-status', 'Donation::paymentStatus');
$routes->add('donation/success/(:segment)', 'Donation::success');

// ==========================================
// UNIFIED REST API V1 (NORMATIVE: API-1)
// ==========================================
$routes->group('api/v1', ['filter' => 'api-cors'], function ($routes) {
    // 1. Authentication
    $routes->post('auth/login', 'Api\V1\AuthController::login');
    $routes->post('auth/token', 'Api\V1\AuthController::login');
    $routes->post('auth/whatsapp/request-otp', 'Api\V1\AuthController::requestOtp');
    $routes->post('auth/whatsapp/verify-otp', 'Api\V1\AuthController::verifyOtp');
    $routes->post('auth/refresh', 'Api\V1\AuthController::refresh');
    $routes->post('auth/logout', 'Api\V1\AuthController::logout');
    $routes->get('auth/me', 'Api\V1\AuthController::me', ['filter' => 'api-auth']);
    $routes->get('auth/permissions', 'Api\V1\AuthController::permissions', ['filter' => 'api-auth']);

    // 2. Public Read Endpoints
    $routes->get('home', 'Api\V1\HomeController::index');
    $routes->get('news', 'Api\V1\NewsController::index');
    $routes->get('news/(:num)', 'Api\V1\NewsController::show/$1');
    $routes->get('flash-news', 'Api\V1\NewsController::flashNews');
    $routes->get('flash-news/(:num)', 'Api\V1\NewsController::showFlashNews/$1');
    $routes->get('order-circulars', 'Api\V1\CircularController::index');
    $routes->get('order-circulars/categories', 'Api\V1\CircularController::categories');
    $routes->get('order-circulars/(:num)', 'Api\V1\CircularController::show/$1');
    $routes->get('memorandums', 'Api\V1\CircularController::memorandums');
    $routes->get('downloads', 'Api\V1\DownloadController::index');
    $routes->get('downloads/categories', 'Api\V1\DownloadController::categories');
    $routes->get('downloads/(:num)', 'Api\V1\DownloadController::show/$1');
    $routes->get('galleries', 'Api\V1\GalleryController::index');
    $routes->get('galleries/(:segment)/images', 'Api\V1\GalleryController::images/$1');
    $routes->get('galleries/(:segment)', 'Api\V1\GalleryController::show/$1');
    $routes->get('reaction-gallery', 'Api\V1\GalleryController::reactionGallery');
    $routes->get('office-bearers', 'Api\V1\OrganizationController::officeBearers');
    $routes->get('former-leaders', 'Api\V1\OrganizationController::formerLeaders');
    $routes->get('districts', 'Api\V1\OrganizationController::districts');
    $routes->get('districts/(:num)', 'Api\V1\OrganizationController::districtDetail/$1');
    $routes->get('editorial-board', 'Api\V1\OrganizationController::editorialBoard');
    $routes->get('service-corner', 'Api\V1\ServiceController::index');
    $routes->get('service-corner/(:num)', 'Api\V1\ServiceController::show/$1');
    $routes->get('adayapaka-sabham', 'Api\V1\ServiceController::adayapakaSabham');
    $routes->get('quick-links', 'Api\V1\LinkController::quickLinks');
    $routes->get('results', 'Api\V1\LinkController::results');
    $routes->get('results/(:num)', 'Api\V1\LinkController::showResult/$1');
    $routes->get('contact', 'Api\V1\ContactController::index');
    $routes->post('contact', 'Api\V1\ContactController::submit');
    $routes->get('privacy-policy', 'Api\V1\ContactController::privacyPolicy');
    $routes->get('site-visitors', 'Api\V1\HomeController::siteVisitors');
    $routes->post('donations', 'Api\V1\DonationController::initiate');
    $routes->get('donations/(:segment)/status', 'Api\V1\DonationController::status/$1');

    // Route aliases for seamless client compatibility
    $routes->get('circulars', 'Api\V1\CircularController::index');
    $routes->get('circulars/categories', 'Api\V1\CircularController::categories');
    $routes->get('circulars/(:num)', 'Api\V1\CircularController::show/$1');
    $routes->get('gallery', 'Api\V1\GalleryController::index');
    $routes->get('gallery/(:segment)', 'Api\V1\GalleryController::show/$1');
    $routes->get('services', 'Api\V1\ServiceController::index');
    $routes->get('services/(:num)', 'Api\V1\ServiceController::show/$1');
    $routes->get('organization/office-bearers', 'Api\V1\OrganizationController::officeBearers');
    $routes->get('organization/former-leaders', 'Api\V1\OrganizationController::formerLeaders');
    $routes->get('organization/districts', 'Api\V1\OrganizationController::districts');

    // Push Notifications
    $routes->post('notifications/register-token', 'Api\V1\NotificationController::registerToken');
    $routes->get('notifications/latest', 'Api\V1\NotificationController::getLatestNotifications');
    $routes->post('admin/notifications/send', 'Api\V1\NotificationController::sendBroadcast', ['filter' => 'api-auth']);

    // 3. Admin Protected Endpoints (filter: api-auth:admin)
    $routes->group('admin', ['filter' => 'api-auth:admin'], function ($routes) {
        $routes->get('dashboard', 'Api\V1\Admin\AdminController::dashboard');
        $routes->post('media/upload', 'Api\V1\Admin\AdminController::uploadMedia');

        // News CRUD
        $routes->get('news', 'Api\V1\Admin\AdminController::listNews');
        $routes->post('news', 'Api\V1\Admin\AdminController::createNews');
        $routes->put('news/(:num)', 'Api\V1\Admin\AdminController::updateNews/$1');
        $routes->delete('news/(:num)', 'Api\V1\Admin\AdminController::deleteNews/$1');
        $routes->post('news/(:num)/publish', 'Api\V1\Admin\AdminController::publishNews/$1');

        // Circulars CRUD
        $routes->get('order-circulars', 'Api\V1\Admin\AdminController::listCirculars');
        $routes->get('order-circulars/(:num)', 'Api\V1\Admin\AdminController::getCircular/$1');
        $routes->post('order-circulars', 'Api\V1\Admin\AdminController::createCircular');
        $routes->put('order-circulars/(:num)', 'Api\V1\Admin\AdminController::updateCircular/$1');
        $routes->delete('order-circulars/(:num)', 'Api\V1\Admin\AdminController::deleteCircular/$1');
        $routes->post('order-circulars/(:num)/publish', 'Api\V1\Admin\AdminController::publishCircular/$1');

        // Downloads CRUD
        $routes->get('downloads', 'Api\V1\Admin\AdminController::listDownloads');
        $routes->post('downloads', 'Api\V1\Admin\AdminController::createDownload');
        $routes->put('downloads/(:num)', 'Api\V1\Admin\AdminController::updateDownload/$1');
        $routes->delete('downloads/(:num)', 'Api\V1\Admin\AdminController::deleteDownload/$1');
        $routes->post('downloads/(:num)/publish', 'Api\V1\Admin\AdminController::publishDownload/$1');

        // Office Bearers CRUD
        $routes->get('office-bearers/metadata', 'Api\V1\Admin\AdminController::officeBearerMetadata');
        $routes->get('office-bearers', 'Api\V1\Admin\AdminController::listOfficeBearers');
        $routes->post('office-bearers', 'Api\V1\Admin\AdminController::createOfficeBearer');
        $routes->put('office-bearers/(:num)', 'Api\V1\Admin\AdminController::updateOfficeBearer/$1');
        $routes->delete('office-bearers/(:num)', 'Api\V1\Admin\AdminController::deleteOfficeBearer/$1');

        // Flash News CRUD
        $routes->get('flash-news', 'Api\V1\Admin\AdminController::listFlashNews');
        $routes->post('flash-news', 'Api\V1\Admin\AdminController::createFlashNews');
        $routes->put('flash-news/(:num)', 'Api\V1\Admin\AdminController::updateFlashNews/$1');
        $routes->delete('flash-news/(:num)', 'Api\V1\Admin\AdminController::deleteFlashNews/$1');
        $routes->post('flash-news/(:num)/publish', 'Api\V1\Admin\AdminController::publishFlashNews/$1');

        // Sliders CRUD
        $routes->get('sliders', 'Api\V1\Admin\AdminController::listSliders');
        $routes->post('sliders', 'Api\V1\Admin\AdminController::createSlider');
        $routes->put('sliders/(:num)', 'Api\V1\Admin\AdminController::updateSlider/$1');
        $routes->delete('sliders/(:num)', 'Api\V1\Admin\AdminController::deleteSlider/$1');
        $routes->post('sliders/(:num)/publish', 'Api\V1\Admin\AdminController::publishSlider/$1');

        // Galleries CRUD & Images
        $routes->get('galleries', 'Api\V1\Admin\AdminController::listGalleries');
        $routes->post('galleries', 'Api\V1\Admin\AdminController::createGallery');
        $routes->put('galleries/(:num)', 'Api\V1\Admin\AdminController::updateGallery/$1');
        $routes->delete('galleries/(:num)', 'Api\V1\Admin\AdminController::deleteGallery/$1');
        $routes->post('galleries/(:num)/images', 'Api\V1\Admin\AdminController::uploadGalleryImage/$1');
        $routes->delete('galleries/(:num)/images/(:num)', 'Api\V1\Admin\AdminController::deleteGalleryImage/$1/$2');

        // Quick Links CRUD
        $routes->get('quick-links', 'Api\V1\Admin\AdminController::listQuickLinks');
        $routes->post('quick-links', 'Api\V1\Admin\AdminController::createQuickLink');
        $routes->put('quick-links/(:num)', 'Api\V1\Admin\AdminController::updateQuickLink/$1');
        $routes->delete('quick-links/(:num)', 'Api\V1\Admin\AdminController::deleteQuickLink/$1');

        // Result Links CRUD
        $routes->get('result-links', 'Api\V1\Admin\AdminController::listResultLinks');
        $routes->post('result-links', 'Api\V1\Admin\AdminController::createResultLink');
        $routes->put('result-links/(:num)', 'Api\V1\Admin\AdminController::updateResultLink/$1');
        $routes->delete('result-links/(:num)', 'Api\V1\Admin\AdminController::deleteResultLink/$1');

        // Global & Reaction Popup Settings
        $routes->get('settings', 'Api\V1\Admin\AdminController::getSettings');
        $routes->post('settings', 'Api\V1\Admin\AdminController::updateSettings');
    });

    // 4. Membership Protected Endpoints (filter: api-auth)
    $routes->group('membership', ['filter' => 'api-auth'], function ($routes) {
        $routes->get('dashboard', 'Api\V1\Membership\MembershipApiController::dashboard');
        $routes->get('counts', 'Api\V1\Membership\MembershipApiController::counts');
        $routes->get('reports', 'Api\V1\Membership\MembershipApiController::reports');
        $routes->get('metadata', 'Api\V1\Membership\MembershipApiController::metadata');
        $routes->get('teachers', 'Api\V1\Membership\MembershipApiController::teachers');
        $routes->post('teachers', 'Api\V1\Membership\MembershipApiController::createTeacher');
        $routes->get('teachers/(:num)', 'Api\V1\Membership\MembershipApiController::teacherDetail/$1');
        $routes->put('teachers/(:num)', 'Api\V1\Membership\MembershipApiController::updateTeacher/$1');
        $routes->delete('teachers/(:num)', 'Api\V1\Membership\MembershipApiController::deleteTeacher/$1');
        $routes->post('teachers/(:num)/process', 'Api\V1\Membership\MembershipApiController::processTeacher/$1');
        $routes->get('whats-new', 'Api\V1\Membership\MembershipApiController::whatsNew');
    });
});


