<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SiteOption;
use Illuminate\Support\Facades\DB;

class InteraktService
{
    protected $baseUrl;
    protected $apiKey;
    protected $appointmentApiKey;
    protected $detailsVerificationApiKey;
    protected $verificationOhkApiKey;
    protected $templateName;
    protected $appointmentTemplateName;
    protected $verificationOhkTemplateName;
    protected $detailsVerificationTemplateName;
    protected $mediaUrl;
    protected $appointmentMediaUrl;
    protected $detailsVerificationMediaUrl;
    protected $verificationOhkMediaUrl;


    protected $regionalAppointmentApiKey;
    protected $regionalAppointmentTemplateName;
    protected $regionalAppointmentMediaUrl;


    public function __construct()
    {
        $this->baseUrl = 'https://api.interakt.ai';
        $this->apiKey = SiteOption::getValue('interakt-key');
        $this->templateName = SiteOption::getValue('interakt-template-name');
        $this->mediaUrl = SiteOption::getValue('interakt-media-url');

        $this->appointmentApiKey = SiteOption::getValue('interakt-appointment-key');
        $this->appointmentTemplateName = SiteOption::getValue('interakt-appointment-template-name');
        $this->appointmentMediaUrl = SiteOption::getValue('interakt-appointment-media-url');

        $this->detailsVerificationApiKey = SiteOption::getValue('interakt-details-verification-key');
        $this->detailsVerificationTemplateName = SiteOption::getValue('interakt-details-verification-template-name');
        $this->detailsVerificationMediaUrl = SiteOption::getValue('interakt-details-verification-media-url');

        $this->verificationOhkApiKey = SiteOption::getValue('interakt-verification-ohk-key');
        $this->verificationOhkTemplateName = SiteOption::getValue('interakt-verification-ohk-template-name');
        $this->verificationOhkMediaUrl = SiteOption::getValue('interakt-verification-ohk-media-url');

        $this->regionalAppointmentApiKey = SiteOption::getValue('interakt-regional-appointment-key');
        $this->regionalAppointmentTemplateName = SiteOption::getValue('interakt-regional-appointment-template-name');
        $this->regionalAppointmentMediaUrl = SiteOption::getValue('interakt-regional-appointment-media-url');
    }

    public function send(string $mobile, string $name)
    {
        if (!$this->baseUrl || !$this->apiKey || !$this->templateName) {
            Log::error('INTERAKT CONFIG MISSING');
            return [
                'status' => false,
                'message' => 'Interakt config missing'
            ];
        }

        $payload = [
            "fullPhoneNumber" => '+91' . $mobile,
            "callbackData" => "some text here",
            "type" => "Template",
            "template" => [
                "name" => $this->templateName,
                "languageCode" => "en",
                "headerValues" => [
                    $this->mediaUrl
                ],
                "bodyValues" => [
                    $name
                ]
            ]
        ];

        try {

            $http = app()->environment('local')
                ? Http::withoutVerifying()
                : Http::acceptJson();

            $response = $http
                ->withHeaders([
                    'Authorization' => 'Basic ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post(
                    $this->baseUrl . '/v1/public/message/',
                    $payload
                );

            return [
                'status' => $response->successful(),
                'response' => $response->json(),
            ];
        } catch (\Exception $e) {

            Log::error('INTERAKT SEND ERROR : ' . $e->getMessage());

            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function sendVerificationOhk(string $mobile, string $name)
    {
        if (!$this->baseUrl || !$this->verificationOhkApiKey || !$this->verificationOhkTemplateName) {
            Log::error('INTERAKT CONFIG MISSING');
            return [
                'status' => false,
                'message' => 'Interakt config missing'
            ];
        }

        $payload = [
            "fullPhoneNumber" => '+91' . $mobile,
            "callbackData" => "some text here",
            "type" => "Template",
            "template" => [
                "name" => $this->verificationOhkTemplateName,
                "languageCode" => "en",
                "headerValues" => [
                    $this->verificationOhkMediaUrl
                ]
            ]
        ];

        try {

            $http = app()->environment('local')
                ? Http::withoutVerifying()
                : Http::acceptJson();

            $response = $http
                ->withHeaders([
                    'Authorization' => 'Basic ' . $this->verificationOhkApiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post(
                    $this->baseUrl . '/v1/public/message/',
                    $payload
                );

            return [
                'status' => $response->successful(),
                'response' => $response->json(),
            ];
        } catch (\Exception $e) {

            Log::error('INTERAKT SEND ERROR : ' . $e->getMessage());

            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function sendDocument(string $mobile, string $name, string $documentUrl, string $templateType)
    {
        if ($templateType === 'appointment') {
            $apiKey = $this->appointmentApiKey;
            $templateName = $this->appointmentTemplateName;
            $mediaUrl = $this->appointmentMediaUrl;
        } elseif ($templateType === 'regional_appointment') {
            $apiKey = $this->regionalAppointmentApiKey;
            $templateName = $this->regionalAppointmentTemplateName;
            $mediaUrl = $this->regionalAppointmentMediaUrl;
        } elseif ($templateType === 'details_verification') {
            $apiKey = $this->detailsVerificationApiKey;
            $templateName = $this->detailsVerificationTemplateName;
            $mediaUrl = $this->detailsVerificationMediaUrl;
        } else {
            return ['status' => false, 'message' => 'Invalid document template type',];
        }

        if (!$this->baseUrl || !$apiKey || !$templateName || !$mediaUrl) {
            Log::error('INTERAKT DOCUMENT CONFIG MISSING', ['template_type' => $templateType,]);
            return ['status' => false, 'message' => 'Interakt config missing',];
        }

        // Log::info('INTERAKT TEMPLATE CONFIG CHECK', [
        //     'template_type' => $templateType,
        //     'template_name' => $templateName,
        //     'database_value' => SiteOption::getValue('interakt-regional-appointment-template-name'),
        // ]);

        // Log::info('INTERAKT TEMPLATE DEBUG', [
        //     'service_value' => $templateName,
        //     'direct_db_value' => DB::table('site_options')
        //         ->where('option_key', 'interakt-regional-appointment-template-name')
        //         ->value('option_value'),
        // ]);

        $payload = [
            "fullPhoneNumber" => '+91' . $mobile,
            "callbackData" => "application-document",
            "type" => "Template",
            "template" => [
                "name" => $templateName,
                "languageCode" => "en",
                "headerValues" => [
                    $mediaUrl
                ],
                // "bodyValues" => [
                //     $name
                // ]
            ]
        ];
        if ($templateType === 'appointment') {
            $payload['template']['bodyValues'] = [$name];

            $payload['template']['buttonValues'] = json_decode(
                '{"0":' . json_encode([$documentUrl]) . '}'
            );
        } else if ($templateType === 'details_verification') {

            $reference = rawurldecode(
                basename(parse_url($documentUrl, PHP_URL_PATH))
            );

            $yesUrl = 'details-verification?status=yes&reference='
                . urlencode($reference);

            $noUrl = 'details-verification?status=no&reference='
                . urlencode($reference);

            $payload['template']['bodyValues'] = [
                $name,
                $documentUrl,
            ];

            $payload['template']['buttonValues'] = json_decode(
                '{"0":' . json_encode([$yesUrl]) .
                    ',"1":' . json_encode([$noUrl]) .
                    '}'
            );
        } else if ($templateType === 'regional_appointment') {
            $payload['template']['bodyValues'] = [$documentUrl];
        }

        // $payload['template']['buttonValues'] = json_decode(
        //     '{"0":' . json_encode([$documentUrl]) . '}'
        // );

        try {

            $http = app()->environment('local')
                ? Http::withoutVerifying()
                : Http::acceptJson();

            $response = $http
                ->withHeaders([
                    'Authorization' => 'Basic ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post(
                    $this->baseUrl . '/v1/public/message/',
                    $payload
                );

            if (!$response->successful()) {
                Log::error('INTERAKT DOCUMENT SEND FAILED', ['template_type' => $templateType, 'status_code' => $response->status(), 'response' => $response->body(),]);
            } else {
                Log::info('INTERAKT DOCUMENT SEND SUCCESS', [
                    'template_type' => $templateType,
                    'template_name' => $templateName,
                    'mobile' => $mobile,
                    'status_code' => $response->status(),
                    'response' => $response->json(),
                ]);
            }

            return [
                'status' => $response->successful(),
                'response' => $response->json(),
            ];
        } catch (\Exception $e) {

            Log::error('INTERAKT SEND ERROR : ' . $e->getMessage());

            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
