@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-indigo text-white rounded-top-4">
            <h4 class="mb-0">Add Collect</h4>
        </div>

        <div class="card-body">
            <h5 class="fw-bold mb-3">{{ $fee->student->name }} | {{$fee->class->name}}</h5> 
            <p>Title - <span>{{$fee->title}}</span></p>

            <form action="{{ route('fees.collect.store', $fee->id) }}" method="POST" class="row gy-3" id="feeForm">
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
                        <!-- Regular Save Button -->
                        <button type="submit" name="action" value="save" class="btn btn-primary px-4 d-flex align-items-center gap-1">
                            <i class="bi bi-cash-coin"></i>
                            Add Collect
                        </button>

                        <!-- Save & Print Button -->
                        <button type="button" onclick="saveAndPrint()" id="savePrintBtn" class="btn btn-success px-4 d-flex align-items-center gap-1">
                            <i class="bi bi-printer"></i>
                            Save & Print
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
    // Save and Print function
    async function saveAndPrint() {
        const form = document.getElementById('feeForm');
        const formData = new FormData(form);
        const savePrintBtn = document.getElementById('savePrintBtn');

        // Add print action to form data
        formData.append('action', 'save_print');

        // Show loading state
        const originalText = savePrintBtn.innerHTML;
        savePrintBtn.disabled = true;
        savePrintBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        try {
            const response = await fetch("{{ route('fees.collect.store', $fee->id) }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const result = await response.json();

            if (result.success) {
                
                // Open voucher in new tab
                window.open(result.voucher_url, '_blank');
                
                // Redirect to index page
                window.location.href = result.redirect_url;
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred: ' + error.message);
        } finally {
            // Reset button
            savePrintBtn.disabled = false;
            savePrintBtn.innerHTML = originalText;
        }
    }

    // Handle regular form submission to prevent double submission
    document.getElementById('feeForm').addEventListener('submit', function(e) {
        const submitter = e.submitter;
        
        if (submitter && submitter.value === 'save_print') {
            e.preventDefault();
            saveAndPrint();
        }
        
        // For regular save, show loading state
        if (submitter && submitter.value === 'save') {
            submitter.disabled = true;
            submitter.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        }
    });
</script>
@endpush