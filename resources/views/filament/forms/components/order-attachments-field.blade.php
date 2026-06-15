<div class="fi-fo-field">
    <label class="fi-fo-field-label">
        <span class="fi-fo-field-label-label">المرفقات</span>
    </label>
    <div class="p-4 rounded-2" style="background:#f8f9fa">
        @php $record = $getRecord(); @endphp
        @if ($record && $record->attachments->count() > 0)
            <div class="d-flex flex-wrap gap-2">
                @foreach($record->attachments as $attachment)
                    @php $ft = $attachment->file_type instanceof \App\Enums\AttachmentType ? $attachment->file_type->value : $attachment->file_type; @endphp
                    @if(in_array($ft, ['image', 'prescription', 'medical_report', 'lab_result', 'radiology_report']))
                        <a href="{{ Storage::url($attachment->file_path) }}" target="_blank">
                            <img src="{{ Storage::url($attachment->file_path) }}"
                                 alt="{{ $attachment->file_name }}"
                                 class="rounded-3 shadow-sm"
                                 style="max-height:200px;max-width:100%;object-fit:contain;border:1px solid #e2e8f0">
                        </a>
                    @else
                        <a href="{{ Storage::url($attachment->file_path) }}"
                           target="_blank"
                           class="btn btn-outline-secondary rounded-pill">
                            <i class="bi bi-file-earmark ms-1"></i>
                            {{ $attachment->file_name ?? 'ملف' }}
                        </a>
                    @endif
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-3">
                <i class="bi bi-paperclip" style="font-size:2rem"></i>
                <p class="small mt-1">لا توجد مرفقات</p>
            </div>
        @endif
    </div>
</div>
