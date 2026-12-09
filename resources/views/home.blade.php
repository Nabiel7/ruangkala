@php
    $packages = [
        [
            'id' => 'modal-pasfoto',
            'title' => 'Pas Photo',
            'price' => 'IDR 35.000',
            'unit' => 'per session',
            'image' => 'gambar/pasfoto.png',
            'popup_image' => 'gambar/paspot pop.png',
            'wa_link' => 'https://wa.link/h15fy1',
        ],
        [
            'id' => 'modal-fotogrup',
            'title' => 'Photo Group',
            'price' => 'IDR 10.000',
            'unit' => 'per person',
            'image' => 'gambar/fotogrup.png',
            'popup_image' => 'gambar/potgrup pop.png',
            'wa_link' => 'https://wa.link/q9b1bi',
        ],
        [
            'id' => 'modal-kelas',
            'title' => 'Photo Class',
            'price' => 'IDR 20.000',
            'unit' => 'per person',
            'image' => 'gambar/Kelas.png',
            'popup_image' => 'gambar/klas pop.png',
            'wa_link' => 'https://wa.link/4zw2h9',
        ],
        [
            'id' => 'modal-potrait',
            'title' => 'Potrait Photo',
            'price' => 'IDR 65.000',
            'unit' => 'per session',
            'image' => 'gambar/potrait.png',
            'popup_image' => 'gambar/potr pop.png',
            'wa_link' => 'https://wa.link/wexmaz',
        ],
        [
            'id' => 'modal-graduation',
            'title' => 'Graduation',
            'price' => 'IDR 400.000',
            'unit' => 'per session',
            'image' => 'gambar/gradu.png',
            'popup_image' => 'gambar/Gradu pop.png',
            'wa_link' => 'https://wa.link/insm2c',
        ],
        [
            'id' => 'modal-schoolgradu',
            'title' => 'School Graduation',
            'price' => 'IDR 50.000',
            'unit' => 'per Person',
            'image' => 'gambar/gradu kecil.png',
            'popup_image' => 'gambar/gradu kecil pop.png',
            'wa_link' => 'https://wa.link/k2c00f',
        ],
        [
            'id' => 'modal-documentation',
            'title' => 'Documentation',
            'price' => 'IDR 2.000.000',
            'unit' => 'per 4 hours',
            'image' => 'gambar/dokum.png',
            'popup_image' => 'gambar/dokum pop.png',
            'wa_link' => 'https://wa.link/10l4xu',
        ],
        [
            'id' => 'modal-kepanitiaan',
            'title' => 'Kepanitiaan',
            'price' => 'IDR 65.000',
            'unit' => 'per session',
            'image' => 'gambar/panit.png',
            'popup_image' => 'gambar/crew pop.png',
            'wa_link' => 'https://wa.link/0o29ux',
        ],
    ];

    $works = [
        [
            'title' => 'Pas Photo',
            'alt' => 'Pas Foto',
            'image' => 'gambar/prod6.jpg',
            'desc' => 'Get neat and professional studio photos for your CV, documents, or formal needs.',
            'link' => 'https://drive.google.com/drive/folders/1CP42IztN3Zo9H2Y7kzwLVEzEKW7OWSbB',
        ],
        [
            'title' => 'Photo Class',
            'alt' => 'Foto Kelas',
            'image' => 'gambar/prod3.jpg',
            'desc' => 'Document the togetherness and unique bond of your class or batch.',
            'link' => 'https://drive.google.com/drive/folders/1T8d6cbLtWPT_fGJc--4SxgWS7PZGDB3d',
        ],
        [
            'title' => 'Graduation',
            'alt' => 'Foto Wisuda',
            'image' => 'gambar/prod1.jpg',
            'desc' => 'Capture your graduation milestones with elegant and memorable photography.',
            'link' => 'https://drive.google.com/drive/folders/1hXFHoTC63Stfn4I1iIyF7NDNGLj2oO3v',
        ],
        [
            'title' => 'Photo Group',
            'alt' => 'Foto Group',
            'image' => 'gambar/prod2.jpg',
            'desc' => 'Create unforgettable memories with friends and loved ones in a single frame.',
            'link' => 'https://drive.google.com/drive/folders/1F_4OXDtq8GlCjSmn6zTX1fy9asrMZUph',
        ],
        [
            'title' => 'Event Documentation',
            'alt' => 'Foto Dokumentasi Acara',
            'image' => 'gambar/prod4.jpg',
            'desc' => 'Record every precious moment of your event with detailed, professional quality.',
            'link' => 'https://drive.google.com/drive/folders/1HhWrEJbcFipfbya1tHN26d_KwTTq_nlp',
        ],
        [
            'title' => 'Photo Potrait',
            'alt' => 'Foto Potrait Personal',
            'image' => 'gambar/prod5.jpg',
            'desc' => 'Showcase the best version of yourself through sharp, character-driven portraits.',
            'link' => 'https://drive.google.com/drive/folders/1nfxYXUdq--JV0b3ziXHYrcQkr1Y2sX_I',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth motion-reduce:scroll-auto">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ruangkala - Every Story Begins somewhere</title>
<link rel="icon" type="image/png" href="{{ asset('gambar/RKRK.png') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="{{ asset('css/output.css') }}" rel="stylesheet">
<style>
  html {
    background-color: #28343a;
    margin: 0;
    padding: 0;
  }
  body {
    margin: 0;
    padding: 0;
    overflow-x: clip !important;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }
  footer.rk-footer {
    margin-top: auto !important;
    margin-bottom: 0 !important;
  }

  .paket-grid::-webkit-scrollbar {
    height: 10px;
  }
  .paket-grid::-webkit-scrollbar-track {
    background: #e5e7eb;
    border-radius: 10px;
    margin: 0 20px;
  }
  .paket-grid::-webkit-scrollbar-thumb {
    background: #7a8e7a;
    border-radius: 10px;
  }
  .paket-grid::-webkit-scrollbar-thumb:hover {
    background: #5d705d;
  }

  /* Bingkai foto Our Work agar zoom-in tetap rapi di dalam sudut melengkung */
  .grid-kartu.kerja .card .work-img-wrap {
    width: 100%;
    overflow: hidden;
    border-radius: clamp(8px, 0.9vw, 14px);
    isolation: isolate;
  }
  .grid-kartu.kerja .card .work-img-wrap img {
    display: block;
    width: 100%;
  }
#what-we-do .paket {
    isolation: isolate;
    transform: translateZ(0);
  }
  #what-we-do .paket > div:first-child {
    overflow: hidden;
    isolation: isolate;
    -webkit-mask-image: linear-gradient(to right, #000 68%, transparent 96%);
    mask-image: linear-gradient(to right, #000 68%, transparent 96%);
  }
  #what-we-do .paket img {
    backface-visibility: hidden;
  }

  /* ===== INTERACTIVE HOVER EFFECTS (DESKTOP / MOUSE) ===== */
  @media (hover: hover) and (pointer: fine) {
    /* 1. Navbar Menu & Tombol Panah Hero */
    header nav a.pil {
      transition: transform 0.25s ease, background-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
    }
    header nav a.pil:hover {
      transform: translateY(-2px);
      background-color: #2c4a3a;
      color: #ffffff;
      box-shadow: 0 8px 18px rgba(44, 74, 58, 0.22);
    }

    header.hero-titik > a {
      transition: transform 0.25s ease, color 0.25s ease;
    }
    header.hero-titik > a:hover {
      transform: translateY(4px) scale(1.12);
      color: #68844a;
    }

    /* 2. Kolase Foto Our Moments */
    #our-moments .foto {
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
      cursor: pointer;
    }
    #our-moments .foto:hover {
      transform: translateY(-6px) scale(1.05);
      z-index: 25;
      box-shadow: 0 18px 34px rgba(30, 48, 36, 0.24);
    }
    #our-moments .foto img {
      transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #our-moments .foto:hover img {
      transform: scale(1.06);
    }

/* 3. Card Paket Its Your Time & Track Slider */
    #sl {
      padding-top: 14px;
      padding-bottom: 22px;
      margin-top: calc(8.7vw - 14px);
    }
    #what-we-do .paket {
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
    }
    #what-we-do .paket:hover {
      transform: translateY(-6px);
      box-shadow: 0 18px 36px rgba(30, 48, 36, 0.18);
    }
    #what-we-do .paket img {
      transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
      will-change: transform;
    }
    #what-we-do .paket:hover img {
      transform: scale(1.06);
    }
    #what-we-do .paket .btn-lihat {
      transition: transform 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
    }
    #what-we-do .paket .btn-lihat:hover {
      transform: translateY(-2px);
      background-color: #3b5946;
      box-shadow: 0 8px 18px rgba(35, 51, 41, 0.28);
    }
    #sl-track {
      transition: transform 0.25s ease, filter 0.25s ease;
    }
    #sl-track:hover {
      transform: scaleY(1.25);
      filter: brightness(1.08);
    }

    /* 4. Kartu Portfolio Our Work */
    .grid-kartu.kerja .card {
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
    }
    .grid-kartu.kerja .card:hover {
      transform: translateY(-7px);
      box-shadow: 0 18px 36px rgba(40, 66, 64, 0.16);
    }
    .grid-kartu.kerja .card .work-img-wrap img {
      transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), filter 0.35s ease;
      will-change: transform;
    }
    .grid-kartu.kerja .card:hover .work-img-wrap img {
      transform: scale(1.08);
      filter: brightness(1.04) contrast(1.03);
    }
    .grid-kartu.kerja .card h3 {
      transition: color 0.25s ease;
    }
    .grid-kartu.kerja .card:hover h3 {
      color: #68844a;
    }
    .grid-kartu.kerja .card .btn {
      transition: transform 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
    }
    .grid-kartu.kerja .card .btn:hover {
      transform: translateY(-2px);
      background-color: #34503e;
      color: #ffffff;
      box-shadow: 0 6px 14px rgba(52, 80, 62, 0.25);
    }

    /* 5. Bagian Booking Ready to Create */
    .booking-steps > div {
      transition: transform 0.25s ease;
    }
    .booking-steps > div:hover {
      transform: translateY(-2px);
    }
    .booking-steps .angka {
      transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
    }
    .booking-steps > div:hover .angka {
      transform: scale(1.12) rotate(-5deg);
    }

    .booking-grid > button,
    .booking-grid > div > button {
      transition: transform 0.25s ease, background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .booking-grid > button:hover,
    .booking-grid > div > button:hover {
      transform: translateY(-3px);
      background-color: rgba(255, 255, 255, 0.24) !important;
      border-color: rgba(255, 255, 255, 0.55) !important;
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
    }
    .booking-grid > button span:last-child,
    .booking-grid > div > button span:last-child {
      transition: transform 0.25s ease;
    }
    .booking-grid > button:hover span:last-child,
    .booking-grid > div > button:hover span:last-child {
      transform: scale(1.18);
    }

    .btn-book-now {
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, filter 0.25s ease;
    }
    .btn-book-now:hover {
      transform: translateY(-3px) scale(1.01);
      box-shadow: 0 16px 32px rgba(60, 90, 61, 0.38);
      filter: brightness(1.08);
    }
    .btn-book-now:active {
      transform: translateY(0) scale(0.99);
    }

    /* 6. Footer Link & Ikon Sosial Media */
    footer.rk-footer a.u {
      transition: color 0.25s ease, transform 0.25s ease;
    }
    footer.rk-footer a.u:hover {
      color: #b3c6a2;
      transform: translateX(4px);
    }
    footer.rk-footer a.sosial {
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), filter 0.25s ease;
    }
    footer.rk-footer a.sosial:hover {
      transform: translateY(-4px) scale(1.12);
      filter: brightness(1.15);
    }
  }
/* 7. Pop-up Detail Paket (Its Your Time) */
    .pkg-modal-close {
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease, box-shadow 0.25s ease !important;
    }
    .pkg-modal-close:hover {
      transform: scale(1.12) rotate(90deg);
      background-color: #86efac !important;
      box-shadow: 0 8px 20px rgba(74, 222, 128, 0.45);
    }
    .pkg-modal-close:active {
      transform: scale(0.95) rotate(90deg);
    }

    .pkg-modal-order {
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease, box-shadow 0.25s ease !important;
    }
    .pkg-modal-order:hover {
      transform: translateY(-3px) scale(1.04);
      background-color: #3b5946 !important;
      box-shadow: 0 12px 24px rgba(36, 54, 51, 0.4);
    }
    .pkg-modal-order:active {
      transform: translateY(0) scale(0.98);
    }

    div[id^="modal-"] .rounded-2xl {
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
    }
    div[id^="modal-"] .rounded-2xl:hover {
      transform: translateY(-2px);
      box-shadow: 0 28px 60px rgba(0, 0, 0, 0.45);
    }

  /* ===== LAPTOP / DESKTOP ONLY (>= 1025px) ===== */
  @media (min-width: 1025px) {
    .rk-footer {
      padding-top: 7.5vw !important;
      padding-bottom: 5vw !important;
    }

    /* Ukuran box & tombol pilihan Service, Date, Time (Web/Laptop) */
    .booking-box-2 {
      padding: 1.6vw 2vw !important;
    }
    .booking-grid {
      gap: 1.4vw !important;
    }
    .booking-grid > button,
    .booking-grid > div > button {
      min-height: 68px !important;
      padding: 12px 18px !important;
      border-radius: 12px !important;
    }
    .booking-grid > button span:first-child,
    .booking-grid > div > button span:first-child {
      font-size: 11px !important;
      margin-bottom: 2px !important;
    }
    #label-service,
    #label-date,
    #label-time {
      font-size: 16px !important;
    }
  }

  /* ===== FOOTER RESPONSIVE ===== */
  .rk-footer-grid {
    display: grid;
    grid-template-columns: 1.15fr 1.35fr 1fr 0.9fr;
    gap: 2.5vw;
    align-items: start;
  }
  .rk-footer-contact {
    padding-top: 2.6vw;
  }

  /* ===== TABLET (<= 1024px) ===== */
  @media (max-width: 1024px) {
    .grid-kartu.kerja {
      grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      gap: 14px !important;
      padding-left: 4vw !important;
      padding-right: 4vw !important;
    }
    .rk-footer-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 32px;
    }
    .rk-footer-contact {
      padding-top: 0;
    }
  }

  /* ===== MOBILE (<= 760px) ===== */
  @media (max-width: 760px) {
  .drive-photo-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 2px;
    padding: 2px;
  }

  header nav {
    gap: 10px 12px !important;
  }

  /* Perbaikan tinggi Hero & posisi tanda panah di Mobile */
  header.hero-titik {
    min-height: 100svh !important;
    padding-top: 1.5rem !important;
    padding-bottom: 5.5rem !important;
  }

  /* Jaga proporsi kolase Our Moments tetap rapi */
  #our-moments {
    display: block !important;
    aspect-ratio: 1092 / 1380 !important;
    padding: 0 !important;
    margin-top: -10px !important;
  }
  #our-moments .judul {
    position: absolute !important;
    top: 1.5% !important;
    left: 0 !important;
    right: 0 !important;
    font-size: clamp(20px, 5.8vw, 28px) !important;
    line-height: 1.1 !important;
  }
  #our-moments .foto {
    position: absolute !important;
    left: var(--l) !important;
    top: var(--t) !important;
    width: var(--w) !important;
    aspect-ratio: var(--r) !important;
    margin: 0 !important;
  }
  #our-moments .titik {
    display: block !important;
  }

  /* Card Slider Its Your Time */
  #what-we-do .paket {
    width: 86vw !important;
    height: 220px !important;
    border-radius: 20px !important;
  }
  #what-we-do .paket-info {
    width: 58% !important;
    padding: 16px !important;
  }
  #what-we-do .paket-info h3 {
    font-size: 1.25rem !important;
    line-height: 1.2 !important;
  }
  #what-we-do .paket-info b {
    font-size: 1.25rem !important;
  }
  #what-we-do .paket-info span {
    font-size: 0.78rem !important;
  }
  section#what-we-do .paket button.btn-lihat {
    font-size: 9px !important;
    line-height: 1.2 !important;
    padding: 6px 14px !important;
    border-radius: 8px !important;
    height: auto !important;
    min-height: unset !important;
  }
  .slider-track {
    width: 45vw !important;
    height: 10px !important;
    margin-top: 20px !important;
  }

  /* Our Work tetap 3x2 di Mobile dengan proporsi teks & tombol disesuaikan */
  .grid-kartu.kerja {
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 8px !important;
    padding-left: 3vw !important;
    padding-right: 3vw !important;
  }
  .grid-kartu.kerja .card {
    padding: 8px !important;
    border-radius: 12px !important;
  }
  .grid-kartu.kerja .card img {
    border-radius: 8px !important;
  }
  .grid-kartu.kerja .card h3 {
    font-size: 11px !important;
    line-height: 1.2 !important;
    margin-top: 6px !important;
    margin-bottom: 4px !important;
  }
  .grid-kartu.kerja .card .d {
    font-size: 9px !important;
    line-height: 1.3 !important;
  }
  .grid-kartu.kerja .card .btn {
    font-size: 9px !important;
    padding: 4px 8px !important;
    border-radius: 6px !important;
    margin-top: 6px !important;
  }

  /* Booking Box */
  .booking-box-1,
  .booking-box-2,
  .btn-book-now {
    width: 90vw !important;
    border-radius: 16px !important;
  }
  .booking-box-1 {
    padding: 22px 20px !important;
  }
  .booking-box-2 {
    padding: 18px !important;
    margin-top: 18px !important;
  }
  .booking-grid {
    grid-template-columns: 1fr !important;
    gap: 12px !important;
  }
  .btn-book-now {
    padding: 16px !important;
    margin-top: 20px !important;
  }

  /* Tombol close modal paket agar tidak terpotong layar HP */
  .pkg-modal-close {
    top: 10px !important;
    right: 10px !important;
    width: 34px !important;
    height: 34px !important;
    font-size: 18px !important;
  }
  .pkg-modal-order {
    padding: 8px 18px !important;
    font-size: 0.85rem !important;
  }
}
  /* ===== MOBILE KECIL (<= 600px) ===== */
  @media (max-width: 600px) {
    .booking-steps {
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 14px !important;
    }
    .rk-footer {
      padding: 44px 24px 56px !important;
    }
    .rk-footer-grid {
      grid-template-columns: 1fr;
      gap: 28px;
    }
    .rk-footer-logo {
      width: 140px !important;
      opacity: 0.35 !important;
    }
  }
  /* ===== POP-UP GALERI GOOGLE DRIVE (OUR WORK) ===== */
  .drive-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(18, 28, 24, 0.72);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
  }
  .drive-modal-overlay.is-open {
    display: flex;
    animation: driveFadeIn 0.25s ease;
  }
  .drive-modal-box {
    width: min(94vw, 960px);
    height: min(86vh, 720px);
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 28px 65px rgba(0, 0, 0, 0.42);
    animation: drivePopIn 0.3s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .drive-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 16px 22px;
    background: #243633;
    color: #ffffff;
  }
  .drive-modal-title-wrap {
    min-width: 0;
  }
  .drive-modal-badge {
    display: block;
    font-size: 11px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #b3c6a2;
    margin-bottom: 2px;
  }
  .drive-modal-title-wrap h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .drive-modal-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
  }
  .drive-btn-open {
    display: inline-flex;
    align-items: center;
    padding: 8px 14px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.14);
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.2s ease, background-color 0.2s ease;
  }
  .drive-btn-open:hover {
    background: #68844a;
    transform: translateY(-2px);
  }
   .drive-btn-close {
    width: 36px;
    height: 36px;
    padding: 0;
    border: none;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s ease;
  }
  .drive-btn-close svg {
    width: 16px;
    height: 16px;
    display: block;
  }
  .drive-btn-close:hover {
    background: #86efac;
    color: #1c2b28;
    transform: scale(1.1) rotate(90deg);
  }
  .drive-modal-body {
    position: relative;
    flex: 1;
    background: #ffffff;
    padding: 0;
    overflow: hidden;
  }
  #drive-iframe {
    position: absolute;
    top: 0;
    left: 0;
    border: 0;
    display: block;
    background: #ffffff;
    transform-origin: top left;
  }
.drive-photo-card {
    position: relative;
    cursor: pointer;
    transition: transform 0.22s ease, box-shadow 0.22s ease;
  }
  .drive-photo-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.14);
  }
  .drive-photo-card:focus-visible {
    outline: 2px solid #68844a;
    outline-offset: 2px;
  }
  .drive-lightbox {
    position: fixed;
    inset: 0;
    z-index: 10010;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(10, 16, 14, 0.86);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
  }
  .drive-lightbox.is-open {
    display: flex;
    animation: driveFadeIn 0.2s ease;
  }
  .drive-lightbox-box {
    position: relative;
    max-width: min(92vw, 960px);
    max-height: 88vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
  }
  .drive-lightbox-img {
    max-width: 100%;
    max-height: calc(88vh - 54px);
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 14px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
    background: #14201c;
    display: block;
  }
  .drive-lightbox-caption {
    color: #e6efe9;
    font-size: 13px;
    font-weight: 500;
    text-align: center;
    max-width: 80vw;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .drive-lightbox-close {
    position: fixed;
    top: 18px;
    right: 22px;
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.18);
    color: #ffffff;
    font-size: 24px;
    line-height: 1;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s ease, background-color 0.2s ease;
  }
  .drive-lightbox-close:hover {
    background: #86efac;
    color: #152420;
    transform: scale(1.08) rotate(90deg);
  }
  .drive-loading {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: #f5f7f5;
    color: #3b5946;
    font-size: 14px;
    z-index: 2;
  }
  .drive-loading.is-hidden {
    display: none;
  }
  .drive-spinner {
    width: 36px;
    height: 36px;
    border: 3px solid #d7e2d5;
    border-top-color: #2c4a3a;
    border-radius: 50%;
    animation: driveSpin 0.8s linear infinite;
  }
  @keyframes driveFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  @keyframes drivePopIn {
    from { opacity: 0; transform: translateY(16px) scale(0.96); }
    to { opacity: 1; transform: translateY(0) scale(1); }
  }
  @keyframes driveSpin {
    to { transform: rotate(360deg); }
  }
  /* Tablet: pas 3 kolom */
  @media (max-width: 920px) {
    .drive-modal-box {
      width: min(94vw, 670px);
    }
  }

  /* Mobile: pas 2 kolom */
  @media (max-width: 760px) {
    .drive-modal-overlay {
      padding: 12px;
    }
    .drive-modal-box {
      width: 96vw;
      height: 82vh;
      border-radius: 16px;
    }
    .drive-modal-header {
      padding: 12px 14px;
    }
    .drive-modal-title-wrap h3 {
      font-size: 15px;
    }
    .drive-btn-open {
      padding: 6px 10px;
      font-size: 11px;
    }
    .drive-btn-close {
      width: 32px;
      height: 32px;
    }
    .drive-btn-close svg {
      width: 14px;
      height: 14px;
    }
  }
  .grid-kartu.kerja .card .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: auto;
    height: auto;
    min-width: max-content;
    padding: 0.55em 1.35em;
    line-height: 1.2;
    white-space: nowrap;
    flex-shrink: 0;
    box-sizing: border-box;
  }
  @media (max-height: 500px) and (orientation: landscape) {
    .grid-kartu.kerja .card .btn {
      padding: 6px 14px;
      font-size: 11px;
      line-height: 1.2;
    }
  }
  section#what-we-do .paket button.btn-lihat {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 9px 18px !important;
    height: auto !important;
    min-height: unset !important;
    line-height: 1 !important;
    white-space: nowrap !important;
  }
  @media (max-height: 500px) and (orientation: landscape) {
    section#what-we-do .paket button.btn-lihat {
      padding: 7px 14px !important;
      font-size: 11px !important;
      line-height: 1 !important;
    }
  }
</style>
</head>
<body class="bg-white font-sans text-teks">

<!-- Bentuk bintang dekorasi -->
<svg width="0" height="0" class="absolute" aria-hidden="true">
  <defs>
    <g id="bintang" fill="currentColor">
      <rect x="43" y="6" width="14" height="88" rx="3"/>
      <rect x="43" y="6" width="14" height="88" rx="3" transform="rotate(45 50 50)"/>
      <rect x="43" y="6" width="14" height="88" rx="3" transform="rotate(90 50 50)"/>
      <rect x="43" y="6" width="14" height="88" rx="3" transform="rotate(135 50 50)"/>
    </g>
  </defs>
</svg>

<header class="hero-titik relative flex min-h-screen flex-col items-center justify-between bg-[radial-gradient(ellipse_60%_50%_at_50%_42%,#fff_0%,#f3fff7_45%,#e8fcee_100%)] px-4 pt-[2.2rem] pb-12 *:relative">
  <nav class="flex flex-wrap justify-center gap-6">
    <a class="pil" href="#our-moments">MOMENT</a>
    <a class="pil" href="#what-we-do">WHAT WE DO</a>
    <a class="pil" href="#our-work">OUR WORK</a>
    <a class="pil" href="#yours">YOURS</a>
  </nav>

  <div>
    <div class="mx-auto mb-[1.1rem] w-[clamp(120px,12.2vw,190px)] text-[#3b6350]">
      <img class="w-full" src="{{ asset('gambar/LOGORK.png') }}" alt="Ruangkala"
           onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
      <svg class="hidden w-full" viewBox="0 0 100 78" fill="currentColor">
        <path d="M0 52h100v26H62a12 12 0 0 0-24 0H0z"/>
        <path d="M44 0h12v46H44zM8 14l10-6 22 38H28zM92 14l-10-6-22 38h12zM0 30l8-8 28 24H20z" opacity=".95"/>
      </svg>
    </div>
    <h1 class="text-center font-judul text-[clamp(22px,2.1vw,32px)] leading-[1.2] font-normal text-[#2c4a3a]">Every story begins<br>somewhere.</h1>
  </div>

  <a class="text-hijau-tua" href="#our-moments" aria-label="Scroll ke Our Moments">
    <svg class="size-[30px] animate-bob motion-reduce:animate-none" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 13l-7 7-7-7m14-8l-7 7-7-7"/></svg>
  </a>
</header>

<section id="our-moments" class="relative aspect-[1092/1380] overflow-hidden bg-linear-to-b from-[#e8fcee] to-[#dfece0]">
  <h2 class="judul absolute inset-x-0 top-[5.1%]">Our Moments</h2>

  <div class="garis-tengah absolute top-[9.6%] bottom-[1.6%] left-[50.3%] w-[1.5px] bg-[linear-gradient(#8a9a90_0,#7f9484_10%,#9aa99f_90%,#8a9a90)]"></div>

  <!-- kotak-kotak kecil dekorasi -->
  <i class="titik" style="left:3.02%; top:2.61%"></i><i class="titik" style="left:14.84%; top:2.61%"></i><i class="titik" style="left:11.36%; top:4.20%"></i><i class="titik" style="left:16.85%; top:4.20%"></i>
  <i class="titik" style="left:11.54%; top:6.23%"></i><i class="titik" style="left:65.75%; top:5.80%"></i><i class="titik" style="left:75.18%; top:5.00%"></i><i class="titik" style="left:92.03%; top:7.68%"></i>
  <i class="titik" style="left:92.40%; top:19.49%"></i><i class="titik" style="left:3.02%; top:24.64%"></i><i class="titik" style="left:46.25%; top:21.74%"></i><i class="titik" style="left:69.41%; top:30.22%"></i>
  <i class="titik" style="left:27.66%; top:35.14%"></i><i class="titik" style="left:37.27%; top:46.16%"></i><i class="titik" style="left:42.31%; top:47.97%"></i><i class="titik" style="left:27.84%; top:49.49%"></i>
  <i class="titik" style="left:30.86%; top:49.64%"></i><i class="titik" style="left:3.11%; top:59.57%"></i><i class="titik" style="left:23.99%; top:61.23%"></i><i class="titik" style="left:24.54%; top:69.42%"></i>
  <i class="titik" style="left:26.10%; top:74.20%"></i><i class="titik" style="left:85.90%; top:49.06%"></i><i class="titik" style="left:96.06%; top:47.68%"></i><i class="titik" style="left:92.67%; top:51.16%"></i>
  <i class="titik" style="left:96.98%; top:39.13%"></i><i class="titik" style="left:66.39%; top:60.72%"></i><i class="titik" style="left:70.33%; top:61.23%"></i><i class="titik" style="left:55.77%; top:67.46%"></i>
  <i class="titik" style="left:58.15%; top:76.01%"></i><i class="titik" style="left:77.93%; top:79.71%"></i><i class="titik" style="left:84.71%; top:82.03%"></i><i class="titik" style="left:91.94%; top:81.96%"></i>
  <i class="titik" style="left:54.95%; top:91.81%"></i><i class="titik" style="left:58.06%; top:92.83%"></i><i class="titik" style="left:66.76%; top:91.52%"></i>

  <!-- foto-foto -->
  <div class="foto" style="--l:25.46%; --t:12.75%; --w:17.95%; --r:196/130; --c:#3d5f48; --dx:-5.1%; --dy:-7.7%">
    <img src="{{ asset('gambar/our1.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:6.23%; --t:20.58%; --w:11.90%; --r:130/189; --c:#29343a; --dx:6.2%; --dy:-4.2%">
    <img src="{{ asset('gambar/our3.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:34.43%; --t:32.03%; --w:12.27%; --r:134/189; --c:#9eb68a; --dx:-7.5%; --dy:-4.8%">
    <img src="{{ asset('gambar/our5.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:76.28%; --t:10.00%; --w:12.27%; --r:134/185; --c:#5b8a62; --dx:-8.2%; --dy:-5.4%">
    <img src="{{ asset('gambar/our2.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:56.04%; --t:22.17%; --w:12.27%; --r:134/190; --c:#9eb68a; --dx:7.5%; --dy:-5.8%">
    <img src="{{ asset('gambar/our4.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:77.01%; --t:33.55%; --w:17.86%; --r:195/128; --c:#5b8a62; --dx:-6.2%; --dy:-7.8%">
    <img src="{{ asset('gambar/our6.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:8.70%; --t:44.20%; --w:17.31%; --r:189/128; --c:#d4a5a5; --dx:4.2%; --dy:-6.2%">
    <img src="{{ asset('gambar/our7.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:57.60%; --t:47.61%; --w:17.22%; --r:188/128; --c:#29343a; --dx:5.3%; --dy:-7.0%">
    <img src="{{ asset('gambar/our8.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:31.50%; --t:55.29%; --w:12.27%; --r:134/190; --c:#5b8a62; --dx:-4.5%; --dy:-3.2%">
    <img src="{{ asset('gambar/our9.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:74.36%; --t:62.39%; --w:17.86%; --r:195/129; --c:#9eb68a; --dx:-4.1%; --dy:-5.4%">
    <img src="{{ asset('gambar/our10.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:6.50%; --t:67.83%; --w:12.27%; --r:134/189; --c:#32503d; --dx:6.0%; --dy:-4.8%">
    <img src="{{ asset('gambar/our11.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:60.90%; --t:73.41%; --w:12.27%; --r:134/189; --c:#5b8a62; --dx:-7.5%; --dy:-4.8%">
    <img src="{{ asset('gambar/our12.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:25.92%; --t:85.29%; --w:17.31%; --r:189/128; --c:#d4a5a5; --dx:-4.2%; --dy:-7.0%">
    <img src="{{ asset('gambar/our13.jpg') }}" alt="" loading="lazy">
  </div>
  <div class="foto" style="--l:81.32%; --t:83.84%; --w:11.81%; --r:129/189; --c:#9eb68a; --dx:6.2%; --dy:-4.2%">
    <img src="{{ asset('gambar/our14.jpg') }}" alt="" loading="lazy">
  </div>
</section>

<section id="what-we-do" class="relative overflow-hidden bg-[linear-gradient(#dfece0,#eefbea_25%,#fffffa_62%,#fff)] pt-[11.4vw] pb-[9vw] max-[760px]:pt-[18vw]">
  <svg class="bintang -left-[6vw] top-0" viewBox="0 0 100 100"><use href="#bintang"/></svg>

  <h2 class="judul">Its Your Time</h2>

  <div id="sl" class="mx-auto mt-[8.7vw] flex w-[95.4vw] gap-6 snap-x snap-mandatory overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden max-[760px]:w-full px-4">
    @foreach ($packages as $pkg)
      <article class="paket bg-[#b8c2b9] rounded-3xl overflow-hidden relative flex justify-end w-[90vw] md:w-[calc(50%-12px)] h-[45vw] md:h-[320px] snap-start shadow-md shrink-0">
        <div class="absolute inset-y-0 left-0 w-[65%] h-full z-0 pointer-events-none">
          <img src="{{ asset($pkg['image']) }}" alt="{{ $pkg['title'] }}" class="w-full h-full object-cover object-left">
          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[#b8c2b9]/40 to-[#b8c2b9]"></div>
        </div>

        <div class="paket-info relative z-10 w-[50%] h-full flex flex-col justify-between items-end p-6 text-right">
          <h3 class="text-3xl font-bold text-[#1e3024] tracking-tight">{{ $pkg['title'] }}</h3>
          <div class="flex flex-col items-end my-auto leading-tight">
            <span class="text-sm text-[#3a4e40] font-medium mb-1">Start from</span>
            <b class="text-3xl font-bold text-[#1e3024]">{{ $pkg['price'] }}</b>
            <span class="text-base text-[#3a4e40] font-medium mt-1">{{ $pkg['unit'] }}</span>
          </div>

          <button onclick="openModal('{{ $pkg['id'] }}')" class="btn-lihat bg-[#233329] text-white text-sm md:text-base font-semibold py-2 md:py-2.5 rounded-xl whitespace-nowrap hover:bg-[#152019] transition-colors shadow-sm cursor-pointer">
            See More
          </button>
        </div>
      </article>
    @endforeach
  </div>

  <!-- indikator geser -->
  <div id="sl-track" class="slider-track mx-auto mt-[2.5vw] h-[1.4vw] min-h-[10px] w-[26.8vw] rounded-full bg-[#668b69]"
       style="position: relative; overflow: hidden; cursor: pointer;">
    <span id="th" class="rounded-full bg-[#9db384]"
          style="position: absolute; top: 0; left: 0; height: 100%; width: 30%; display: block; border-radius: 9999px; will-change: transform, width;"></span>
  </div>
</section>

<!-- garis lengkung hijau + judul Our Work -->
<div class="relative -mt-[1vw] h-[38vw] min-h-[150px] bg-white">
  <svg class="absolute top-0 left-0 size-full overflow-visible" viewBox="0 0 1092 420" fill="none">
    <defs>
      <linearGradient id="g" x1="0" x2="1">
        <stop offset="5" stop-color="#93ab8c"/>
        <stop offset=".55" stop-color="#b3c6a2"/>
        <stop offset="58" stop-color="#b9c9a8"/>
      </linearGradient>
    </defs>
    <path d="M-10 215C20 120 120 20 190 25 260 30 200 170 330 195 430 212 530 195 520 285 510 370 440 420 410 380 380 320 470 235 560 250 630 262 610 345 690 352 790 355 800 250 800 170 800 90 870 40 940 70 1010 100 960 220 850 330 940 340 1040 380 1110 370"
          stroke="url(#g)" stroke-width="17" stroke-linecap="round"/>
  </svg>
  <h2 id="our-work" class="judul-besar absolute inset-x-0 top-[30%]">Our Work</h2>
</div>

<!-- Kartu Our Work -->
<section class="relative bg-white">
  <div class="grid-kartu kerja relative z-10 mt-[2vw] grid grid-cols-3 gap-[2vw]">
    @foreach ($works as $work)
      <article class="card">
        <div class="work-img-wrap">
          <img src="{{ asset($work['image']) }}" alt="{{ $work['alt'] }}">
        </div>
        <h3>{{ $work['title'] }}</h3>
        <div class="row flex flex-col gap-2 mt-auto">
          <p class="d text-xs md:text-left md:w-full md:m-0">{{ $work['desc'] }}</p>
          <a href="{{ $work['link'] }}"
            data-title="{{ $work['title'] }}"
            data-link="{{ $work['link'] }}"
            onclick="openDriveModal(event, this)"
            target="_blank"
            rel="noopener noreferrer"
            class="btn self-start mt-2 inline-flex items-center justify-center whitespace-nowrap text-center">See More</a>
        </div>
      </article>
    @endforeach
  </div>

  <svg class="bintang pointer-events-none -left-[7vw] top-[30vw]" viewBox="0 0 100 100"><use href="#bintang"/></svg>
</section>

<!-- READY TO CREATE (booking) -->
<section id="yours" class="relative overflow-hidden bg-white pt-[5vw] pb-[9vw] text-center">
  <div class="pembatas"><i></i><span></span><i></i></div>
  <svg class="bintang -right-[5vw] bottom-[4vw]" viewBox="0 0 100 100"><use href="#bintang"/></svg>

  <h2 class="judul mt-[6vw] mb-[5.5vw] text-[#6b8a5a] [text-shadow:0_.3vw_.6vw_#0002]">Ready to Create?</h2>
 
  <!-- BOX 1: Langkah Booking -->
  <div class="booking-box-1 mx-auto w-[66.3vw] rounded-[1.5vw] bg-[linear-gradient(#34503e,#284240)] px-[2.2vw] pt-[3vw] pb-[2.4vw] text-left text-white max-[760px]:w-[90vw] max-[760px]:p-[6vw]">
    <h3 class="mb-[2.8vw] border-b border-white/20 pb-[1.9vw] text-[clamp(16px,2.2vw,32px)] font-semibold max-[760px]:mb-[5vw] max-[760px]:pb-[4vw]">
      Booking your session is just a few steps away.
    </h3>

    <div class="booking-steps flex justify-between px-[3%] max-[760px]:gap-[5vw] max-[760px]:px-0">
      <div class="flex items-center gap-[1.1vw]"><em class="angka">1</em><span class="text-[clamp(13px,1.6vw,23px)] leading-[1.3]">Choose Your<br>Session</span></div>
      <div class="flex items-center gap-[1.1vw]"><em class="angka">2</em><span class="text-[clamp(13px,1.6vw,23px)] leading-[1.3]">Pick Your<br>Date</span></div>
      <div class="flex items-center gap-[1.1vw]"><em class="angka">3</em><span class="text-[clamp(13px,1.6vw,23px)] leading-[1.3]">Confirm Your<br>Booking</span></div>
    </div>
  </div>

  <!-- BOX 2: 3 Tombol Pilihan (Service, Date, Time) -->
  <div style="margin-top: 28px;"
       class="booking-box-2 mx-auto mt-[1.8vw] w-[66.3vw] rounded-[1.5vw] bg-[linear-gradient(#34503e,#284240)] p-[2vw] text-white max-[760px]:mt-[4vw] max-[760px]:w-[90vw] max-[760px]:p-[6vw]">
    <div class="booking-grid grid grid-cols-3 gap-[1.2vw] max-[760px]:grid-cols-1 max-[760px]:gap-3">

      <!-- 1. Tombol Kiri: Choose Service (Pop-up) -->
      <button type="button" onclick="openServiceModal()"
              class="flex w-full items-center justify-between rounded-[1vw] max-[760px]:rounded-xl bg-white/15 border border-white/25 px-4 py-3.5 text-left hover:bg-white/25 transition cursor-pointer">
        <div class="truncate">
          <span class="block text-[11px] uppercase tracking-wider text-[#c3d1bd]">Service</span>
          <span id="label-service" class="block truncate text-sm md:text-base font-semibold">Choose Service</span>
        </div>
        <span class="ml-2 text-lg">▾</span>
      </button>

      <!-- 2. Tombol Tengah: Choose Date (Pop-up Kalender) -->
      <button type="button" onclick="openDateModal()"
              class="flex w-full items-center justify-between rounded-[1vw] max-[760px]:rounded-xl bg-white/15 border border-white/25 px-4 py-3.5 text-left hover:bg-white/25 transition cursor-pointer">
        <div class="truncate">
          <span class="block text-[11px] uppercase tracking-wider text-[#c3d1bd]">Date</span>
          <span id="label-date" class="block truncate text-sm md:text-base font-semibold">Choose Date</span>
        </div>
        <span class="ml-2 text-lg">📅</span>
      </button>

      <!-- 3. Tombol Kanan: Choose Time + Pop-up Card Jam -->
      <div>
        <button type="button" onclick="openTimeModal()"
                class="flex w-full items-center justify-between rounded-[1vw] max-[760px]:rounded-xl bg-white/15 border border-white/25 px-4 py-3.5 text-left hover:bg-white/25 transition cursor-pointer">
          <div class="truncate">
            <span class="block text-[11px] uppercase tracking-wider text-[#c3d1bd]">Time</span>
            <span id="label-time" class="block truncate text-sm md:text-base font-semibold">Choose Time</span>
          </div>
          <span class="ml-2 text-lg">▾</span>
        </button>

        <!-- POP-UP MODAL JAM (Tampilan Card 3x3) -->
        <div id="time-modal" onclick="if(event.target===this) closeTimeModal()"
             style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55); align-items:center; justify-content:center; padding:16px;">
          <div style="width:100%; max-width:380px; background:#ffffff; border-radius:16px; padding:20px; box-shadow:0 20px 45px rgba(0,0,0,0.25); text-align:left;">

            <!-- Header -->
            <div style="display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #e5e7eb; padding-bottom:12px; margin-bottom:16px;">
              <h4 style="margin:0; font-size:18px; font-weight:700; color:#284240;">Choose Your Time</h4>
              <button type="button" onclick="closeTimeModal()"
                      style="background:none; border:none; font-size:24px; line-height:1; color:#9ca3af; cursor:pointer;">×</button>
            </div>

            <!-- Grid Card Jam (3 Kolom) -->
            <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:10px;">
              @foreach (['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'] as $jam)
                <button type="button"
                        class="time-card"
                        onclick="selectTime('{{ $jam }} WIB', this)"
                        onmouseover="if(!this.dataset.selected){ this.style.borderColor='#34503e'; this.style.background='#f2f6f3'; this.style.transform='translateY(-2px)'; }"
                        onmouseout="if(!this.dataset.selected){ this.style.borderColor='#e5e7eb'; this.style.background='#ffffff'; this.style.transform='translateY(0)'; }"
                        style="display:flex; flex-direction:column; align-items:center; justify-content:center; background:#ffffff; border:1.5px solid #e5e7eb; border-radius:12px; padding:12px 8px; cursor:pointer; transition:all 0.2s ease;">
                  <span style="font-size:15px; font-weight:700; color:#284240;">{{ $jam }}</span>
                  <span style="font-size:10px; font-weight:600; color:#9ca3af; margin-top:2px;">WIB</span>
                </button>
              @endforeach
            </div>

          </div>
        </div>
      </div>

    </div> <!-- Penutup grid 3 kolom -->
  </div> <!-- Penutup BOX 2 -->

  <!-- Tombol BOOK NOW -->
  <button type="button" onclick="sendToWhatsApp()"
          class="btn-book-now mx-auto mt-[2.7vw] block w-[67vw] max-[760px]:w-[90vw] cursor-pointer rounded-[1.5vw] bg-[linear-gradient(#68844a,#3c5a3d)] p-[1.4vw] max-[760px]:p-[4vw] text-[clamp(22px,3.5vw,54px)] font-bold text-white hover:brightness-110 transition">
    BOOK NOW!
  </button>
</section>

<!-- POP-UP 1: MODAL SERVICE (Tampilan Card) -->
<div id="service-modal" onclick="if(event.target===this) closeServiceModal()"
     style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55); align-items:center; justify-content:center; padding:16px;">
  <div style="width:100%; max-width:560px; max-height:85vh; display:flex; flex-direction:column; background:#ffffff; border-radius:16px; padding:20px; box-shadow:0 20px 45px rgba(0,0,0,0.25); text-align:left;">
    
    <!-- Header -->
    <div style="display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #e5e7eb; padding-bottom:12px; margin-bottom:16px;">
      <h4 style="margin:0; font-size:18px; font-weight:700; color:#284240;">Choose Your Service</h4>
      <button type="button" onclick="closeServiceModal()"
              style="background:none; border:none; font-size:24px; line-height:1; color:#9ca3af; cursor:pointer;">×</button>
    </div>

    <!-- Grid Card Layanan -->
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:12px; overflow-y:auto; padding-right:4px;">
      @foreach ($packages as $pkg)
        <button type="button"
                onclick="selectService('{{ $pkg['title'] }} ({{ $pkg['price'] }} {{ $pkg['unit'] }})', '{{ $pkg['title'] }}')"
                onmouseover="this.style.borderColor='#34503e'; this.style.background='#f2f6f3'; this.style.transform='translateY(-2px)';"
                onmouseout="this.style.borderColor='#e5e7eb'; this.style.background='#ffffff'; this.style.transform='translateY(0)';"
                style="display:flex; flex-direction:column; justify-content:space-between; text-align:left; background:#ffffff; border:1.5px solid #e5e7eb; border-radius:12px; padding:14px; cursor:pointer; transition:all 0.2s ease;">
          
          <!-- Bagian Atas Card: Nama & Unit -->
          <div style="margin-bottom:14px;">
            <div style="font-size:15px; font-weight:700; color:#284240; margin-bottom:4px;">
              {{ $pkg['title'] }}
            </div>
            <div style="font-size:12px; color:#6b7280;">
              {{ $pkg['unit'] }}
            </div>
          </div>

          <!-- Bagian Bawah Card: Harga -->
          <div style="border-top:1px solid #f3f4f6; padding-top:10px; width:100%;">
            <span style="display:block; font-size:10px; text-transform:uppercase; letter-spacing:0.5px; color:#9ca3af; margin-bottom:2px;">
              start from
            </span>
            <span style="font-size:15px; font-weight:700; color:#68844a;">
              {{ $pkg['price'] }}
            </span>
          </div>
        </button>
      @endforeach
    </div>
  </div>
</div>

<!-- POP-UP 2: MODAL KALENDER (Compact) -->
<div id="date-modal" onclick="if(event.target===this) closeDateModal()"
     style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; padding:16px;">
  <div style="width:100%; max-width:290px; background:#fff; border-radius:14px; padding:16px; box-shadow:0 15px 35px rgba(0,0,0,0.25); text-align:left; font-family:inherit;">
    
    <!-- Header -->
    <div style="display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #eee; padding-bottom:10px; margin-bottom:12px;">
      <strong style="font-size:14px; color:#284240;">Pick Your Date</strong>
      <button type="button" onclick="closeDateModal()" style="background:none; border:none; font-size:20px; line-height:1; color:#888; cursor:pointer;">×</button>
    </div>

    <!-- Navigasi Bulan -->
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
      <button type="button" onclick="changeMonth(-1)" style="background:#f3f4f6; border:none; border-radius:6px; padding:4px 10px; font-weight:bold; color:#333; cursor:pointer;">‹</button>
      <span id="calendar-month-year" style="font-size:13px; font-weight:700; color:#284240;"></span>
      <button type="button" onclick="changeMonth(1)" style="background:#f3f4f6; border:none; border-radius:6px; padding:4px 10px; font-weight:bold; color:#333; cursor:pointer;">›</button>
    </div>

    <!-- Nama Hari (7 Kolom) -->
    <div style="display:grid; grid-template-columns:repeat(7, 1fr); text-align:center; font-size:11px; font-weight:600; color:#888; margin-bottom:6px;">
      <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
    </div>

    <!-- Grid Tanggal (7 Kolom) -->
    <div id="calendar-days" style="display:grid; grid-template-columns:repeat(7, 1fr); gap:4px; text-align:center; font-size:12px;"></div>
  </div>
</div>

<!-- FOOTER (Responsive 4 -> 2 -> 1 Kolom) -->
<footer class="rk-footer relative overflow-hidden bg-[#28343a] px-[6vw] pt-[6vw] pb-[6vw] text-white">
  <div class="rk-footer-grid relative z-10">

    <!-- Kolom 1: Tagline -->
    <div class="min-w-0">
      <h2 class="text-[clamp(26px,3vw,46px)] leading-[1.2] font-light text-white">
        Explore.<br>Motion.<br>Knowledge.
      </h2>
    </div>

    <!-- Kolom 2: Alamat -->
    <div class="min-w-0">
      <h4 class="mb-[1.4vw] text-[clamp(13px,1.15vw,17px)] font-bold tracking-wide uppercase">
        RUANG KALA OFFICE
      </h4>
      <p class="ft leading-relaxed text-white/85" style="margin-top:8px;">
        Photography Laboratorium, Jl.<br>
        Pendidikan No.15, Cibiru Wetan,<br>
        Kec. Cileunyi, Kabupaten Bandung,<br>
        Jawa Barat 40625
      </p>
    </div>

    <!-- Kolom 3: Kontak & Map -->
    <div class="rk-footer-contact min-w-0">
      <p class="ft leading-relaxed text-white/85">
        ruangkalaaa@gmail.com<br>
        0898-2931-212
      </p>
      <a class="u inline-block text-[clamp(12px,1vw,15px)] font-semibold tracking-wider uppercase underline underline-offset-4"
         style="margin-top:14px;"
         href="https://www.google.com/maps/place/UPI+Kampus+Cibiru+-+Gerbang+ATM/@-6.9400599,107.7252546,21z/data=!4m6!3m5!1s0x2e68c3b97a5da6cf:0x94a5bc8569152566!8m2!3d-6.9401268!4d107.7253825!16s%2Fg%2F11fhv7_vtv!5m1!1e1?entry=ttu&g_ep=EgoyMDI2MTEwMi4wIKXMDSoASAFQAw%3D%3D"
         target="_blank" rel="noopener noreferrer">
        SEE ON MAP
      </a>
    </div>

    <!-- Kolom 4: Be Part of Us + Follow Us + Sosial Media -->
    <div class="min-w-0">
      <h4 class="text-[clamp(13px,1.15vw,17px)] font-bold tracking-wide uppercase">
        BE PART OF US
      </h4>
      <p class="text-[clamp(12px,1vw,15px)] tracking-wider uppercase text-white/85" style="margin: 10px 0 12px 0;">
        FOLLOW US
      </p>

      <div class="flex items-center" style="gap: 12px;">
        <a class="sosial flex items-center justify-center" href="https://www.linkedin.com/in/ruang-kala-b04507449/" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
          <img src="{{ asset('gambar/logoin.png') }}" alt="LinkedIn Logo" class="w-full h-3/4 object-contain">
        </a>
        <a class="sosial flex items-center justify-center" href="https://www.tiktok.com/@ruangkalaaaa?lang=en" aria-label="TikTok" target="_blank" rel="noopener noreferrer">
          <img src="{{ asset('gambar/logott.png') }}" alt="TikTok Logo" class="w-full h-3/4 object-contain">
        </a>
        <a class="sosial flex items-center justify-center" href="https://www.instagram.com/ruangkalaaaa/?hl=en" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
          <img src="{{ asset('gambar/logoig.png') }}" alt="Instagram Logo" class="w-full h-3/4 object-contain">
        </a>
      </div>
    </div>

  </div>

  <!-- Logo Background Pojok Kanan Bawah -->
  <img src="{{ asset('gambar/footlogo.png') }}" alt="logo RK"
       class="rk-footer-logo pointer-events-none absolute -right-[2vw] -bottom-[3vw] z-0 w-[20vw] object-contain"/>
</footer>

<!-- Modals Pop-up Detail Paket -->
@foreach ($packages as $pkg)
  <div id="{{ $pkg['id'] }}" onclick="if(event.target===this) closeModal('{{ $pkg['id'] }}')"
       style="display:none;"
       class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm items-center justify-center p-4 opacity-0 transition-opacity duration-300">
    <div class="relative max-w-4xl w-full scale-95 transition-transform duration-300 transform">
      <button onclick="closeModal('{{ $pkg['id'] }}')"
              class="pkg-modal-close absolute -top-4 -right-4 md:-top-6 md:-right-6 z-20 bg-green-400 text-green-950 hover:bg-green-300 rounded-full w-10 h-10 flex items-center justify-center font-bold text-xl pb-1 shadow-lg transition-colors cursor-pointer">
        ×
      </button>

      <div class="relative w-full h-auto rounded-2xl overflow-hidden shadow-2xl bg-white">
        <img src="{{ asset($pkg['popup_image']) }}" alt="Detail {{ $pkg['title'] }}" class="w-full h-auto block object-cover">

        <a href="{{ $pkg['wa_link'] }}" target="_blank" rel="noopener noreferrer"
           class="pkg-modal-order absolute bottom-[8%] right-[5%] bg-[#243633] text-white font-semibold text-sm md:text-lg px-6 md:px-10 py-2 md:py-3 rounded-lg hover:bg-[#182522] transition-colors shadow-md flex items-center gap-2">
          Order
        </a>
      </div>
    </div>
  </div>
@endforeach
<!-- POP-UP GALERI GOOGLE DRIVE (OUR WORK) -->
<div id="drive-modal"
     class="drive-modal-overlay"
     onclick="if(event.target===this) closeDriveModal()">
  <div class="drive-modal-box">
    
    <!-- Header Pop-up -->
    <div class="drive-modal-header">
      <div class="drive-modal-title-wrap">
        <span class="drive-modal-badge">Our Work Gallery</span>
        <h3 id="drive-modal-title">Portfolio</h3>
      </div>

      <div class="drive-modal-actions">
        <a id="drive-external-link"
           href="#"
           target="_blank"
           rel="noopener noreferrer"
           class="drive-btn-open">
          Buka di Drive ↗
        </a>
        <button type="button"
                onclick="closeDriveModal()"
                class="drive-btn-close"
                aria-label="Tutup Pop-up">
          ×
        </button>
      </div>
    </div>

    <!-- Body / Iframe Preview -->
    <div class="drive-modal-body">
      <div id="drive-loading" class="drive-loading">
        <div class="drive-spinner"></div>
        <span>Memuat galeri foto...</span>
      </div>
      <iframe id="drive-iframe"
              src=""
              title="Galeri Google Drive"
              loading="lazy"></iframe>
    </div>

  </div>
</div>
<!-- POP-UP PREVIEW SATU FOTO (LIGHTBOX) -->
<div id="drive-lightbox"
     class="drive-lightbox"
     role="dialog"
     aria-modal="true"
     aria-label="Preview Foto"
     onclick="if(event.target===this) closePhotoLightbox()">
  <button type="button"
          class="drive-lightbox-close"
          onclick="closePhotoLightbox()"
          aria-label="Tutup Preview Foto">×</button>
  <div class="drive-lightbox-box">
    <img id="drive-lightbox-img" class="drive-lightbox-img" src="" alt="">
    <div id="drive-lightbox-caption" class="drive-lightbox-caption"></div>
  </div>
</div>
<script>
  // --- 1. INDIKATOR SCROLL SLIDER (ITS YOUR TIME) ---
  function pasangIndikator(sliderId, thumbId, trackId) {
    const slider = document.getElementById(sliderId);
    const thumb  = document.getElementById(thumbId);
    const track  = document.getElementById(trackId);
    if (!slider || !thumb || !track) return;

    function update() {
      const scrollWidth = slider.scrollWidth;
      const clientWidth = slider.clientWidth;
      const maxScroll   = scrollWidth - clientWidth;
      const trackWidth  = track.clientWidth;

      if (maxScroll <= 0 || trackWidth <= 0) {
        thumb.style.width = '100%';
        thumb.style.transform = 'translateX(0px)';
        return;
      }

      const rasio        = Math.min(1, Math.max(0.15, clientWidth / scrollWidth));
      const thumbWidth   = rasio * trackWidth;
      const maxThumbMove = trackWidth - thumbWidth;
      const progress     = Math.min(1, Math.max(0, slider.scrollLeft / maxScroll));

      thumb.style.width     = thumbWidth + 'px';
      thumb.style.transform = `translateX(${progress * maxThumbMove}px)`;
    }

    slider.addEventListener('scroll', update, { passive: true });
    slider.addEventListener('touchmove', update, { passive: true });
    window.addEventListener('resize', update);
    window.addEventListener('load', update);

    if ('ResizeObserver' in window) {
      const ro = new ResizeObserver(update);
      ro.observe(slider);
      ro.observe(track);
    }

    let isDragging = false;
    function scrubTo(clientX) {
      const rect = track.getBoundingClientRect();
      const usableWidth = rect.width - thumb.offsetWidth;
      if (usableWidth <= 0) return;
      const ratio = Math.min(1, Math.max(0, (clientX - rect.left - thumb.offsetWidth / 2) / usableWidth));
      slider.scrollLeft = ratio * (slider.scrollWidth - slider.clientWidth);
    }

    track.addEventListener('pointerdown', (e) => {
      isDragging = true;
      track.setPointerCapture(e.pointerId);
      scrubTo(e.clientX);
    });
    track.addEventListener('pointermove', (e) => {
      if (isDragging) scrubTo(e.clientX);
    });
    track.addEventListener('pointerup', (e) => {
      isDragging = false;
      if (track.hasPointerCapture(e.pointerId)) {
        track.releasePointerCapture(e.pointerId);
      }
    });

    requestAnimationFrame(update);
  }

  pasangIndikator('sl', 'th', 'sl-track');

  // --- 2. MODAL DETAIL PAKET (SEE MORE) ---
  function openModal(modalID) {
    const modal = document.getElementById(modalID);
    if (!modal) return;
    modal.style.display = 'flex';
    void modal.offsetWidth;
    modal.classList.remove('opacity-0');
    modal.children[0].classList.remove('scale-95');
    modal.children[0].classList.add('scale-100');
  }

  function closeModal(modalID) {
    const modal = document.getElementById(modalID);
    if (!modal) return;
    modal.classList.add('opacity-0');
    modal.children[0].classList.remove('scale-100');
    modal.children[0].classList.add('scale-95');

    setTimeout(() => {
      modal.style.display = 'none';
    }, 300);
  }

  // --- 3. STATE & POP-UP BOOKING ---
  let selectedService = '';
  let selectedDate = '';
  let selectedTime = '';

  function openServiceModal() {
    document.getElementById('service-modal').style.display = 'flex';
  }
  function closeServiceModal() {
    document.getElementById('service-modal').style.display = 'none';
  }
  function selectService(fullText, shortTitle) {
    selectedService = fullText;
    document.getElementById('label-service').textContent = shortTitle;
    closeServiceModal();
  }

  // --- 4. POP-UP KALENDER ---
  let calDate = new Date();

  function openDateModal() {
    renderCalendar();
    document.getElementById('date-modal').style.display = 'flex';
  }
  function closeDateModal() {
    document.getElementById('date-modal').style.display = 'none';
  }
  function changeMonth(step) {
    calDate.setMonth(calDate.getMonth() + step);
    renderCalendar();
  }
  function renderCalendar() {
    const year = calDate.getFullYear();
    const month = calDate.getMonth();
    const namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    document.getElementById('calendar-month-year').textContent = `${namaBulan[month]} ${year}`;

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const container = document.getElementById('calendar-days');
    container.innerHTML = '';

    for (let i = 0; i < firstDay; i++) {
      container.innerHTML += `<div></div>`;
    }

    for (let day = 1; day <= daysInMonth; day++) {
      const current = new Date(year, month, day);
      const isPast = current < today;
      const formatted = current.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
      const shortLabel = current.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

      if (isPast) {
        container.innerHTML += `<span style="padding:6px 0; color:#ccc; cursor:not-allowed;">${day}</span>`;
      } else {
        const isSelected = selectedDate === formatted;
        const bg = isSelected ? '#34503e' : 'transparent';
        const color = isSelected ? '#fff' : '#333';
        const weight = isSelected ? '700' : '500';
        container.innerHTML += `
          <button type="button"
                  onclick="selectDate('${formatted}', '${shortLabel}')"
                  onmouseover="if('${isSelected}'==='false') this.style.background='#e8f0ea'"
                  onmouseout="if('${isSelected}'==='false') this.style.background='transparent'"
                  style="border:none; border-radius:6px; padding:6px 0; background:${bg}; color:${color}; font-weight:${weight}; cursor:pointer;">
            ${day}
          </button>`;
      }
    }
  }
  function selectDate(fullDate, shortLabel) {
    selectedDate = fullDate;
    document.getElementById('label-date').textContent = shortLabel;
    closeDateModal();
  }

  // --- 5. POP-UP JAM ---
  function openTimeModal() {
    document.getElementById('time-modal').style.display = 'flex';
  }
  function closeTimeModal() {
    document.getElementById('time-modal').style.display = 'none';
  }
  function selectTime(time, btnEl) {
    selectedTime = time;
    document.getElementById('label-time').textContent = time;

    document.querySelectorAll('.time-card').forEach(card => {
      delete card.dataset.selected;
      card.style.background = '#ffffff';
      card.style.borderColor = '#e5e7eb';
      card.style.transform = 'translateY(0)';
      card.children[0].style.color = '#284240';
      card.children[1].style.color = '#9ca3af';
    });

    btnEl.dataset.selected = 'true';
    btnEl.style.background = '#34503e';
    btnEl.style.borderColor = '#34503e';
    btnEl.children[0].style.color = '#ffffff';
    btnEl.children[1].style.color = '#c3d1bd';

    closeTimeModal();
  }

  // --- 6. KIRIM KE WHATSAPP ADMIN ---
  function sendToWhatsApp() {
    if (!selectedService || !selectedDate || !selectedTime) {
      alert('Silakan pilih Jasa, Tanggal, dan Jam terlebih dahulu sebelum menekan BOOK NOW.');
      return;
    }

    const adminPhone = '628982931212';
    const message =
      `Halo Admin Ruangkala, saya ingin melakukan booking sesi foto:\n\n` +
      `• *Jasa/Paket:* ${selectedService}\n` +
      `• *Tanggal:* ${selectedDate}\n` +
      `• *Jam:* ${selectedTime}\n\n` +
      `Apakah jadwal tersebut tersedia? Terima kasih.`;

    const waUrl = `https://wa.me/${adminPhone}?text=${encodeURIComponent(message)}`;
    window.open(waUrl, '_blank', 'noopener,noreferrer');
  }
  // ===== POP-UP GOOGLE DRIVE (OUR WORK) =====
  function getDriveEmbedUrl(url) {
    if (!url) return '';

    // Format link folder: https://drive.google.com/drive/folders/FOLDER_ID...
    const folderMatch = url.match(/\/folders\/([a-zA-Z0-9_-]+)/);
    if (folderMatch) {
      return `https://drive.google.com/embeddedfolderview?id=${folderMatch[1]}#grid`;
    }

    // Format link query id: https://drive.google.com/open?id=FOLDER_ID
    const idMatch = url.match(/[?&]id=([a-zA-Z0-9_-]+)/);
    if (idMatch) {
      return `https://drive.google.com/embeddedfolderview?id=${idMatch[1]}#grid`;
    }

    // Format link 1 file: https://drive.google.com/file/d/FILE_ID/view
    const fileMatch = url.match(/\/file\/d\/([a-zA-Z0-9_-]+)/);
    if (fileMatch) {
      return `https://drive.google.com/file/d/${fileMatch[1]}/preview`;
    }

    return url;
  }

  function fitDriveIframe() {
    const modalBody = document.querySelector('.drive-modal-body');
    const iframe = document.getElementById('drive-iframe');
    if (!modalBody || !iframe) return;

    const w = modalBody.clientWidth;
    const h = modalBody.clientHeight;
    if (!w || !h) return;

    // 490px = 2 kolom (HP), 715px = 3 kolom (tablet), 940px = 4 kolom (laptop)
    let baseWidth = 940;
    if (window.innerWidth < 640) {
      baseWidth = 490;
    } else if (window.innerWidth < 980) {
      baseWidth = 715;
    }

    const scale = w / baseWidth;
    iframe.style.width = baseWidth + 'px';
    iframe.style.height = (h / scale) + 'px';
    iframe.style.transform = `scale(${scale})`;
  }

  window.addEventListener('resize', fitDriveIframe);

  function openDriveModal(event, el) {
    event.preventDefault();

    const title = el.getAttribute('data-title') || 'Our Work';
    const rawUrl = el.getAttribute('data-link') || el.getAttribute('href');
    const embedUrl = getDriveEmbedUrl(rawUrl);

    const modal = document.getElementById('drive-modal');
    const titleEl = document.getElementById('drive-modal-title');
    const externalEl = document.getElementById('drive-external-link');
    const iframe = document.getElementById('drive-iframe');
    const loading = document.getElementById('drive-loading');

    titleEl.textContent = title;
    externalEl.href = rawUrl;
    loading.classList.remove('is-hidden');

    iframe.onload = function () {
      loading.classList.add('is-hidden');
      fitDriveIframe();
    };
    iframe.src = embedUrl;

    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(fitDriveIframe);
  }

  function closeDriveModal() {
    const modal = document.getElementById('drive-modal');
    const iframe = document.getElementById('drive-iframe');

    modal.classList.remove('is-open');
    iframe.src = '';
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      const modal = document.getElementById('drive-modal');
      if (modal && modal.classList.contains('is-open')) {
        closeDriveModal();
      }
    }
  });
</script>
</body>
</html>