<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Cashier\LabCashierController;
use App\Http\Controllers\Cashier\MedicationCashierController;
use App\Http\Controllers\Cashier\QuickServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Doctor\DiagnosisController;
use App\Http\Controllers\Doctor\DoctorHistoryController;
use App\Http\Controllers\Doctor\DoctorLabController;
use App\Http\Controllers\Doctor\EncounterController;
use App\Http\Controllers\Doctor\LabRequestController;
use App\Http\Controllers\Doctor\MedicationRequestController;
use App\Http\Controllers\Doctor\OrderSheetController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LabCategoryController;
use App\Http\Controllers\Laboratorist\LabController;
use App\Http\Controllers\LabTestController;
use App\Http\Controllers\MedicineCategoryController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Nurse\NurseOrderController;
use App\Http\Controllers\NurseController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientLabController;
use App\Http\Controllers\PatientRecordController;
use App\Http\Controllers\PatientVisitController;
use App\Http\Controllers\Pharmacy\PharmacyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [UserController::class, 'welcome'])->name('welcome');
Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('checklogin');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/read/{id}', [NotificationController::class, 'markRead'])
        ->name('notifications.read');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.readAll');

    Route::post('/notifications/clear-read', [NotificationController::class, 'clearRead'])
        ->name('notifications.clearRead');

    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])
        ->name('notifications.unread');

    // DOCTOR: today's visit is created automatically (history / diagnosis / order / lab / medication)
    Route::get('/doctor/patients/{patient}/today/{action}', [DoctorController::class, 'todayVisit'])
        ->whereIn('action', ['history', 'diagnosis', 'order', 'lab', 'medication'])
        ->name('doctor.today.visit');

    // CHAT: doctor / nurse / laboratory (direct + group, linked to patients, file sharing)
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::post('/', [ChatController::class, 'store'])->name('store');
        Route::get('/unread-count', [ChatController::class, 'unreadCount'])->name('unread');
        Route::get('/patients/search', [ChatController::class, 'searchPatients'])->name('patients.search');
        Route::get('/files/{attachment}', [ChatController::class, 'attachment'])->name('attachment');
        Route::get('/{conversation}', [ChatController::class, 'show'])->name('show');
        Route::get('/{conversation}/poll', [ChatController::class, 'poll'])->name('poll');
        Route::post('/{conversation}/messages', [ChatController::class, 'send'])->name('send');
        Route::post('/{conversation}/participants', [ChatController::class, 'addParticipants'])->name('participants');
        Route::post('/{conversation}/patients', [ChatController::class, 'addPatients'])->name('patients');
        Route::post('/{conversation}/rename', [ChatController::class, 'rename'])->name('rename');
        Route::post('/{conversation}/leave', [ChatController::class, 'leave'])->name('leave');
    });

    // FREE ACTIVATION
    Route::get(
        '/patients/activate/{id}',
        [PatientController::class, 'showActivationForm']
    )->name('patients.activate.form');

    Route::post(
        '/patients/activate/{id}',
        [PatientController::class, 'activatePatient']
    )->name('patients.activate.submit');

    // ACTIVATION HISTORY
    Route::get(
        '/patients/{id}/history',
        [PatientController::class, 'activationHistory']
    )->name('patients.history');

    // REACTIVATION FORM (GET)
    Route::get(
        '/patients/reactivate/form/{id}',
        [PatientController::class, 'showReactivationForm']
    )->name('patients.reactivate.form');

    // REACTIVATION SUBMIT (POST)
    Route::post(
        '/patients/reactivate/submit/{id}',
        [PatientController::class, 'reactivatePatient']
    )->name('patients.reactivate.submit');
    Route::prefix('admin/lab-tests')
        ->middleware(['auth'])
        ->group(function () {

            Route::get(
                '/',
                [LabTestController::class, 'index']
            )->name('lab-tests.index');

            Route::get(
                '/create',
                [LabTestController::class, 'create']
            )->name('lab-tests.create');

            Route::post(
                '/store',
                [LabTestController::class, 'store']
            )->name('lab-tests.store');

            Route::get(
                '/edit/{id}',
                [LabTestController::class, 'edit']
            )->name('lab-tests.edit');

            Route::put(
                '/update/{id}',
                [LabTestController::class, 'update']
            )->name('lab-tests.update');

            Route::delete(
                '/delete/{id}',
                [LabTestController::class, 'destroy']
            )->name('lab-tests.destroy');
        });

    Route::prefix('admin/medicines')
        ->middleware(['auth'])
        ->group(function () {

            Route::get(
                '/',
                [MedicineController::class, 'index']
            )->name('medicines.index');

            Route::get(
                '/create',
                [MedicineController::class, 'create']
            )->name('medicines.create');

            Route::post(
                '/store',
                [MedicineController::class, 'store']
            )->name('medicines.store');

            Route::get(
                '/edit/{id}',
                [MedicineController::class, 'edit']
            )->name('medicines.edit');

            Route::put(
                '/update/{id}',
                [MedicineController::class, 'update']
            )->name('medicines.update');

            Route::delete(
                '/delete/{id}',
                [MedicineController::class, 'destroy']
            )->name('medicines.destroy');

            Route::post(
                '/{id}/adjust-stock',
                [MedicineController::class, 'adjustStock']
            )->name('medicines.adjustStock');
        });

    Route::prefix('admin/medicine-categories')
        ->middleware(['auth'])
        ->group(function () {

            Route::get(
                '/',
                [MedicineCategoryController::class, 'index']
            )->name('medicine-categories.index');

            Route::get(
                '/create',
                [MedicineCategoryController::class, 'create']
            )->name('medicine-categories.create');

            Route::post(
                '/store',
                [MedicineCategoryController::class, 'store']
            )->name('medicine-categories.store');

            Route::get(
                '/edit/{id}',
                [MedicineCategoryController::class, 'edit']
            )->name('medicine-categories.edit');

            Route::put(
                '/update/{id}',
                [MedicineCategoryController::class, 'update']
            )->name('medicine-categories.update');

            Route::delete(
                '/delete/{id}',
                [MedicineCategoryController::class, 'destroy']
            )->name('medicine-categories.destroy');
        });

    Route::prefix('admin/services')
        ->middleware(['auth'])
        ->group(function () {

            Route::get(
                '/',
                [ServiceController::class, 'index']
            )->name('services.index');

            Route::get(
                '/create',
                [ServiceController::class, 'create']
            )->name('services.create');

            Route::post(
                '/store',
                [ServiceController::class, 'store']
            )->name('services.store');

            Route::get(
                '/edit/{id}',
                [ServiceController::class, 'edit']
            )->name('services.edit');

            Route::put(
                '/update/{id}',
                [ServiceController::class, 'update']
            )->name('services.update');

            Route::delete(
                '/delete/{id}',
                [ServiceController::class, 'destroy']
            )->name('services.destroy');
        });

    Route::prefix('admin/lab-categories')
        ->middleware(['auth'])
        ->group(function () {

            // LIST PAGE
            Route::get(
                '/',
                [LabCategoryController::class, 'index']
            )->name('lab-categories.index');

            // CREATE FORM
            Route::get(
                '/create',
                [LabCategoryController::class, 'create']
            )->name('lab-categories.create');

            // STORE NEW DATA
            Route::post(
                '/store',
                [LabCategoryController::class, 'store']
            )->name('lab-categories.store');

            // SHOW SINGLE RECORD (optional)
            Route::get(
                '/show/{id}',
                [LabCategoryController::class, 'show']
            )->name('lab-categories.show');

            // EDIT FORM
            Route::get(
                '/edit/{id}',
                [LabCategoryController::class, 'edit']
            )->name('lab-categories.edit');

            // UPDATE RECORD
            Route::put(
                '/update/{id}',
                [LabCategoryController::class, 'update']
            )->name('lab-categories.update');

            // DELETE RECORD
            Route::delete(
                '/delete/{id}',
                [LabCategoryController::class, 'destroy']
            )->name('lab-categories.destroy');

        });

    Route::get(
        '/profile',
        [UserController::class, 'profile']
    )->name('profile');

    Route::get(
        '/profile/edit',
        [UserController::class, 'editProfile']
    )->name('profile.edit');

    Route::put(
        '/profile/update',
        [UserController::class, 'updateProfile']
    )->name('profile.update');
    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT (ADMIN ONLY)
    |--------------------------------------------------------------------------
    */
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggleStatus');

    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */
    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    /*
    |--------------------------------------------------------------------------
    | REPORTS
    |--------------------------------------------------------------------------
    */
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    /*
    |--------------------------------------------------------------------------
    | RECEPTION
    |--------------------------------------------------------------------------
    */
    Route::get('/cashier/dashboard', [DashboardController::class, 'cashierDashboard'])
        ->name('cashier.dashboard');

    /*
    |--------------------------------------------------------------------------
    | NURSE
    |--------------------------------------------------------------------------
    */
    Route::get('/nurse/dashboard', [DashboardController::class, 'nurseDashboard'])
        ->name('nurse.dashboard');

    /*
    |--------------------------------------------------------------------------
    | DOCTOR
    |--------------------------------------------------------------------------
    */
    Route::get('/doctor/dashboard', [DashboardController::class, 'doctorDashboard'])
        ->name('doctor.dashboard');

    /*
    |--------------------------------------------------------------------------
    | LAB
    |--------------------------------------------------------------------------
    */
    Route::get('/lab/dashboard', [DashboardController::class, 'labDashboard'])
        ->name('lab.dashboard');

    /*
    |--------------------------------------------------------------------------
    | PHARMACY
    |--------------------------------------------------------------------------
    */
    Route::get('/pharmacy/dashboard', [DashboardController::class, 'pharmacyDashboard'])
        ->name('pharmacy.dashboard');

    /*
    |--------------------------------------------------------------------------
    | DEFAULT DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    // show patients
    Route::get('/patients/{id}/show', [PatientController::class, 'show'])->name('patients.show');
    Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{id}', [PatientController::class, 'update'])->name('patients.update');

    Route::delete('/patients/{id}', [PatientController::class, 'destroy'])->name('patients.destroy');

    // FIXED ROUTE (your error)
    Route::post('/patients/{id}/discharge', [PatientController::class, 'discharge'])
        ->name('patients.discharge');

    Route::patch('/patients/{id}/status', [PatientController::class, 'updateStatus'])
        ->name('patients.status');

    Route::get('/invoices/{id}/payment', [InvoiceController::class, 'payment'])
        ->name('invoices.payment');

    Route::get('/invoices/{id}/payment',
        [InvoiceController::class, 'payment'])
        ->name('invoices.payment');

    Route::post('/invoices/{id}/pay', [InvoiceController::class, 'pay'])->name('invoices.pay');

    Route::post('/invoice/add-service',
        [InvoiceController::class, 'addService'])
        ->name('invoice.addService');
    Route::post('/invoices/{id}/approve', [InvoiceController::class, 'approve'])
        ->name('invoices.approve');

    Route::get('/invoices/{id}', [InvoiceController::class, 'show'])
        ->name('invoices.show');

    // Nurser works
    Route::prefix('nurse')->name('nurse.')->group(function () {
        // Route::get('nurse/patients', [NurseController::class, 'nursePatients'])->name('nurse.patients');
        Route::get('/patient/{id}/show', [NurseController::class, 'show'])->name('patients.show');

        Route::get('/patients', [NurseController::class, 'patients'])
            ->name('patients');

        Route::get(
            '/patients/{id}/history',
            [PatientController::class, 'activationHistory']
        )->name('patients.history');

        Route::post('/patients/{patient}/nurse-store', [NurseController::class, 'store'])
            ->name('patients.storeHistory');

        Route::get('/assessment/{patient}/create', [NurseController::class, 'create'])
            ->name('assessment.create');

        Route::post('/assessment/{patient}', [NurseController::class, 'store'])
            ->name('assessment.store');

    });

    Route::prefix('2')->name('doctor.')->group(function () {

        Route::get('/patients', [DoctorController::class, 'patients'])
            ->name('patients.index');

        Route::get('/patients/{patient}/history', [DoctorController::class, 'history'])
            ->name('patients.history');

        Route::post('/patients/{patient}/doctor-store', [DoctorController::class, 'store'])
            ->name('patients.storeHistory');
        Route::put(
            '/patient-records/{record}',
            [DoctorController::class, 'updatePatientRecord']
        )->name('patient-records.update');
        Route::put(
            '/doctor/history/{history}',
            [DoctorController::class, 'updateHistory']
        )->name('history.update');

    });

    Route::prefix('patients/{patient}')->group(function () {

        // history list
        Route::get('/records', [PatientRecordController::class, 'index'])
            ->name('patient.records.index');

        // create record (nurse)
        Route::get('/records/create', [PatientRecordController::class, 'create'])
            ->name('patient.records.create');

        // store record
        Route::post('/records', [PatientRecordController::class, 'store'])
            ->name('patient.records.store');
    });
    // show single record
    Route::get('/records/{record}', [PatientRecordController::class, 'show'])
        ->name('patient.records.show');

    // =========================
    // SEND TO DOCTOR (FIXED)
    // =========================
    Route::post('/patients/{patient}/send-to-doctor', [NurseController::class, 'sendToDoctor'])
        ->name('nurse.sendToDoctor');

    Route::prefix('doctor')->group(function () {
        Route::get(
            '/reports',
            [DashboardController::class, 'doctorReport']
        )->name('reports');
        Route::get('/patients',
            [DoctorController::class, 'patients'])
            ->name('doctor.patients');

        Route::get('/patients/{patient}/history',
            [DoctorController::class, 'history'])
            ->name('doctor.history');

        Route::get('/records/{record}/diagnosis',
            [DoctorController::class, 'createDiagnosis'])
            ->name('doctor.diagnosis.create');

        Route::post('/records/{record}/diagnosis',
            [DoctorController::class, 'storeDiagnosis'])
            ->name('diagnosis.store');



    });

    Route::prefix('cashier')
        ->name('cashier.')
        ->group(function () {

            Route::get(
                '/lab-orders',
                [LabCashierController::class, 'index']
            )->name('lab.index');

            Route::post(
                '/lab-orders/{labRequest}/pay',
                [LabCashierController::class, 'pay']
            )->name('lab.pay');
            Route::get(
                '/lab/{labRequest}/receipt',
                [LabCashierController::class, 'receipt']
            )
                ->name('lab.receipt');
        });

});
Route::get(
    '/patients/{patient}/laboratory-history',
    [PatientLabController::class, 'history']
)->name('patients.lab.history');

Route::prefix('laboratorist')
    ->name('laboratorist.')
    ->group(function () {

        Route::get(
            '/lab',
            [LabController::class, 'index']
        )->name('lab.index');

        Route::get(
            '/lab/{labRequest}',
            [LabController::class, 'show']
        )->name('lab.show');

        Route::post(
            '/lab/{labRequest}/save',
            [LabController::class, 'saveResults']
        )->name('lab.save');

    });

Route::prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get(
            '/lab/results',
            [DoctorLabController::class, 'results']
        )->name('lab.results');

        Route::get(
            '/lab/results/{labRequest}',
            [DoctorLabController::class, 'showResult']
        )->name('lab.result.show');

        Route::get(
    '/doctor/lab/{labRequest}/edit',
    [LabRequestController::class,'edit']
)
->name('lab.edit');


Route::put(
    '/doctor/lab/{labRequest}',
    [LabRequestController::class,'update']
)
->name('lab.update');

    });

Route::prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get(
            '/visits',
            [PatientVisitController::class, 'index']
        )->name('visits.index');

        Route::get(
            '/visits/create',
            [PatientVisitController::class, 'create']
        )->name('visits.create');

        Route::post(
            '/visits/store',
            [PatientVisitController::class, 'store']
        )->name('visits.store');

        Route::get(
            '/visits/{visit}',
            [PatientVisitController::class, 'show']
        )->name('visits.show');

        Route::get(
            '/visits/{id}/edit',
            [PatientVisitController::class, 'edit']
        )->name('visits.edit');

        Route::put(
            '/visits/{visit}/update',
            [PatientVisitController::class, 'update']
        )->name('visits.update');

        Route::delete(
            '/visits/{visit}/delete',
            [PatientVisitController::class, 'destroy']
        )->name('visits.destroy');

        Route::get(

            '/patients/{patient}/encounter/create',

            [EncounterController::class, 'create']

        )->name('encounter.create');

        Route::post(

            '/patients/{patient}/encounter',

            [EncounterController::class, 'store']

        )->name('encounter.store');

    });

Route::prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get(
            '/orders',
            [OrderSheetController::class, 'index']
        )->name('orders.index');

        //        Route::get(
        //            '/orders/create',
        //            [OrderSheetController::class,'create']
        //        )->name('orders.create');

        Route::get(
            '/orders/{order}',
            [OrderSheetController::class, 'show']
        )->name('orders.show');
        Route::get(
            '/encounters/create',
            [EncounterController::class, 'create']
        )->name(
            'encounters.create'
        );

        Route::post(
            '/encounters/store',
            [EncounterController::class, 'store']
        )->name(
            'encounters.store'
        );

        Route::get(
            '/history/{encounter}/create',
            [EncounterController::class, 'createHistory']
        )->name(
            'history.create'
        );

        Route::post(
            '/history/{encounter}/save',
            [EncounterController::class, 'saveHistory']
        )->name(
            'history.save'
        );

        Route::get(
            '/encounters/{encounter}',
            [EncounterController::class, 'show']
        )->name(
            'encounters.show'
        );
        Route::get(
            '/orders/{order}/edit',
            [EncounterController::class, 'editOrder']
        )->name('orders.edit');

        Route::put(
            '/orders/{order}',
            [EncounterController::class, 'updateOrder']
        )->name('orders.update');

        Route::delete(
            '/orders/{order}',
            [EncounterController::class, 'destroyOrder']
        )->name('orders.destroy');

    });
Route::get(

    '/history/{encounter}',

    [DoctorHistoryController::class, 'create']

)->name(
    'doctor.history.create'
);

Route::post(

    '/history/{encounter}',

    [DoctorHistoryController::class, 'store']

)->name(
    'doctor.history.store'
);

Route::get(

    '/diagnosis/{encounter}',

    [DiagnosisController::class, 'create']

)->name(
    'doctor.diagnosis.create'
);

Route::post(

    '/diagnosis/{encounter}',

    [DiagnosisController::class, 'store',

    ])->name(
        'doctor.diagnosis.store'
    );

Route::put(
    '/diagnosis/{diagnosis}',
    [DiagnosisController::class, 'updateDiagnosis']
)->name('doctor.diagnosis.update');

Route::delete(
    '/diagnosis/{diagnosis}',
    [DiagnosisController::class, 'destroyDiagnosis']
)->name('doctor.diagnosis.destroy');

Route::get(
    '/orders',
    [OrderSheetController::class, 'index']
)->name('doctor.orders.index');

Route::get(
    '/orders/create/{encounter}',
    [OrderSheetController::class, 'create']
)->name('doctor.orders.create');

Route::post(
    '/orders/store/{encounter}',
    [OrderSheetController::class, 'store']
)->name('doctor.orders.store');

Route::get(
    '/orders/{order}',
    [OrderSheetController::class, 'show']
)->name('doctor.orders.show');

Route::get(
    '/doctor/orders',
    [OrderSheetController::class, 'index']
)->name('doctor.orders.index');

// Nurse work on orders
Route::prefix('nurse')
    ->middleware(['auth'])
    ->group(function () {

        Route::get(
            '/orders',
            [NurseOrderController::class, 'index']
        )->name('nurse.orders.index');

        Route::get(
            '/orders/{id}',
            [NurseOrderController::class, 'show']
        )->name('nurse.orders.show');

        Route::post(
            '/orders/start/{id}',
            [NurseOrderController::class, 'start']
        )->name('nurse.orders.start');

        Route::post(
            '/orders/complete/{id}',
            [NurseOrderController::class, 'complete']
        )->name('nurse.orders.complete');

    });

Route::get(
    '/cashier/orders',
    [OrderSheetController::class, 'cashierOrderlist']
)->name('cashier.orders.index');

Route::get(
    '/cashier/orders/{id}',
    [OrderSheetController::class, 'cashierOrdershow']
)->name('cashier.orders.show');

Route::post(
    '/orders/{order}/payment',
    [OrderSheetController::class, 'payment']
)->name('orders.payment');

Route::get(
    '/laboratory/orders',
    [OrderSheetController::class, 'index']
)->name('laboratorist.orders.index');
Route::prefix('doctor')->group(function () {

    Route::post(
        '/lab/store/{encounter}',
        [LabRequestController::class, 'store']
    )->name('doctor.lab.store');

});

Route::post(
    '/lab/store/{encounter}',
    [LabRequestController::class, 'store']
)->name('doctor.lab.store');

Route::get(
    '/lab',
    [LabRequestController::class, 'index']
)->name('doctor.lab.index');

Route::get(
    '/lab/{labRequest}',
    [LabRequestController::class, 'show']
)->name('doctor.lab.show');

Route::put(
    '/doctor/lab/{lab}/update',
    [LabRequestController::class,'update']
)
->name('doctor.lab.update');

Route::prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get(
            '/lab',
            [LabRequestController::class, 'index']
        )->name('lab.index');

        Route::get(
            '/lab/create/{encounter}',
            [LabRequestController::class, 'create']
        )->name('lab.create');

        Route::post(
            '/lab/store/{encounter}',
            [LabRequestController::class, 'store']
        )->name('lab.store');

        Route::get(
            '/lab/{labRequest}',
            [LabRequestController::class, 'show',
            ])->name('lab.show');

    });

/*
|--------------------------------------------------------------------------
| MEDICATION MODULE (Doctor prescribes -> Cashier collects payment ->
| Pharmacy dispenses). Mirrors the laboratory workflow above.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // DOCTOR: prescribe medication
    Route::prefix('doctor')
        ->name('doctor.')
        ->group(function () {

            Route::get(
                '/medication',
                [MedicationRequestController::class, 'index']
            )->name('medication.index');

            Route::get(
                '/medication/create/{encounter}',
                [MedicationRequestController::class, 'create']
            )->name('medication.create');

            Route::post(
                '/medication/store/{encounter}',
                [MedicationRequestController::class, 'store']
            )->name('medication.store');

            Route::get(
                '/medication/{medicationRequest}',
                [MedicationRequestController::class, 'show']
            )->name('medication.show');

            Route::get(
                '/medication/{medicationRequest}/edit',
                [MedicationRequestController::class, 'edit']
            )->name('medication.edit');

            Route::put(
                '/medication/{medicationRequest}',
                [MedicationRequestController::class, 'update']
            )->name('medication.update');

        });

    // CASHIER: collect medication payment
    Route::prefix('cashier')
        ->name('cashier.')
        ->group(function () {

            Route::get(
                '/medication',
                [MedicationCashierController::class, 'index']
            )->name('medication.index');

            Route::post(
                '/medication/{medicationRequest}/pay',
                [MedicationCashierController::class, 'pay']
            )->name('medication.pay');

            Route::get(
                '/medication/{medicationRequest}/receipt',
                [MedicationCashierController::class, 'receipt']
            )->name('medication.receipt');

        });

    // CASHIER: quick / counter services - no patient card, no doctor visit
    Route::prefix('cashier')
        ->name('cashier.')
        ->group(function () {

            Route::get(
                '/quick-services',
                [QuickServiceController::class, 'index']
            )->name('quick-services.index');

            Route::get(
                '/quick-services/create',
                [QuickServiceController::class, 'create']
            )->name('quick-services.create');

            Route::post(
                '/quick-services',
                [QuickServiceController::class, 'store']
            )->name('quick-services.store');

            Route::get(
                '/quick-services/{invoice}/receipt',
                [QuickServiceController::class, 'receipt']
            )->name('quick-services.receipt');

        });

    // NURSE / LAB: counter services paid at the cashier, to be done
    Route::get('/quick-work', [QuickServiceController::class, 'work'])->name('quick-work.index');
    Route::post('/quick-work/{invoice}/done', [QuickServiceController::class, 'markDone'])->name('quick-work.done');

    // PHARMACY: dispense medication
    Route::prefix('pharmacy')
        ->name('pharmacy.')
        ->group(function () {

            Route::get(
                '/medication',
                [PharmacyController::class, 'index']
            )->name('medication.index');

            Route::get(
                '/medication/{medicationRequest}',
                [PharmacyController::class, 'show']
            )->name('medication.show');

            Route::post(
                '/medication/{medicationRequest}/dispense',
                [PharmacyController::class, 'dispense']
            )->name('medication.dispense');

        });

});
