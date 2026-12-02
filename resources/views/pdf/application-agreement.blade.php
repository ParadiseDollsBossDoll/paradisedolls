<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Boss Doll Creators application agreement</title>
    <style>
        @page { margin: 20mm 16mm; }
        body { color: #29212a; font-family: DejaVu Sans, sans-serif; font-size: 10pt; line-height: 1.55; }
        h1 { font-size: 18pt; margin: 0 0 4mm; }
        h4 { color: #c2185b; font-size: 9pt; letter-spacing: .08em; margin: 6mm 0 2mm; text-transform: uppercase; }
        p { margin: 0 0 3mm; }
        ul { margin: 0; padding-left: 5mm; }
        li { margin-bottom: 1.5mm; }
        .agreement-kicker { color: #c2185b; font-size: 8pt; font-weight: bold; letter-spacing: .1em; text-transform: uppercase; }
        .agreement-title { color: #29212a; }
        .brand-header { border-bottom: 2px solid #ff0080; margin-bottom: 8mm; padding-bottom: 5mm; }
        .brand-name { color: #ff0080; font-size: 20pt; font-weight: bold; letter-spacing: .02em; margin: 0; }
        .document-type { color: #735a67; font-size: 8pt; font-weight: bold; letter-spacing: .1em; margin: 3mm 0 0; text-transform: uppercase; }
        .document-title { color: #29212a; font-size: 17pt; margin: 1mm 0 0; }
        .record { background: #fff1f7; border: 1px solid #ffb4d3; margin: 0 0 7mm; padding: 4mm; }
        .record-table { border-collapse: collapse; width: 100%; }
        .record-table th { font-weight: bold; padding: 1.5mm 5mm 1.5mm 0; text-align: left; vertical-align: top; width: 43mm; }
        .record-table td { padding: 1.5mm 0; text-align: left; vertical-align: top; }
        .agreement-terms p, .agreement-terms li { text-align: justify; text-justify: inter-word; }
        .signature { border-top: 1px solid #d8b4c3; margin-top: 8mm; padding-top: 4mm; }
        .footer { color: #735a67; font-size: 8pt; margin-top: 8mm; }
    </style>
</head>
<body>
    <div class="brand-header">
        <p class="brand-name">Boss Doll Creators</p>
        <p class="document-type">Applicant agreement</p>
        <h1 class="document-title">Application agreement and acceptance record</h1>
    </div>

    <div class="record">
        <table class="record-table" role="presentation">
            <tr>
                <th>Applicant</th>
                <td>{{ $application->agreementApplicantName() }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $application->email }}</td>
            </tr>
            <tr>
                <th>Accepted</th>
                <td>{{ $application->terms_accepted_at->timezone(config('app.timezone'))->format('j F Y, H:i T') }}</td>
            </tr>
            <tr>
                <th>Agreement version</th>
                <td>{{ $application->termsVersionLabel() ?: 'Not recorded' }}</td>
            </tr>
        </table>
    </div>

    <div class="agreement-terms">
        {!! $termsHtml !!}
    </div>

    <div class="signature">
        <p><strong>Electronic acceptance:</strong> {{ $application->agreementApplicantName() }} accepted this agreement by ticking the acceptance box when submitting their application.</p>
    </div>
    <p class="footer">Generated for internal Boss Doll Creators administration on {{ now()->timezone(config('app.timezone'))->format('j F Y, H:i T') }}.</p>
</body>
</html>
