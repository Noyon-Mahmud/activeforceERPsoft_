<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Current Balance History</title>
    <style>
        @page { size: A4; margin: 0; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; background: #fff; }
        .page-container {
            width: 8.27in;
            min-height: 11.69in;
            margin: 0 auto;
            padding: 1.3in 0.6in 0.8in 0.6in;
            background-size: 8.27in 11.69in;
            background-position: top left;
            background-repeat: no-repeat;
        }
        .content-wrapper { position: relative; z-index: 10; width: 100%; }
        h1 { font-size: 18px; margin-bottom: 10px; text-align: center; }
        .company { margin-bottom: 10px; font-weight: bold; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #f5f5f5; font-weight: bold; }
        .action-buttons { margin: 15px auto; text-align: center; }
        .btn { display: inline-block; padding: 8px 16px; background: #2c5aa0; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 0 5px; }
    </style>
</head>
<body>
<div class="action-buttons no-print">
    <button class="btn print-btn" onclick="window.print()">Print</button>
    <button class="btn pdf-btn" onclick="downloadPDF(event)">Download PDF</button>
</div>

<div id="notebookPreview" class="page-container" @if(isset($backgroundImageBase64) && $backgroundImageBase64) style="background-image: url('{{ $backgroundImageBase64 }}');" @endif>
    <div class="content-wrapper">
        <h1>Current Balance History</h1>
        <div class="company"><strong>Company:</strong> {{ $settings->company_name ?? 'Company' }}</div>

        <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Source</th>
                <th>Amount</th>
                <th>Reference</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($entries as $index => $entry)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $entry->entry_date ? $entry->entry_date->format('d/m/Y') : '-' }}</td>
                    <td>{{ $entry->source ?? '-' }}</td>
                    <td>৳{{ number_format($entry->amount, 2) }}</td>
                    <td>{{ $entry->reference ?? '-' }}</td>
                    <td>{{ ucfirst($entry->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">No entries found.</td>
                </tr>
            @endforelse
        </tbody>
        </table>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    function downloadPDF(event) {
        if (typeof html2pdf === 'undefined') {
            alert('PDF library is still loading. Please wait a moment and try again.');
            return;
        }

        const element = document.getElementById('notebookPreview');
        if (!element) {
            alert('Error: Could not find content.');
            return;
        }

        let pdfBtn = event.target.closest('.pdf-btn') || document.querySelector('.pdf-btn');
        const originalText = pdfBtn ? pdfBtn.innerHTML : '';
        if (pdfBtn) {
            pdfBtn.innerHTML = 'Generating...';
            pdfBtn.disabled = true;
        }

        const opt = {
            margin: [0, 0, 0, 0],
            filename: 'current-balance-history.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: {
                scale: 2,
                useCORS: true,
                logging: false,
                backgroundColor: null,
                allowTaint: true,
                letterRendering: true
            },
            jsPDF: {
                unit: 'in',
                format: 'a4',
                orientation: 'portrait',
                compress: true
            },
            pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
        };

        html2pdf().set(opt).from(element).save().then(() => {
            if (pdfBtn) {
                pdfBtn.innerHTML = originalText;
                pdfBtn.disabled = false;
            }
        }).catch((error) => {
            console.error('PDF generation error:', error);
            alert('Error generating PDF. Please check console for details.');
            if (pdfBtn) {
                pdfBtn.innerHTML = originalText;
                pdfBtn.disabled = false;
            }
        });
    }
</script>
</body>
</html>

