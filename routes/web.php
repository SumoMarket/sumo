<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BannerManagementController;
use App\Http\Controllers\BrokerManagementController;
use App\Http\Controllers\BrokerkycdetailsController;
use App\Http\Controllers\BuyerkycdetailsController;
use App\Http\Controllers\ContactManagementController;
use App\Http\Controllers\MarketPlaceController;

use App\Http\Controllers\FrontendController\HomeController;
use App\Http\Controllers\FrontendController\BrokerController;
use App\Http\Controllers\FrontendController\SumoServiceController;
use App\Http\Controllers\FrontendController\TermsandconditionsController;
use App\Http\Controllers\FrontendController\ContactusController;
use App\Http\Controllers\FrontendController\DemoController;

use App\Http\Controllers\termsAndCondationController;
use App\Http\Controllers\CategoryManagementController;
use App\Http\Controllers\HowSumoWorkController;
use App\Http\Controllers\AboutManagementController;
use App\Http\Controllers\DealManagementController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FourmController;
use App\Http\Controllers\FrontendController\UserController;
use App\Http\Controllers\FrontendController\BrokerAuthController;
use App\Http\Controllers\UserDasboardController;
use App\Http\Middleware\BrokerValid;
use App\Http\Middleware\UserValid;
use App\Http\Middleware\BrokerKycValid;
use App\Http\Controllers\PostController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\TwilioController;
use Twilio\Rest\Client;

use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;
use Illuminate\Http\Request;

use Stripe\Stripe;
use Stripe\Webhook;
Route::post('webhook', [DealManagementController::class, 'handleStripeWebhook']);



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//ADMIN ===

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy.policy');

/*Route::get('/send-test-email', function () {
    Mail::raw('This is a test email.', function ($message) {
        $message->to('support@sumo.market')  // Replace with your email
            ->subject('Test Email');
    });

    return 'Test email sent!';
});*/

// Route::get('/check-phone-ui', function () {
//     return view('check-phone-ui');
// });
//USER GOOGLE AUTH ROUTE=================================================================

Route::get('/currency_converter', [HomeController::class, 'currency_converter']);
Route::get('authorized/google/{id}', [UserController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [UserController::class, 'handleGoogleCallback']);

Route::get('authorized/facebook/{id}', [UserController::class, 'redirectToFacebook']);
Route::get('auth/facebook/callback', [UserController::class, 'handleFacebookCallback']);


Route::get('privay_policy', [UserController::class, 'privay_policy']);


// @frontend Route start
//Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/', [DealManagementController::class, 'getExploreDeals'])->name('getExploreDeals');
Route::get('/broker-pre-registration', [HomeController::class, 'showForm'])->name('show_form');
Route::post('/broker-pre-registration', [HomeController::class, 'submitForm'])->name('submit_form');
Route::get('/home-page', [HomeController::class, 'index'])->name('home_page');
Route::get('/why-sumo', [HomeController::class, 'index'])->name('home');
Route::get('/broker-profile/{id}', [HomeController::class, 'broker_profile'])->name('broker-profile');
Route::post('/user_signup', [UserController::class, 'user_signup'])->name('user_signup');
Route::post('/otp_verify', [UserController::class, 'otp_verify'])->name('otp_verify');
Route::post('/forget_otp_verify', [UserController::class, 'forget_otp_verify'])->name('forget_otp_verify');
Route::post('/user_login', [UserController::class, 'user_login'])->name('user_login');
Route::post('/user_forget_password', [UserController::class, 'user_forget_password'])->name('user_forget_password');
Route::post('/user_create_password', [UserController::class, 'user_create_password'])->name('user_create_password');

Route::get('/resend_otp', [UserController::class, 'resend_otp'])->name('resend_otp');







Route::get('/user_phone_resend_otp', [UserDasboardController::class, 'user_phone_resend_otp'])->name('user_phone_resend_otp');
Route::get('/broker_resend_otp', [BrokerAuthController::class, 'broker_resend_otp'])->name('broker_resend_otp');
// BROKER AUTH ROUTE=================================================================
Route::post('/broker_signup', [BrokerAuthController::class, 'broker_signup'])->name('broker_signup');
Route::post('/broker_otp_verify', [BrokerAuthController::class, 'otp_verify'])->name('broker_otp_verify');
Route::post('/broker_forget_otp_verify', [BrokerAuthController::class, 'forget_otp_verify'])->name('broker_forget_otp_verify');
Route::post('/broker_login', [BrokerAuthController::class, 'broker_login'])->name('broker_login');
Route::post('/broker_forget_password', [BrokerAuthController::class, 'user_forget_password'])->name('broker_forget_password');
Route::post('/broker_create_password', [BrokerAuthController::class, 'user_create_password'])->name('broker_create_password');
Route::get('/broker-logout', [BrokerAuthController::class, 'broker_logout'])->name('broker-logout');
//====================================================================================
Route::get('/about-us', [HomeController::class, 'about_us']);
Route::get('/contract', [HomeController::class, 'contract']);


Route::get('/contact-us', [ContactusController::class, 'index']);
Route::get('refresh_captcha', [ContactusController::class, 'refreshCaptcha'])->name('refresh_captcha');
Route::post('contact_query', [ContactusController::class, 'contact_query'])->name('contact_query');


Route::get('/how-sumo-works', [HomeController::class, 'how_sumo_works']);
Route::get('/resources', [HomeController::class, 'resources']);
Route::get('/allresources', [HomeController::class, 'allresources']);
Route::get('/resources-detail/{id}', [HomeController::class, 'resources_detail'])->name('resources-detail');
Route::get('/sumo-service', [SumoServiceController::class, 'index']);
Route::get('/terms-and-conditions', [TermsandconditionsController::class, 'index'])->name('terms-and-conditions');

Route::get('/privacy-and-policy', [TermsandconditionsController::class, 'privacy_and_policy'])->name('privacy-and-policy');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::post('/FQSearch', [HomeController::class, 'FQSearch'])->name('FQSearch');
Route::get('/getCategory', [DealManagementController::class, 'getCategory']);



Route::middleware([UserValid::class])->group(function () {
    Route::get('/change-login', [DealManagementController::class, 'change_login'])->name('change-login');
    Route::post('/repot_this_deal', [DealManagementController::class, 'repot_this_deal'])->name('repot_this_deal');


    Route::get('/delivery-address-price-details', [DealManagementController::class, 'delivery_address_price_details'])->name('delivery-address-price-details');
    Route::any('/billing-address-price-details', [DealManagementController::class, 'billing_address_price_details'])->name('billing-address-price-details');
    Route::get('/summary-price-details', [DealManagementController::class, 'summary_price_details'])->name('summary-price-details');
    Route::post('/update-transport-total', [DealManagementController::class, 'summary_price_details'])->name('update-transport-total');
    Route::post('/update-insurance-total', [DealManagementController::class, 'summary_price_details'])->name('update-insurance-total');
    Route::post('/remove-transport', [DealManagementController::class, 'remove_transport'])->name('remove-transport');
    Route::post('/remove-insurance', [DealManagementController::class, 'remove_insurance'])->name('remove-insurance');

    Route::get('/checkout-payment-details', [DealManagementController::class, 'payment_options_price_details'])->name('checkout-payment-details');

    Route::post('/card_delete', [DealManagementController::class, 'card_delete']);
    Route::get('/conform_payment_check', [DealManagementController::class, 'conform_payment_check'])->name('conform_payment_check');

    Route::post('/save-card', [DealManagementController::class, 'SaveCardDetails'])->name('save-card');
    Route::post('/payment', [DealManagementController::class, 'payment'])->name('payment');
    Route::post('/user_rating_feedback', [DealManagementController::class, 'user_rating_feedback'])->name('user_rating_feedback');

    // Route::get('/payment-options-price-details', [DealManagementController::class, 'payment_options_price_details'])->name('payment-options-price-details');

    Route::post('/storeUserAddress', [DealManagementController::class, 'storeUserAddress'])->name('storeUserAddress');
    Route::post('/storeUserBillingAddress', [DealManagementController::class, 'storeUserBillingAddress'])->name('storeUserBillingAddress');

    Route::get('/forum/{id}', [FourmController::class, 'forum'])->name('forum');

    Route::POST('/question-search', [FourmController::class, 'QuestionSearch']);

    Route::post('/fourmPostQuestion', [FourmController::class, 'fourmPostQuestion'])->name('fourmPostQuestion');
    Route::post('/fourmPostSearch', [FourmController::class, 'fourmPostSearch'])->name('fourmPostSearch');
    Route::post('/fourmPostByPostId', [FourmController::class, 'fourmPostByPostId'])->name('fourmPostByPostId');
    Route::get('/getfourmPostQuestion/{product_id}', [FourmController::class, 'getfourmPostQuestion'])->name('getfourmPostQuestion');
    Route::post('/fourmPostComment', [FourmController::class, 'fourmPostComment'])->name('fourmPostComment');
    Route::post('/fourmPostCommentReply', [FourmController::class, 'fourmPostCommentReply'])->name('fourmPostCommentReply');
    Route::post('/post_like_dislike', [FourmController::class, 'post_like_dislike'])->name('post_like_dislike');


    Route::get('/add_to_favorite/{pid}', [FavoriteController::class, 'add_to_favorite'])->name('add_to_favorite');
    Route::get('/remove_to_favorite/{pid}', [FavoriteController::class, 'remove_to_favorite'])->name('remove_to_favorite');
    Route::get('/user/favorite', [FavoriteController::class, 'user_favorite'])->name('user.favorite');
});







// @frontend Route start
// @admin Route
Route::get('/adminlogin', function () {
    // dd(session('login_is'));
    if (session('login_is') == true) {
        return redirect('/dashboard');
    }
    return view('admin.index');
});

Route::post('/admin_login', [AdminController::class, 'login']);



Route::post('/productsearch', [DealManagementController::class, 'productsearch']);

//user middleware start hhere=========================================
//====================================================================
Route::group(['middleware' => ['user_auth']], function () {
    Route::middleware([AdminAuth::class])->group(function () {

        Route::get('/admin/edit-password', [DashboardController::class, 'editPassword'])->name('admin.edit-password');
        Route::post('/admin/update-password', [DashboardController::class, 'updatePassword'])->name('admin.update-password');

        // <------Start Buyer Management ------>

        Route::get('/dashboard', [DashboardController::class, 'dashboard']);
        Route::post('/buyer_export_csv', [DashboardController::class, 'buyer_export_csv'])->name('buyer_export_csv');
        Route::post('/broker_export_csv', [BrokerManagementController::class, 'broker_export_csv'])->name('broker_export_csv');

        Route::get('/report', [DealManagementController::class, 'report'])->name('admin_report');
        // Route::get('/admin-deal-management', [DealManagementController::class, 'deal_management'])->name('deal_management');
        Route::get('/transaction', [DealManagementController::class, 'transaction'])->name('admin_transaction');
        Route::post('/transaction_search', [DealManagementController::class, 'transaction_search'])->name('transaction_search');
        Route::get('/all_transaction_search', [DealManagementController::class, 'all_transaction_search'])->name('all_transaction_search');
        Route::post('/transaction_export_csv', [DealManagementController::class, 'transaction_export_csv'])->name('transaction_export_csv');

        Route::post('/buyer_search', [DashboardController::class, 'buyer_search']);
        Route::get('/all_buyers', [DashboardController::class, 'all_buyers']);
        Route::get('/deactive_buyer/{id}', [DashboardController::class, 'deactive_buyer']);
        Route::get('/active_buyer/{id}', [DashboardController::class, 'active_buyer']);
        Route::get('/delete_buyer', [DashboardController::class, 'delete_buyer']);
        // <------End Buyer Management ------>
        // <------Start Banner Management ------>
        Route::get('/banner-management', [BannerManagementController::class, 'index']);
        Route::post('/add_banner', [BannerManagementController::class, 'add_banner'])->name('add_banner');
        Route::get('/delete_banner', [BannerManagementController::class, 'delete_banner']);
        Route::get('/deactive_banner/{id}', [BannerManagementController::class, 'deactive_banner']);
        Route::get('/active_banner/{id}', [BannerManagementController::class, 'active_banner']);
        Route::post('/edit_banner', [BannerManagementController::class, 'edit_banner']);
        Route::post('/update_banner', [BannerManagementController::class, 'update_banner']);
        // <------End  Banner Management ------>
        // <------Start Broker management ------>
        Route::get('/broker-management', [BrokerManagementController::class, 'index']);
        Route::get('/all_brokers', [BrokerManagementController::class, 'all_brokers']);
        Route::get('/deactive_broker/{id}', [BrokerManagementController::class, 'deactive_broker']);
        Route::get('/active_broker/{id}', [BrokerManagementController::class, 'active_broker']);
        Route::get('/delete_broker', [BrokerManagementController::class, 'delete_broker']);
        Route::post('/broker_search', [BrokerManagementController::class, 'broker_search']);
        Route::post('broker_kyc_export_csv', [BrokerManagementController::class, 'broker_kyc_export_csv'])->name('broker_kyc_export_csv');

        // <------End Broker management ------>

        // <------market-place Start------>
        Route::get('/market-place', [MarketPlaceController::class, 'index']);
        Route::post('/edit_market_place', [MarketPlaceController::class, 'edit_market_place']);
        Route::post('/update_market_place', [MarketPlaceController::class, 'update_market_place']);
        Route::post('/update_buyer', [MarketPlaceController::class, 'update_buyer']);
        Route::post('/update_broker', [MarketPlaceController::class, 'update_broker']);
        // <------market-place End ------>
        // <------Start Broker Kyc Details ------>
        Route::get('/broker-kyc-detailc', [BrokerkycdetailsController::class, 'index']);
        Route::post('/broker_kyc_search', [BrokerkycdetailsController::class, 'broker_kyc_search']);
        Route::get('/all_kyc_details', [BrokerkycdetailsController::class, 'all_kyc_details']);
        Route::post('/broker_change_status', [BrokerkycdetailsController::class, 'broker_change_status'])->name('broker_change_status');
        Route::post('/broker_change_sumo_varify_status', [BrokerkycdetailsController::class, 'broker_change_sumo_varify_status'])->name('broker_change_sumo_varify_status');



        Route::get('/category-management', [CategoryManagementController::class, 'index']);
        Route::post('/add_category', [CategoryManagementController::class, 'add_category']);
        Route::get('/category_delete', [CategoryManagementController::class, 'delete_category']);

        // <------Catgory-management-start ------>


        Route::get('/deactive_category/{id}', [CategoryManagementController::class, 'deactive_category']);
        Route::get('/active_category/{id}', [CategoryManagementController::class, 'active_category']);
        Route::post('/edit_category', [CategoryManagementController::class, 'edit_category']);
        Route::post('/update_category', [CategoryManagementController::class, 'update_category']);
        Route::get('/subcategory-management', [CategoryManagementController::class, 'subcategory_management']);
        Route::post('/add_sub_category', [CategoryManagementController::class, 'add_sub_category']);
        Route::get('/deactive_sub_category/{id}', [CategoryManagementController::class, 'deactive_sub_category']);
        Route::get('/active_sub_category/{id}', [CategoryManagementController::class, 'active_sub_category']);
        Route::post('/edit_sub_category', [CategoryManagementController::class, 'edit_sub_category']);
        Route::get('/sub_category_delete', [CategoryManagementController::class, 'sub_category_delete']);
        Route::post('/update_sub_category', [CategoryManagementController::class, 'update_sub_category']);
        // <------Startdeal-management ------>
        Route::get('/deal-management', [DealManagementController::class, 'index']);
        Route::get('/deal_delete', [DealManagementController::class, 'deal_delete']);

        // <------Common page ---------------->
        Route::get('/term-and-condation', [termsAndCondationController::class, 'index']);
        Route::get('/privicy_policy', [termsAndCondationController::class, 'Privicy_and_Policy']);
        Route::post('/update_terms_condation', [termsAndCondationController::class, 'update_terms_condation']);

        Route::post('/update_privicy_policy', [termsAndCondationController::class, 'update_privicy_policy']);

        Route::get('/views-sumo-service', [termsAndCondationController::class, 'sumo_service']);
        Route::post('/update_sumo_service', [termsAndCondationController::class, 'update_sumo_service']);
        Route::get('/views-contract', [termsAndCondationController::class, 'views_contract']);
        Route::post('/update_contract', [termsAndCondationController::class, 'update_contract']);


        Route::get('/faq-category', [termsAndCondationController::class, 'faq_category']);
        Route::post('/add_faq_category', [termsAndCondationController::class, 'add_faq_category']);
        Route::post('/getFaqCategory', [termsAndCondationController::class, 'getFaqCategory']);
        Route::post('/update_faq_category', [termsAndCondationController::class, 'update_faq_category']);
        Route::get('/delete_faq_category', [termsAndCondationController::class, 'delete_faq_category']);

        Route::get('/faq-management', [termsAndCondationController::class, 'faq_management']);
        Route::post('/add_faq', [termsAndCondationController::class, 'add_faq'])->name('add_faq');
        Route::post('/edit_faq', [termsAndCondationController::class, 'edit_faq']);
        Route::post('/update_faq', [termsAndCondationController::class, 'update_faq'])->name('update_faq');
        Route::get('/delete_faq/{id}', [termsAndCondationController::class, 'delete_faq']);

        Route::get('/resource-management', [termsAndCondationController::class, 'resource_management']);
        Route::post('/add_resource-management', [termsAndCondationController::class, 'add_resource_management']);
        Route::post('/edit_resource-management', [termsAndCondationController::class, 'edit_resource_management']);
        Route::post('/update_resource-management', [termsAndCondationController::class, 'update_resource_management']);
        Route::get('/delete_resource-management', [termsAndCondationController::class, 'delete_resource_management']);
        // <------End  Common page ------>

        // <------How-sumo-work ------>
        Route::get('/how-sumo-work', [HowSumoWorkController::class, 'index']);
        // Route::get('/contact-us-filters', [ContactManagementController::class, 'filters']);
        Route::post('/edit_sumo_work', [HowSumoWorkController::class, 'edit_sumo_work']);
        Route::post('/update_sumo_work', [HowSumoWorkController::class, 'update_sumo_work']);

        Route::get('/deactive_buyer_sumo_work/{id}', [HowSumoWorkController::class, 'deactive_buyer_sumo_work']);
        Route::get('/active_buyer_sumo_work/{id}', [HowSumoWorkController::class, 'active_buyer_sumo_work']);
        Route::post('/edit_buyer_sumo_work', [HowSumoWorkController::class, 'edit_buyer_sumo_work'])->name('edit_buyer_sumo_work');
        Route::get('/delete_buyer_sumo_work/{id}', [HowSumoWorkController::class, 'delete_buyer_sumo_work']);
        Route::post('/update_buyer_sumo_work', [HowSumoWorkController::class, 'update_buyer_sumo_work']);


        Route::get('/deactive_broker_sumo_work/{id}', [HowSumoWorkController::class, 'deactive_broker_sumo_work']);
        Route::get('/active_broker_sumo_work/{id}', [HowSumoWorkController::class, 'active_broker_sumo_work']);
        Route::post('/edit_broker_sumo_work', [HowSumoWorkController::class, 'edit_broker_sumo_work']);
        Route::get('/delete_broker_sumo_work/{id}', [HowSumoWorkController::class, 'delete_broker_sumo_work']);
        Route::post('/update_broker_sumo_work', [HowSumoWorkController::class, 'update_broker_sumo_work']);

        // <------Catgory-management-end ------>
        Route::get('/contact-management', [ContactManagementController::class, 'index']);
        // <------How-sumo-work ------>
        // <------About-management ------>
        Route::get('/about-management', [AboutManagementController::class, 'index']);
        Route::post('/edit_about_sumo', [AboutManagementController::class, 'edit_about_sumo']);
        Route::post('/update_about_sumo', [AboutManagementController::class, 'update_about_sumo']);

        Route::get('/deactive_about_sumo/{id}', [AboutManagementController::class, 'deactive_about_sumo']);
        Route::get('/active_about_sumo/{id}', [AboutManagementController::class, 'active_about_sumo']);



        Route::get('/deactive_buyer_sumo_about/{id}', [AboutManagementController::class, 'deactive_buyer_sumo_about']);
        Route::get('/active_buyer_sumo_about/{id}', [AboutManagementController::class, 'active_buyer_sumo_about']);
        Route::post('/edit_buyer_sumo_about', [AboutManagementController::class, 'edit_buyer_sumo_about']);
        Route::get('/delete_buyer_sumo_about/{id}', [AboutManagementController::class, 'delete_buyer_sumo_about']);
        // Route::post('/update_buyer_sumo_about', [AboutManagementController::class, 'update_buyer_sumo_about']);
        Route::post('/update_buyer_sumo_about', [AboutManagementController::class, 'update_buyer_sumo_about']);

        // <------About-management ------>
        Route::get('/post-management', [PostController::class, 'post_management']);
        Route::post('/add_post_data', [PostController::class, 'add_post_data']);
        Route::get('/delete_post', [PostController::class, 'delete_post']);

        // <------End Broker Kyc Details ------>
        Route::get('custom-notification', [DealManagementController::class, 'custom_notification'])->name('custom_notification');
    });
});



// <------Startdeal-management ------>



Route::post('/deal_manage_export_csv', [DealManagementController::class, 'deal_manage_export_csv'])->name('deal_manage_export_csv');
Route::post('/deal_manage_search', [DealManagementController::class, 'deal_manage_search'])->name('deal_manage_search');
Route::get('/all_deal_manage_search', [DealManagementController::class, 'all_deal_manage_search'])->name('all_deal_manage_search');
Route::get('/deals', [DealManagementController::class, 'explore_deals'])->name('explore-deals');
Route::get('/deal-detail/{slug}/{id}', [DealManagementController::class, 'deal_detail'])->name('deal-detail');
Route::post('/update-product-image', [DealManagementController::class, 'update_product_image']);
Route::get('/getExploreDeals', [DealManagementController::class, 'getExploreDeals'])->name('getExploreDeals');
Route::get('/explore-deals', [DealManagementController::class, 'getExploreDeals'])->name('explore_deals');
Route::POST('/country_search', [DealManagementController::class, 'country_search']);

Route::get('/getFillterDeals', [DealManagementController::class, 'getFillterDeals'])->name('getFillterDeals');

Route::get('/checkout_login', [DealManagementController::class, 'checkout_login'])->name('checkout_login');

Route::get('/cart', [DealManagementController::class, 'cart'])->name('cart');
Route::get('/login_user_cart_count', [DealManagementController::class, 'login_user_cart_count'])->name('login_user_cart_count');
Route::post('/cart_update', [DealManagementController::class, 'cart_update'])->name('cart_update');

Route::post('/cardQtyCheckWithLocal', [DealManagementController::class, 'cardQtyCheckWithLocal'])->name('cardQtyCheckWithLocal');

Route::post('/cart_delete', [DealManagementController::class, 'cart_delete'])->name('cart_delete');
Route::get('/login-price-details', [DealManagementController::class, 'login_price_details'])->name('login-price-details');
Route::get('/getState/{country_id}', [DealManagementController::class, 'getState'])->name('getState');

Route::post('/checkout', [DealManagementController::class, 'checkout'])->name('checkout');
Route::post('/join_the_deal', [DealManagementController::class, 'join_the_deal'])->name('join_the_deal');
Route::post('/deal_qty_check', [DealManagementController::class, 'deal_qty_check'])->name('deal_qty_check');
Route::post('/deal_qty_check_input', [DealManagementController::class, 'deal_qty_check_input'])->name('deal_qty_check_input');
Route::post('/deal_qty_check_checkout', [DealManagementController::class, 'deal_qty_check_checkout'])->name('deal_qty_check_checkout');
// Route::post('/OffLineCheckout', [DealManagementController::class, 'OffLineCheckout'])->name('OffLineCheckout');


Route::post('/deal_report_search', [DealManagementController::class, 'deal_report_search']);
Route::post('/report_resolve_status', [DealManagementController::class, 'report_resolve_status'])->name('report_resolve_status');
Route::post('/report_deal_csv_export', [DealManagementController::class, 'report_deal_csv_export'])->name('report_deal_csv_export');


Route::post('/getCartItems', [DealManagementController::class, 'getCartItems'])->name('getCartItems');
Route::post('/getCartSelectItemsTotal', [DealManagementController::class, 'getCartSelectItemsTotal'])->name('getCartSelectItemsTotal');
Route::get('/CartItemQty/{id}/{qty}', [DealManagementController::class, 'CartItemQty'])->name('CartItemQty');
Route::get('/CartItemRemove/{id}', [DealManagementController::class, 'CartItemRemove'])->name('CartItemRemove');

Route::get('broker_doc_pdf_view/{id}', [DealManagementController::class, 'broker_doc_pdf_view'])->name('broker_doc_pdf_view');

// Route::get('/all_brokers', [DealManagementController::class, 'all_brokers']);
// Route::get('/deactive_broker/{id}', [DealManagementController::class, 'deactive_broker']);
// Route::get('/active_broker/{id}', [DealManagementController::class, 'active_broker']);
// Route::get('/delete_broker/{id}', [DealManagementController::class, 'delete_broker']);
// Route::post('/broker_search', [DealManagementController::class, 'broker_search']);

// <------End deal management ------>





// <------Start Buyer Kyc Details ------>
Route::post('/buyer_change_status', [BuyerkycdetailsController::class, 'buyer_change_status'])->name('buyer_change_status');
Route::get('/buyer-kyc-detailc', [BuyerkycdetailsController::class, 'index']);
Route::post('/buyer_kyc_search', [BuyerkycdetailsController::class, 'buyer_kyc_search']);
Route::get('/all_buyer_kyc_details', [BuyerkycdetailsController::class, 'all_buyer_kyc_details']);
Route::post('buyer_kyc_export_csv', [BuyerkycdetailsController::class, 'buyer_kyc_export_csv'])->name('buyer_kyc_export_csv');

// <------End Buyer Kyc Details ------>



// Route::post('/buyer_kyc_search', [BuyerkycdetailsController::class, 'buyer_kyc_search']);
// Route::get('/all_buyer_kyc_details', [BuyerkycdetailsController::class, 'all_buyer_kyc_details']);




// <------Catgory-management-end ------>

// Route::get('/contact_search', [ContactManagementController::class, 'contact_search']);




// Route::get('/contact-us-filters', [ContactManagementController::class, 'filters']);
Route::post('/contact_search', [ContactManagementController::class, 'contact_search'])->name('contact_search');
Route::post('/resolve_contact', [ContactManagementController::class, 'resolve_contact']);
Route::get('/all_contact', [ContactManagementController::class, 'all_contact']);
Route::post('/contact_management_export', [ContactManagementController::class, 'contact_management_export'])->name('contact_management_export');



// <------Contact Us Management Start------>





// <------Contact Us Management End ------>
Route::get('/logout', [AdminController::class, 'logout']);






//broker=======================BrokerKycValid======================================================
//=================================================================================================
Route::get('/brokers/profile', [BrokerController::class, 'index'])->name('broker_profile');
 Route::get('brokers_register', function() {
    return redirect('/')->with('error', 'Please login first!');
});
Route::middleware([BrokerValid::class])->group(function () {
    Route::get('/brokers/kyc', [BrokerController::class, 'varification'])->name('broker_varification');

    Route::get('/brokers/Schedule-now', [BrokerController::class, 'schedule_now']);

    Route::post('brokers_register', [BrokerController::class, 'register'])->name('broker_register');
    Route::post('brokers_profile_image', [BrokerController::class, 'profile_image'])->name('broker_profile_image');
    Route::post('/brokers/kyc-upload', [BrokerController::class, 'kyc_upload'])->name('kyc_upload');


    Route::get('/broker/notification', [BrokerController::class, 'notification'])->name('broker.notification');
    Route::middleware([BrokerKycValid::class])->group(function () {
        Route::get('/brokers/deals', [BrokerController::class, 'deals'])->name('broker_deals');
        Route::get('/brokers/getDeals/{id}', [BrokerController::class, 'get_deals'])->name('broker_get_deals');
        Route::post('/brokers/deals-create', [BrokerController::class, 'deals_create'])->name('deals_create');
        Route::delete('/deals/{id}', [BrokerController::class, 'dealDelete'])->name('deals.dealDelete');
        Route::get('/brokers/editDeal/{id}', [BrokerController::class, 'edit_deal'])->name('broker_edit_deal');
        Route::post('/brokers/updateDeal/{id}', [BrokerController::class, 'update_deal'])->name('broker_update_deal');
        Route::get('/brokers/getDeal/{id}', [BrokerController::class, 'getDeal'])->name('getDeal');




        Route::get('/brokers/payment_method', [BrokerController::class, 'payment_method'])->name('payment_method');
        Route::post('brokers/card_delete', [BrokerController::class, 'broker_card_delete']);

        Route::post('/brokers/broker_bank_add', [BrokerController::class, 'broker_bank_add'])->name('broker_bank_add');
        Route::get('/brokers/user_rating/{id}', [BrokerController::class, 'user_rating'])->name('user_rating');
        Route::post('/brokers/add_rating', [BrokerController::class, 'add_rating']);

        Route::post('broker/getAllTransaction', [BrokerController::class, 'getAllTransaction'])->name('broker.getAllTransaction');
        Route::get('/brokers/transaction', [BrokerController::class, 'transaction'])->name('broker.transaction');
        Route::post('broker/getTransactionCsv', [BrokerController::class, 'getTransactionCsv'])->name('broker.getTransactionCsv');

        Route::post('broker/getAllOrders', [BrokerController::class, 'getAllOrders'])->name('broker.getAllOrders');
        Route::get('/brokers/orders', [BrokerController::class, 'orders'])->name('broker.orders');
        Route::post('broker/getOrderCsv', [BrokerController::class, 'getOrderCsv'])->name('broker.getOrderCsv');

        Route::post('broker/status_change_parcel', [BrokerController::class, 'status_change_parcel'])->name('broker.status_change_parcel');
        Route::post('broker/dispatch_parcel', [BrokerController::class, 'dispatch_parcel'])->name('broker.dispatch_parcel');
        Route::post('broker/delivered_parcel', [BrokerController::class, 'delivered_parcel'])->name('broker.delivered_parcel');
    });
});



// ============================================================================================================
// ============================================================================================================
// ================================== USER DASHBOAD SECTION ===================================================
// ============================================================================================================
// ============================================================================================================

Route::middleware([UserValid::class])->group(function () {

    Route::get('user/signup-as-broker/{email}', [UserDasboardController::class, 'signupasbroker'])->name('user.signupasbroker');
    Route::get('user/profile', [UserDasboardController::class, 'profile'])->name('user.profile');
    Route::post('user/profilebyId', [UserDasboardController::class, 'profilebyId'])->name('profilebyId');
    Route::post('user/sell_on_sumo_direct', [UserDasboardController::class, 'sell_on_sumo_direct'])->name('sell_on_sumo_direct');
    Route::post('user/profile-update', [UserDasboardController::class, 'profile_update'])->name('user.profile_update');
    Route::get('user/user_email_varify_send_otp/{user_id}', [UserDasboardController::class, 'user_email_varify_send_otp'])->name('user.user_email_varify_send_otp');
    Route::post('user/user_email_varify_send_otp_submit', [UserDasboardController::class, 'user_email_varify_send_otp_submit'])->name('user.user_email_varify_send_otp_submit');

    Route::get('user/user_mobile_varify_send_otp/{user_id}', [UserDasboardController::class, 'user_mobile_varify_send_otp'])->name('user.user_mobile_varify_send_otp');
    Route::post('user/user_mobile_varify_send_otp_submit', [UserDasboardController::class, 'user_mobile_varify_send_otp_submit'])->name('user.user_mobile_varify_send_otp_submit');

    Route::post('user/profile-update-otp', [UserDasboardController::class, 'profile_update_otp'])->name('user.profile_update_otp');
    Route::get('user/delivery-address', [UserDasboardController::class, 'delivery_address'])->name('user.delivery_address');
    Route::get('user/get-delivery-address/{id}', [UserDasboardController::class, 'get_delivery_address'])->name('user.get_delivery_address');
    Route::get('user/delivery-address-delete/{id}', [UserDasboardController::class, 'deliver_add_delete'])->name('user.deliver_add_delete');
    Route::get('user/billing-address-delete/{id}', [UserDasboardController::class, 'billing_add_delete'])->name('user.billing_add_delete');
    Route::get('user/billing-address', [UserDasboardController::class, 'billing_address'])->name('user.billing_address');
    Route::post('user/edit_address_data', [UserDasboardController::class, 'edit_address_data'])->name('user.edit_address_data');
    Route::post('user/update_delivery_address', [UserDasboardController::class, 'update_delivery_address'])->name('user.update_delivery_address');


    // Route::get('user/billing-address-delete/{id}', [UserDasboardController::class, 'billing_address_delete'])->name('user.billing_address_delete');
    Route::get('user/verification', [UserDasboardController::class, 'verification'])->name('user.verification');
    Route::get('user/Schedule-now', [UserDasboardController::class, 'schedule_now']);
    Route::get('user/deals', [UserDasboardController::class, 'deals'])->name('user.deals');
    Route::post('broker-rating', [UserDasboardController::class, 'brokerRating'])->name('broker.rating');
    Route::post('user/add_broker_ratting', [UserDasboardController::class, 'add_broker_ratting'])->name('user.add_broker_ratting');
    Route::put('user/update_broker_ratting', [UserDasboardController::class, 'add_broker_ratting'])->name('user.update_broker_ratting');

    Route::get('/user/getAllDeal', [UserDasboardController::class, 'getalldeals'])->name('user.getAllDeal');
    Route::get('user/interests', [UserDasboardController::class, 'interests'])->name('user.interests');
    Route::post('user/setInterest', [UserDasboardController::class, 'setInterest'])->name('user.setInterest');

    Route::post('user/setInterestdelete', [UserDasboardController::class, 'setInterestdelete'])->name('user.setInterestdelete');


    Route::get('user/payment-method', [UserDasboardController::class, 'payment_method'])->name('user.payment_method');
    Route::get('user/transactions', [UserDasboardController::class, 'transactions'])->name('user.transactions');
    Route::get('user/orders', [UserDasboardController::class, 'orders'])->name('user.orders');

    Route::post('user/getAllTransaction', [UserDasboardController::class, 'getAllTransaction'])->name('user.getAllTransaction');
    Route::post('user/getTransactionCsv', [UserDasboardController::class, 'getTransactionCsv'])->name('user.getTransactionCsv');

    Route::post('user/getAllOrders', [UserDasboardController::class, 'getAllOrders'])->name('user.getAllOrders');
    Route::post('user/getOrdersCsv', [UserDasboardController::class, 'getOrdersCsv'])->name('user.getOrdersCsv');

    Route::get('user/logout', [UserDasboardController::class, 'logout'])->name('user.logout');

    Route::get('/user/notification', [UserDasboardController::class, 'notification'])->name('user.notification');
    Route::get('/user/get_notification', [UserDasboardController::class, 'get_notification'])->name('user.getnotification');

    Route::post('/user/profile_image', [UserDasboardController::class, 'profile_image'])->name('user_profile_image');
    Route::post('/user/kyc-upload', [UserDasboardController::class, 'kyc_upload'])->name('user.kyc_upload');
    Route::post('/user/cancel_self_deal', [UserDasboardController::class, 'cancel_self_deal'])->name('user.cancel_self_deal');
});

Route::get('/sumo-rating', [PostController::class, 'sumo_rating']);


Route::get('/updateapp', function () {
    \Artisan::call('make:model ContactManagement -mcr');
    echo 'dump-autoload complete';
});

Route::get('/clear', function () {
    \Artisan::call('config:cache');
    \Artisan::call('cache:clear');
    \Artisan::call('route:clear');
    \Artisan::call('view:clear');
    \Artisan::call('config:clear');

    echo 'dump-autoload complete';
});


Route::get('/sendsms', function () {
    sendMessage('Sumo Testing', '+918490993489');

    dd('done');
});


Route::get('/dealcheckjob', [DealManagementController::class, 'jobtest'])->name('jobtest');
Route::get('/stripecheck', [DealManagementController::class, 'stripecheck'])->name('stripecheck');
//Route::post('webhook', [DealManagementController::class, 'handleStripeWebhook']);
//Route::get('webhook', [DealManagementController::class, 'stripe_webhook_bill_now_charge']);  //yaha se krna hai bill now ka webhook setup krna hai then job per kaam krna

// Route::get('/Schedule-now', function () {
//     return view('schedulenow');
// });
Route::get('/check_currency', [DealManagementController::class, 'check_currency'])->name('check_currency');
