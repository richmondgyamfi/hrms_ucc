<?php

use Illuminate\Support\Facades\Route;

// Route::view('/password-reset/{token}', 'passwordreset')->name('password.reset');

Route::view('/', 'auth/login')->name('home');
Route::view('/password-reset', 'auth/passwordreset')->name('password.reset');
Route::view('/password-recovery', 'auth/passwordrecovery')->name('password.recovery');
Route::view('/staff/dashboard', 'staff/dashboard')->name('staff.dashboard');
Route::view('/staff/wardregistrationapplication', 'staff/wardregistrationapplication')->name('staff.wardregistrationapplication');
Route::view('/staff/wardregistrationlist', 'staff/wardregistrationlist')->name('staff.wardregistrationlist');
Route::view('/staff/circularview', 'staff/circularview')->name('staff.circularview');
Route::view('/staff/circular', 'staff/circular')->name('staff.circular');
Route::view('/staff/contractrenewal', 'staff/contractrenewal')->name('staff.contractrenewal');
Route::view('/staff/leaveapplication', 'staff/leaveapplication')->name('staff.leaveapplication');
Route::view('/staff/applypromotion', 'staff/applypromotion')->name('staff.applypromotion');
Route::view('/staff/promotiontracking', 'staff/promotiontracking')->name('staff.promotiontracking');

<<<<<<< HEAD
Route::view('/staff/servicerequest', 'staff/servicerequest')->name('staff.servicerequest');
Route::view('/staff/staffclearance', 'staff/staffclearance')->name('staff.staffclearance');
Route::view('/staff/staffappraisal', 'staff/staffappraisal')->name('staff.staffappraisal');
Route::view('/staff/studyleaveform', 'staff/studyleaveform')->name('staff.studyleaveform');
Route::view('/staff/studyleaveintension', 'staff/studyleaveintension')->name('staff.studyleaveintension');
Route::view('/staff/wardregistrationapplication', 'staff/wardregistrationapplication')->name('staff.wardregistrationapplication');
Route::view('/staff/wardregistrationlist', 'staff/wardregistrationlist')->name('staff.wardregistrationlist');
Route::view('/staff/claimsform', 'staff/claimsform')->name('staff.claimsform');
Route::view('/hrdashboard', 'dashboard/hrdashboard')->name('hr.dashboard');
Route::view('/managementdashboard', 'dashboard/managementdashboard')->name('management.dashboard');
Route::view('/hrstaffappraisal', 'appraisal/hrstaffappraisal')->name('appraisal.hrstaffappraisal');
Route::view('/managementstaffappraisal', 'appraisal/staffappraisal')->name('appraisal.staffappraisal');
Route::view('/hrcircular', 'circular/circular')->name('circular.circular');
Route::view('/managementclearanceapproval', 'clearance/clearanceapproval')->name('clearance.clearanceapproval');
Route::view('/hrclearance', 'clearance/hrclearance')->name('clearance.hrclearance');
Route::view('/hrcontractapproval', 'contract/contractapproval')->name('contract.contractapproval');
Route::view('/contractmanagement', 'contract/contractmanagement')->name('contract.contractmanagement');
Route::view('/hrleaveapproval', 'leave/hrleaveapproval')->name('leave.hrleaveapproval');
=======
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordRecoveryController;
use App\Http\Controllers\Auth\PasswordResetController;

Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/password-reset/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])->name('password.reset');
Route::post('/password-recovery', [PasswordRecoveryController::class, 'sendResetLinkEmail'])->name('password.recovery.send');
Route::post('/password-reset', [PasswordResetController::class, 'reset'])->name('password.reset.confirm');
Route::middleware('auth')->get('/staff/dashboard', [\App\Http\Controllers\DashboardController::class, 'staff'])->name('staff.dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/staff/wardregistrationapplication', [\App\Http\Controllers\StaffWardController::class, 'create'])->name('staff.wardregistrationapplication');
    Route::post('/staff/wardregistrationapplication', [\App\Http\Controllers\StaffWardController::class, 'store'])->name('staff.wardregistrationapplication.store');
    Route::get('/staff/wardregistrationlist', [\App\Http\Controllers\StaffWardController::class, 'index'])->name('staff.wardregistrationlist');
    Route::get('/staff/ward/{ward}/chit', [\App\Http\Controllers\StaffWardController::class, 'chit'])->name('staff.ward.chit');
    Route::delete('/staff/ward/{ward}', [\App\Http\Controllers\StaffWardController::class, 'destroy'])->name('staff.ward.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/circular', [\App\Http\Controllers\StaffCircularController::class, 'feed'])->name('staff.circular');
    Route::get('/staff/circular/{circular}', [\App\Http\Controllers\StaffCircularController::class, 'show'])->name('staff.circular.show');
    // Nav "Circular View" entry has no id; send it to the feed.
    Route::get('/staff/circularview', fn () => redirect()->route('staff.circular'))->name('staff.circularview');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/contractrenewal', [\App\Http\Controllers\StaffContractController::class, 'index'])->name('staff.contractrenewal');
    Route::post('/staff/contractrenewal', [\App\Http\Controllers\StaffContractController::class, 'store'])->name('staff.contractrenewal.store');
    Route::post('/staff/contractrenewal/{renewal}/resubmit', [\App\Http\Controllers\StaffContractController::class, 'resubmit'])->name('staff.contractrenewal.resubmit');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/leaveapplication', [\App\Http\Controllers\StaffLeaveController::class, 'index'])->name('staff.leaveapplication');
    Route::post('/staff/leaveapplication', [\App\Http\Controllers\StaffLeaveController::class, 'store'])->name('staff.leaveapplication.store');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/applypromotion', [\App\Http\Controllers\StaffPromotionController::class, 'create'])->name('staff.applypromotion');
    Route::post('/staff/applypromotion', [\App\Http\Controllers\StaffPromotionController::class, 'store'])->name('staff.applypromotion.store');
    Route::post('/staff/promotion/{application}/resubmit', [\App\Http\Controllers\StaffPromotionController::class, 'resubmit'])->name('staff.promotion.resubmit');
    Route::get('/staff/promotiontracking', [\App\Http\Controllers\StaffPromotionController::class, 'tracking'])->name('staff.promotiontracking');
});

Route::middleware('auth')->group(function () {
    Route::get('/staff/servicerequest', [\App\Http\Controllers\StaffServiceRequestController::class, 'index'])->name('staff.servicerequest');
    Route::post('/staff/servicerequest', [\App\Http\Controllers\StaffServiceRequestController::class, 'store'])->name('staff.servicerequest.store');
    Route::get('/staff/servicerequest/{serviceRequest}', [\App\Http\Controllers\StaffServiceRequestController::class, 'show'])->name('staff.servicerequest.show');
    Route::post('/staff/servicerequest/{serviceRequest}/comment', [\App\Http\Controllers\StaffServiceRequestController::class, 'comment'])->name('staff.servicerequest.comment');
    Route::post('/staff/servicerequest/{serviceRequest}/cancel', [\App\Http\Controllers\StaffServiceRequestController::class, 'cancel'])->name('staff.servicerequest.cancel');
    Route::post('/staff/servicerequest/{serviceRequest}/close', [\App\Http\Controllers\StaffServiceRequestController::class, 'close'])->name('staff.servicerequest.close');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/staffclearance', [\App\Http\Controllers\StaffClearanceController::class, 'index'])->name('staff.staffclearance');
    Route::post('/staff/staffclearance', [\App\Http\Controllers\StaffClearanceController::class, 'store'])->name('staff.staffclearance.store');
    Route::get('/staff/staffclearance/{clearance}/certificate', [\App\Http\Controllers\StaffClearanceController::class, 'certificate'])->name('staff.staffclearance.certificate');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/staffappraisal', [\App\Http\Controllers\StaffAppraisalController::class, 'index'])->name('staff.staffappraisal');
    Route::post('/staff/staffappraisal/start', [\App\Http\Controllers\StaffAppraisalController::class, 'start'])->name('staff.staffappraisal.start');
    Route::post('/staff/staffappraisal/{appraisal}/self', [\App\Http\Controllers\StaffAppraisalController::class, 'submitSelf'])->name('staff.staffappraisal.self');
    Route::post('/staff/staffappraisal/{appraisal}/comment', [\App\Http\Controllers\StaffAppraisalController::class, 'submitStaffComment'])->name('staff.staffappraisal.comment');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/studyleaveintension', [\App\Http\Controllers\StaffStudyLeaveController::class, 'intentionIndex'])->name('staff.studyleaveintension');
    Route::post('/staff/studyleaveintension', [\App\Http\Controllers\StaffStudyLeaveController::class, 'storeIntention'])->name('staff.studyleaveintension.store');
    Route::get('/staff/studyleaveform', [\App\Http\Controllers\StaffStudyLeaveController::class, 'applicationIndex'])->name('staff.studyleaveform');
    Route::post('/staff/studyleaveform', [\App\Http\Controllers\StaffStudyLeaveController::class, 'storeApplication'])->name('staff.studyleaveform.store');
});
Route::middleware('auth')->group(function () {
    Route::get('/staff/claimsform', [\App\Http\Controllers\StaffClaimController::class, 'index'])->name('staff.claimsform');
    Route::post('/staff/claimsform', [\App\Http\Controllers\StaffClaimController::class, 'store'])->name('staff.claimsform.store');
});
Route::middleware('auth')->group(function () {
    Route::get('/hrdashboard', [\App\Http\Controllers\DashboardController::class, 'hr'])->name('hr.dashboard');
    Route::get('/managementdashboard', [\App\Http\Controllers\DashboardController::class, 'management'])->name('management.dashboard');
});
Route::middleware('auth')->group(function () {
    // Supervisor (HOD) review
    Route::get('/managementstaffappraisal', [\App\Http\Controllers\AppraisalReviewController::class, 'queue'])->name('appraisal.staffappraisal');
    Route::get('/appraisal/{appraisal}/review', [\App\Http\Controllers\AppraisalReviewController::class, 'review'])->name('appraisal.review');
    Route::post('/appraisal/{appraisal}/review', [\App\Http\Controllers\AppraisalReviewController::class, 'submitReview'])->name('appraisal.review.submit');

    // HR / DAPQA oversight + cycle management
    Route::get('/hrstaffappraisal', [\App\Http\Controllers\AppraisalOversightController::class, 'index'])->name('appraisal.hrstaffappraisal');
    Route::get('/appraisal/{appraisal}/detail', [\App\Http\Controllers\AppraisalOversightController::class, 'show'])->name('appraisal.detail');
    Route::post('/appraisal-cycles', [\App\Http\Controllers\AppraisalOversightController::class, 'storeCycle'])->name('appraisal.cycles.store');
    Route::post('/appraisal-cycles/{cycle}/toggle', [\App\Http\Controllers\AppraisalOversightController::class, 'toggleCycle'])->name('appraisal.cycles.toggle');
});
Route::middleware('auth')->group(function () {
    Route::get('/hrcircular', [\App\Http\Controllers\CircularController::class, 'index'])->name('circular.circular');
    Route::post('/hrcircular', [\App\Http\Controllers\CircularController::class, 'store'])->name('circular.store');
    Route::post('/hrcircular/{circular}/toggle', [\App\Http\Controllers\CircularController::class, 'togglePublish'])->name('circular.toggle');
    Route::delete('/hrcircular/{circular}', [\App\Http\Controllers\CircularController::class, 'destroy'])->name('circular.destroy');
});
Route::middleware('auth')->group(function () {
    // Clearance unit-officer queue (each officer sees items for the units they clear).
    Route::get('/hrclearance', [\App\Http\Controllers\ClearanceUnitController::class, 'queue'])->name('clearance.hrclearance');
    Route::get('/managementclearanceapproval', [\App\Http\Controllers\ClearanceUnitController::class, 'queue'])->name('clearance.clearanceapproval');
    Route::post('/clearance/item/{item}/clear', [\App\Http\Controllers\ClearanceUnitController::class, 'clear'])->name('clearance.item.clear');
    Route::post('/clearance/item/{item}/flag', [\App\Http\Controllers\ClearanceUnitController::class, 'flag'])->name('clearance.item.flag');
});
Route::middleware('auth')->group(function () {
    /**
     * One personal queue per approver: the stage a user acts at is decided by the applicant's
     * place in the org tree, so it is no longer a property of the URL. The per-stage paths are
     * kept as aliases so existing links and the sidenav keep resolving.
     */
    Route::get('/contractapproval', [\App\Http\Controllers\ContractApprovalController::class, 'queue'])->name('contract.queue');
    Route::post('/contract/{renewal}/action', [\App\Http\Controllers\ContractApprovalController::class, 'action'])
        ->name('contract.action');

    Route::get('/hodcontractapproval', [\App\Http\Controllers\ContractApprovalController::class, 'queue'])->name('contract.hodapproval');
    Route::get('/deancontractapproval', [\App\Http\Controllers\ContractApprovalController::class, 'queue'])->name('contract.deanapproval');
    Route::get('/directorcontractapproval', [\App\Http\Controllers\ContractApprovalController::class, 'queue'])->name('contract.directorapproval');
    Route::get('/provostcontractapproval', [\App\Http\Controllers\ContractApprovalController::class, 'queue'])->name('contract.provostapproval');
    Route::get('/registrarcontractapproval', [\App\Http\Controllers\ContractApprovalController::class, 'queue'])->name('contract.registrarapproval');
    Route::get('/hrcontractapproval', [\App\Http\Controllers\ContractApprovalController::class, 'queue'])->name('contract.contractapproval');
});
Route::view('/contractmanagement', 'contract/contractmanagement')->name('contract.contractmanagement');
Route::middleware('auth')->group(function () {
    /**
     * One personal queue per approver: the stage a user acts at is decided by the applicant's
     * place in the org tree, so it is no longer a property of the URL. The per-stage paths are
     * kept as aliases so existing links and the sidenav keep resolving.
     */
    Route::get('/leaveapproval', [\App\Http\Controllers\LeaveApprovalController::class, 'queue'])->name('leave.queue');
    Route::post('/leave/{application}/action', [\App\Http\Controllers\LeaveApprovalController::class, 'action'])->name('leave.action');

    Route::get('/hodleaveapproval', [\App\Http\Controllers\LeaveApprovalController::class, 'queue'])->name('leave.hodapproval');
    Route::get('/hrleaveapproval', [\App\Http\Controllers\LeaveApprovalController::class, 'queue'])->name('leave.hrleaveapproval');
});
>>>>>>> 3e3741e (Route approvals through the org tree and let HR configure leave)
Route::view('/managementleaveapproval', 'leave/leaveapproval')->name('leave.leaveapproval');

Route::middleware('auth')->group(function () {
    // HR leave configuration: holiday calendar, per-group entitlements, counting rules.
    Route::get('/hrleaveconfig', [\App\Http\Controllers\LeaveConfigController::class, 'index'])->name('leave.leaveconfig');
    Route::post('/hrleaveconfig/holidays', [\App\Http\Controllers\LeaveConfigController::class, 'storeHoliday'])->name('leave.holidays.store');
    Route::put('/hrleaveconfig/holidays/{holiday}', [\App\Http\Controllers\LeaveConfigController::class, 'updateHoliday'])->name('leave.holidays.update');
    Route::delete('/hrleaveconfig/holidays/{holiday}', [\App\Http\Controllers\LeaveConfigController::class, 'destroyHoliday'])->name('leave.holidays.destroy');
    Route::put('/hrleaveconfig/entitlements', [\App\Http\Controllers\LeaveConfigController::class, 'updateEntitlements'])->name('leave.entitlements.update');
    Route::put('/hrleaveconfig/grouprules', [\App\Http\Controllers\LeaveConfigController::class, 'updateGroupRules'])->name('leave.grouprules.update');

    // Balance adjustments: HR carry-overs, and HOD notices for excess days.
    Route::get('/leaveadjustments', [\App\Http\Controllers\LeaveAdjustmentController::class, 'index'])->name('leave.adjustments');
    Route::post('/leaveadjustments/carryover', [\App\Http\Controllers\LeaveAdjustmentController::class, 'storeCarryOver'])->name('leave.adjustments.carryover');
    Route::post('/leaveadjustments/excess', [\App\Http\Controllers\LeaveAdjustmentController::class, 'storeExcessNotice'])->name('leave.adjustments.excess');
    Route::post('/leaveadjustments/{adjustment}/decide', [\App\Http\Controllers\LeaveAdjustmentController::class, 'decide'])->name('leave.adjustments.decide');
});
Route::view('/claimsform', 'parttimeclaim/claimsform')->name('parttimeclaim.claimsform');
<<<<<<< HEAD
Route::view('/financeclaimapproval', 'parttimeclaim/financeclaimapproval')->name('parttimeclaim.financeclaimapproval');
Route::view('/hodclaimapproval', 'parttimeclaim/hodclaimapproval')->name('parttimeclaim.hodclaimapproval');
Route::view('/staffprofile', 'profile/staffprofile')->name('profile.staffprofile');
Route::view('/hrpromotionapproval', 'promotion/hrpromotionapproval')->name('promotion.hrpromotionapproval');
Route::view('/promotionapproval', 'promotion/promotionapproval')->name('promotion.promotionapproval');
=======
Route::middleware('auth')->group(function () {
    /**
     * One personal queue per approver: the stage a user acts at is decided by the claimant's
     * place in the org tree, so it is no longer a property of the URL. The per-stage paths are
     * kept as aliases so existing links and the sidenav keep resolving.
     */
    Route::get('/claimapproval', [\App\Http\Controllers\ClaimApprovalController::class, 'queue'])->name('claim.queue');
    Route::post('/claim/{claim}/action', [\App\Http\Controllers\ClaimApprovalController::class, 'action'])
        ->name('claim.action');

    Route::get('/hodclaimapproval', [\App\Http\Controllers\ClaimApprovalController::class, 'queue'])->name('parttimeclaim.hodclaimapproval');
    Route::get('/deanclaimapproval', [\App\Http\Controllers\ClaimApprovalController::class, 'queue'])->name('parttimeclaim.deanclaimapproval');
    Route::get('/provostclaimapproval', [\App\Http\Controllers\ClaimApprovalController::class, 'queue'])->name('parttimeclaim.provostclaimapproval');
    Route::get('/financeclaimapproval', [\App\Http\Controllers\ClaimApprovalController::class, 'queue'])->name('parttimeclaim.financeclaimapproval');
});
Route::middleware('auth')->group(function () {
    // Behind auth: the profile carries dependants and health notes, not just a name and a photo.
    Route::get('/staffprofile', [\App\Http\Controllers\StaffProfileController::class, 'show'])->name('profile.staffprofile');
});
Route::middleware('auth')->group(function () {
    /**
     * One personal queue per approver: the stage a user acts at is decided by the applicant's
     * place in the org tree, so it is no longer a property of the URL. The per-stage paths are
     * kept as aliases so existing links and the sidenav keep resolving.
     */
    Route::get('/promotionapproval', [\App\Http\Controllers\PromotionApprovalController::class, 'queue'])
        ->name('promotion.queue');
    Route::post('/promotion/{application}/action', [\App\Http\Controllers\PromotionApprovalController::class, 'action'])
        ->name('promotion.action');
    Route::post('/promotion/{application}/assessors', [\App\Http\Controllers\PromotionAssessorController::class, 'store'])
        ->name('promotion.assessors.store');

    Route::get('/hodpromotionapproval', [\App\Http\Controllers\PromotionApprovalController::class, 'queue'])->name('promotion.hodapproval');
    Route::get('/deanpromotionapproval', [\App\Http\Controllers\PromotionApprovalController::class, 'queue'])->name('promotion.deanapproval');
    Route::get('/directorpromotionapproval', [\App\Http\Controllers\PromotionApprovalController::class, 'queue'])->name('promotion.directorapproval');
    Route::get('/provostpromotionapproval', [\App\Http\Controllers\PromotionApprovalController::class, 'queue'])->name('promotion.provostapproval');
    Route::get('/registrarpromotionapproval', [\App\Http\Controllers\PromotionApprovalController::class, 'queue'])->name('promotion.registrarapproval');
    Route::get('/hrpromotionapproval', [\App\Http\Controllers\PromotionApprovalController::class, 'queue'])->name('promotion.hrpromotionapproval');
});
>>>>>>> 3e3741e (Route approvals through the org tree and let HR configure leave)
Route::view('/promotionmanagement', 'promotion/promotionmanagement')->name('promotion.promotionmanagement');
Route::view('/report', 'reports/report')->name('reports.report');
Route::view('/servicerequest', 'services/servicerequest')->name('services.servicerequest');
<<<<<<< HEAD
Route::view('/servicerequestdepartment', 'services/servicerequestdepartment')->name('services.servicerequestdepartment');
Route::view('/servicerequestoverview', 'services/servicerequestoverview')->name('services.servicerequestoverview');
Route::view('/hrstudyintention', 'studyleave/hrstudyintention')->name('studyleave.hrstudyintention');
Route::view('/hrstudyleave', 'studyleave/hrstudyleave')->name('studyleave.hrstudyleave');
Route::view('/managementstudyintention', 'studyleave/studyintention')->name('studyleave.studyintention');
Route::view('/managementstudyleave', 'studyleave/studyleave')->name('studyleave.studyleave');
Route::view('/wardapproval', 'wardregistration/wardapproval')->name('wardregistration.wardapproval');
Route::view('/hrsetapprovers', 'admin/hrsetapprovers')->name('admin.hrsetapprovers');
=======
Route::middleware('auth')->group(function () {
    Route::get('/servicerequestdepartment', [\App\Http\Controllers\StaffServiceRequestController::class, 'departmentCreate'])->name('services.servicerequestdepartment');
    Route::post('/servicerequestdepartment', [\App\Http\Controllers\StaffServiceRequestController::class, 'departmentStore'])->name('services.servicerequestdepartment.store');

    Route::get('/servicerequestoverview', [\App\Http\Controllers\ServiceRequestHandlerController::class, 'queue'])->name('services.servicerequestoverview');
    Route::get('/servicerequest/handle/{serviceRequest}', [\App\Http\Controllers\ServiceRequestHandlerController::class, 'show'])->name('services.ticket.handle');
    Route::post('/servicerequest/handle/{serviceRequest}/start', [\App\Http\Controllers\ServiceRequestHandlerController::class, 'start'])->name('services.ticket.start');
    Route::post('/servicerequest/handle/{serviceRequest}/resolve', [\App\Http\Controllers\ServiceRequestHandlerController::class, 'resolve'])->name('services.ticket.resolve');
    Route::post('/servicerequest/handle/{serviceRequest}/reject', [\App\Http\Controllers\ServiceRequestHandlerController::class, 'reject'])->name('services.ticket.reject');
    Route::post('/servicerequest/handle/{serviceRequest}/reassign', [\App\Http\Controllers\ServiceRequestHandlerController::class, 'reassign'])->name('services.ticket.reassign');
    Route::post('/servicerequest/handle/{serviceRequest}/comment', [\App\Http\Controllers\ServiceRequestHandlerController::class, 'comment'])->name('services.ticket.handle.comment');
});
Route::middleware('auth')->group(function () {
    /**
     * The phase stays in the URL — an intention and a formal application are different things
     * to review. The stage does not: it is decided by the applicant's place in the org tree,
     * so each approver has one personal queue per phase. The per-stage paths are kept as
     * aliases so existing links and the sidenav keep resolving.
     */
    Route::get('/studyleave/{phase}/queue', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])
        ->whereIn('phase', ['intention', 'application'])
        ->name('studyleave.queue');
    Route::post('/studyleave/{phase}/{record}/action', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'action'])
        ->whereIn('phase', ['intention', 'application'])
        ->name('studyleave.action');

    // Navigation entry points.
    Route::get('/studyintentionqueue', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'intention')->name('studyleave.intentions');
    Route::get('/studyleavequeue', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'application')->name('studyleave.applications');

    // Legacy per-stage paths, kept resolving.
    Route::get('/hodstudyintention', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'intention')->name('studyleave.hodstudyintention');
    Route::get('/deanstudyintention', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'intention')->name('studyleave.deanstudyintention');
    Route::get('/directorstudyintention', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'intention')->name('studyleave.directorstudyintention');
    Route::get('/hrstudyintention', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'intention')->name('studyleave.hrstudyintention');
    Route::get('/managementstudyintention', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'intention')->name('studyleave.studyintention');

    Route::get('/hodstudyleave', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'application')->name('studyleave.hodstudyleave');
    Route::get('/deanstudyleave', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'application')->name('studyleave.deanstudyleave');
    Route::get('/directorstudyleave', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'application')->name('studyleave.directorstudyleave');
    Route::get('/hrstudyleave', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'application')->name('studyleave.hrstudyleave');
    Route::get('/managementstudyleave', [\App\Http\Controllers\StudyLeaveApprovalController::class, 'queue'])->defaults('phase', 'application')->name('studyleave.studyleave');
});
Route::middleware('auth')->group(function () {
    Route::get('/wardapproval', [\App\Http\Controllers\WardVerificationController::class, 'queue'])->name('wardregistration.wardapproval');
    Route::post('/wardapproval/{ward}/verify', [\App\Http\Controllers\WardVerificationController::class, 'verify'])->name('wardregistration.verify');
    Route::post('/wardapproval/{ward}/reject', [\App\Http\Controllers\WardVerificationController::class, 'reject'])->name('wardregistration.reject');
    Route::post('/wardapproval/{ward}/deceased', [\App\Http\Controllers\WardVerificationController::class, 'markDeceased'])->name('wardregistration.deceased');
    Route::get('/wardapproval/{ward}/chit', [\App\Http\Controllers\WardVerificationController::class, 'chit'])->name('wardregistration.chit');
    Route::get('/wardregister/{staff}', [\App\Http\Controllers\WardVerificationController::class, 'register'])->name('wardregistration.register');
});
Route::middleware('auth')->group(function () {
    Route::get('/hrsetapprovers', [\App\Http\Controllers\ApproverAdminController::class, 'index'])->name('admin.hrsetapprovers');
    Route::post('/hrsetapprovers/rules', [\App\Http\Controllers\ApproverAdminController::class, 'storeRule'])->name('admin.approverrules.store');
    Route::post('/hrsetapprovers/rules/{rule}/toggle', [\App\Http\Controllers\ApproverAdminController::class, 'toggleRule'])->name('admin.approverrules.toggle');
    Route::delete('/hrsetapprovers/rules/{rule}', [\App\Http\Controllers\ApproverAdminController::class, 'destroyRule'])->name('admin.approverrules.destroy');
    Route::post('/hrsetapprovers/delegates', [\App\Http\Controllers\ApproverAdminController::class, 'storeDelegate'])->name('admin.approverdelegates.store');
    Route::post('/hrsetapprovers/delegates/{delegate}/toggle', [\App\Http\Controllers\ApproverAdminController::class, 'toggleDelegate'])->name('admin.approverdelegates.toggle');
    Route::delete('/hrsetapprovers/delegates/{delegate}', [\App\Http\Controllers\ApproverAdminController::class, 'destroyDelegate'])->name('admin.approverdelegates.destroy');
});
>>>>>>> 3e3741e (Route approvals through the org tree and let HR configure leave)
Route::view('/hrsettings', 'admin/hrsettings')->name('admin.hrsettings');
Route::view('/settings', 'admin/settings')->name('admin.settings');
use App\Http\Controllers\StaffController;

Route::get('/addstaff', [StaffController::class, 'create'])->name('admin.addstaff');
Route::post('/addstaff', [StaffController::class, 'store'])->name('admin.addstaff.store');
