<?php

namespace App\Http\Controllers;

use App\Models\AadhaarVerification;
use App\Services\VerhoeffService;
use Illuminate\Http\Request;

class AadhaarController extends Controller
{
    public function index()
    {
        $totalVerifications = AadhaarVerification::count();
        $verifiedToday = AadhaarVerification::whereDate('created_at', today())->count();

        return view('aadhaar.verify', compact('totalVerifications', 'verifiedToday'));
    }

    public function saveVerification(Request $request)
    {
        $data = $request->json()->all();
        if (empty($data)) {
            $data = $request->all();
        }

        $aadhaarNumber = preg_replace('/\D/', '', (string) ($data['aadhaar_number'] ?? ''));
        $personName = trim((string) ($data['person_name'] ?? 'Not Detected'));
        $dob = trim((string) ($data['dob'] ?? ''));
        $gender = trim((string) ($data['gender'] ?? ''));
        $address = trim((string) ($data['address'] ?? ''));
        $cardPhoto = $data['card_photo'] ?? null;
        $verificationMode = trim((string) ($data['verification_mode'] ?? 'LIVE_CAMERA'));
        $confidenceScore = (int) ($data['confidence_score'] ?? 95);

        if (empty($aadhaarNumber) || strlen($aadhaarNumber) !== 12) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Aadhaar number format. Must be 12 digits.',
            ]);
        }

        $verhoeffValid = VerhoeffService::validate($aadhaarNumber);
        $maskedAadhaar = 'XXXX XXXX ' . substr($aadhaarNumber, -4);
        $verificationCode = 'KYC-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $photoPath = null;
        if (!empty($cardPhoto) && str_starts_with($cardPhoto, 'data:image')) {
            $uploadDir = public_path('uploads/kyc_cards');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $parts = explode(',', $cardPhoto);
            if (count($parts) === 2) {
                $imgData = base64_decode($parts[1]);
                $fileName = 'aadhaar_' . time() . '_' . random_int(1000, 9999) . '.jpg';
                if (file_put_contents($uploadDir . DIRECTORY_SEPARATOR . $fileName, $imgData)) {
                    $photoPath = 'uploads/kyc_cards/' . $fileName;
                }
            }
        }

        $status = $verhoeffValid ? 'VERIFIED' : 'SUSPICIOUS_CHECKSUM_FAILED';
        $storedPhoto = $photoPath ?? $cardPhoto;

        $record = AadhaarVerification::create([
            'verification_code' => $verificationCode,
            'aadhaar_number' => $aadhaarNumber,
            'masked_aadhaar' => $maskedAadhaar,
            'person_name' => $personName,
            'dob' => $dob,
            'gender' => $gender,
            'address' => $address,
            'status' => $status,
            'confidence_score' => $confidenceScore,
            'verhoeff_valid' => $verhoeffValid,
            'verification_mode' => $verificationMode,
            'card_photo' => $storedPhoto,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Aadhaar Card successfully verified and KYC log saved!',
            'data' => [
                'id' => $record->id,
                'verification_code' => $verificationCode,
                'aadhaar_number' => $aadhaarNumber,
                'masked_aadhaar' => $maskedAadhaar,
                'person_name' => $personName,
                'dob' => $dob,
                'gender' => $gender,
                'verhoeff_valid' => $verhoeffValid,
                'status' => $status,
                'verified_at' => date('d M Y, h:i A'),
                'card_photo' => $storedPhoto ? (str_starts_with($storedPhoto, 'data:') ? $storedPhoto : asset($storedPhoto)) : null,
            ],
        ]);
    }

    public function validateNumber(Request $request)
    {
        $num = preg_replace('/\D/', '', (string) $request->input('number', ''));
        $isValid = VerhoeffService::validate($num);

        return response()->json([
            'status' => 'success',
            'number' => $num,
            'valid' => $isValid,
            'message' => $isValid ? 'Valid UIDAI Verhoeff Checksum' : 'Invalid Aadhaar Checksum',
        ]);
    }

    public function listVerifications(Request $request)
    {
        $limit = max(1, min(100, (int) $request->input('limit', 20)));
        $records = AadhaarVerification::select([
            'id',
            'verification_code',
            'masked_aadhaar',
            'person_name',
            'dob',
            'gender',
            'status',
            'verhoeff_valid',
            'verification_mode',
            'card_photo',
            'created_at',
        ])
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                $photo = $item->card_photo;
                if ($photo && !str_starts_with($photo, 'data:') && !str_starts_with($photo, 'http')) {
                    $item->card_photo = asset($photo);
                }
                return $item;
            });

        return response()->json(['status' => 'success', 'data' => $records]);
    }

    public function printCertificate(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $code = trim((string) $request->input('code', ''));

        $record = null;
        if ($id > 0) {
            $record = AadhaarVerification::find($id);
        } elseif (!empty($code)) {
            $record = AadhaarVerification::where('verification_code', $code)->first();
        }

        if (!$record) {
            abort(404, 'Verification record not found.');
        }

        return view('aadhaar.print-kyc', compact('record'));
    }
}
