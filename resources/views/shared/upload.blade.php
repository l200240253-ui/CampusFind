<div class="field wide">
    <label for="photo">{{ $label }} <span class="muted">(opsional)</span></label>
    <input type="file" name="{{ $field }}" id="photo" class="form-control" accept="image/png,image/jpeg,image/webp" data-preview="preview">
    <div class="form-text">JPG, PNG, atau WebP hingga 2 MB. {{ $existing?'Pilih berkas baru untuk mengganti foto lama.':'' }}</div>
    <img class="preview" id="preview" alt="Pratinjau foto" hidden>
</div>
