@extends('layouts.app')

@section('title', 'Create Visiting Card')
@section('page-title', 'Create Visiting Card')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('generator.visiting-card') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Card Information</h5>
            </div>
            <div class="card-body">
                <form id="visitingCardForm">
                    <div class="mb-3">
                        <label for="cardName" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cardName" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="cardDesignation" class="form-label">Designation <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cardDesignation" name="designation" placeholder="e.g., Manager - Housekeeping & Pest Control" required>
                    </div>
                    <div class="mb-3">
                        <label for="cardPhone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="cardPhone" name="phone" placeholder="+880 1630-971218">
                    </div>
                    <div class="mb-3">
                        <label for="cardPhone2" class="form-label">Phone Number 2</label>
                        <input type="text" class="form-control" id="cardPhone2" name="phone2" placeholder="+880 1844-223070">
                    </div>
                    <div class="mb-3">
                        <label for="cardEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="cardEmail" name="email" placeholder="email@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="cardWebsite" class="form-label">Website</label>
                        <input type="text" class="form-control" id="cardWebsite" name="website" value="https://activesisbd.com/" readonly>
                        <small class="text-muted">Fixed Website: https://activesisbd.com/</small>
                    </div>
             
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" onclick="generateCard()">
                            <i class="fas fa-magic me-2"></i>Generate Card
                        </button>
                        <button type="button" class="btn btn-success" onclick="saveVisitingCard()">
                            <i class="fas fa-save me-2"></i>Save
                        </button>
                        <a href="{{ route('generator.visiting-card') }}" class="btn btn-info">
                            <i class="fas fa-list me-2"></i>Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Card Preview</h5>
            </div>
            <div class="card-body">
                <div id="cardPreview" class="text-center">
                    <p class="text-muted">Fill in the card information and generate</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .visiting-card {
        width: 3.5in;
        height: 2in;
        margin: 0 auto 20px;
        position: relative;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        page-break-inside: avoid;
    }
    .card-front {
        width: 100%;
        height: 100%;
        position: relative;
        border: 1px solid #ddd;
        overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #ffffff;
    }
    .card-front-bg {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 0;
        background: #ffffff;
    }
    .card-front-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        background: #ffffff;
    }
    .card-front-content {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        padding: 15px 18px;
        z-index: 2;
    }
    .card-back {
        width: 100%;
        height: 100%;
        position: relative;
        border: 1px solid #ddd;
        overflow: hidden;
    }
    .card-back-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        position: absolute;
        top: 0;
        left: 0;
    }
        .card-front-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 0;
            z-index: 2;
        }
        .card-name {
            position: absolute;
            top: 7px;
            left: 21px;
            font-size: 18px;
            font-weight: bold;
            color: #000;
            text-align: left;
            line-height: 1.3;
            margin: 0;
        }
        .card-designation {
            position: absolute;
            top: 29px;
            left: 22px;
            font-size: 9px;
            color: #000;
            text-align: left;
            line-height: 1.3;
            margin: 0;
        }
        .card-phone {
            position: absolute;
            top: 144px;
            left: 36px;
            font-size: 8px;
            color: #000;
            text-align: left;
            line-height: 1.4;
            font-weight: normal;
            margin: 0;
        }
        .card-email {
            position: absolute;
            top: 156px;
            left: 37px;
            font-size: 8px;
            color: #000;
            text-align: left;
            line-height: 1.4;
            font-weight: normal;
            margin: 0;
        }
    .card-back-logo {
        text-align: center;
        margin-bottom: 15px;
    }
    .card-back-logo img {
        max-width: 120px;
        max-height: 60px;
        filter: brightness(0) invert(1);
    }
    .card-back-company {
        text-align: center;
        font-size: 10px;
        margin-bottom: 20px;
        color: white;
        font-weight: normal;
    }
    .card-back-phone-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 15px;
    }
    .card-back-phone-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .card-back-phone-icon i {
        color: #1a237e;
        font-size: 12px;
    }
    .card-back-phone {
        font-size: 11px;
        color: white;
        font-weight: 500;
    }
    .card-back-divider {
        width: 60px;
        height: 1px;
        background: white;
        margin: 0 auto 15px;
    }
    .card-logo-container {
        display: flex;
        gap: 8px;
        align-items: center;
        margin-bottom: 5px;
    }
    .card-logo-container img {
        max-height: 35px;
        object-fit: contain;
    }
    .card-content-left {
        flex: 1;
        padding-right: 70px;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        #cardPreview, #cardPreview * {
            visibility: visible;
        }
        #cardPreview {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .visiting-card {
            page-break-after: always;
            page-break-inside: avoid;
            margin: 0;
        }
        .no-print {
            display: none !important;
        }
        @page {
            size: 3.5in 2in;
            margin: 0;
        }
    }
</style>

<script>
    let currentCardData = null;
    let currentCardId = null;
    let qrCodeImage = null;
    const settings = @json($settings);

    // Default logos
    const mainLogo = '{{ asset("storage/logos/main-logo-removebg-preview.png") }}';
    const footerLogo = '{{ asset("storage/logos/logofooter-removebg-preview.png") }}';
    const visitingLogo = '{{ asset("storage/logos/logovisitingjpg.jpg") }}';
    
    // Fixed QR Code Image
    const fixedQRCode = '{{ asset("storage/qrcode/visistingcardqr.png") }}';
    
    // Back Part Image
    const backPartImage = '{{ asset("storage/visitingcard/visitingcard-backpart.jpg") }}';
    
    // Front Part Image
    const frontPartImage = '{{ asset("storage/visitingcard/visitingcardfastone.jpg") }}';
    
    
    // Load card data if editing
    @if(isset($card) && $card)
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('cardName').value = '{{ $card->name }}';
            document.getElementById('cardDesignation').value = '{{ $card->designation }}';
            document.getElementById('cardPhone').value = '{{ $card->phone ?? '' }}';
            document.getElementById('cardPhone2').value = '{{ $card->phone2 ?? '' }}';
            document.getElementById('cardEmail').value = '{{ $card->email ?? '' }}';
            document.getElementById('cardWebsite').value = 'https://activesisbd.com/';
            currentCardId = {{ $card->id }};
            generateCard();
        });
    @endif

    function generateCard() {
        const form = document.getElementById('visitingCardForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const designationValue = document.getElementById('cardDesignation').value;

        const cardData = {
            name: document.getElementById('cardName').value,
            designation: designationValue,
            phone: document.getElementById('cardPhone').value || '',
            phone2: document.getElementById('cardPhone2').value || '',
            email: document.getElementById('cardEmail').value || '',
            website: 'https://activesisbd.com/',
            companyName: settings.company_name || 'Active Securities & IT Solution',
            companyAddress: settings.company_address || 'House# 5/4, Block# 1. Monipuripara, Sangsad Avenue, Tejgaon, Dhaka-1215',
            companyPhone: settings.company_phone || '01844 223070',
            companyEmail: settings.company_email || 'office.activesis@gmail.com',
            companyWebsite: settings.company_website || 'www.activesisbd.com',
            qrCode: qrCodeImage,
            designationName: designationValue
        };

        currentCardData = cardData;
        renderCard(cardData);
    }

    function renderCard(data) {
        // Format phone numbers
        let phoneDisplay = '';
        if (data.phone) {
            phoneDisplay = data.phone;
            if (data.phone2) {
                phoneDisplay += ', ' + data.phone2;
            }
        } else if (data.phone2) {
            phoneDisplay = data.phone2;
        }

        const cardHtml = `
            <div class="visiting-card">
                <div class="card-front">
                    <div class="card-front-bg"></div>
                    <img src="${frontPartImage}" alt="Front Part" class="card-front-image">
                    <div class="card-front-content">
                        <div class="card-name">${data.name}</div>
                        <div class="card-designation">${data.designation}</div>
                        ${phoneDisplay ? `<div class="card-phone">${phoneDisplay}</div>` : ''}
                        ${data.email ? `<div class="card-email">${data.email}</div>` : ''}
                    </div>
                </div>
            </div>
            <div class="visiting-card">
                <div class="card-back">
                    <img src="${backPartImage}" alt="Back Part" class="card-back-image">
                </div>
            </div>
        `;

        document.getElementById('cardPreview').innerHTML = cardHtml;
    }

    function saveVisitingCard() {
        const form = document.getElementById('visitingCardForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // ensure card data is up to date
        generateCard();

        if (!currentCardData) {
            alert('Please generate card first');
            return;
        }

        const payload = {
            name: currentCardData.name,
            designation: currentCardData.designation,
            phone: currentCardData.phone,
            phone2: currentCardData.phone2,
            email: currentCardData.email,
            website: currentCardData.website,
            company_name: currentCardData.companyName,
            company_address: currentCardData.companyAddress,
            company_phone: currentCardData.companyPhone,
            company_email: currentCardData.companyEmail,
            company_website: currentCardData.companyWebsite,
        };

        const url = currentCardId
            ? '{{ route("generator.visiting-card.update", ":id") }}'.replace(':id', currentCardId)
            : '{{ route("generator.visiting-card.save") }}';

        const method = currentCardId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.card && data.card.id) {
                        currentCardId = data.card.id;
                    }
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Visiting card saved successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Redirect to list page after save
                        window.location.href = '{{ route("generator.visiting-card") }}';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Error saving visiting card'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error saving visiting card'
                });
            });
    }

</script>
@endsection

