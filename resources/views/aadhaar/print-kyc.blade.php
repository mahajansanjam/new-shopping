<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aadhaar KYC Verification Certificate - {{ $record->verification_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body class="cert-body-bg">

<div class="cert-card">
    <div class="watermark">MAHAJAN KARYANA CRM</div>

    <div class="cert-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-white text-success px-3 py-1 rounded-pill fw-bold text-uppercase mb-2 badge-kyc-official">Official KYC Verification</span>
                <h3 class="fw-bold mb-1">Aadhaar Live Verification Certificate</h3>
                <p class="mb-0 text-white-50 small">Mahajan Karyana Store &amp; Grocery CRM &bull; Customer Identity Verification</p>
            </div>
            <div class="text-end">
                <i class="fa-solid fa-shield-halved fa-3x text-warning"></i>
            </div>
        </div>
    </div>

    <div class="cert-body">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center pb-3 border-bottom mb-4 gap-3">
            <div>
                <div class="text-muted small text-uppercase fw-bold">Verification Ref Number</div>
                <div class="fw-bold fs-5 text-dark">{{ $record->verification_code }}</div>
            </div>
            <div>
                <span class="badge-verified">
                    <i class="fa-solid fa-circle-check"></i> UIDAI VERHOEFF PASSED
                </span>
            </div>
        </div>

        <div class="text-center my-4">
            <div class="text-muted small text-uppercase fw-bold mb-1">Verified Aadhaar Card Number</div>
            <div class="aadhaar-box">{{ $record->masked_aadhaar ?: 'XXXX XXXX ' . substr($record->aadhaar_number, -4) }}</div>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-md-8">
                <table class="table info-table mb-0">
                    <tr>
                        <td class="info-label">Cardholder Name</td>
                        <td class="info-val">{{ $record->person_name ?: 'Verified Citizen' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Date of Birth (DOB)</td>
                        <td class="info-val">{{ $record->dob ?: 'As on Card' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Gender</td>
                        <td class="info-val">{{ $record->gender ?: 'Verified' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Verification Mode</td>
                        <td class="info-val"><span class="badge bg-light text-dark border">{{ $record->verification_mode }}</span></td>
                    </tr>
                    <tr>
                        <td class="info-label">Algorithm Check</td>
                        <td class="info-val text-success"><i class="fa-solid fa-check-double me-1"></i> Verhoeff Dihedral D5 Passed</td>
                    </tr>
                    <tr>
                        <td class="info-label">Timestamp</td>
                        <td class="info-val text-muted small">{{ $record->created_at ? $record->created_at->format('d F Y, h:i:s A') : '' }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-4 text-center">
                @if(!empty($record->card_photo))
                    @php
                        $photoSrc = (str_starts_with($record->card_photo, 'data:') || str_starts_with($record->card_photo, 'http'))
                            ? $record->card_photo
                            : asset($record->card_photo);
                    @endphp
                    <div class="p-2 border rounded-3 bg-light shadow-sm">
                        <img src="{{ $photoSrc }}" alt="Aadhaar Snapshot" class="img-fluid rounded-2 kyc-snapshot-thumb">
                        <div class="text-muted mt-1 form-field-hint">Camera Capture Snapshot</div>
                    </div>
                @else
                    <div class="p-4 border rounded-3 bg-light text-muted">
                        <i class="fa-solid fa-id-card fa-3x text-secondary opacity-50 mb-2"></i>
                        <div class="small fw-semibold">Live Camera Scanned</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center small text-muted">
            <div><i class="fa-solid fa-store me-1 text-success"></i> Mahajan Karyana Store | Customer KYC Record</div>
            <div>Verified via Live Camera Optical Recognition</div>
        </div>
    </div>
</div>

<div class="text-center mt-4 no-print">
    <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm me-2">
        <i class="fa-solid fa-print me-1"></i> Print Certificate
    </button>
    <a href="{{ route('aadhaar.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Live Scanner
    </a>
</div>

</body>
</html>
