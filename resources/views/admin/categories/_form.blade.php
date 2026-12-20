<div class="field">
    <label for="name">اسم الفئة <span class="required-mark" aria-hidden="true">*</span></label>
    <input
        id="name"
        name="name"
        type="text"
        value="{{ old('name', $category->name) }}"
        maxlength="100"
        required
        autofocus
        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
        aria-describedby="name-error"
    >
    <p class="field-hint">حتى 100 حرف. المسافات الزائدة في البداية والنهاية تُحذف تلقائيًا.</p>
    @error('name')
        <p id="name-error" class="error-text" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-actions">
    <button class="button-primary" type="submit">{{ $submitLabel }}</button>
    <a class="button" href="{{ route('admin.categories.index') }}">إلغاء</a>
</div>
