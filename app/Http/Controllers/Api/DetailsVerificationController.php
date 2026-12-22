<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinalDetail;
use App\Services\SecureDocumentService;
use Illuminate\Auth\Events\Validated;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DetailsVerificationController extends Controller
{

    public function respond(Request $request, SecureDocumentService $documentService)
    {
        $validated = $request->validate([
            'status' => 'required|in:yes,no',
            'reference' => 'required|string',
        ]);

        try {

            $payload = $documentService->decryptToken($validated['reference']);

            if (
                !is_array($payload) ||
                ($payload['type'] ?? null) !== 'final_details' ||
                !isset($payload['id']) ||
                !is_numeric($payload['id']) ||
                (int) $payload['id'] < 1
            ) {
                
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid verification link.',
                ], 422);
            }

            $finalDetail = $documentService->getFileRecord($payload);

            if (!$finalDetail instanceof FinalDetail) {

                return response()->json([
                    'success' => false,
                    'message' => 'Verification record not found.',
                ], 404);
            }

            $newStatus = $validated['status'] === 'yes'
                ? 'approved'
                : 'not_approved';

            $isApproved = $newStatus === 'approved' ? 1 : 0;

            $result = DB::transaction(function () use (
                $finalDetail,
                $newStatus,
                $isApproved
            ) {
                $record = FinalDetail::where('id', $finalDetail->id)
                    ->lockForUpdate()
                    ->first();

                if (!$record) {

                    return [
                        'success' => false,
                        'message' => 'Verification record not found.',
                    ];
                }

                if ($record->status === $newStatus) {

                    return [
                        'success' => true,
                        'status' => $record->status,
                        'message' => 'Your response has already been recorded successfully. Thank you!',
                    ];
                }

                if ($record->status !== 'pending') {
                    $previousResponse = $record->status === 'approved'
                        ? 'YES'
                        : 'NO';

                    return [
                        'success' => false,
                        'code' => 'ALREADY_SUBMITTED',
                        'status' => $record->status,
                        'message' => "You have already submitted your response as {$previousResponse}. If you wish to change your response, please contact our support team.",
                    ];
                }

                $record->update([
                    'status' => $newStatus,
                    'is_approved' => $isApproved,
                    'approved_date' => now(),
                    'approved_by_role' => 'customer',
                    'approved_by' => null,
                ]);

                return [
                    'success' => true,
                    'status' => $newStatus,
                    'message' => $newStatus === 'approved'
                        ? 'Thank you for confirming your details. Your details have been successfully verified.'
                        : 'Thank you for your response. Our team will review the discrepancies and contact you if further information is required.',
                ];
            });

            return response()->json($result, $result['success'] ? 200 : 422);
        } catch (DecryptException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid verification link. Please check your link and try again.',
            ], 422);
        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while verifying your details. Please contact our support team.',
            ], 500);
        }
    }
}
