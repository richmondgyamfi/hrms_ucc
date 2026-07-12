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
Route::view('/managementleaveapproval', 'leave/leaveapproval')->name('leave.leaveapproval');
Route::view('/hrleaveconfig', 'leave/leaveconfig')->name('leave.leaveconfig');
Route::view('/claimsform', 'parttimeclaim/claimsform')->name('parttimeclaim.claimsform');
Route::view('/financeclaimapproval', 'parttimeclaim/financeclaimapproval')->name('parttimeclaim.financeclaimapproval');
Route::view('/hodclaimapproval', 'parttimeclaim/hodclaimapproval')->name('parttimeclaim.hodclaimapproval');
Route::view('/staffprofile', 'profile/staffprofile')->name('profile.staffprofile');
Route::view('/hrpromotionapproval', 'promotion/hrpromotionapproval')->name('promotion.hrpromotionapproval');
Route::view('/promotionapproval', 'promotion/promotionapproval')->name('promotion.promotionapproval');
Route::view('/promotionmanagement', 'promotion/promotionmanagement')->name('promotion.promotionmanagement');
Route::view('/report', 'reports/report')->name('reports.report');
Route::view('/servicerequest', 'services/servicerequest')->name('services.servicerequest');
Route::view('/servicerequestdepartment', 'services/servicerequestdepartment')->name('services.servicerequestdepartment');
Route::view('/servicerequestoverview', 'services/servicerequestoverview')->name('services.servicerequestoverview');
Route::view('/hrstudyintention', 'studyleave/hrstudyintention')->name('studyleave.hrstudyintention');
Route::view('/hrstudyleave', 'studyleave/hrstudyleave')->name('studyleave.hrstudyleave');
Route::view('/managementstudyintention', 'studyleave/studyintention')->name('studyleave.studyintention');
Route::view('/managementstudyleave', 'studyleave/studyleave')->name('studyleave.studyleave');
Route::view('/wardapproval', 'wardregistration/wardapproval')->name('wardregistration.wardapproval');
Route::view('/hrsetapprovers', 'admin/hrsetapprovers')->name('admin.hrsetapprovers');
Route::view('/hrsettings', 'admin/hrsettings')->name('admin.hrsettings');
Route::view('/settings', 'admin/settings')->name('admin.settings');
use App\Http\Controllers\StaffController;

Route::get('/addstaff', [StaffController::class, 'create'])->name('admin.addstaff');
Route::post('/addstaff', [StaffController::class, 'store'])->name('admin.addstaff.store');
