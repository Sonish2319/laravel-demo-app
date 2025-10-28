<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\System\User\UserController;
use App\Http\Controllers\System\Role\RoleController;
use App\Http\Controllers\System\File\FileController;
use App\Http\Controllers\System\Team\TeamController;
use App\Http\Controllers\System\Menu\MenuController;
use App\Http\Controllers\System\Auth\LoginController;
use App\Http\Controllers\System\Staff\StaffController;
use App\Http\Controllers\System\Module\ModuleController;
use App\Http\Controllers\System\Config\ConfigController;
use App\Http\Controllers\System\Content\ContentController;
use App\Http\Controllers\System\Gallery\GalleryController;
use App\Http\Controllers\System\Profile\ProfileController;
use App\Http\Controllers\System\Position\PositionController;
use App\Http\Controllers\System\Document\DocumentController;
use App\Http\Controllers\System\LoginLog\LoginLogController;
use App\Http\Controllers\System\Bulletin\BulletinController;
use App\Http\Controllers\System\Category\CategoryController;
use App\Http\Controllers\System\Dashboard\DashboardController;
use App\Http\Controllers\System\Permission\PermissionController;
use App\Http\Controllers\System\ActivityLog\ActivityLogController;
use App\Http\Controllers\System\BulletinType\BulletinTypeController;
use App\Http\Controllers\System\Designation\DesignationController;
use App\Http\Controllers\System\DocumentType\DocumentTypeController;
use App\Http\Controllers\System\Faq\FaqController;
use App\Http\Controllers\System\Link\LinkController;
use App\Http\Controllers\System\Localization\LocalizationController;
use App\Http\Controllers\System\PreviousEd\PreviousEdController;
use App\Http\Controllers\System\Project\ProjectController;
use App\Http\Controllers\System\Feedback\FeedbackController;

Route::group(['prefix' => 'system/'], function () {

        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form')->middleware('checkIfLoggedIn');
        Route::post('/login', [LoginController::class, 'login'])->name('login')->middleware('loginLogs');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

        //Forgot Password

        Route::get('/reset-password', [LoginController::class, 'resetPasswordForm'])->name('resetPasswordForm');
        Route::post('/reset-passwords', [LoginController::class, 'resetPassword'])->name('reset.Password');

        Route::get('/reset-password/{token}', [LoginController::class, 'setNewPasswordForm'])->name('setNewPasswordForm');
        Route::post('/reset-password', [LoginController::class, 'setNewPassword'])->name('setNewPassword');

        Route::get('/set-password', [LoginController::class, 'setPasswordForm'])->name('login.setPasswordForm');
        Route::post('/set-password', [LoginController::class, 'setPassword'])->name('login.setPassword');


        Route::group(['middleware' => ['systemAuth', 'checkRolePermission']], function () {

                Route::get('/home', [DashboardController::class, 'index'])->name('home.index');

                //Profile
                Route::get('/my-profile', [ProfileController::class, 'viewProfile'])->name('my-profile');
                Route::get('/update-profile-form', [ProfileController::class, 'updateProfileForm'])->name('update-profile-form');
                Route::post('/update-profile', [ProfileController::class, 'updateProfile'])->name('update-profile');
                Route::get('/update-password-form', [ProfileController::class, 'updatePasswordForm'])->name('update-password-form');
                Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('update-password');

                //Config
                Route::resource('/configs', ConfigController::class);
                Route::get('/configs/change-status/{id}', [ConfigController::class, 'changeStatus']);

                //Activity Log
                Route::resource('/activity-logs', ActivityLogController::class);

                //Menu
                Route::resource('/menus', MenuController::class);
                Route::get('/get-menu-info', [MenuController::class, 'getMenuInfo'])->name('get-menu-info');
                Route::get('/menus/{menuId}/submenus', [MenuController::class, 'showSubMenus'])->name('system.menu.newMenu');
                Route::get('/menus/change-status/{id}', [MenuController::class, 'changeStatus']);

                //Category
                Route::resource('/categories', CategoryController::class);

                //Content
                Route::resource('/contents', ContentController::class);

                //Category
                Route::resource('/login-logs', LoginLogController::class);

                //User
                Route::resource('/users', UserController::class);
                Route::get('/users/change-status/{id}', [UserController::class, 'changeStatus']);
                Route::get('/resend-password/{id}', [UserController::class, 'resendPassword'])->name('resendPassword');
                Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');

                //Role
                Route::resource('/roles', RoleController::class);

                //Permission
                Route::resource('/permissions', PermissionController::class);

                //Module
                Route::resource('/modules', ModuleController::class);

                //Staff
                Route::resource('/staffs', StaffController::class);
                Route::get('/staffs/change-status/{id}', [StaffController::class, 'changeStatus']);
                Route::get('/staffs/staffs/change-status/{id}', [StaffController::class, 'changeStatus']);

                //PreviousEds
                Route::resource('/previousEds', PreviousEdController::class);
                Route::get('/previousEds/change-status/{id}', [PreviousEdController::class, 'changeStatus']);

                //Document_Type
                Route::resource('/document_types', DocumentTypeController::class);
                Route::get('/document_types/change-status/{id}', [DocumentTypeController::class, 'changeStatus']);

                //Document
                Route::resource('/documents', DocumentController::class);
                Route::post('/toggleMarqueeStatus', [DocumentController::class, 'toggleMarqueeStatus'])->name('toggleMarqueeStatus');
                Route::post('/toggle-notice-status', [DocumentController::class, 'toggleNoticeStatus'])->name('toggleNoticeStatus');
                Route::get('/documents/change-status/{id}', [DocumentController::class, 'changeStatus']);

                //Post
                Route::resource('/contents', ContentController::class);
                Route::get('/contents/change-status/{id}', [ContentController::class, 'changeStatus']);

                //Gallery
                Route::resource('/galleries', GalleryController::class);
                Route::get('/galleries/change-status/{id}', [GalleryController::class, 'changeStatus']);

                Route::resource('/files', FileController::class);
                Route::get('/files/change-feature/{id}', [FileController::class, 'changeFeature'])->name('changeFeature');
                Route::get('/files/toggle-notice/{id}', [FileController::class, 'toggleNotice'])->name('toggleNotice');
                Route::post('/files/toggle-notice/{id}', [FileController::class, 'toggleGalleryNotice'])->name('toggleGalleryNotice');
                Route::post('/files/toggle-slider/{id}', [FileController::class, 'toggleSlider'])->name('toggleSlider');
                Route::post('/files/save-slider-description', [FileController::class, 'saveSliderDescription'])->name('saveSliderDescription');


                //Position
                Route::resource('/positions', PositionController::class);
                Route::get('/positions/change-status/{id}', [PositionController::class, 'changeStatus']);

                //Designation
                Route::resource('/designations', DesignationController::class);
                Route::get('/designations/change-status/{id}', [DesignationController::class, 'changeStatus']);

                //Bulletin
                Route::resource('/bulletins', BulletinController::class);
                Route::get('/bulletins/change-status/{id}', [BulletinController::class, 'changeStatus']);

                //Team
                Route::resource('/teams', TeamController::class);
                Route::get('/teams/change-status/{id}', [TeamController::class, 'changeStatus']);
                Route::get('/teams/teams/change-status/{id}', [TeamController::class, 'changeStatus']);

                //Project
                Route::resource('/projects', ProjectController::class);
                Route::get('/projects/change-status/{id}', [ProjectController::class, 'changeStatus']);

                //Faqs
                Route::resource('/faqs', FaqController::class);
                Route::get('/faqs/change-status/{id}', [FaqController::class, 'changeStatus']);

                //Links
                Route::resource('/links', LinkController::class);
                Route::get('/links/change-status/{id}', [LinkController::class, 'changeStatus']);

                //Feedbacks
                Route::resource('/feedbacks', FeedbackController::class);


                //BulletinType
                Route::resource('/bulletin_types', BulletinTypeController::class);
                Route::get('/bulletin_types/change-status/{id}', [BulletinTypeController::class, 'changeStatus']);
        });

        Route::get('/sub-document-types', [DocumentTypeController::class, 'getSubDocumentType'])->name('getSubDocumentType');

        Route::get('/locale/{lang}', [LocalizationController::class, 'setLanguage'])->name('set-language');
});
