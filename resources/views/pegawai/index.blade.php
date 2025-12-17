@extends('base')
@section('title','Pegawai')
@section('menupg', 'underline decoration-4 underline-offset-7')
@section('content')
<section class="p-4 bg-white rounded-lg min-h-[50vh]">
    <h1 class="text-3xl font-bold text-[#C0392B] mb-6 text-center">Data Pegawai</h1>

    <div class="mx-auto max-w-screen-xl">
        {{-- Notifikasi Sukses --}}
        @if(session('success'))
            <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if(session('error'))
            <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-700">
                {{ session('error') }}
            </div>
        @endif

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

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('pegawai.add') }}" class="rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                Tambah Pegawai
            </a>
            <form class="flex w-full max-w-sm gap-2" autocomplete="off">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari pegawai..." class="w-full rounded-md border px-3 py-2 text-sm">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700 cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-x divide-gray-200 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700" width="1">No</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Email</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Pekerjaan</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Status</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700" width="1"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($data as $k => $d)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ ($data->currentPage() - 1) * $data->perPage() + $k + 1 }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $d->nama }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $d->email }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ ucfirst($d->gender) }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $d->pekerjaan ? $d->pekerjaan->nama : '-' }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">
                            @if($d->is_active)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Aktif</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600">
                            <div class="inline-flex rounded-md shadow-sm" role="group">
                                <a href="{{ route('pegawai.edit', ['id' => $d->id]) }}" class="cursor-pointer rounded-l-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                    Edit
                                </a>
                                <form action="{{ route('pegawai.destroy', ['id' => $d->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pegawai ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cursor-pointer rounded-r-md border border-l-0 border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-center text-gray-500">Data kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $data->links('pagination::tailwind') }}
        </div>
    </div>
</section>
@endsection
