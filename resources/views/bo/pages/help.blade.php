@extends('bo.layout.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title flex-column align-items-start">
            <h3 class="fw-bold mb-0">{{ $title }}</h3>
            <small class="text-muted">Pilih tab dokumen panduan di bawah ini</small>
        </div>
    </div>

    <div class="card-body">
        @if ($panduanList->isNotEmpty())
        
            <div class="tab-content">
                @foreach ($panduanList as $index => $pdf)
                    <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                         id="tab-pdf-{{ $index }}"
                         role="tabpanel">
                        <div class="d-flex justify-content-end gap-2 mb-3">
                            <a href="{{ $pdf['url'] }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fas fa-external-link-alt me-1"></i> Buka di Tab Baru
                            </a>
                            <a href="{{ $pdf['url'] }}" download="{{ $pdf['filename'] }}" class="btn btn-sm btn-success">
                                <i class="fas fa-download me-1"></i> Download PDF
                            </a>
                        </div>

                        <iframe
                            src="{{ $pdf['url'] }}#toolbar=1&navpanes=0"
                            width="100%"
                            style="height: 75vh; border: 1px solid #e4e6ef; border-radius: 6px; display: block;"
                            title="{{ $pdf['nama'] }}">
                            <p class="p-4 text-center">
                                Browser Anda tidak mendukung pratinjau PDF.
                                <a href="{{ $pdf['url'] }}" target="_blank">Klik di sini untuk membuka file PDF.</a>
                            </p>
                        </iframe>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-file-pdf fa-3x mb-3 text-danger"></i>
                <h5 class="fw-semibold">Belum ada file panduan</h5>
                <p class="mb-0">
                    Taruh file PDF di <code>storage/app/public/panduan/</code>
                    dan pastikan sudah menjalankan <code>php artisan storage:link</code>.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection