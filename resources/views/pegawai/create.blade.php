<form action="{{ route('pegawai.store') }}" method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama Pegawai" value="{{ old('nama') }}">
    <input type="email" name="email" placeholder="Email Pegawai" value="{{ old('email') }}">

    {{-- CAPTCHA --}}
    <div>
        <span>{!! captcha_img() !!}</span>
        <button type="button" onclick="this.previousElementSibling.src='/captcha?'+Math.random()">Refresh</button>
    </div>
    <input type="text" name="captcha" placeholder="Masukkan kode captcha">

    @error('captcha')
        <span class="text-red-500">{{ $message }}</span>
    @enderror

    <button type="submit">Tambah Pegawai</button>
</form>
