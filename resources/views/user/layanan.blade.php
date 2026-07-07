@extends('layouts.main')

@section('title', 'Layanan & Order - Ni Laundry')

@section('content')

{{-- Memuat dependensi CSS & JS yang dibutuhkan khusus di halaman ini --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="flex flex-col lg:flex-row gap-8 items-start relative"> 
    
    {{-- BAGIAN KIRI: DAFTAR LAYANAN --}}
    <div class="w-full lg:w-3/5 space-y-8">
        
        {{-- Header Section --}}
        <div data-aos="fade-right">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4 leading-tight text-slate-900 tracking-tight">
                Pilih Paket <span class="text-brand-600">Terbaik.</span>
            </h1>
            <p class="text-slate-500 font-medium text-lg max-w-lg leading-relaxed">
                Kami merawat pakaian Anda dengan standar kebersihan tertinggi dan teknologi modern.
            </p>
        </div>

        {{-- Grid Card Layanan --}}
        <div class="grid md:grid-cols-2 gap-5">
            @foreach($layanan as $l)
            
            {{-- LOGIKA DETEKSI ICON BERDASARKAN NAMA LAYANAN (Full Phosphor Icons) --}}
            @php
                $name = strtolower($l->nama_layanan);

                $icon = 'ph-duotone ph-t-shirt';
                $color = 'bg-slate-50 text-slate-600';

                if(str_contains($name, 'setrika')) {
                    $icon = 'ph-duotone ph-sparkle'; // Phosphor tidak punya iron, sparkle cocok untuk setrika rapi
                    $color = 'bg-orange-50 text-orange-600';
                } elseif(str_contains($name, 'karpet')) {
                    $icon = 'ph-duotone ph-rug';
                    $color = 'bg-red-50 text-red-600';
                } elseif(str_contains($name, 'sepatu') || str_contains($name, 'sneaker')) {
                    $icon = 'ph-duotone ph-sneaker';
                    $color = 'bg-yellow-50 text-yellow-600';
                } elseif(str_contains($name, 'sprei') || str_contains($name, 'bed') || str_contains($name, 'selimut') || str_contains($name, 'bantal')) {
                    $icon = 'ph-duotone ph-bed';
                    $color = 'bg-purple-50 text-purple-600';
                } elseif(str_contains($name, 'boneka')) {
                    $icon = 'ph-duotone ph-finn-the-human';
                    $color = 'bg-pink-50 text-pink-600';
                } elseif(str_contains($name, 'jas') || str_contains($name, 'jaket') || str_contains($name, 'almamater') || str_contains($name, 'dry')) {
                    $icon = 'ph-duotone ph-coat-hanger';
                    $color = 'bg-slate-50 text-slate-600';
                } elseif(str_contains($name, 'tas')) {
                    $icon = 'ph-duotone ph-handbag';
                    $color = 'bg-amber-50 text-amber-600';
                } elseif(str_contains($name, 'reguler') || str_contains($name, 'kilat') || str_contains($name, 'express')) {
                    $icon = 'ph-duotone ph-scales';
                    $color = 'bg-brand-50 text-brand-600';
                } elseif(str_contains($name, 'kemeja') || str_contains($name, 'pcs')) {
                    $icon = 'ph-duotone ph-t-shirt';
                    $color = 'bg-emerald-50 text-emerald-600';
                } elseif(str_contains($name, 'cuci') || str_contains($name, 'tambahan')) {
                    $icon = 'ph-duotone ph-washing-machine';
                    $color = 'bg-teal-50 text-teal-600';
                }
            @endphp

            <div class="group relative bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-[0_20px_40px_-15px_rgba(59,130,246,0.15)] hover:border-brand-200 hover:-translate-y-2 transition-all duration-500 ease-out h-full flex flex-col justify-between cursor-default"
                 data-aos="fade-up" 
                 data-aos-delay="{{ ($loop->index % 4) * 100 }}">
                
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-2xl {{ $color }} flex items-center justify-center text-2xl group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 cubic-bezier(0.34, 1.56, 0.64, 1)">
                        <i class="{{ $icon }}"></i>
                    </div>
                    
                    <span class="px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $l->jenis == 'Kiloan' ? 'bg-brand-50 text-brand-600 border-brand-100' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        {{ $l->jenis }}
                    </span>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-2 group-hover:text-brand-600 transition-colors duration-300">{{ $l->nama_layanan }}</h3>
                </div>
                
                <div class="mt-auto pt-4 border-t border-slate-100/80 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest block mb-0.5">Harga</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-2xl font-extrabold text-slate-800 group-hover:text-brand-600 transition-colors duration-300">Rp {{ number_format($l->harga, 0, ',', '.') }}</span>
                            <span class="text-xs text-slate-400 font-semibold">/ {{ $l->jenis == 'Kiloan' ? 'Kg' : 'Pcs' }}</span>
                        </div>
                    </div>
                    
                    {{-- Tombol (+) untuk memilih layanan --}}
                    <button type="button" 
                            onclick="selectServiceWithAnim(this, '{{ $l->id_layanan }}')" 
                            class="w-11 h-11 rounded-full bg-slate-50 text-slate-400 border border-slate-100 hover:bg-brand-600 hover:border-brand-600 hover:text-white flex items-center justify-center transition-all duration-300 shadow-sm group-hover:shadow-md active:scale-90 focus:outline-none focus:ring-4 focus:ring-brand-500/20"
                            title="Pilih Layanan Ini">
                        <i class="ph-bold ph-plus text-lg transition-transform duration-300"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Info Box --}}
        <div class="p-6 rounded-[2rem] bg-brand-50/50 border border-brand-100 flex gap-4 items-start text-sm text-slate-600 shadow-sm"
             data-aos="fade-up" data-aos-delay="200">
            <div class="shrink-0 w-10 h-10 rounded-full bg-white border border-brand-100 text-brand-600 flex items-center justify-center shadow-sm">
                <i class="ph-duotone ph-info text-xl"></i>
            </div>
            <div class="space-y-1 mt-1">
                <p class="font-bold text-slate-800 mb-2">Informasi Pemesanan</p>
                <ul class="space-y-1.5 list-disc list-outside ml-4 marker:text-brand-400 text-slate-500">
                    <li>Waktu pengerjaan standar <span class="font-bold text-brand-600">24-48 jam</span>.</li>
                    <li>Berat akan ditimbang ulang secara akurat oleh kurir saat penjemputan.</li>
                    <li>Pembayaran dilakukan di akhir setelah nota diterbitkan.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- BAGIAN KANAN: FORM ORDER (Sticky Position disesuaikan dengan Navbar baru) --}}
    {{-- Menggunakan top-32 agar tidak tertutup oleh navbar fixed dari main.blade.php yang cukup besar --}}
    <div class="w-full lg:w-2/5 sticky top-32 z-20" data-aos="fade-left" data-aos-duration="800">
        
        <div id="formContainer" class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-[0_20px_40px_-15px_rgba(0,0,0,0.05)] border border-white/60 p-6 md:p-8 relative overflow-hidden transition-all duration-300">
            
            {{-- Background decoration --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-brand-50/50 rounded-bl-[5rem] -z-10"></div>
            <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-fresh-50/30 rounded-tr-[5rem] -z-10"></div>

            @auth
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-bold shadow-lg">
                        <i class="ph-duotone ph-pencil-line text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-2xl text-slate-900 tracking-tight">Form Pesanan</h2>
                        <p class="text-sm text-slate-500 font-medium mt-0.5">Isi data untuk request pickup.</p>
                    </div>
                </div>

                <form id="orderForm" action="{{ route('pesan.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    {{-- Input Layanan --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1">Pilih Layanan</label>
                        <div class="relative group">
                            <select id="layananSelect" name="id_layanan" required class="w-full appearance-none bg-white border-2 border-slate-100 text-slate-800 text-sm rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 block p-4 outline-none transition-all font-semibold cursor-pointer group-hover:border-slate-200">
                                <option value="" disabled selected>Pilih Layanan Laundry...</option>
                                @foreach($layanan as $l)
                                    <option value="{{ $l->id_layanan }}">{{ $l->nama_layanan }} (Rp {{ number_format($l->harga, 0) }}/{{ $l->jenis == 'Kiloan' ? 'Kg' : 'Pcs' }})</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 pointer-events-none transition-transform group-hover:text-brand-500">
                                <i class="ph-bold ph-caret-down text-lg"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Info Berat (Statis) --}}
                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 flex gap-4 items-center">
                        <div class="w-10 h-10 rounded-full bg-white text-brand-600 flex items-center justify-center shrink-0 shadow-sm border border-slate-100">
                            <i class="ph-duotone ph-scales text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Berat Dihitung Kurir</h4>
                            <p class="text-xs text-slate-500 leading-relaxed mt-0.5">Cucian ditimbang saat penjemputan untuk akurasi harga.</p>
                        </div>
                    </div>

                    {{-- Input Metode --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1">Metode Penyerahan</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="Antar Jemput" class="peer sr-only" checked>
                                <div class="p-4 rounded-2xl border-2 border-slate-100 bg-white hover:bg-slate-50 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-600 transition-all text-center h-full flex flex-col items-center justify-center gap-2 group shadow-sm">
                                    <i class="ph-duotone ph-moped text-3xl text-slate-400 peer-checked:text-brand-600 group-hover:scale-110 transition-transform"></i>
                                    <span class="text-sm font-bold">Request Pickup</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="Drop Off" class="peer sr-only">
                                <div class="p-4 rounded-2xl border-2 border-slate-100 bg-white hover:bg-slate-50 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-600 transition-all text-center h-full flex flex-col items-center justify-center gap-2 group shadow-sm">
                                    <i class="ph-duotone ph-storefront text-3xl text-slate-400 peer-checked:text-brand-600 group-hover:scale-110 transition-transform"></i>
                                    <span class="text-sm font-bold">Antar Sendiri</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 px-6 rounded-2xl bg-slate-900 text-white font-bold text-sm shadow-[0_10px_20px_-10px_rgba(15,23,42,0.5)] hover:shadow-[0_15px_25px_-10px_rgba(15,23,42,0.6)] hover:-translate-y-1 hover:bg-brand-600 transition-all duration-300 flex items-center justify-center gap-2 mt-4 group">
                        <span>Pesan Sekarang</span>
                        <i class="ph-bold ph-paper-plane-right group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                    </button>
                </form>

            @else
                {{-- TAMPILAN JIKA BELUM LOGIN --}}
                <div class="text-center py-10 space-y-6">
                    <div class="w-24 h-24 bg-white border-2 border-brand-100 shadow-sm rounded-[2rem] flex items-center justify-center mx-auto mb-6 rotate-3 hover:rotate-0 transition-transform duration-500">
                        <i class="ph-duotone ph-lock-key text-5xl text-brand-600"></i>
                    </div>
                    
                    <div class="space-y-2">
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Login Diperlukan</h2>
                        <p class="text-slate-500 text-sm px-4 leading-relaxed">
                            Silakan login ke akun member Anda untuk mulai membuat pesanan baru.
                        </p>
                    </div>

                    <div class="space-y-3 pt-4">
                        <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 w-full py-4 rounded-2xl bg-slate-900 text-white font-bold shadow-lg hover:bg-brand-600 hover:shadow-brand-500/30 hover:-translate-y-1 transition-all duration-300">
                            <i class="ph-bold ph-sign-in"></i> Login Member
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center justify-center gap-2 w-full py-4 rounded-2xl bg-white border-2 border-slate-100 text-slate-600 font-bold hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600 transition-all duration-300">
                            Daftar Akun Baru
                        </a>
                    </div>
                </div>
            @endauth

        </div>
    </div>
</div>

{{-- SCRIPT JAVASCRIPT & INIT AOS --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize Animate On Scroll
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            once: true,
            offset: 50,
            duration: 800,
            easing: 'ease-out-cubic',
        });
    });

    // Fungsi Pilih Layanan dari Card Kiri
    function selectServiceWithAnim(btn, serviceId) {
        const selectBox = document.getElementById('layananSelect');
        const formContainer = document.getElementById('formContainer');

        if(selectBox) {
            selectBox.value = serviceId;

            // Efek highlight pada form
            formContainer.classList.add('ring-4', 'ring-brand-500/30', 'scale-[1.01]', 'border-brand-300');
            setTimeout(() => {
                formContainer.classList.remove('ring-4', 'ring-brand-500/30', 'scale-[1.01]', 'border-brand-300');
            }, 500);

            // Scroll mulus ke form (berlaku untuk mobile/tablet)
            if(window.innerWidth < 1024) {
                // Offset sedikit ke atas karena ada fixed navbar
                const y = formContainer.getBoundingClientRect().top + window.scrollY - 120;
                window.scrollTo({top: y, behavior: 'smooth'});
            }
        } else {
            Swal.fire({
                icon: 'info',
                title: 'Login Diperlukan',
                text: 'Silakan login terlebih dahulu untuk memilih layanan.',
                confirmButtonColor: '#0f172a',
                customClass: { popup: 'rounded-[2rem] p-6' }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const orderForm = document.getElementById('orderForm');

        if(orderForm) {
            orderForm.addEventListener('submit', function(e) {
                e.preventDefault(); 

                const layananSelect = this.querySelector('select[name="id_layanan"]');
                const layananText = layananSelect.options[layananSelect.selectedIndex].text;
                
                Swal.fire({
                    title: 'Konfirmasi Pesanan',
                    text: `Anda akan memesan: ${layananText}. Lanjutkan?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0f172a',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Ya, Pesan Sekarang',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-[2rem] p-6',
                        confirmButton: 'px-6 py-3 rounded-xl font-bold shadow-lg',
                        cancelButton: 'px-6 py-3 rounded-xl font-bold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        
                        Swal.fire({
                            title: '',
                            icon: '',
                            width: 350,
                            html: `
                                <div class="flex flex-col items-center justify-center py-6">
                                    <div class="relative w-20 h-20 mb-6">
                                        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-14 h-1.5 bg-slate-200 rounded-[100%] blur-sm animate-[pulse_1s_infinite]"></div>
                                        <img src="{{ asset('img/logo.webp') }}" width="40" height="40"
                                            class="w-full h-full object-contain animate-bounce relative z-10"
                                            alt="Loading...">
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-900 mb-2 tracking-tight">Memproses...</h3>
                                    <p class="text-sm text-slate-500">Menyiapkan pesanan Anda.</p>
                                </div>
                            `,
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            background: '#ffffff',
                            customClass: {
                                popup: 'rounded-[2rem] border border-slate-100 shadow-2xl !p-0 overflow-hidden'
                            }
                        });

                        setTimeout(() => {
                            orderForm.submit();
                        }, 800);
                    }
                });
            });
        }
    });
    
    // Tampilkan Notifikasi Error Laravel
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memesan',
            html: `
                <ul class="text-left text-sm text-slate-500 list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            `,
            confirmButtonColor: '#0f172a',
            customClass: { popup: 'rounded-[2rem] p-6' }
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: "{{ session('error') }}",
            confirmButtonColor: '#0f172a',
            customClass: { popup: 'rounded-[2rem] p-6' }
        });
    @endif
</script>

@endsection