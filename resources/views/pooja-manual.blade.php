@extends('layouts.app')

@section('title', 'Complete Pooja Booking — Anandas Goushala')

@section('content')
<section class="min-h-screen bg-cream pt-24 pb-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-10 slide-up">
            <h1 class="text-3xl md:text-5xl font-heading font-bold text-charcoal mb-4">Complete Your Seva Booking</h1>
            <p class="text-charcoal/70 max-w-lg mx-auto">Please make a manual bank transfer or scan the QR code to complete your Pooja / Seva registration.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            <!-- Left Side: Transfer & QR Details -->
            <div class="space-y-6 slide-up">
                <!-- QR Code Block -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 p-6 text-center relative overflow-hidden" x-data="{ copied: false, copyToClipboard(text) { navigator.clipboard.writeText(text); this.copied = true; setTimeout(() => this.copied = false, 2000); } }">
                    <!-- Secure Indicator Tag -->
                    <div class="absolute top-0 right-0 bg-green-600 text-white text-[10px] font-bold px-3 py-1.5 rounded-bl-2xl flex items-center gap-1.5 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 11.333A3 3 0 014.802 9h10.396a3 3 0 012.635 2.333l-1.026 5.132A3 3 0 0113.774 19H6.226a3 3 0 01-2.933-2.535l-1.026-5.132zM9 5a3 3 0 116 0v2a1 1 0 11-2 0V5a1 1 0 10-2 0v2a1 1 0 11-2 0V5z" clip-rule="evenodd"></path></svg>
                        Secured UPI Transfer
                    </div>

                    <div class="flex items-center justify-center gap-2 mt-2 mb-4">
                        <svg class="w-5 h-5 text-saffron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <h2 class="font-heading font-bold text-charcoal text-lg">Option 1: Scan & Pay via UPI</h2>
                    </div>

                    @php
                        // Strip characters like &, =, ?, # that could break deep link query structures
                        $sanitizedPoojaName = str_replace(['&', '=', '?', '#'], '', $registration->pooja->name);
                        $truncatedPoojaName = substr($sanitizedPoojaName, 0, 20);
                        $transactionNote = 'Seva ' . $truncatedPoojaName . ' - Anandas Goushala';
                    @endphp

                    <!-- QR Display -->
                    <div class="max-w-[220px] mx-auto mb-4 border border-gray-100 rounded-2xl p-3 bg-cream/20 shadow-inner relative group">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode('upi://pay?pa=' . config('services.payment_details.upi_id') . '&pn=' . rawurlencode(config('services.payment_details.account_name')) . '&am=' . $registration->amount . '&cu=INR&tn=' . rawurlencode($transactionNote)) }}" alt="UPI QR Code" class="w-full h-auto rounded-xl">
                        <div class="absolute inset-0 bg-charcoal/5 group-hover:bg-transparent transition-colors pointer-events-none rounded-xl"></div>
                    </div>

                    <!-- Transaction details summary context inside the payment box -->
                    <div class="mb-4 text-center">
                        <p class="text-xs text-charcoal/60 font-semibold mb-1">UPI Description/Note</p>
                        <span class="inline-block bg-saffron/10 text-saffron text-xs font-bold px-3 py-1.5 rounded-full border border-saffron/20 max-w-full truncate">
                            {{ $transactionNote }}
                        </span>
                    </div>

                    <!-- Click to Pay Button for Mobile Users -->
                    <div class="mb-4">
                        <a href="upi://pay?pa={{ config('services.payment_details.upi_id') }}&pn={{ rawurlencode(config('services.payment_details.account_name')) }}&am={{ $registration->amount }}&cu=INR&tn={{ rawurlencode($transactionNote) }}" 
                           class="w-full inline-flex items-center justify-center gap-2 bg-saffron hover:bg-ochre text-white font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm text-sm">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            Pay via UPI App (Mobile)
                        </a>
                        <p class="text-[10px] text-charcoal/40 mt-1.5">Tap if you are checking out on mobile</p>
                    </div>

                    <div class="space-y-3 pt-3 border-t border-gray-100">
                        <div class="bg-cream/40 py-2 px-3 rounded-2xl border border-gray-100 flex items-center justify-between gap-2 max-w-full">
                            <div class="text-left min-w-0">
                                <span class="text-[10px] text-charcoal/40 uppercase tracking-wider block font-bold mb-0.5">Payee UPI ID</span>
                                <span class="font-bold text-charcoal text-xs sm:text-sm font-mono break-all block">{{ config('services.payment_details.upi_id') }}</span>
                            </div>
                            <button type="button" @click="copyToClipboard('{{ config('services.payment_details.upi_id') }}')" class="shrink-0 p-2 hover:bg-cream rounded-xl text-saffron transition-colors cursor-pointer" title="Copy UPI ID">
                                <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                                <span x-show="copied" class="text-xs font-bold text-green-600" style="display: none;">Copied!</span>
                            </button>
                        </div>
                        
                        <!-- Supported Apps Banner -->
                        <div class="pt-2 flex items-center justify-center gap-3 opacity-60">
                            <span class="text-[10px] text-charcoal/50 font-bold uppercase tracking-wider">Supports:</span>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-charcoal/70">PhonePe</span>
                                <span class="text-charcoal/30 text-xs">|</span>
                                <span class="text-xs font-bold text-charcoal/70">GPay</span>
                                <span class="text-charcoal/30 text-xs">|</span>
                                <span class="text-xs font-bold text-charcoal/70">Paytm</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bank Details Block -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-heading font-bold text-charcoal text-lg mb-4">Option 2: Direct Bank Transfer</h2>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                            <span class="text-charcoal/50">Account Name</span>
                            <span class="font-semibold text-charcoal text-right">{{ config('services.payment_details.account_name') }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                            <span class="text-charcoal/50">Bank Name</span>
                            <span class="font-semibold text-charcoal text-right">{{ config('services.payment_details.bank_name') }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                            <span class="text-charcoal/50">Account Number</span>
                            <span class="font-bold text-charcoal text-right font-mono">{{ config('services.payment_details.account_number') }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                            <span class="text-charcoal/50">IFSC Code</span>
                            <span class="font-bold text-saffron text-right font-mono">{{ config('services.payment_details.ifsc_code') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-charcoal/50">Branch</span>
                            <span class="font-semibold text-charcoal text-right">{{ config('services.payment_details.branch') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Booking Details & Screenshot Form -->
            <div class="space-y-6 slide-up">
                <!-- Seva Summary -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-heading font-bold text-charcoal text-lg mb-4">Sankalpa / Seva Details</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-charcoal/50">Seva / Pooja</span>
                            <span class="font-bold text-charcoal text-right">{{ $registration->pooja->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-charcoal/50">Devotee Name</span>
                            <span class="font-medium text-charcoal">{{ $registration->participant_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-charcoal/50">Phone</span>
                            <span class="font-medium text-charcoal">{{ $registration->participant_phone }}</span>
                        </div>
                        @if($registration->gotra)
                        <div class="flex justify-between">
                            <span class="text-charcoal/50">Gotra</span>
                            <span class="font-medium text-charcoal">{{ $registration->gotra }}</span>
                        </div>
                        @endif
                        @if($registration->nakshatra)
                        <div class="flex justify-between">
                            <span class="text-charcoal/50">Nakshatra</span>
                            <span class="font-medium text-charcoal">{{ $registration->nakshatra }}</span>
                        </div>
                        @endif
                        @if($registration->rashi)
                        <div class="flex justify-between">
                            <span class="text-charcoal/50">Rashi</span>
                            <span class="font-medium text-charcoal">{{ $registration->rashi }}</span>
                        </div>
                        @endif
                        @if($registration->pooja_date)
                        <div class="flex justify-between">
                            <span class="text-charcoal/50">Preferred Date</span>
                            <span class="font-medium text-charcoal">{{ $registration->pooja_date->format('d M Y') }}</span>
                        </div>
                        @endif
                        <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                            <span class="font-heading font-bold text-charcoal">Seva Offering</span>
                            <span class="text-2xl font-bold text-saffron">₹{{ number_format($registration->amount) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Proof Submission Form -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-heading font-bold text-charcoal text-lg mb-2">Upload Payment Receipt</h2>
                    <p class="text-charcoal/50 text-xs mb-6">Please upload a screenshot/receipt of your successful payment transaction as proof of payment.</p>

                    @if ($errors->any())
                        <div class="bg-red-50 text-red-600 text-sm p-4 rounded-2xl mb-6">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('poojas.manual-submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ fileName: '', filePreview: '', onFileChange(e) { const file = e.target.files[0]; if (file) { this.fileName = file.name; if (file.type.startsWith('image/')) { const reader = new FileReader(); reader.onload = (event) => { this.filePreview = event.target.result; }; reader.readAsDataURL(file); } else { this.filePreview = 'pdf'; } } else { this.fileName = ''; this.filePreview = ''; } }, triggerFileInput() { this.$refs.fileInput.click(); } }">
                        @csrf
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-charcoal/80">Select Screenshot / PDF</label>
                            
                            <!-- Hidden input placed outside clickable area to prevent click loops -->
                            <input type="file" x-ref="fileInput" name="payment_screenshot" class="hidden" required accept="image/*,application/pdf" @change="onFileChange($event)" />

                            <!-- Dotted Dropzone (hidden if file selected) -->
                            <div x-show="!fileName" @click="triggerFileInput" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-200 border-dashed rounded-2xl cursor-pointer bg-cream/5 hover:bg-cream/10 transition-colors p-4 relative">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 text-charcoal/40 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                    <p class="text-xs text-charcoal/60"><span class="font-bold text-saffron">Click to upload</span> or drag and drop</p>
                                    <p class="text-[10px] text-charcoal/40 mt-1">PNG, JPG, JPEG or PDF (max. 5MB)</p>
                                </div>
                            </div>

                            <!-- Preview & Actions (visible if file selected) -->
                            <div x-show="fileName" class="space-y-4" style="display: none;">
                                <div class="bg-cream/30 border border-gray-100 rounded-2xl p-4 flex flex-col items-center justify-center">
                                    <!-- Image Preview -->
                                    <template x-if="filePreview && filePreview !== 'pdf'">
                                        <img :src="filePreview" class="max-h-48 rounded-lg shadow-sm border border-gray-200" />
                                    </template>
                                    <!-- PDF Placeholder -->
                                    <template x-if="filePreview === 'pdf'">
                                        <div class="flex flex-col items-center justify-center py-4 text-red-500">
                                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A1 1 0 0111 2.414l5.172 5.172a1 1 0 01.293.707V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                                            <span class="text-xs font-semibold mt-2 text-charcoal/70">PDF Document</span>
                                        </div>
                                    </template>
                                    
                                    <!-- Filename -->
                                    <p class="text-sm font-semibold text-charcoal/80 mt-3 text-center truncate w-full" x-text="fileName"></p>
                                </div>

                                <div class="flex gap-3">
                                    <!-- Replace Button -->
                                    <button type="button" @click="triggerFileInput" class="flex-1 bg-cream hover:bg-gray-100 text-charcoal border border-gray-200 font-bold py-3 px-6 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2 text-sm">
                                        <svg class="w-4 h-4 text-charcoal/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3 3 3m-3-3v12"/></svg>
                                        Replace File
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-center flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Submit Proof of Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
