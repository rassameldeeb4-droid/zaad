<div class="fi-fo-field">
    <label class="fi-fo-field-label">
        <span class="fi-fo-field-label-label">صورة الخدمة</span>
    </label>
    <div class="text-center p-4 rounded-2" style="background:#f8f9fa">
        @php $record = $getRecord(); @endphp
        @if ($record && $record->image)
            <img src="{{ Storage::url($record->image) }}"
                 alt="{{ $record->name_ar }}"
                 class="rounded-2 mb-3 shadow-sm"
                 style="max-height:150px;width:auto">
        @else
            <div class="text-muted mb-3">
                <i class="bi bi-image" style="font-size:3rem"></i>
                <p class="small mt-1">لا توجد صورة</p>
            </div>
        @endif
        @if ($record)
            <div>
                <a href="{{ route('admin.services.image.edit', $record) }}"
                   class="btn btn-sm text-white fw-bold" style="background-color:#26C6C5">
                    <i class="bi bi-upload"></i>
                    @if ($record->image) تغيير الصورة @else رفع صورة @endif
                </a>
            </div>
        @endif
    </div>
</div>
