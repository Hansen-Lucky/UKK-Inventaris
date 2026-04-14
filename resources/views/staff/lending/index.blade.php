@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Lending Table</h5>
            <small class="text-muted">Data of lendings</small>
        </div>

        <div class="d-flex gap-2">
            <a href="/staff/lending/export" class="btn text-white" style="background:#6c63ff;">Export Excel</a>
            <a href="/staff/lending/create" class="btn btn-success">+ Add</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div style="overflow-x:auto; width:100%;">
                <table class="table text-center align-middle mb-0" style="min-width:1600px;">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Name</th>
                            <th style="min-width:200px;">Borrow Sign</th>
                            <th style="min-width:200px;">Return Sign</th>
                            <th>Returned By</th>
                            <th>Returned Total</th>
                            <th style="min-width:200px;">Note Return</th>
                            <th>Date</th>
                            <th>Returned</th>
                            <th style="min-width:260px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lendings as $l)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $l->item->name }}</td>
                            <td>{{ $l->total }}</td>
                            <td>{{ $l->name }}</td>

                            <td>
                                @if($l->borrow_signature)
                                <img src="{{ $l->borrow_signature }}" style="width:180px;height:100px;object-fit:contain;">
                                @endif
                            </td>

                            <td>
                                @if($l->return_signature)
                                <img src="{{ $l->return_signature }}" style="width:180px;height:100px;object-fit:contain;">
                                @else -
                                @endif
                            </td>

                            <td>{{ $l->returner_name ?? '-' }}</td>
                            <td>{{ $l->returned_total ?? '-' }}</td>
                            <td>{{ $l->return_note ?? '-' }}</td>

                            <td>{{ date('d F Y', strtotime($l->date)) }}</td>

                            <td>
                                @if($l->returned_at)
                                <span class="badge bg-success">{{ date('d F Y', strtotime($l->returned_at)) }}</span>
                                @else
                                <span class="badge bg-warning text-dark">not returned</span>
                                @endif
                            </td>

                            <td>
                                @if(!$l->returned_at)
                                <form action="/staff/lending/returned/{{ $l->id }}" method="POST">
                                    @csrf

                                    <input type="text" name="returner_name" class="form-control form-control-sm mb-1" placeholder="Name" required>

                                    <input type="number" name="returned_total" class="form-control form-control-sm mb-1" placeholder="Total" required>

                                    <textarea name="return_note" class="form-control form-control-sm mb-1" placeholder="Note" required></textarea>

                                    <canvas id="returnCanvas{{ $l->id }}" style="border:1px solid #ccc;width:100%;height:150px;touch-action:none;"></canvas>
                                    <input type="hidden" name="return_signature" id="return_signature{{ $l->id }}">

                                    <button class="btn btn-warning btn-sm w-100 mt-1">Return</button>
                                </form>
                                @endif

                                <a href="/staff/lending/delete/{{ $l->id }}" class="btn btn-danger btn-sm w-100 mt-2">Delete</a>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const returnForms = document.querySelectorAll('form[action*="/staff/lending/returned/"]');

        returnForms.forEach(form => {
            const canvas = form.querySelector('canvas');
            const hiddenInput = form.querySelector('input[name="return_signature"]');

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

            form.addEventListener('submit', function(e) {
                if (!signaturePad.isEmpty()) {
                    hiddenInput.value = signaturePad.toDataURL('image/png');
                } else {
                    hiddenInput.value = '';
                }
            });
        });
    });
</script>
@endsection