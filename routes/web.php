<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TodayStatisticsController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PincodeLocationController;
use App\Http\Controllers\Admin\ApplicationDocumentController;
use App\Http\Controllers\Admin\ApplicationProgressController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\OtpController;
use App\Http\Controllers\Admin\FinalDetailController;
use App\Http\Controllers\Admin\AppointmentLetterController;
use App\Http\Controllers\Admin\PreDefinedMessageController;
use App\Http\Controllers\Admin\DocumentTypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ApplicationStatusController;
use App\Http\Controllers\Admin\BumperofferController;
use App\Http\Controllers\Admin\DndController;
use App\Http\Controllers\Admin\RazorpayLogController;
use App\Http\Controllers\Admin\CashfreeLogController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PhonepeLogController;
use App\Http\Controllers\Admin\CardOfferController;
use App\Http\Controllers\Admin\StarOfferController;
use App\Http\Controllers\Admin\SiteOptionController;
use App\Http\Controllers\Admin\SmsController;
use App\Http\Controllers\Admin\ScheduleSlotController;
use App\Http\Controllers\Admin\RemarketingLogController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\PassportAccountController;
use App\Http\Controllers\Admin\PayuLogsController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\TodayProcessStepController;
use App\Http\Controllers\Admin\WebsiteLinkController;
use App\Http\Controllers\Admin\WhatsAppMessageController;
use App\Http\Controllers\Admin\TestimonialController;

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

// Redirect the root path to the admin dashboard
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
}); // No middleware needed here, the target route handles auth.

// Authentication Routes
Auth::routes();

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Common Routes
    Route::post('/pincode-location', [PincodeLocationController::class, 'getPincodeLocation'])->name('pincode.location');

    // Dashboard Routes
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Statistics Routes
    Route::get('/todaystatistics', [TodayStatisticsController::class, 'index'])->name('todaystatistics');
    Route::get('/todayprocesssteps', [TodayProcessStepController::class, 'index'])->name('todayprocesssteps');

    // Customers Routes
    Route::get('/search-customer', [SearchController::class, 'showSearchForm'])->name('customer.search.form');
    Route::post('/search-customer', [SearchController::class, 'searchCustomer'])->name('customer.search');
    Route::get('/leads/today', [LeadController::class, 'today'])->name('leads.today');
    Route::get('/leads/today/data', [LeadController::class, 'todayData'])->name('leads.today.data');
    Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
    Route::delete('/lead/{customer}', [LeadController::class, 'destroy'])->name('lead.delete');
    Route::get('/leads-data', [LeadController::class, 'data'])->name('leads.data');
    Route::get('/customers/today', [CustomerController::class, 'today'])->name('customers.today');
    Route::get('/customers/today/data', [CustomerController::class, 'todayData'])->name('customers.today.data');
    Route::get('/customers/pov-success-20d', [CustomerController::class, 'povSuccess20d'])->name('customers.pov-success-20d');
    Route::get('/customers/pov-success-7d', [CustomerController::class, 'povSuccess7d'])->name('customers.pov-success-7d');
    Route::get('/customers/pov-success-20d/data', [CustomerController::class, 'povSuccess20dData'])->name('customers.pov-success-20d.data');
    Route::get('/customers/pov-success-reissue-20d', [CustomerController::class, 'povSuccessReissue20d'])
        ->name('customers.pov-success-reissue-20d');

    Route::get('/customers/pov-success-reissue-20d/data', [CustomerController::class, 'povSuccessReissue20dData'])
        ->name('customers.pov-success-reissue-20d.data');
    Route::get('/customers/pov-success-7d/data', [CustomerController::class, 'povSuccess7dData'])->name('customers.pov-success-7d.data');
    Route::resource('customers', CustomerController::class);
    Route::get('/customers-data', [CustomerController::class, 'data'])->name('customers.data');
    Route::put('/customers/{customer}/convert', [CustomerController::class, 'convertToCustomer'])->name('customers.convert');
    Route::patch('customers/{customer}/activate', [CustomerController::class, 'activate'])->name('customers.activate');
    Route::patch('customers/{customer}/deactivate', [CustomerController::class, 'deactivate'])->name('customers.deactivate');

    // Application Progress Routes
    Route::get('customers/{customer}/application-progress', [ApplicationProgressController::class, 'customerHistory'])->name('application-progress.customer-history');
    Route::resource('application-progress', ApplicationProgressController::class);
    Route::post('/application-progress/{progress}/send-whatsapp', [ApplicationProgressController::class, 'sendWhatsApp'])->name('admin.application-progress.send-whatsapp');
    Route::post('/applications/{progressId}/whatsapp/document', [WhatsAppMessageController::class, 'sendDocument'])->name('applications.whatsapp.document');

    // Application Documents Routes
    Route::resource('application-documents', ApplicationDocumentController::class);
    Route::get('/application-documents-data', [ApplicationDocumentController::class, 'data'])->name('application-documents.data');
    Route::post('/documents/update-all', [ApplicationDocumentController::class, 'updateAll'])->name('documents.updateAll');
    Route::get('/documents/toggle/{id}', [ApplicationDocumentController::class, 'toggleVerify'])->name('documents.toggleVerify');

    // Final Details Routes
    Route::patch('final-details/{finalDetail}/approve', [FinalDetailController::class, 'approve'])->name('final-details.approve');
    Route::patch('final-details/{finalDetail}/unapprove', [FinalDetailController::class, 'unapprove'])->name('final-details.unapprove');
    Route::resource('final-details', FinalDetailController::class);
    Route::get('/final-details-data', [FinalDetailController::class, 'data'])->name('final-details.data');

    // Appointment Letter Routes
    Route::get('appointment-letters/{appointmentLetter}/download', [AppointmentLetterController::class, 'download'])->name('appointment-letters.download');
    Route::get('appointment-letters/{appointmentLetter}/preview', [AppointmentLetterController::class, 'preview'])->name('appointment-letters.preview');
    Route::resource('appointment-letters', AppointmentLetterController::class);
    Route::get('/appointment-letters-data', [AppointmentLetterController::class, 'data'])->name('appointment-letters.data');

    // Application Status Routes
    Route::get('/application-status', [ApplicationStatusController::class, 'index'])->name('application.status');
    Route::get('/application-status/data', [ApplicationStatusController::class, 'data'])->name('application.status.data');
    Route::get('/application-status/verification', [ApplicationStatusController::class, 'verification'])->name('application.status.verification');
    Route::get('/application-status/appointment', [ApplicationStatusController::class, 'appointment'])->name('application.status.appointment');
    Route::get('/application-status/success', [ApplicationStatusController::class, 'success'])->name('application.status.success');
    Route::get('/application-status/failed', [ApplicationStatusController::class, 'failed'])->name('application.status.failed');
    Route::get('/application-status/insufficient', [ApplicationStatusController::class, 'insufficient'])->name('application.status.insufficient');
    Route::get('/application-status/refund', [ApplicationStatusController::class, 'refund'])->name('application.status.refund');
    Route::get('/application-status/passportReceived', [ApplicationStatusController::class, 'passportReceived'])->name('application.status.passportReceived');

    // Passport Credentials Routes
    Route::post('/customers/{customer}/passport-account', [PassportAccountController::class, 'store'])->name('customers.passport-account.store');
    Route::get('/customers/{customer}/passport-account', [PassportAccountController::class, 'show'])->name('customers.passport-account.show');
    Route::delete('/customers/{customer}/passport-account', [PassportAccountController::class, 'destroy'])->name('customers.passport-account.destroy');

    // Reports Routes
    Route::prefix('/report')->group(function () {

        // Lead Routes
        Route::get('/lead', [ReportController::class, 'leadReport'])->name('report.lead');
        Route::get('/lead/month-details', [ReportController::class, 'leadMonthDetails'])
            ->name('report.lead.month.details');

        // Customer Routes
        Route::get('/customer', [ReportController::class, 'customerReport'])->name('report.customer');
        Route::get('/customer/month-details', [ReportController::class, 'customerMonthDetails'])
            ->name('report.customer.month.details');

        // Service Routes
        Route::get('/service', [ReportController::class, 'serviceReport'])
            ->name('report.service');
        Route::get('/service/month-details', [ReportController::class, 'serviceReportMonthDetails'])
            ->name('report.service.month.details');

        // Invoice Routes
        Route::get('/invoice', [ReportController::class, 'invoiceReport'])->name('report.invoice');
        Route::get('/invoice/month-details', [ReportController::class, 'invoiceReportMonthDetails'])->name('report.invoice.month.details');

        // Application Status Routes
        Route::get('/application-status-report', [ReportController::class, 'applicationStatusReport'])->name('report.application-status');
        Route::get('/application-status-report/month-details', [ReportController::class, 'applicationStatusReportMonthDetails'])->name('report.application-status.month.details');
    });

    // Invoice Routes
    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices-data', [InvoiceController::class, 'data'])->name('invoices.data');
    Route::get('invoices/download/{invoice_id}', [InvoiceController::class, 'download'])->name('invoices.download');
    Route::get('/gst-reports', [InvoiceController::class, 'gstIndex'])->name('gst.index');
    Route::get('/gst-reports/data', [InvoiceController::class, 'gstData'])->name('gst.data');
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');

    // Card Offer Routes
    Route::get('/card-offers', [CardOfferController::class, 'index'])->name('card-offers.index');
    Route::get('/card-offers-data', [CardOfferController::class, 'data'])->name('card-offers.data');
    Route::patch('/card-offers/{cardOffer}/customer', [CardOfferController::class, 'customer'])->name('card-offers.customer');
    Route::patch('/card-offers/{cardOffer}/lead', [CardOfferController::class, 'lead'])->name('card-offers.lead');

    // Star Offers Routes
    Route::get('/star-offers', [StarOfferController::class, 'index'])->name('star-offers.index');
    Route::get('/star-offers-data', [StarOfferController::class, 'data'])->name('star-offers.data');
    Route::patch('/star-offers/{starOffer}/customer', [StarOfferController::class, 'customer'])->name('star-offers.customer');
    Route::patch('/star-offers/{starOffer}/lead', [StarOfferController::class, 'lead'])->name('star-offers.lead');

    // Bumper Offer Routes
    Route::get('/bumper-offers', [BumperOfferController::class, 'index'])->name('bumper-offers.index');
    Route::get('/bumper-offers-data', [BumperofferController::class, 'data'])->name('bumper-offers.data');
    Route::patch('/bumper-offers/{bumperOffer}/customer', [BumperOfferController::class, 'customer'])->name('bumper-offers.customer');
    Route::patch('/bumper-offers/{bumperOffer}/lead', [BumperOfferController::class, 'lead'])->name('bumper-offers.lead');

    // Razorpay Logs Routes
    Route::get('/razorpay-logs', [RazorpayLogController::class, 'index'])->name('razorpay-logs.index');
    Route::get('/razorpay-logs/data', [RazorpayLogController::class, 'data'])->name('razorpay-logs.data');

    // Cashfree Logs Routes
    Route::get('/cashfree-logs', [CashfreeLogController::class, 'index'])->name('cashfree-logs.index');
    Route::get('/cashfree-logs/data', [CashfreeLogController::class, 'data'])->name('cashfree-logs.data');

    // PhonePe Logs Routes
    Route::get('/phonepe-logs', [PhonepeLogController::class, 'index'])->name('phonepe-logs.index');
    Route::get('/phonepe-logs/data', [PhonepeLogController::class, 'data'])->name('phonepe-logs.data');

    // PayU Logs Routes
    Route::get('/payu-logs', [PayuLogsController::class, 'index'])->name('payu-logs.index');
    Route::get('/payu-logs/data', [PayuLogsController::class, 'data'])->name('payu-logs.data');

    // Support Routes
    Route::get('/support/customer', [SupportController::class, 'customerSupport'])->name('support.customer');
    Route::get('/support/customer/data', [SupportController::class, 'customerSupportData'])->name('support.customer.data');
    Route::get('/support/guest', [SupportController::class, 'guestSupport'])->name('support.guest');
    Route::get('/support/guest/data', [SupportController::class, 'guestSupportData'])->name('support.guest.data');
    Route::get('/support/tickets/{ticket}', [SupportController::class, 'show'])->name('support.tickets.show');
    Route::post('/support/tickets/{ticket}/remarks', [SupportController::class, 'storeRemark'])->name('support.tickets.remarks.store');
    Route::patch('/support/tickets/{ticket}/status', [SupportController::class, 'updateStatus'])->name('support.tickets.status.update');
    Route::delete('/support/tickets/{ticket}', [SupportController::class, 'destroy'])->name('support.tickets.destroy');

    // Contact Routes
    Route::get('/contact/enquiry', [ContactController::class, 'index'])->name('contact.enquiry');
    Route::get('/contact/enquiry/data', [ContactController::class, 'data'])->name('contact.enquiry.data');
    Route::delete('/contact/enquiry/{contact}', [ContactController::class, 'destroy'])->name('contact.enquiry.destroy');

    // Otp Routes
    Route::get('otps', [OtpController::class, 'index'])->name('otps.index');
    Route::get('/otps-data', [OtpController::class, 'data'])->name('otps.data');

    // Sms Routes
    Route::resource('sms', SmsController::class);
    Route::get('/sms-data', [SmsController::class, 'data'])->name('sms.data');
    Route::post('/sms/send-test', [SmsController::class, 'sendTest'])->name('sms.sendTest');

    // Remarketing Logs Routes
    Route::resource('remarketing-logs', RemarketingLogController::class);
    Route::get('/remarketing-logs-data', [RemarketingLogController::class, 'data'])->name('remarketing-logs.data');

    // DND Routes
    Route::get('dnd', [DndController::class, 'index'])->name('dnd.index');
    Route::get('/dnd-data', [DndController::class, 'data'])->name('dnd.data');
    Route::post('dnd/upload', [DndController::class, 'upload'])->name('dnd.upload');
    Route::delete('dnd/{customer}/delete', [DndController::class, 'destroy'])->name('dnd.destroy');

    // Schedule Routes
    Route::resource('schedule-slots', ScheduleSlotController::class);
    Route::get('/schedule-slots-data', [ScheduleSlotController::class, 'data'])->name('schedule-slots.data');
    Route::post('/schedule-slots/{scheduleSlot}/remark', [ScheduleSlotController::class, 'updateRemark'])->name('schedule-slots.remark.update');
    Route::patch('schedule-slots/{scheduleSlot}/status', [ScheduleSlotController::class, 'updateStatus'])->name('schedule-slots.update-status');

    // Predefined Messages Routes
    Route::resource('predefined-messages', PreDefinedMessageController::class);
    Route::get('/predefined-messages-data', [PreDefinedMessageController::class, 'data'])->name('predefined-messages.data');

    // Document Types Routes
    Route::resource('document-types', DocumentTypeController::class);
    Route::get('/document-types-data', [DocumentTypeController::class, 'data'])->name('document-types.data');

    // Site Options Routes
    Route::get('/site-options', [SiteOptionController::class, 'index'])->name('site-options');
    Route::post('/site-options/update', [SiteOptionController::class, 'update'])->name('site-options.update');

    // Users Routes
    Route::resource('users', UserController::class);
    Route::get('/users-data', [UserController::class, 'data'])->name('users.data');

    // Refund Routes
    Route::post('/refund/store', [RefundController::class, 'store'])->name('refund.store');
    Route::get('/refund', [RefundController::class, 'index'])->name('refund.index');
    Route::get('/refund/data', [RefundController::class, 'data'])
        ->name('refund.data');
    Route::get('/refunds/{refund_id}/download', [RefundController::class, 'downloadRefund'])->name('refunds.download');

    // Wesite Links 
    Route::get('/website-links', [WebsiteLinkController::class, 'index'])->name('website-links.index');
    Route::get('/website-links/data', [WebsiteLinkController::class, 'data'])->name('website-links.data');
    Route::post('/website-links', [WebsiteLinkController::class, 'store'])->name('website-links.store');
    Route::get('/website-links/{websiteLink}/edit', [WebsiteLinkController::class, 'edit'])->name('website-links.edit');
    Route::put('/website-links/{websiteLink}', [WebsiteLinkController::class, 'update'])->name('website-links.update');
    Route::delete('/website-links/{websiteLink}', [WebsiteLinkController::class, 'destroy'])->name('website-links.destroy');

    // Testimonial Routes
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/testimonials-data', [TestimonialController::class, 'data'])->name('testimonials.data');
    Route::post('/testimonials/store', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}/update', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}/delete', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // Pricing Routes
    Route::get('/pricing', [PricingController::class, 'index'])->name('pricing.index');
    Route::get('/pricing/data', [PricingController::class, 'data'])->name('pricing.data');
    Route::get('/pricing/{id}/edit', [PricingController::class, 'edit'])->name('pricing.edit');
    Route::put('/pricing/{id}', [PricingController::class, 'update'])->name('pricing.update');
    Route::post('/pricing/bulk-update', [PricingController::class, 'bulkUpdate'])->name('pricing.bulk-update');
});
