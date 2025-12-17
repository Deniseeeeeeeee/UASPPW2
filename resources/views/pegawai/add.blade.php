@extends('base')
@section('title','Tambah Pegawai')
@section('menupg', 'underline decoration-4 underline-offset-7')
@section('content')
<section class="p-4 bg-white rounded-lg min-h-[50vh]">
    <h1 class="text-3xl font-bold text-[#C0392B] mb-6 text-center">Tambah Pegawai</h1>

    <div class="mx-auto max-w-screen-xl">
        {{-- Validasi --}}
        @if($errors->any())
            <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-700">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pegawai.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
            </div>

            {{-- Gender --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                <select name="gender"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                    <option value="">-- Pilih Gender --</option>
                    <option value="male" {{ old('gender')=='male' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="female" {{ old('gender')=='female' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            {{-- Pekerjaan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                <select name="pekerjaan_id"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                    <option value="">-- Pilih Pekerjaan --</option>
                    @foreach($pekerjaan as $p)
                        <option value="{{ $p->id }}" {{ old('pekerjaan_id')==$p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Aktif --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active',1)==1 ? 'checked' : '' }}
                       class="w-4 h-4 text-green-600 border-gray-300 rounded">
                <label class="text-sm text-gray-700">Aktif</label>
            </div>

            {{-- Captcha --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Captcha</label>
                <div class="flex items-center gap-3 mb-2">
                    <img id="captcha-img" src="{{ captcha_src('flat') }}" alt="captcha">
                    <button type="button"
                            onclick="refreshCaptcha()"
                            class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm text-gray-700 hover:bg-gray-50">
                        Refresh
                    </button>
                </div>
                <input type="text" name="captcha"
                       placeholder="Masukkan kode captcha"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                @error('captcha')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-2">
                <a href="{{ route('pegawai.index') }}"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    function refreshCaptcha() {
        document.getElementById('captcha-img').src =
            "{{ captcha_src('flat') }}&" + Math.random();
    }
</script>
@endsection
