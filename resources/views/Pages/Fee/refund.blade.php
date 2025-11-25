@extends('layouts.app')

@section('content')
    <div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-indigo text-white rounded-top-4">
            <h4 class="mb-0">Add Refund</h4>
        </div>

        <div class="card-body">

            <h5 class="fw-bold mb-3">{{ $fee->student->name }} | {{$fee->class->name}}</h5> 
            <p>Title - <span>{{$fee->title}}</span></p>

            <form action="{{ route('refund.store', $fee->id) }}" method="POST" class="row gy-3" id="refundForm">
                @csrf

                <!-- Amount -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Amount</label>
                    <input
                        type="number"
                        name="amount"
                        class="form-control @error('amount') is-invalid @enderror"
                        value="{{ old('amount') }}"
                        required>

                    @error('amount')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Note -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Note (optional)</label>
                    <textarea
                        name="note"
                        class="form-control @error('note') is-invalid @enderror"
                        rows="2">{{ old('note') }}</textarea>

                    @error('note')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="col-12 d-flex justify-content-between mt-3">
                    <a href="{{ route('fees.index') }}" class="btn btn-secondary px-4">Back</a>
                    
                    <div class="d-flex gap-2">
                        <!-- Regular Refund Button -->
                        <button type="submit" name="action" value="save" class="btn btn-primary px-4 d-flex align-items-center gap-1">
                            <i class="bi bi-cash-coin"></i>Pay Back
                        </button>

                        <!-- Save & Print Button -->
                        <button type="button" id="savePrintBtn" class="btn btn-success px-4 d-flex align-items-center gap-1">
                            <i class="bi bi-printer"></i>Save & Print
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded - initializing saveAndPrint for refund');
        
        const savePrintBtn = document.getElementById('savePrintBtn');
        const form = document.getElementById('refundForm');
        
        if (savePrintBtn && form) {
            console.log('Both button and form found for refund');
            
            // Add click event listener to the button
            savePrintBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Save & Print button clicked for refund');
                saveAndPrint();
            });
        } else {
            console.error('Button or form not found for refund:', {
                button: savePrintBtn,
                form: form
            });
        }
    });

    // Save and Print function for refund
    async function saveAndPrint() {
        console.log('saveAndPrint function started for refund');
        
        try {
            const form = document.getElementById('refundForm');
            const savePrintBtn = document.getElementById('savePrintBtn');
            
            if (!form) {
                throw new Error('Form not found');
            }
            
            if (!savePrintBtn) {
                throw new Error('Button not found');
            }

            // Create FormData from the form
            const formData = new FormData(form);
            
            // Add print action to form data
            formData.append('action', 'save_print');
            
            console.log('FormData created for refund, starting fetch request');

            // Show loading state
            const originalText = savePrintBtn.innerHTML;
            savePrintBtn.disabled = true;
            savePrintBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';

            // Make AJAX request
            const response = await fetch("{{ route('refund.store', $fee->id) }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            console.log('Response received for refund:', response.status);

            // Check if response is OK
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            console.log('Result for refund:', result);

            if (result.success) {
                
                // Open voucher in new tab
                if (result.voucher_url) {
                    console.log('Opening refund voucher URL:', result.voucher_url);
                    window.open(result.voucher_url, '_blank');
                }
                
                // Redirect to index page
                if (result.redirect_url) {
                    console.log('Redirecting to:', result.redirect_url);
                    window.location.href = result.redirect_url;
                }
            } else {
                throw new Error(result.message || 'Unknown error occurred');
            }
            
        } catch (error) {
            console.error('Error in saveAndPrint for refund:', error);
            alert('Error: ' + error.message);
        } finally {
            // Reset button state
            const savePrintBtn = document.getElementById('savePrintBtn');
            if (savePrintBtn) {
                savePrintBtn.disabled = false;
                savePrintBtn.innerHTML = '<i class="bi bi-printer"></i> Save & Print';
            }
        }
    }

    // Handle regular form submission
    document.getElementById('refundForm').addEventListener('submit', function(e) {
        const submitter = e.submitter;
        
        // For regular save, show loading state
        if (submitter && submitter.value === 'save') {
            submitter.disabled = true;
            submitter.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        }
    });
</script>
@endpush