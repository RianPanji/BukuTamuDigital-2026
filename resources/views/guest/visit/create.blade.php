@extends('layouts.guest')



@section('content')
    <div class="text-center">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
            Form Buku Tamu Digital
        </h2>
        <p class="mt-2 text-slate-600">
            Silakan isi data dengan benar. Setelah dikirim, data akan diproses oleh petugas.
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 fade-in">
            <div class="font-semibold mb-2">Terjadi kesalahan:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-8">
        @include('guest.visit._form')
    </div>
@endsection
