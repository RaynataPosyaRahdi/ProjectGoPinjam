@extends('layout_admin')

@section('title', 'Dashboard Admin')

@section('content')
<style>
/* --- Animasi fade-in + scale-up --- */
@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.card {
    animation: fadeInUp 0.8s ease forwards;
    opacity: 0;
}

/* Delay bertahap tiap kartu */
.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.3s; }
.card:nth-child(3) { animation-delay: 0.5s; }

/* Hover effect */
.card:hover {
    transform: translateY(-6px) scale(1.03);
    transition: all 0.3s ease;
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Warna ikon bergerak lembut */
.icon i {
    transition: color 0.3s ease, transform 0.3s ease;
}

.card:hover .icon i {
    color: #00cc44;
    transform: rotate(10deg);
}
</style>

<p class="has-text-weight-semibold" style="margin-bottom:1rem;">Berikut stok barang saat ini:</p>

<div class="columns is-multiline" style="margin-top:2rem;">

    <!-- Helm Card -->
    <div class="column is-4">
        <div class="card has-text-centered">
            <div class="card-content">
                <span class="icon is-large">
                    <i class="bi bi-headset-vr" style="font-size:2rem; color:#00AA13;"></i>
                </span>
                <p class="heading">Helm</p>
                <p class="title is-4">{{ $stokHelm ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Jaket Card -->
    <div class="column is-4">
        <div class="card has-text-centered">
            <div class="card-content">
                <span class="icon is-large">
                    <i class="bi bi-person-standing" style="font-size:2rem; color:#00AA13;"></i>
                </span>
                <p class="heading">Jaket</p>
                <p class="title is-4">{{ $stokJaket ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Motor Listrik Card -->
    <div class="column is-4">
        <div class="card has-text-centered">
            <div class="card-content">
                <span class="icon is-large">
                    <i class="bi bi-bicycle" style="font-size:2rem; color:#00AA13;"></i>
                </span>
                <p class="heading">Motor Listrik</p>
                <p class="title is-4">{{ $stokMotor ?? 0 }}</p>
            </div>
        </div>
    </div>

</div>
@endsection
