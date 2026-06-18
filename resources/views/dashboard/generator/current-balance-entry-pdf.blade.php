<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Current Balance Entry #{{ $entry->id }}</title>
    <style>
        @page { size: A4; margin: 0; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; background: #fff; }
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
        h1 { font-size: 18px; margin-bottom: 5px; text-align: center; }
        .meta { margin-bottom: 15px; text-align: center; }
        .meta div { margin-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .action-buttons { margin: 15px auto; text-align: center; }
        .btn { display: inline-block; padding: 8px 16px; background: #2c5aa0; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 0 5px; }
    </style>
</head>
<body>
<div class="action-buttons no-print">
    <button class="btn" onclick="window.print()">Print</button>
    <button class="btn pdf-btn" onclick="downloadPDF(event)">Download PDF</button>
</div>

<div id="notebookPreview" class="page-container" @if(isset($backgroundImageBase64) && $backgroundImageBase64) style="background-image: url('{{ $backgroundImageBase64 }}');" @endif>
    <div class="content-wrapper">
        <h1>Current Balance Entry</h1>
        <div class="meta">
            <div><strong>Company:</strong> {{ $settings->company_name ?? 'Company' }}</div>
            <div><strong>Date:</strong> {{ $entry->entry_date ? $entry->entry_date->format('d/m/Y') : '-' }}</div>
        </div>

        <table>
        <tr>
            <th>ID</th>
            <td>{{ $entry->id }}</td>
        </tr>
        <tr>
            <th>Source</th>
            <td>{{ $entry->source ?? '-' }}</td>
        </tr>
        <tr>
            <th>Amount</th>
            <td>৳{{ number_format($entry->amount, 2) }}</td>
        </tr>
        <tr>
            <th>Reference</th>
            <td>{{ $entry->reference ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ ucfirst($entry->status) }}</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td>{{ $entry->created_at ? $entry->created_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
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
            filename: 'current-balance-entry-{{ $entry->id ?? 'entry' }}.pdf',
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

