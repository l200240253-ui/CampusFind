<label class="wide">Nama lengkap<input class="form-control" name="name" required maxlength="90" autocomplete="name" value="{{ old('name',$account->name??'') }}"></label>
<label>NIM {{ isset($account)?'(wajib bagi mahasiswa)':'' }}<input class="form-control" name="nim" autocomplete="off" value="{{ old('nim',$account->nim??'') }}" maxlength="24" @required(!isset($account)) placeholder="L200240001"></label>
<label>Nomor HP<input class="form-control" type="tel" name="no_hp" required autocomplete="tel" value="{{ old('no_hp',$account->no_hp??'') }}" maxlength="17" placeholder="08xxxxxxxxxx"></label>
<label class="{{ isset($account)?'':'wide' }}">Email<input class="form-control" type="email" autocomplete="email" name="email" value="{{ old('email',$account->email??'') }}" required></label>
@isset($account)
    <label>Peran<select class="form-select" name="role">
        @foreach(['mahasiswa','admin'] as $role)<option value="{{ $role }}" @selected(old('role',$account->role)===$role)>{{ ucfirst($role) }}</option>@endforeach
    </select></label>
    @if($account->exists)<div class="muted wide">Kosongkan kedua kolom kata sandi untuk mempertahankan kata sandi lama.</div>@endif
@endisset
<label>Kata sandi<input class="form-control" type="password" name="password" @required(!($account->exists??false)) minlength="8" maxlength="72" autocomplete="new-password" placeholder="Minimal 8 karakter"></label>
<label>Konfirmasi kata sandi<input class="form-control" type="password" name="password_confirmation" @required(!($account->exists??false)) minlength="8" maxlength="72" autocomplete="new-password"></label>
