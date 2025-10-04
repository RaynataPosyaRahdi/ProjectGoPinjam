@extends('layout_user')

@section('title', 'Dashboard User')

@section('content')
<style>
/* Animasi masuk dari bawah */
@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(25px) scale(0.95);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Efek animasi saat muncul */
.card {
    animation: fadeInUp 0.8s ease forwards;
    opacity: 0;
}

/* Delay tiap kartu biar muncul bertahap */
.column:nth-child(1) .card { animation-delay: 0.1s; }
.column:nth-child(2) .card { animation-delay: 0.3s; }
.column:nth-child(3) .card { animation-delay: 0.5s; }

/* Hover lembut */
.card:hover {
    transform: translateY(-6px) scale(1.03);
    transition: all 0.3s ease;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

/* Animasi ikon */
.icon i {
    transition: transform 0.3s ease, color 0.3s ease;
}

.card:hover .icon i {
    transform: rotate(10deg) scale(1.1);
    color: #00cc44;
}

/* Efek tombol */
.button {
    transition: all 0.25s ease;
}

.button:hover {
    background-color: #00AA13;
    color: #fff;
}
</style>

<p class="has-text-weight-semibold">Berikut ringkasan pinjamanmu:</p>

<div class="columns is-multiline mt-4">

    <!-- Card Pinjam Barang -->
    <div class="column is-one-third">
        <div class="card has-text-centered">
            <div class="card-content">
                <span class="icon is-large mb-2">
                    <i class="bi bi-box-seam" style="font-size:2.5rem; color:#00AA13;"></i>
                </span>
                <p class="heading">Pinjam Barang</p>
                <p class="title mb-3">{{ $pinjamActive ?? 0 }}</p>
                <a href="{{ route('user.borrow.create') }}" class="button is-fullwidth">
                    <span>Pinjam Sekarang</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Pengembalian -->
    <div class="column is-one-third">
        <div class="card has-text-centered">
            <div class="card-content">
                <span class="icon is-large mb-2">
                    <i class="bi bi-arrow-counterclockwise" style="font-size:2.5rem; color:#00AA13;"></i>
                </span>
                <p class="heading">Pengembalian</p>
                <p class="title mb-3">{{ $return ?? 0 }}</p>
                <a href="{{ route('user.return.create') }}" class="button is-fullwidth">
                    <span>Kembalikan Sekarang</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Riwayat Pinjaman -->
    <div class="column is-one-third">
        <div class="card has-text-centered">
            <div class="card-content">
                <span class="icon is-large mb-2">
                    <i class="bi bi-clock-history" style="font-size:2.5rem; color:#00AA13;"></i>
                </span>
                <p class="heading">Riwayat Pinjaman</p>
                <p class="title mb-3">{{ $totalHistory ?? 0 }}</p>
                <a href="{{ route('user.history') }}" class="button is-fullwidth">
                    <span>Lihat Riwayat</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
