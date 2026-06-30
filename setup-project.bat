cd C:\laragon\www\donasi-app

:: ==============================
:: APP
:: ==============================

mkdir app\Http\Controllers\Admin
mkdir app\Http\Controllers\Auth
mkdir app\Http\Controllers\User
mkdir app\Http\Middleware

type nul > app\Http\Controllers\Auth\AuthenticatedSessionController.php
type nul > app\Http\Controllers\Auth\RegisteredUserController.php

type nul > app\Http\Controllers\Admin\AdminDashboardController.php
type nul > app\Http\Controllers\Admin\AdminCampaignController.php
type nul > app\Http\Controllers\Admin\AdminDonationController.php
type nul > app\Http\Controllers\Admin\AdminRequestController.php
type nul > app\Http\Controllers\Admin\ReportController.php

type nul > app\Http\Controllers\User\UserDashboardController.php

type nul > app\Http\Controllers\HomeController.php
type nul > app\Http\Controllers\CampaignController.php
type nul > app\Http\Controllers\DonationController.php
type nul > app\Http\Controllers\CampaignRequestController.php

type nul > app\Http\Middleware\AdminMiddleware.php

type nul > app\Models\Campaign.php
type nul > app\Models\Donation.php
type nul > app\Models\CampaignRequest.php


:: ==============================
:: DATABASE
:: ==============================

mkdir database\migrations
mkdir database\seeders

type nul > database\migrations\create_campaigns_table.php
type nul > database\migrations\create_donations_table.php
type nul > database\migrations\create_campaign_requests_table.php

type nul > database\seeders\DatabaseSeeder.php


:: ==============================
:: RESOURCES VIEWS
:: ==============================

mkdir resources\views\layouts
mkdir resources\views\auth
mkdir resources\views\campaigns
mkdir resources\views\donations
mkdir resources\views\campaign-requests
mkdir resources\views\user

mkdir resources\views\admin
mkdir resources\views\admin\campaigns
mkdir resources\views\admin\donations
mkdir resources\views\admin\requests
mkdir resources\views\admin\reports

type nul > resources\views\layouts\app.blade.php
type nul > resources\views\layouts\admin.blade.php

type nul > resources\views\auth\login.blade.php
type nul > resources\views\auth\register.blade.php

type nul > resources\views\home.blade.php

type nul > resources\views\campaigns\index.blade.php
type nul > resources\views\campaigns\show.blade.php

type nul > resources\views\donations\create.blade.php

type nul > resources\views\campaign-requests\create.blade.php

type nul > resources\views\user\dashboard.blade.php

type nul > resources\views\admin\dashboard.blade.php

type nul > resources\views\admin\campaigns\index.blade.php
type nul > resources\views\admin\campaigns\create.blade.php
type nul > resources\views\admin\campaigns\edit.blade.php

type nul > resources\views\admin\donations\index.blade.php
type nul > resources\views\admin\donations\show.blade.php

type nul > resources\views\admin\requests\index.blade.php
type nul > resources\views\admin\requests\show.blade.php

type nul > resources\views\admin\reports\index.blade.php
type nul > resources\views\admin\reports\donations-pdf.blade.php
type nul > resources\views\admin\reports\campaigns-pdf.blade.php
type nul > resources\views\admin\reports\requests-pdf.blade.php


:: ==============================
:: ROUTES
:: ==============================

type nul > routes\web.php


:: ==============================
:: STORAGE DONATION PROOF
:: ==============================

mkdir public\uploads
mkdir public\uploads\campaigns
mkdir public\uploads\donations


:: ==============================
:: OPTIONAL
:: ==============================

mkdir resources\views\components
mkdir resources\views\partials

echo Struktur folder dan file berhasil dibuat.