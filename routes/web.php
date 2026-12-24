<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExecutiveReportController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\IncidentMessageController;
use App\Http\Controllers\RfcController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\SlaController;
use App\Http\Controllers\Sop01Controller;
use App\Http\Controllers\SopDocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/sop-documents', [SopDocumentController::class, 'index'])->name('sop.documents');
    Route::post('/sop-documents/{sop}/review', [SopDocumentController::class, 'review'])->name('sop.review')->middleware('role:vp_gm_yard');
    Route::post('/sop-documents/{sop}/approve', [SopDocumentController::class, 'approve'])->name('sop.approve')->middleware('role:evp_cyber_hq');
    Route::post('/sop-documents/{sop}/revision', [SopDocumentController::class, 'addRevision'])->name('sop.revision');

    Route::get('/sop-01', [Sop01Controller::class, 'index'])->name('sop01');
    Route::post('/assets', [Sop01Controller::class, 'storeAsset'])->name('assets.store');
    Route::post('/budgets', [Sop01Controller::class, 'storeBudget'])->name('budgets.store');
    Route::post('/budgets/{budget}/approve', [Sop01Controller::class, 'approveBudget'])->name('budgets.approve')->middleware('role:head_of_it,vp_gm_yard');
    Route::post('/budgets/{budget}/reprioritize', [Sop01Controller::class, 'reprioritizeBudget'])->name('budgets.reprioritize')->middleware('role:head_of_it,vp_gm_yard');

    Route::get('/sop-02', [RfcController::class, 'index'])->name('sop02');
    Route::post('/rfc', [RfcController::class, 'store'])->name('rfc.store');
    Route::post('/rfc/{rfc}/approve', [RfcController::class, 'approve'])->name('rfc.approve')->middleware('role:head_of_it');
    Route::post('/rfc/{rfc}/return', [RfcController::class, 'return'])->name('rfc.return')->middleware('role:head_of_it');
    Route::post('/rfc/{rfc}/reject', [RfcController::class, 'reject'])->name('rfc.reject')->middleware('role:head_of_it');
    Route::post('/rfc/{rfc}/execute', [RfcController::class, 'execute'])->name('rfc.execute')->middleware('role:head_of_it,technical_team');

    Route::get('/sop-03', [SlaController::class, 'index'])->name('sop03');
    Route::post('/sla', [SlaController::class, 'store'])->name('sla.store')->middleware('role:head_of_it,technical_team');

    Route::get('/sop-04', [RiskController::class, 'index'])->name('sop04');
    Route::post('/risks', [RiskController::class, 'storeRisk'])->name('risks.store');
    Route::post('/risks/{risk}/status', [RiskController::class, 'updateRiskStatus'])->name('risks.status');
    Route::post('/audits', [RiskController::class, 'storeAudit'])->name('audits.store');
    Route::post('/audits/{audit}/execute', [RiskController::class, 'executeAudit'])->name('audits.execute');

    Route::get('/sop-05', [IncidentController::class, 'index'])->name('sop05');
    Route::get('/incidents/{incident}', [IncidentController::class, 'show'])->name('incidents.show');
    Route::post('/incidents', [IncidentController::class, 'store'])->name('incidents.store');
    Route::post('/incidents/{incident}/escalate', [IncidentController::class, 'escalate'])->name('incidents.escalate')->middleware('role:head_of_it');
    Route::post('/incidents/{incident}/status', [IncidentController::class, 'updateStatus'])->name('incidents.status');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.logs');

    Route::get('/executive-report', [ExecutiveReportController::class, 'index'])->name('executive.report');

    Route::prefix('api')->group(function () {
        Route::get('/incidents/{incident}/messages', [IncidentMessageController::class, 'index'])->name('api.messages.index');
        Route::post('/incidents/{incident}/messages', [IncidentMessageController::class, 'store'])->name('api.messages.store');
    });
});
