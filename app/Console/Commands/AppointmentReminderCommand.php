<?php

namespace App\Console\Commands;

use App\Models\AppointmentLetter;
use App\Models\ApplicationProgress;
use App\Models\Customer;
use App\Models\SmsLog;
use App\Services\InteraktService;
use App\Services\SecureDocumentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class AppointmentReminderCommand extends Command
{
    protected $signature = 'appointmentReminder:interakt';

    protected $description = 'Send normal and regional appointment reminders';

    public function handle()
    {
        $now = now(config('app.timezone'));
        $currentTime = $now->format('H:i');

        $cronjobs = [
            'appointment' => [
                0 => ['10:00', '21:00'],
                1 => ['16:00'],
            ],

            'regional_appointment' => [
                0 => ['10:00', '21:00'],
                1 => ['16:00'],
            ],
        ];

        // Check whether this is a scheduled time
        $isScheduledTime = false;

        foreach ($cronjobs as $daySchedules) {
            foreach ($daySchedules as $times) {
                if (in_array($currentTime, $times, true)) {
                    $isScheduledTime = true;
                    break 2;
                }
            }
        }

        if (!$isScheduledTime) {
            $this->info("No appointment reminder scheduled at {$currentTime}.");
            return self::SUCCESS;
        }

        $this->info("Appointment reminder started at {$currentTime}.");

        $normalStatuses = [
            'appointment_scheduled',
            'appointment_rescheduled1',
            'appointment_rescheduled2',
            'appointment_rescheduled3',
        ];

        $regionalStatuses = [
            'regional_appointment_scheduled',
            'regional_appointment_rescheduled1',
            'regional_appointment_rescheduled2',
            'regional_appointment_rescheduled3',
        ];

        $documentService = app(SecureDocumentService::class);
        $interaktService = app(InteraktService::class);

        $responses = [
            'appointment' => [],
            'regional_appointment' => [],
        ];

        $mobiles = [];

        foreach ($cronjobs as $appointmentType => $daySchedules) {

            foreach ($daySchedules as $scheduleDay => $times) {

                foreach ($times as $time) {

                    // $scheduled = $now->copy()
                    //     ->startOfDay()
                    //     ->setTimeFromTimeString($time);

                    // $windowEnd = $scheduled->copy()->addMinutes(15);

                    // if (
                    //     !$now->greaterThanOrEqualTo($scheduled) ||
                    //     !$now->lessThan($windowEnd)
                    // ) {
                    //     continue;
                    // }

                    if ($now->format('H:i') !== $time) {
                        continue;
                    }

                    $appointmentDate = $now->copy()
                        ->addDays($scheduleDay)
                        ->toDateString();

                    $appointmentLetters = AppointmentLetter::query()
                        ->whereDate('appointment_date', $appointmentDate)
                        ->whereNotNull('customer_id')
                        ->get();

                    foreach ($appointmentLetters as $appointment) {

                        $customer = Customer::find($appointment->customer_id);

                        if (!$customer) {
                            continue;
                        }

                        if (
                            empty($customer->mobile_number) ||
                            !$customer->is_active ||
                            $customer->is_dnd
                        ) {
                            continue;
                        }

                        $progress = ApplicationProgress::with('status')
                            ->where('file_type', 'appointment_letters')
                            ->where('file', $appointment->id)
                            ->where('customer_id', $customer->id)
                            ->latest('id')
                            ->first();

                        if (!$progress) {
                            continue;
                        }

                        $statusSlug = $progress->status->slug ?? null;

                        if (
                            $appointmentType === 'appointment' &&
                            !in_array($statusSlug, $normalStatuses, true)
                        ) {
                            continue;
                        }

                        if (
                            $appointmentType === 'regional_appointment' &&
                            !in_array($statusSlug, $regionalStatuses, true)
                        ) {
                            continue;
                        }

                        if (
                            empty($appointment->file_path) ||
                            !$documentService->fileExists($appointment)
                        ) {
                            $responses[$appointmentType][] = [
                                'status' => false,
                                'customer_id' => $customer->id,
                                'appointment_id' => $appointment->id,
                                'appointment_type' => $appointmentType,
                                'schedule_day' => $scheduleDay,
                                'message' => 'Appointment document not found.',
                            ];

                            continue;
                        }

                        $mobile = trim($customer->mobile_number);

                        $key = $mobile . '_' . $appointment->id;

                        $mobiles[$key] = [
                            'mobile' => $mobile,
                            'customer_id' => $customer->id,
                            'name' => $customer->full_name ?: 'Customer',
                            'appointment_id' => $appointment->id,
                            'appointment_date' => $appointment->appointment_date,
                            'appointment_time' => $appointment->appointment_time,
                            'schedule_day' => $scheduleDay,
                            'template' => $appointmentType,
                            'document_url' => $documentService->generateUrl(
                                'appointment_letters',
                                $appointment->id
                            ),
                        ];
                    }
                }
            }
        }

        /*
         * Test mode: test numbers use the normal appointment template.
         */
        if (config('services.interakt.test_mode')) {

            $testNumbers = array_filter(
                array_map(
                    'trim',
                    explode(
                        ',',
                        config('services.testnumbers.test_numbers', '')
                    )
                )
            );

            foreach ($testNumbers as $number) {

                if (isset($mobiles[$number])) {
                    continue;
                }

                $mobiles[$number] = [
                    'mobile' => $number,
                    'customer_id' => null,
                    'name' => 'Test User',
                    'appointment_id' => null,
                    'appointment_date' => null,
                    'appointment_time' => null,
                    'schedule_day' => null,
                    'template' => 'appointment',
                    'document_url' => 'signin',
                ];
            }
        }

        if (empty($mobiles) && empty($responses['appointment']) && empty($responses['regional_appointment'])) {

            Log::warning('APPOINTMENT REMINDER: NO ELIGIBLE RECIPIENTS', [
                'date' => $now->toDateString(),
            ]);

            $this->warn('No eligible recipients found.');

            return 0;
        }

        foreach ($mobiles as $data) {

            $appointmentType = $data['template'];

            try {

                $response = $interaktService->sendDocument(
                    $data['mobile'],
                    $data['name'],
                    $data['document_url'],
                    $appointmentType
                );

                sleep(2);

                $responses[$appointmentType][] = [
                    'status' => $response['status'] ?? false,
                    'mobile' => $data['mobile'],
                    'customer_id' => $data['customer_id'],
                    'appointment_id' => $data['appointment_id'],
                    'appointment_type' => $appointmentType,
                    'schedule_day' => $data['schedule_day'],
                    'response' => $response,
                ];
            } catch (Throwable $e) {

                Log::error('APPOINTMENT REMINDER: SEND ERROR', [
                    'mobile' => $data['mobile'],
                    'customer_id' => $data['customer_id'],
                    'appointment_id' => $data['appointment_id'],
                    'appointment_type' => $appointmentType,
                    'error' => $e->getMessage(),
                ]);

                $responses[$appointmentType][] = [
                    'status' => false,
                    'mobile' => $data['mobile'],
                    'customer_id' => $data['customer_id'],
                    'appointment_id' => $data['appointment_id'],
                    'appointment_type' => $appointmentType,
                    'message' => $e->getMessage(),
                ];
            }
        }

        // Normal appointment SMS log
        if (!empty($responses['appointment'])) {

            SmsLog::create([
                'type' => 'interakt',
                'crontype' => 'appointment reminder',
                'cronname' => 'Appointment Reminder',
                'msgcount' => count($responses['appointment']),
                'msgresponse' => json_encode($responses['appointment']),
            ]);
        }

        // Regional appointment SMS log
        if (!empty($responses['regional_appointment'])) {

            SmsLog::create([
                'type' => 'interakt',
                'crontype' => 'appointment reminder',
                'cronname' => 'Regional Appointment Reminder',
                'msgcount' => count($responses['regional_appointment']),
                'msgresponse' => json_encode($responses['regional_appointment']),
            ]);
        }

        $this->info(
            'Normal Appointment Messages: ' . count($responses['appointment'])
        );

        $this->info(
            'Regional Appointment Messages: ' . count($responses['regional_appointment'])
        );

        return 0;
    }
}
