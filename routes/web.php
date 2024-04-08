<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('/');
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Main menu 1. dashboard
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard/Dashboard/index');
    })->name('dashboard');


    // Main menu 2. agent-managment
    Route::get('/agents', function () {
        return Inertia::render('AgentManagment/Agents/index');
    })->name('agents');

    Route::get('/agent-status', function () {
        return Inertia::render('AgentManagment/AgentStatus/index');
    })->name('agent-status');

    Route::get('/agent-rights', function () {
        return Inertia::render('AgentManagment/AgentRights/index');
    })->name('agent-rights');

    Route::get('/assign-projects', function () {
        return Inertia::render('AgentManagment/AssignProjects/index');
    })->name('assign-projects');

    Route::get('/agent-groups', function () {
        return Inertia::render('AgentManagment/AgentGroups/index');
    })->name('agent-groups');


    // Main menu 3. callcenter-managment
    Route::get('/email-templates', function () {
        return Inertia::render('CallcenterManagment/EmailTemplates/index');
    })->name('email-templates');

    Route::get('/email-accounts', function () {
        return Inertia::render('CallcenterManagment/EmailAccounts/index');
    })->name('email-accounts');

    Route::get('/sms-templates', function () {
        return Inertia::render('CallcenterManagment/SmsTemplates/index');
    })->name('sms-templates');

    Route::get('/pdf-templates', function () {
        return Inertia::render('CallcenterManagment/PdfTemplates/index');
    })->name('pdf-templates');

    Route::get('/transfer-numbers', function () {
        return Inertia::render('CallcenterManagment/TransferNumbers/index');
    })->name('transfer-numbers');

    Route::get('/script-editor', function () {
        return Inertia::render('CallcenterManagment/ScriptEditor/index');
    })->name('script-editor');

    Route::get('/script-player', function () {
        return Inertia::render('CallcenterManagment/ScriptPlayer/index');
    })->name('script-player');

    Route::get('/bulletin-board', function () {
        return Inertia::render('CallcenterManagment/BulletinBoard/index');
    })->name('bulletin-board');


    // Main menu 4. project-managment
    Route::get('/project-managment', function () {
        return Inertia::render('ProjectManagment/ProjectManagment/index');
    })->name('project-managment');

    Route::get('/create-project', function () {
        return Inertia::render('ProjectManagment/CreateProject/index');
    })->name('create-project');

    Route::get('/project-groups', function () {
        return Inertia::render('ProjectManagment/ProjectGroups/index');
    })->name('project-groups');

    Route::get('/batch-groups', function () {
        return Inertia::render('ProjectManagment/BatchGroups/index');
    })->name('batch-groups');

    Route::get('/batch-overview', function () {
        return Inertia::render('ProjectManagment/BatchOverview/index');
    })->name('batch-overview');

    Route::get('/batch-import', function () {
        return Inertia::render('ProjectManagment/BatchImport/index');
    })->name('batch-import');

    Route::get('/batch-export', function () {
        return Inertia::render('ProjectManagment/BatchExport/index');
    })->name('batch-export');

    Route::get('/batch-enrichment', function () {
        return Inertia::render('ProjectManagment/BatchEnrichment/index');
    })->name('batch-enrichment');

    Route::get('/batch-adjustments', function () {
        return Inertia::render('ProjectManagment/BatchAdjustments/index');
    })->name('batch-adjustments');

    Route::get('/blacklist-managment', function () {
        return Inertia::render('ProjectManagment/BlacklistManagment/index');
    })->name('blacklist-managment');


    // Main menu 5. operation-managment
    Route::get('/realtime-monitor', function () {
        return Inertia::render('OperationManagment/RealtimeMonitor/index');
    })->name('realtime-monitor');

    Route::get('/dialer-settings', function () {
        return Inertia::render('OperationManagment/DialerSettings/index');
    })->name('dialer-settings');

    Route::get('/resultcode-managment', function () {
        return Inertia::render('OperationManagment/ResultcodeManagment/index');
    })->name('resultcode-managment');

    Route::get('/callback-appointments', function () {
        return Inertia::render('OperationManagment/CallbackAppointments/index');
    })->name('callback-appointments');

    Route::get('/record-search', function () {
        return Inertia::render('OperationManagment/RecordSearch/index');
    })->name('record-search');

    Route::get('/recordings', function () {
        return Inertia::render('OperationManagment/Recordings/index');
    })->name('recordings');

    Route::get('/inbound-managment', function () {
        return Inertia::render('OperationManagment/InboundManagment/index');
    })->name('inbound-managment');


    // Main menu 6. reporting
    Route::get('/service-level-reporting', function () {
        return Inertia::render('Reporting/ServiceLevelReporting/index');
    })->name('service-level-reporting');

    Route::get('/login-times-reporting', function () {
        return Inertia::render('Reporting/LoginTimesReporting/index');
    })->name('login-times-reporting');

    Route::get('/agent-times-reporting', function () {
        return Inertia::render('Reporting/LoginTimesReporting/index');
    })->name('agent-times-reporting');

    Route::get('/resultcode-reporting', function () {
        return Inertia::render('Reporting/ResultcodeReporting/index');
    })->name('resultcode-reporting');

    Route::get('/cdr-reporting', function () {
        return Inertia::render('Reporting/CdrReporting/index');
    })->name('cdr-reporting');

    Route::get('/connections-reporting', function () {
        return Inertia::render('Reporting/ConnectionsReporting/index');
    })->name('connections-reporting');

    Route::get('/batch-reporting', function () {
        return Inertia::render('Reporting/BatchReporting/index');
    })->name('batch-reporting');

    Route::get('/agent-reporting', function () {
        return Inertia::render('Reporting/AgentReporting/index');
    })->name('agent-reporting');

    Route::get('/sent-emails-reporting', function () {
        return Inertia::render('Reporting/SentEmailsReporting/index');
    })->name('sent-emails-reporting');

    Route::get('/sent-sms-reporting', function () {
        return Inertia::render('Reporting/SentSmsReporting/index');
    })->name('sent-sms-reporting');

    Route::get('/voicelog-reporting', function () {
        return Inertia::render('Reporting/VoicelogReporting/index');
    })->name('voicelog-reporting');

    Route::get('/upload-reporting', function () {
        return Inertia::render('Reporting/UploadReporting/index');
    })->name('upload-reporting');

    Route::get('/agent-timeline-reporting', function () {
        return Inertia::render('Reporting/AgentTimelineReporting/index');
    })->name('agent-timeline-reporting');

    Route::get('/revenue-reporting', function () {
        return Inertia::render('Reporting/RevenueReporting/index');
    })->name('revenue-reporting');

    Route::get('/chat-history-reporting', function () {
        return Inertia::render('Reporting/ChatHistoryReporting/index');
    })->name('chat-history-reporting');


    // Main menu 7. custom-reporting



    // Main menu 8. settings
    Route::get('/sip-trunk-managment', function () {
        return Inertia::render('Settings/SipTrunkManagment/index');
    })->name('sip-trunk-managment');

    Route::get('/firewall-managment', function () {
        return Inertia::render('Settings/FirewallManagment/index');
    })->name('firewall-managment');

    Route::get('/error-logging', function () {
        return Inertia::render('Settings/ErrorLogging/index');
    })->name('error-logging');

    Route::get('/copy-project', function () {
        return Inertia::render('Settings/CopyProject/index');
    })->name('copy-project');


    // Main menu 9. license-managment
    Route::get('/license-managment', function () {
        return Inertia::render('LicenseManagment/LicenseManagment/index');
    })->name('license-managment');

    Route::get('/payments-reporting', function () {
        return Inertia::render('LicenseManagment/PaymentsReporting/index');
    })->name('payments-reporting');

});

// require __DIR__.'/auth.php';
