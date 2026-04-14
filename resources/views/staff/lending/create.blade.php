@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Lending Form</h5>
        <small class="text-muted">
            Please <span style="color:#6c63ff;">fill-all</span> input form with right value.
        </small>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="/staff/lending" method="POST" id="formLending">
                @csrf

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}">

                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Signature</label>
                    <canvas id="borrowCanvas" style="border:1px solid #ccc;width:100%;height:150px;border-radius:5px;touch-action:none;"></canvas>
                    <input type="hidden" name="borrow_signature" id="borrow_signature">

                    <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="clearSignature()">Clear Signature</button>
                </div>

                <div id="items-wrapper">

                    @php
                    $oldItems = old('items', ['']);
                    $oldTotals = old('totals', ['']);
                    @endphp

                    @foreach ($oldItems as $i => $oldItem)
                    <div class="row mb-3 item-row">

                        <div class="col-md-6">
                            <label>Items</label>
                            <select name="items[]" class="form-select @error('items.' . $i) is-invalid @enderror">

                                <option value="">Select Items</option>

                                @foreach ($items as $item)
                                <option value="{{ $item->id }}"
                                    {{ $oldItem == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                                @endforeach

                            </select>

                            @error('items.' . $i)
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label>Total</label>
                            <input type="number" name="totals[]"
                                class="form-control @error('totals.' . $i) is-invalid @enderror"
                                value="{{ $oldTotals[$i] ?? '' }}">

                            @error('totals.' . $i)
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-btn {{ $i == 0 ? 'd-none' : '' }}">
                                x
                            </button>
                        </div>

                    </div>
                    @endforeach

                </div>

                <p id="add-more" style="color:#6c63ff; cursor:pointer; font-weight:bold;">+ Add More Item</p>

                <div class="mb-3">
                    <label>Ket.</label>
                    <textarea name="note" class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>

                    @error('note')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn text-white" style="background:#6c63ff;">
                    Submit
                </button>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<script>
    document.getElementById('add-more').addEventListener('click', function() {
        let wrapper = document.getElementById('items-wrapper');
        let first = document.querySelector('.item-row');

        let clone = first.cloneNode(true);

        clone.querySelectorAll('input').forEach(i => i.value = '');
        clone.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
        clone.querySelector('.remove-btn').classList.remove('d-none');

        wrapper.appendChild(clone);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-btn')) {
            e.target.closest('.item-row').remove();
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('borrowCanvas');
        const hiddenInput = document.getElementById('borrow_signature');
        const form = document.getElementById('formLending');

        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            minWidth: 1.5, 
            maxWidth: 1.5, 
            penColor: 'rgb(0, 0, 0)'
        });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const data = signaturePad.toData();
            
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            
            signaturePad.fromData(data);
        }
        
        setTimeout(resizeCanvas, 100);

        new ResizeObserver(() => resizeCanvas()).observe(canvas);

        window.clearSignature = function() {
            signaturePad.clear();
            hiddenInput.value = '';
        };

        form.addEventListener('submit', function(e) {
            if (!signaturePad.isEmpty()) {
                hiddenInput.value = signaturePad.toDataURL('image/png');
            } else {
                hiddenInput.value = '';
            }
        });
    });
</script>
@endsection