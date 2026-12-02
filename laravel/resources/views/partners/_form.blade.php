
<div class="form-group">
    <label for="nama_lembaga">Nama Lembaga</label>
    <input type="text" id="nama_lembaga" name="nama_lembaga" value="{{ old('nama_lembaga', $partner->nama_lembaga ?? '') }}" required>
    @error('nama_lembaga') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat', $partner->alamat ?? '') }}</textarea>
    @error('alamat') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $partner->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="nama_pic">Nama PIC</label>
    <input type="text" id="nama_pic" name="nama_pic" value="{{ old('nama_pic', $partner->nama_pic ?? '') }}" required>
    @error('nama_pic') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="telepon_pic">Telepon PIC</label>
    <input type="text" id="telepon_pic" name="telepon_pic" value="{{ old('telepon_pic', $partner->telepon_pic ?? '') }}" required>
    @error('telepon_pic') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="logo">Logo <span class="label-sub">(opsional, gambar maks. 2 MB)</span></label>
    @if (!empty($partner->logo))
        <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo saat ini" class="current-logo">
    @endif
    <input type="file" id="logo" name="logo" accept="image/*">
    @error('logo') <span class="field-error">{{ $message }}</span> @enderror
</div>
