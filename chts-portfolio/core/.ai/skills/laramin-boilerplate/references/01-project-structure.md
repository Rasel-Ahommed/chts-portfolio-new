# 01 — Project Structure

## Root Layout

```
project-root/
├── assets/                          # Public static assets (CSS, JS, images, fonts)
│   ├── admin/                       # Admin panel assets (CSS, JS, images)
│   ├── errors/                      # Error page assets
│   ├── font/                        # Custom fonts
│   ├── global/                      # Shared assets (Bootstrap, jQuery, FontAwesome, etc.)
│   ├── images/                      # Uploaded/system images
│   │   ├── default.png              # Fallback placeholder image
│   │   ├── logo_icon/               # Site logo and favicon
│   │   ├── user/profile/            # User profile images
│   │   ├── seo/                     # SEO images
│   │   ├── frontend/{section}/      # CMS frontend section images
│   │   ├── gateway/                 # Payment gateway images
│   │   ├── withdraw_method/         # Withdraw method images
│   │   ├── extensions/              # Extension icons
│   │   ├── language/                # Language flag icons
│   │   ├── push_notification/       # Push notification images
│   │   └── maintenance/             # Maintenance mode image
│   ├── support/                     # Support ticket attachments
│   ├── verify/                      # KYC verification documents
│   ├── templates/                   # Frontend template assets
│   └── in_app_purchase_config/      # In-app purchase configuration files
├── core/                            # Laravel application root
├── database.sql                     # Full database dump
├── index.php                        # Entry point (loads core/public/index.php)
├── install/                         # Installer wizard
└── update_database/                 # SQL migration patches per version
```

## Core Application (`core/`)

```
core/
├── app/
│   ├── Constants/
│   │   ├── Status.php               # All status constants (ENABLE, DISABLE, PAYMENT_*, TICKET_*, etc.)
│   │   └── FileInfo.php             # File path and size definitions for all uploadable assets
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/               # Admin panel controllers (one per module)
│   │   │   │   ├── AdminController.php
│   │   │   │   ├── ManageUsersController.php
│   │   │   │   ├── DepositController.php
│   │   │   │   ├── WithdrawalController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   ├── GeneralSettingController.php
│   │   │   │   ├── FrontendController.php
│   │   │   │   ├── PageBuilderController.php
│   │   │   │   ├── NotificationController.php
│   │   │   │   ├── LanguageController.php
│   │   │   │   ├── ExtensionController.php
│   │   │   │   ├── SupportTicketController.php
│   │   │   │   ├── SubscriberController.php
│   │   │   │   ├── AutomaticGatewayController.php
│   │   │   │   ├── ManualGatewayController.php
│   │   │   │   ├── WithdrawMethodController.php
│   │   │   │   ├── CronConfigurationController.php
│   │   │   │   ├── KycController.php
│   │   │   │   ├── SystemController.php
│   │   │   │   └── Auth/            # Admin auth controllers
│   │   │   ├── User/                # User-facing controllers
│   │   │   │   ├── UserController.php
│   │   │   │   ├── ProfileController.php
│   │   │   │   ├── AuthorizationController.php
│   │   │   │   ├── WithdrawController.php
│   │   │   │   └── Auth/            # User auth controllers
│   │   │   ├── Api/                 # API controllers (mirrors User/ structure)
│   │   │   ├── Gateway/             # Payment gateway processor controllers
│   │   │   ├── Controller.php       # Base controller
│   │   │   ├── SiteController.php   # Public pages (home, contact, blog, etc.)
│   │   │   ├── TicketController.php # Guest/user support ticket (uses trait)
│   │   │   └── CronController.php   # Cron job executor
│   │   ├── Helpers/
│   │   │   └── helpers.php          # Global helper functions (autoloaded via composer)
│   │   └── Middleware/              # All middleware classes
│   ├── Lib/                         # Utility library classes (NOT services, NOT repositories)
│   │   ├── FileManager.php          # File upload/remove/directory management
│   │   ├── FormProcessor.php        # Dynamic form generation and validation
│   │   ├── Searchable.php           # Eloquent Builder mixin for search/filter/dateFilter
│   │   ├── Captcha.php              # Custom + Google reCAPTCHA
│   │   ├── CurlRequest.php          # cURL GET/POST wrapper
│   │   ├── ClientInfo.php           # IP info and browser/OS detection
│   │   ├── GoogleAuthenticator.php  # 2FA TOTP implementation
│   │   ├── SocialLogin.php          # OAuth social login handler
│   │   ├── Intended.php             # Post-login redirect manager
│   │   ├── RequiredConfig.php       # Setup wizard progress tracker
│   │   └── UserNotificationSender.php # Bulk/single notification dispatcher
│   ├── Models/                      # Eloquent models (flat, no subdirectories)
│   ├── Notify/                      # Notification engine (email, SMS, push)
│   ├── Providers/
│   │   └── AppServiceProvider.php   # Registers Searchable mixin, view composers, config
│   ├── Rules/
│   │   └── FileTypeValidate.php     # Custom validation rule for file extensions
│   ├── Traits/
│   │   ├── GlobalStatus.php         # Adds status toggle, badges, active/inactive scopes
│   │   ├── SupportTicketManager.php # Full ticket CRUD (used by 3 controllers)
│   │   ├── UserNotify.php           # User scopes for notification segmentation
│   │   └── ApiQuery.php             # API query builder (limit, pagination, calc)
│   └── View/Components/             # Blade components (Captcha, ConfirmationModal, ViserForm, FormGenerator)
├── config/                          # Standard Laravel config files
├── database/                        # Migrations, seeders, factories (mostly unused — SQL dumps used instead)
├── resources/views/
│   ├── admin/                       # Admin panel views
│   │   ├── layouts/
│   │   │   ├── app.blade.php        # Auth layout (sidebar + topnav + content)
│   │   │   └── master.blade.php     # Base HTML shell (head, scripts, styles)
│   │   ├── partials/                # Sidebar, topnav, breadcrumb
│   │   └── {module}/               # Module-specific views (users/, deposit/, etc.)
│   ├── components/                  # Blade component views
│   ├── partials/                    # Shared partials (notify, captcha, SEO, push_script)
│   └── templates/{name}/           # Frontend templates (swappable themes)
│       ├── user/                    # User dashboard views
│       ├── partials/                # Header, footer
│       └── sections.json            # CMS section definitions
├── routes/
│   ├── web.php                      # Public routes (site, ticket)
│   ├── admin.php                    # Admin routes (admin.* prefix)
│   ├── user.php                     # User routes (user.* prefix)
│   ├── api.php                      # API routes (api.* prefix)
│   └── ipn.php                      # Payment gateway IPN callbacks
└── composer.json                    # Dependencies and autoload config
```

## Key Structural Rules

1. **Models are always flat** — all in `app/Models/`, no subdirectories, no namespacing by domain.
2. **Controllers are grouped by actor** — `Admin/`, `User/`, `Api/`, `Gateway/`, plus root-level shared controllers.
3. **No Service layer** — business logic lives in controllers, helpers, Lib classes, or Traits.
4. **No Repository layer** — Eloquent is called directly in controllers.
5. **Assets are OUTSIDE `core/`** — the `assets/` directory is at the project root, not in `core/public/`.
6. **Database is managed via SQL dumps** — not Laravel migrations. The `database.sql` file is the source of truth. Version patches go in `update_database/`.
7. **Templates are swappable** — frontend views live under `resources/views/templates/{name}/` and are selected via `gs('active_template')`.
8. **Helpers are autoloaded** — `app/Http/Helpers/helpers.php` is registered in `composer.json` `files` autoload.
