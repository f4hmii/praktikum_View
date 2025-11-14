@extends('Layouts.app')

@section('content')

@guest
    <div class="alert alert-warning text-center">
        Anda belum login. Silakan login untuk melihat data dashboard.
    </div>
@endguest

@auth
    <h3>Selamat Datang, {{ Auth::user()->name }}
        @if (Auth::user()->ipk > 3.50)
            ⭐
        @endif
    </h3>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>SKS</th>
                <th>IPK</th>
                <th>Status</th>
                <th>Kategori</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs['nim'] }}</td>
                    <td>
                        {{ $mhs['nama'] }}
                        @if ($mhs['ipk'] > 3.50)
                            ⭐
                        @endif
                    </td>
                    <td>{{ $mhs['prodi'] }}</td>
                    <td>{{ $mhs['sks'] }}</td>
                    <td>{{ $mhs['ipk'] }}</td>

                    {{-- Status berdasarkan SKS --}}
                    <td>
                        @if ($mhs['sks'] < 144)
                            Belum Lulus
                        @else
                            Lulus
                        @endif
                    </td>

                    {{-- Kategori --}}
                    <td>
                        @if ($mhs['sks'] < 80)
                            Mahasiswa Baru
                        @elseif ($mhs['sks'] < 140)
                            Mahasiswa Madya
                        @else
                            Mahasiswa Akhir
                        @endif
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>
@endauth

@endsection
