<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { size: A4 portrait; margin: 5mm 8mm 6mm; }
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 5.2pt; line-height: 1.08; color: #222; }
        table { border-collapse: collapse; }
        .paper-header { position: relative; width: 100%; height: 27mm; text-align: center; }
        .header-pattern { position: absolute; top: 0; left: 0; width: 100%; height: 27mm; }
        .brand-lockup { position: relative; padding-top: 7mm; white-space: nowrap; }
        .brand-logo { width: 13mm; height: 13mm; margin-right: 2mm; vertical-align: middle; }
        .brand-name { color: #111; font-size: 16pt; font-weight: bold; vertical-align: middle; }
        .title { margin: 0; padding: 1.2mm; background: #e4efd9; color: #111; text-align: center; font-size: 9pt; font-weight: bold; }
        .code-row { margin: .5mm 0 1.5mm; color: #222; text-align: right; font-size: 5.2pt; }
        .identity { width: 40%; margin-bottom: 2mm; }
        .identity td { border-bottom: .6pt solid #222; padding: .7mm 1mm; }
        .identity tr:first-child td { border-top: .6pt solid #aaa; }
        .identity td:first-child { border-left: .6pt solid #aaa; }
        .identity td:last-child { border-right: .6pt solid #aaa; }
        .identity-label { width: 40%; font-weight: bold; color: #555; }
        .assessment { width: 100%; table-layout: fixed; }
        .assessment th, .assessment td { border: .6pt solid #222; padding: .55mm; vertical-align: top; overflow-wrap: break-word; }
        .assessment thead th { background: #eeeeee; color: #222; text-align: center; vertical-align: middle; font-size: 4.8pt; line-height: 1.05; }
        .assessment thead .group-title { background: #e8e8e8; color: #222; }
        .assessment thead .score-lowest { background: #fff1c8; }
        .assessment thead .score-low { background: #fbf0d1; }
        .assessment thead .score-middle { background: #e4eedb; }
        .assessment thead .score-high { background: #dceaf5; }
        .assessment thead .score-highest { background: #e2e8f4; }
        .assessment tbody tr { page-break-inside: avoid; }
        .assessment tbody td { background: #fff; font-size: 5pt; line-height: 1.08; }
        .assessment .aspect-name { font-weight: bold; }
        .assessment .criteria div + div { margin-top: .4mm; padding-top: .4mm; border-top: .4pt dotted #aaa; }
        .assessment .score-box { text-align: center; vertical-align: middle; }
        .assessment .marked { color: #111; font-weight: bold; font-size: 6pt; }
        .remarks { width: 100%; margin-top: 1mm; }
        .remarks th { padding: .5mm 1mm; background: #eeeeee; color: #222; text-align: left; text-decoration: underline; font-size: 5.4pt; }
        .remarks td { padding: .6mm 1mm; border-bottom: .6pt solid #222; vertical-align: top; }
        .remarks .label { width: 16%; font-weight: bold; }
        .recommendations { width: 100%; margin-top: 1mm; }
        .recommendations td { padding: .5mm 1mm; border-bottom: .6pt solid #222; }
        .recommendations .label { width: 18%; font-weight: bold; }
        .recommendations .required { width: 18%; color: #444; text-align: right; font-style: italic; }
        .closing { width: 100%; margin-top: 1mm; }
        .closing td { width: 50%; vertical-align: top; }
        .decision { width: 100%; }
        .decision td { padding: .5mm; vertical-align: middle; }
        .decision-box { width: 6mm; height: 4mm; border: .8pt solid #222; text-align: center; color: #111; font-weight: bold; }
        .signature { text-align: center; }
        .signature-image { display: block; max-width: 30mm; max-height: 12mm; width: auto; height: auto; margin: .5mm auto; }
        .signature-line { margin: 18mm auto .5mm; width: 48mm; border-bottom: .6pt solid #222; }
        .footer { position: fixed; bottom: -6mm; left: 0; right: 0; height: 21mm; color: #555; text-align: center; font-size: 4.6pt; line-height: 1.12; }
        .footer-pattern { position: absolute; top: 0; left: 0; width: 100%; height: 21mm; }
        .footer-rule { position: relative; height: 1.8mm; background: #f0bf22; }
        .footer-content { position: relative; padding-top: 3mm; }
        .footer strong { color: #333; }
    </style>
</head>
<body>
<div class="paper-header">
    <img class="header-pattern" src="{{ public_path('images/interview-form-header.svg') }}" alt="">
    <div class="brand-lockup">
        <img class="brand-logo" src="{{ public_path('images/logo-ppa.png') }}" alt="Logo PPA">
        <strong class="brand-name">PT PUTRA PERKASA ABADI</strong>
    </div>
</div>
<h1 class="title">LAPORAN HASIL INTERVIEW</h1>
<div class="code-row">PPA-BIB-F-HCG-01C</div>

<table class="identity">
    <tr><td class="identity-label">Nama Pelamar</td><td>{{ $report->applicant_name }}</td></tr>
    <tr><td class="identity-label">Target Posisi</td><td>{{ $report->target_position }}</td></tr>
    <tr><td class="identity-label">Department</td><td>{{ $report->department }}</td></tr>
    <tr><td class="identity-label">Tanggal Interview</td><td>{{ $report->interview_date->format('d/m/Y') }}</td></tr>
</table>

<table class="assessment">
    <colgroup>
        <col style="width:16%"><col style="width:18%">
        <col style="width:6%"><col style="width:6%"><col style="width:6%"><col style="width:6%"><col style="width:6%">
        <col style="width:18%"><col style="width:18%">
    </colgroup>
    <thead>
        <tr>
            <th rowspan="2">Aspek Yang Dinilai</th>
            <th rowspan="2">Gambaran Aspek Bila Skor Rendah</th>
            <th class="group-title" colspan="5">Nilai [beri tanda (V) pada kotak yang sesuai]</th>
            <th rowspan="2">Gambaran Aspek Bila Skor Tinggi</th>
            <th rowspan="2">Catatan</th>
        </tr>
        <tr>
            @foreach(\App\Support\InterviewCriteria::SCORES as $index => $score)
                @php $scoreClasses = ['score-lowest', 'score-low', 'score-middle', 'score-high', 'score-highest']; @endphp
                <th class="{{ $scoreClasses[$index] }}">{{ $score }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach(\App\Support\InterviewCriteria::ASPECTS as $aspectKey => $criteria)
            @php $assessment = $report->assessments->firstWhere('aspect', $aspectKey); @endphp
            <tr>
                <td class="aspect-name">{{ $criteria['label'] }}</td>
                <td class="criteria">@foreach($criteria['low'] as $description)<div>{{ $description }}</div>@endforeach</td>
                @foreach(\App\Support\InterviewCriteria::SCORES as $score)
                    @php $selected = $assessment && $assessment->score === $score; @endphp
                    <td class="score-box {{ $selected ? 'marked' : '' }}">{{ $selected ? 'V' : '' }}</td>
                @endforeach
                <td class="criteria">@foreach($criteria['high'] as $description)<div>{{ $description }}</div>@endforeach</td>
                <td>{{ $assessment?->notes }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="remarks">
    <tr><th colspan="2">KETERANGAN TAMBAHAN &amp; SARAN</th></tr>
    <tr><td class="label">Catatan Interview</td><td>{{ $report->interview_suggestions ?: '-' }}</td></tr>
    <tr><td class="label">Keterangan Tambahan</td><td>{{ $report->additional_notes ?: '-' }}</td></tr>
</table>

<table class="recommendations">
    <tr><td class="label">Rekomendasi Grade</td><td>{{ $report->recommendation_grade }}</td><td class="required">(Wajib diisi)</td></tr>
    <tr><td class="label">Rekomendasi Posisi</td><td>{{ $report->recommendation_position }}</td><td class="required">(Wajib diisi)</td></tr>
</table>

<table class="closing">
    <tr>
        <td>
            <table class="decision">
                <tr><td class="decision-box">{{ $report->decision === 'Diterima' ? 'V' : '' }}</td><td>Diterima</td></tr>
                <tr><td class="decision-box">{{ $report->decision === 'Ditolak' ? 'V' : '' }}</td><td>Ditolak</td></tr>
            </table>
        </td>
        <td class="signature">
            {{ $report->location ?: 'Tanah Bumbu' }}, {{ optional($report->signature_date)->format('d/m/Y') ?: $report->interview_date->format('d/m/Y') }}
            @if($report->signature_path)
                <img class="signature-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->path($report->signature_path) }}" alt="Tanda tangan">
            @else
                <div class="signature-line"></div>
            @endif
            <strong>{{ $report->signer_name ?: '...........................' }}</strong>
        </td>
    </tr>
</table>

<div class="footer">
    <img class="footer-pattern" src="{{ public_path('images/interview-form-footer.svg') }}" alt="">
    <div class="footer-rule"></div>
    <div class="footer-content">
        Gedung Office 8, Lantai 8, SCBD Lot 28, Jl. Jend. Sudirman<br>
        Kav. 52-53 Senayan, Kebayoran Baru, Jakarta Selatan, 12190.<br>
        Telp. +62 21 5790 3456 &nbsp;|&nbsp; www.ppa.co.id
    </div>
</div>
</body>
</html>
