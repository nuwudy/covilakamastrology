@extends('layouts.app')

@section('title', 'Dr. E. K. Raja Varma — Profile, Academic Honors & Credentials | Covilakam Astrology')
@section('meta_description', 'Official profile and complete credentials of Dr. E. K. Raja Varma (Ph.D. in Astrology, Vidya Vachaspathi Gold Medalist, IVAF Mahakal Jyotish Ratna & Vedic Astrology Excellence Awardee 2026, IVAF Life Member #11009).')

@section('content')
<div class="pt-28 pb-24 bg-[#0d0716] min-h-screen text-amber-100/90 relative overflow-hidden"
     x-data="{
         lightboxOpen: false,
         lightboxImg: '',
         lightboxTitle: '',
         lightboxSubtitle: '',
         openCert(img, title, subtitle) {
             this.lightboxImg = img;
             this.lightboxTitle = title;
             this.lightboxSubtitle = subtitle;
             this.lightboxOpen = true;
             document.body.classList.add('overflow-hidden');
         },
         closeCert() {
             this.lightboxOpen = false;
             document.body.classList.remove('overflow-hidden');
         }
     }"
     @keydown.escape.window="closeCert()">

    <!-- Subtle Sacred Background Accents -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-xs text-amber-300/70 mb-6">
            <a href="{{ route('home') }}" class="hover:text-amber-200 transition-colors">Home</a>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Dr. E. K. Raja Varma — Profile &amp; Credentials</span>
        </nav>

        <!-- ========================================================================= -->
        <!-- HERO PROFILE BANNER                                                       -->
        <!-- ========================================================================= -->
        <section class="rounded-3xl p-6 sm:p-10 bg-gradient-to-br from-[#221035]/95 via-[#2c0f24]/90 to-[#140a22]/95 border-2 border-amber-400/50 shadow-2xl relative overflow-hidden mb-12">
            <div class="absolute -top-16 -right-16 w-64 h-64 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Sacred Invocation Top Row -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-5 mb-7 border-b border-amber-500/25">
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full border border-amber-400/50 bg-amber-500/15">
                    <span class="text-amber-300 text-xs animate-pulse">🕉️</span>
                    <span class="text-xs font-cinzel font-bold text-amber-200 tracking-wide">
                        ॥ ॐ ശ്രീ മൂകാംബികായൈ നമഃ ॥
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                    <span class="px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/40">
                        🎓 Ph.D. (IAMA00344)
                    </span>
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/40">
                        ✓ IVAF Life Member #11009
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Portrait Column -->
                <div class="lg:col-span-4 flex flex-col items-center text-center">
                    <div class="relative">
                        <div class="w-56 h-56 sm:w-64 sm:h-64 rounded-3xl p-2 bg-gradient-to-tr from-amber-600 via-yellow-300 to-amber-500 shadow-2xl gold-glow">
                            <img src="{{ asset('storage/media/images/covilakam-4bcJQK.webp') }}?v={{ time() }}"
                                 alt="Dr. E. K. Raja Varma — Vidya Vachaspathi in Vedic Astrology"
                                 onerror="this.onerror=null; this.src='{{ asset('images/covilakam-hero.webp') }}';"
                                 class="w-full h-full object-cover object-top rounded-2xl border border-amber-200/50">
                        </div>
                        <div class="absolute -bottom-3 inset-x-0 flex justify-center">
                            <span class="px-4 py-1 rounded-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-500 text-[#1a1128] text-[11px] font-black uppercase tracking-wider shadow-xl border border-amber-100">
                                🏅 2026 Gold Medalist &amp; Ph.D.
                            </span>
                        </div>
                    </div>

                    <div class="mt-7 flex items-center justify-center space-x-2 text-xs text-amber-200/80">
                        <span>📍</span>
                        <span>Kerala, India • Worldwide Online Consultations</span>
                    </div>
                </div>

                <!-- Biography & Honors Summary Column -->
                <div class="lg:col-span-8 space-y-4 text-center lg:text-left">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-400 block mb-1">
                            Chief Astrological Preceptor • Covilakam Astrology (കോവിലകം ജ്യോതിഷം)
                        </span>
                        <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-wide leading-tight">
                            Dr. E. K. Raja Varma
                        </h1>
                        <p class="font-cinzel text-sm sm:text-base text-amber-300 font-semibold mt-1">
                            Vidya Vachaspathi in Vedic Astrology &bull; Ph.D. in Astrology (Florida) &bull; Gold Medalist
                        </p>
                    </div>

                    <p class="text-sm text-amber-100/85 leading-relaxed">
                        Under the supreme divine grace of <strong>Goddess Kollur Sri Mookambika Devi</strong>, <strong>Dr. E. K. Raja Varma</strong> is a distinguished Kerala Vedic astrologer, author, researcher, and compassionate astro-counsellor. Blending classical <em>Parashara</em> &amp; <em>Vedanga Jyothisham</em> mathematical precision with empathetic psychological counselling, he has guided thousands of families across India and the global diaspora.
                    </p>

                    <p class="text-sm text-amber-100/80 leading-relaxed">
                        Conferred the <strong>Doctor of Philosophy (Ph.D.) in Astrology</strong> by <em>IAMA Open University, Florida</em> (Cert. ID: <code>IAMA00344</code>), honoured with the <strong>Gold Medal in Vidya Vachaspathi</strong> at <em>Shree Maharshi College of Vedic Astrology, Udaipur</em>, and recipient of both the <strong>Mahakal Jyotish Ratna Award 2026</strong> and <strong>Vedic Astrology Excellence Award 2026</strong> from the <em>International Vedic Astrology Federation (IVAF)</em> at the International Astrology Maha Summit in Indore.
                    </p>

                    <!-- Quick Milestone Pill Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-2">
                        <div class="p-3 rounded-2xl bg-[#160b26]/90 border border-amber-500/30 text-center">
                            <span class="font-cinzel text-lg font-extrabold text-amber-300 block">Ph.D.</span>
                            <span class="text-[10px] text-amber-200/75 uppercase tracking-wider">IAMA Florida (2026)</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-[#160b26]/90 border border-amber-500/30 text-center">
                            <span class="font-cinzel text-lg font-extrabold text-amber-300 block">Gold Medal</span>
                            <span class="text-[10px] text-amber-200/75 uppercase tracking-wider">Vidya Vachaspathi</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-[#160b26]/90 border border-amber-500/30 text-center">
                            <span class="font-cinzel text-lg font-extrabold text-amber-300 block">2x IVAF</span>
                            <span class="text-[10px] text-amber-200/75 uppercase tracking-wider">2026 Summit Awards</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-[#160b26]/90 border border-amber-500/30 text-center">
                            <span class="font-cinzel text-lg font-extrabold text-amber-300 block">#11009</span>
                            <span class="text-[10px] text-amber-200/75 uppercase tracking-wider">IVAF Life Member</span>
                        </div>
                    </div>

                    <!-- Primary Action Buttons -->
                    <div class="pt-3 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                        <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I viewed your official profile and credentials on Covilakam Astrology. I would like to book a consultation.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center space-x-2 px-5 py-3 rounded-xl text-xs sm:text-sm font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-lg hover:shadow-amber-500/30 transition-all transform hover:-translate-y-0.5">
                            <span>💬 Book Consultation on WhatsApp</span>
                        </a>
                        <a href="{{ route('home') }}#dob-calculator"
                           class="inline-flex items-center space-x-2 px-5 py-3 rounded-xl text-xs sm:text-sm font-bold text-amber-200 bg-[#1e1033] border border-amber-400/40 hover:bg-amber-500/20 transition-all">
                            <span>✨ Free Vedic DOB Reading</span>
                        </a>
                        <a href="{{ route('visiting-card') }}"
                           class="inline-flex items-center space-x-2 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold text-amber-200/90 bg-[#160b26] border border-amber-500/25 hover:border-amber-400/50 transition-all">
                            <span>🪪 Digital Visiting Card</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 1: STACKED OFFICIAL CERTIFICATES & AWARDS (LATEST 2026 + ALL)     -->
        <!-- ========================================================================= -->
        <section id="official-certificates" class="mb-16">
            <div class="text-center max-w-3xl mx-auto mb-10 space-y-2.5">
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-bold uppercase tracking-widest">
                    <span>🏆</span>
                    <span>Verified Official Certificates &amp; Honors</span>
                </div>
                <h2 class="font-cinzel text-2xl sm:text-4xl font-extrabold text-white">
                    Official Degrees, Awards &amp; <span class="gold-gradient-text">Accreditations</span>
                </h2>
                <p class="text-xs sm:text-sm text-amber-100/75 leading-relaxed">
                    Every academic degree, national &amp; international award, and professional federation membership conferred upon Dr. E. K. Raja Varma — stacked chronologically with full-resolution verification. Click any certificate to inspect closely.
                </p>
            </div>

            <!-- Stacked Full-Detail Certificate Cards -->
            <div class="space-y-8">

                <!-- 1. NEW: IVAF Mahakal Jyotish Ratna Award 2026 -->
                <article class="card-gold-frame rounded-3xl p-5 sm:p-7 bg-gradient-to-r from-[#221138]/95 via-[#1a0d2d]/95 to-[#140922]/95 border-2 border-amber-400/50 shadow-2xl">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-5">
                            <button type="button"
                                    @click="openCert('{{ asset('images/certificates/mahakal-jyotish-ratna-award-2026.webp') }}', 'Mahakal Jyotish Ratna Award 2026', 'IVAF — International Astrology Maha Summit, Indore (27 November 2026)')"
                                    class="w-full block rounded-2xl overflow-hidden bg-white p-2 border-2 border-amber-400/70 shadow-xl group cursor-zoom-in focus:outline-none">
                                <img src="{{ asset('images/certificates/mahakal-jyotish-ratna-award-2026.webp') }}"
                                     alt="IVAF Mahakal Jyotish Ratna Award 2026 — Dr. E. K. Raja Varma"
                                     class="w-full h-auto object-contain rounded-xl transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                        </div>
                        <div class="lg:col-span-7 space-y-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-gradient-to-r from-amber-400 to-yellow-400 text-[#1a1128] text-[10px] font-black uppercase tracking-wider">
                                    ★ Latest 2026 Honor
                                </span>
                                <span class="px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-[11px] font-bold">
                                    27th November 2026 • Indore, MP
                                </span>
                            </div>
                            <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white">
                                Mahakal Jyotish Ratna Award 2026
                            </h3>
                            <p class="text-xs sm:text-sm font-semibold text-amber-300">
                                International Vedic Astrology Federation (IVAF LLC — USA • India • Australia)
                            </p>
                            <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed">
                                Proudly presented to <strong>Dr. E. K. Raja Varma</strong> in recognition of his valued participation and scholarly contribution to the <strong>International Astrology Maha Summit</strong> held on 27th November 2026 in Indore, Madhya Pradesh — a distinguished gathering of practitioners and scholars of Vedic Astrology.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-3 text-[11px] text-amber-200/75">
                                <span>✍️ Signatories: Dr. Sankarnarayanan Sarma (Patron), Divya Pillai Harish (MD), Dr. Manish Pandey (Associate Director)</span>
                            </div>
                            <div class="pt-2">
                                <button type="button"
                                        @click="openCert('{{ asset('images/certificates/mahakal-jyotish-ratna-award-2026.webp') }}', 'Mahakal Jyotish Ratna Award 2026', 'IVAF — International Astrology Maha Summit, Indore (27 November 2026)')"
                                        class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-amber-200 bg-[#26143f] border border-amber-400/40 hover:bg-amber-500/20 transition-all cursor-pointer">
                                    <span>🔍 Inspect Full Certificate</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 2. NEW: IVAF Vedic Astrology Excellence Award 2026 -->
                <article class="card-gold-frame rounded-3xl p-5 sm:p-7 bg-gradient-to-r from-[#221138]/95 via-[#1a0d2d]/95 to-[#140922]/95 border-2 border-amber-400/50 shadow-2xl">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-5">
                            <button type="button"
                                    @click="openCert('{{ asset('images/certificates/vedic-astrology-excellence-award-2026.webp') }}', 'Vedic Astrology Excellence Award 2026', 'Certificate of Excellence — IVAF International Astrology Maha Summit, Indore (27 November 2026)')"
                                    class="w-full block rounded-2xl overflow-hidden bg-white p-2 border-2 border-amber-400/70 shadow-xl group cursor-zoom-in focus:outline-none">
                                <img src="{{ asset('images/certificates/vedic-astrology-excellence-award-2026.webp') }}"
                                     alt="IVAF Vedic Astrology Excellence Award 2026 Certificate of Excellence — Dr. E. K. Raja Varma"
                                     class="w-full max-h-[380px] object-contain mx-auto rounded-xl transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                        </div>
                        <div class="lg:col-span-7 space-y-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-gradient-to-r from-amber-400 to-yellow-400 text-[#1a1128] text-[10px] font-black uppercase tracking-wider">
                                    ★ Latest 2026 Honor
                                </span>
                                <span class="px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-[11px] font-bold">
                                    Certificate of Excellence • 27 Nov 2026
                                </span>
                            </div>
                            <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white">
                                Vedic Astrology Excellence Award 2026
                            </h3>
                            <p class="text-xs sm:text-sm font-semibold text-amber-300">
                                International Vedic Astrology Federation (IVAF) — The World's Best International Astrology Forum
                            </p>
                            <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed">
                                Official <strong>Certificate of Excellence</strong> conferred upon <strong>Dr. E. K. Raja Varma</strong> at the International Astrology Maha Summit (Indore, 27th November 2026) recognizing excellence in traditional Vedic astrology, ethical consultation, and service to the global astrology fraternity.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-3 text-[11px] text-amber-200/75">
                                <span>🏛️ Offices: Delaware (USA) • Noida NCR (India) • Modbury North (Australia)</span>
                            </div>
                            <div class="pt-2">
                                <button type="button"
                                        @click="openCert('{{ asset('images/certificates/vedic-astrology-excellence-award-2026.webp') }}', 'Vedic Astrology Excellence Award 2026', 'Certificate of Excellence — IVAF International Astrology Maha Summit, Indore (27 November 2026)')"
                                        class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-amber-200 bg-[#26143f] border border-amber-400/40 hover:bg-amber-500/20 transition-all cursor-pointer">
                                    <span>🔍 Inspect Full Certificate</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 3. NEW: IAMA Open University - Florida Ph.D. in Astrology -->
                <article class="card-gold-frame rounded-3xl p-5 sm:p-7 bg-gradient-to-r from-[#221138]/95 via-[#1a0d2d]/95 to-[#140922]/95 border-2 border-amber-400/50 shadow-2xl">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-5">
                            <button type="button"
                                    @click="openCert('{{ asset('images/certificates/iama-phd-astrology-2026.webp') }}', 'Doctor of Philosophy (Ph.D.) in Astrology', 'IAMA Open University, Florida • Certificate ID: IAMA00344 • Issued Oct 01, 2026')"
                                    class="w-full block rounded-2xl overflow-hidden bg-white p-2 border-2 border-amber-400/70 shadow-xl group cursor-zoom-in focus:outline-none">
                                <img src="{{ asset('images/certificates/iama-phd-astrology-2026.webp') }}"
                                     alt="Doctor of Philosophy (Ph.D.) in Astrology — IAMA Open University Florida — E. K. Raja Varma (IAMA00344)"
                                     class="w-full h-auto object-contain rounded-xl transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                        </div>
                        <div class="lg:col-span-7 space-y-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-gradient-to-r from-amber-400 to-yellow-400 text-[#1a1128] text-[10px] font-black uppercase tracking-wider">
                                    🎓 Doctoral Degree
                                </span>
                                <span class="px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-[11px] font-bold">
                                    Cert ID: IAMA00344 • Issued Oct 01, 2026
                                </span>
                            </div>
                            <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white">
                                Doctor of Philosophy (Ph.D.) in Astrology
                            </h3>
                            <p class="text-xs sm:text-sm font-semibold text-amber-300">
                                IAMA Open University — Florida (Indian Astrology &amp; Maharshi Academics)
                            </p>
                            <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed">
                                Officially conferred upon <strong>E. K. Raja Varma</strong> on <strong>September 03, 2026</strong> (Issued October 01, 2026) upon the recommendation of the university's duly authorized academic authorities, with specialization in <strong>Online Astro Counselling</strong> and Vedic synthesis.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-3 text-[11px] text-amber-200/75">
                                <span>✍️ Signatories: Dr. Vikas Chouhan (President) &amp; Dr. Divyanshu Chouhan (Registrar) • International QHE Association</span>
                            </div>
                            <div class="pt-2">
                                <button type="button"
                                        @click="openCert('{{ asset('images/certificates/iama-phd-astrology-2026.webp') }}', 'Doctor of Philosophy (Ph.D.) in Astrology', 'IAMA Open University, Florida • Certificate ID: IAMA00344 • Issued Oct 01, 2026')"
                                        class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-amber-200 bg-[#26143f] border border-amber-400/40 hover:bg-amber-500/20 transition-all cursor-pointer">
                                    <span>🔍 Inspect Full Ph.D. Degree</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 4. IVAF Certificate of Life Time Membership #11009 -->
                <article class="card-gold-frame rounded-3xl p-5 sm:p-7 bg-gradient-to-r from-[#1e1030]/95 via-[#170c26]/95 to-[#12081f]/95 border border-amber-500/40 shadow-xl">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-5">
                            <button type="button"
                                    @click="openCert('{{ asset('images/ivaf-certificate-11009.jpg') }}', 'IVAF Certificate of Life Time Membership', 'International Vedic Astrology Federation — Membership No. 11009')"
                                    class="w-full block rounded-2xl overflow-hidden bg-white p-2 border border-amber-400/60 shadow-lg group cursor-zoom-in focus:outline-none">
                                <img src="{{ asset('images/ivaf-certificate-11009.jpg') }}"
                                     alt="IVAF Certificate of Life Time Membership #11009 — Dr. E. K. Raja Varma"
                                     class="w-full h-auto object-contain rounded-xl transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                        </div>
                        <div class="lg:col-span-7 space-y-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-[11px] font-bold">
                                    ✓ Life Time Member #11009
                                </span>
                                <span class="px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-[11px] font-semibold">
                                    OYMIVAF | LTMIVAF | AMIVAF | PMIVAF | PTMIVAF
                                </span>
                            </div>
                            <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white">
                                Certificate of Life Time Membership — IVAF
                            </h3>
                            <p class="text-xs sm:text-sm font-semibold text-amber-300">
                                International Vedic Astrology Federation / Indian Vedic Astrology Federation (USA • India • Australia)
                            </p>
                            <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed">
                                Honored with official <strong>Life Time Membership (No. 11009)</strong> under <em>OLAPP (Oath to Learn Astrology through Psychoanalysis Process)</em> in recognition of ethical practice, client confidentiality, and lifelong commitment to Vedic Astrology.
                            </p>
                            <div class="pt-2">
                                <button type="button"
                                        @click="openCert('{{ asset('images/ivaf-certificate-11009.jpg') }}', 'IVAF Certificate of Life Time Membership', 'International Vedic Astrology Federation — Membership No. 11009')"
                                        class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-amber-200 bg-[#26143f] border border-amber-400/40 hover:bg-amber-500/20 transition-all cursor-pointer">
                                    <span>🔍 Inspect Full Certificate</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 5 & 6. Convocation Record & Vidya Vachaspathi Gold Medal Merit (2-Column Stack) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Convocation Record -->
                    <article class="card-gold-frame rounded-3xl p-5 bg-gradient-to-b from-[#1e1030]/95 to-[#12081f]/95 border border-amber-500/40 shadow-xl flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between pb-2.5 border-b border-amber-500/20">
                                <span class="font-cinzel text-sm font-bold text-amber-200">📜 Convocation Record &amp; Honor</span>
                                <span class="text-[10px] font-bold text-amber-300 bg-amber-400/15 px-2.5 py-0.5 rounded-full border border-amber-400/30">27 Sep 2026</span>
                            </div>
                            <button type="button"
                                    @click="openCert('{{ asset('images/convocation-record-1.webp') }}', 'Academic Honor & Convocation Record', '27th September 2026 — Vidya Vachaspathi Distinction & University Recognition')"
                                    class="w-full h-56 rounded-2xl bg-[#0b0412] p-2 border border-amber-500/25 flex items-center justify-center overflow-hidden group cursor-zoom-in">
                                <img src="{{ asset('storage/media/images/screenshot-2026-10-22-084835-yzdRy8.webp') }}"
                                     alt="Academic Honor & Convocation Record — Dr. E. K. Raja Varma"
                                     onerror="this.onerror=null; this.src='{{ asset('images/convocation-record-1.webp') }}';"
                                     class="max-h-full max-w-full object-contain rounded-lg transition-transform duration-300 group-hover:scale-105">
                            </button>
                            <h3 class="font-cinzel text-lg font-bold text-white">Convocation Felicitation Credential</h3>
                            <p class="text-xs text-amber-100/75 leading-relaxed">
                                Official convocation felicitation credential confirming Vidya Vachaspathi distinction and university academic recognition held on 27th September 2026.
                            </p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-amber-500/20">
                            <button type="button"
                                    @click="openCert('{{ asset('images/convocation-record-1.webp') }}', 'Academic Honor & Convocation Record', '27th September 2026 — Vidya Vachaspathi Distinction & University Recognition')"
                                    class="text-xs font-bold text-amber-300 hover:text-amber-100 transition-colors cursor-pointer">
                                🔍 View Full Record ↗
                            </button>
                        </div>
                    </article>

                    <!-- Vidya Vachaspathi Gold Medal Merit -->
                    <article class="card-gold-frame rounded-3xl p-5 bg-gradient-to-b from-[#1e1030]/95 to-[#12081f]/95 border border-amber-500/40 shadow-xl flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between pb-2.5 border-b border-amber-500/20">
                                <span class="font-cinzel text-sm font-bold text-amber-200">🥇 Vidya Vachaspathi Merit</span>
                                <span class="text-[10px] font-bold text-amber-300 bg-amber-400/15 px-2.5 py-0.5 rounded-full border border-amber-400/30">Gold Medalist</span>
                            </div>
                            <button type="button"
                                    @click="openCert('{{ asset('images/convocation-record-2.webp') }}', 'Vidya Vachaspathi Examination Gold Medal Merit', 'Shree Maharshi College of Vedic Astrology, Udaipur, Rajasthan')"
                                    class="w-full h-56 rounded-2xl bg-[#0b0412] p-2 border border-amber-500/25 flex items-center justify-center overflow-hidden group cursor-zoom-in">
                                <img src="{{ asset('storage/media/images/vidya-vachaspathi-examination-gm9NIB.webp') }}"
                                     alt="Vidya Vachaspathi Examination Gold Medal Merit — Dr. E. K. Raja Varma"
                                     onerror="this.onerror=null; this.src='{{ asset('images/convocation-record-2.webp') }}';"
                                     class="max-h-full max-w-full object-contain rounded-lg transition-transform duration-300 group-hover:scale-105">
                            </button>
                            <h3 class="font-cinzel text-lg font-bold text-white">Vidya Vachaspathi Gold Medalist</h3>
                            <p class="text-xs text-amber-100/75 leading-relaxed">
                                Awarded the prestigious <strong>Gold Medal</strong> in the Vidya Vachaspathi examination at <em>Shree Maharshi College of Vedic Astrology, Udaipur, Rajasthan</em> for first-rank mastery in classical Vedic Astrology.
                            </p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-amber-500/20">
                            <button type="button"
                                    @click="openCert('{{ asset('images/convocation-record-2.webp') }}', 'Vidya Vachaspathi Examination Gold Medal Merit', 'Shree Maharshi College of Vedic Astrology, Udaipur, Rajasthan')"
                                    class="text-xs font-bold text-amber-300 hover:text-amber-100 transition-colors cursor-pointer">
                                🔍 View Full Record ↗
                            </button>
                        </div>
                    </article>
                </div>

            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 2: COMPLETE STACKED ACADEMIC & TRADITIONAL CREDENTIALS LIST       -->
        <!-- ========================================================================= -->
        <section id="all-credentials" class="mb-16">
            <div class="text-center max-w-3xl mx-auto mb-10 space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-500/10 px-3.5 py-1 rounded-full border border-amber-500/30">
                    Complete Academic &amp; Lineage Stack
                </span>
                <h2 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-white">
                    Qualifications, Titles &amp; Distinctions
                </h2>
            </div>

            <div class="space-y-4">
                @foreach($qualifications as $index => $qual)
                <div class="p-5 sm:p-6 rounded-2xl bg-gradient-to-r from-[#1c0f2e]/90 to-[#140a22]/90 border border-amber-500/30 hover:border-amber-400/60 transition-all shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start space-x-4">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-amber-600 via-amber-400 to-yellow-300 p-0.5 shrink-0">
                            <div class="w-full h-full rounded-[14px] bg-[#1a0d2b] flex items-center justify-center font-cinzel font-extrabold text-amber-300 text-sm">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>
                        </div>
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-cinzel text-base sm:text-lg font-bold text-white">
                                    {{ $qual->title }}
                                </h3>
                                @if($qual->badge_text)
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-400/15 border border-amber-400/35 text-amber-300 text-[10px] font-bold uppercase tracking-wider">
                                    {{ $qual->badge_text }}
                                </span>
                                @endif
                            </div>
                            <p class="text-xs font-semibold text-amber-300/90">
                                {{ $qual->institution }}
                                @if($qual->year)
                                    <span class="text-amber-200/60 font-normal"> &bull; {{ $qual->year }}</span>
                                @endif
                            </p>
                            @if($qual->highlights)
                            <p class="text-xs text-amber-100/75 leading-relaxed">
                                {{ $qual->highlights }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 3: AUTHORED BOOKS & LITERARY CONTRIBUTIONS                        -->
        <!-- ========================================================================= -->
        @if($books->count() > 0)
        <section id="authored-books" class="mb-16">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Published Literary Works (രചനകൾ)</span>
                    <h2 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-white mt-1">
                        Books Authored by Dr. E. K. Raja Varma
                    </h2>
                </div>
                <a href="{{ route('shop.index') }}" class="text-xs font-bold text-amber-300 hover:text-amber-200 transition-colors">
                    Explore Vedic Bookstore →
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($books as $book)
                <div class="p-4 rounded-2xl bg-[#190d29] border border-amber-500/25 hover:border-amber-400/60 transition-all flex flex-col justify-between">
                    <div>
                        @if($book->cover_image)
                        <div class="aspect-[3/4] rounded-xl overflow-hidden bg-[#0e0618] mb-3 border border-amber-500/20">
                            <img src="{{ str_starts_with($book->cover_image, 'http') ? $book->cover_image : asset($book->cover_image) }}"
                                 alt="{{ $book->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        @endif
                        <h3 class="font-cinzel text-sm font-bold text-amber-200 leading-snug">{{ $book->title }}</h3>
                        @if($book->subtitle)
                        <p class="text-[11px] text-amber-100/65 mt-1 line-clamp-2">{{ $book->subtitle }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- ========================================================================= -->
        <!-- BOTTOM DIRECT CONSULTATION CTA                                            -->
        <!-- ========================================================================= -->
        <section class="rounded-3xl p-6 sm:p-10 bg-gradient-to-r from-amber-950/50 via-[#221036] to-purple-950/50 border-2 border-amber-400/40 shadow-2xl text-center">
            <h2 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-white mb-2">
                Seek Personal Guidance from Dr. E. K. Raja Varma
            </h2>
            <p class="text-xs sm:text-sm text-amber-100/80 max-w-2xl mx-auto mb-6 leading-relaxed">
                Available for 1-on-1 phone and WhatsApp astrological consultations, Jathakam analysis, marriage matching (Porutham), Muhoortham fixing, and gemstone recommendations worldwide.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma, I would like to book a personal astrological consultation.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="px-6 py-3.5 rounded-xl font-bold text-xs sm:text-sm text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-xl transition-all">
                    💬 WhatsApp +91 7907052160
                </a>
                <a href="tel:+919447327450"
                   class="px-6 py-3.5 rounded-xl font-bold text-xs sm:text-sm text-amber-200 bg-[#1a0d2b] border border-amber-400/40 hover:bg-amber-500/20 transition-all">
                    📞 Direct Call / GPay: 094473 27450
                </a>
                <a href="{{ route('policies.contact') }}"
                   class="px-5 py-3.5 rounded-xl font-semibold text-xs sm:text-sm text-amber-200/90 border border-amber-500/30 hover:border-amber-400/60 transition-all">
                    📍 Contact &amp; Inquiry Form
                </a>
            </div>
        </section>

    </div>

    <!-- ========================================================================= -->
    <!-- INTERACTIVE CERTIFICATE LIGHTBOX MODAL                                    -->
    <!-- ========================================================================= -->
    <div x-show="lightboxOpen"
         x-cloak
         x-transition.opacity
         @click.self="closeCert()"
         class="fixed inset-0 z-[100] bg-black/90 backdrop-blur-md flex items-center justify-center p-4 sm:p-8">
        <div class="relative max-w-5xl w-full bg-[#160b26] border-2 border-amber-400/60 rounded-3xl p-4 sm:p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4 pb-3 mb-4 border-b border-amber-500/25">
                <div>
                    <h3 class="font-cinzel text-base sm:text-xl font-bold text-amber-300" x-text="lightboxTitle"></h3>
                    <p class="text-xs text-amber-100/75" x-text="lightboxSubtitle"></p>
                </div>
                <button type="button"
                        @click="closeCert()"
                        class="px-3 py-1.5 rounded-xl bg-amber-500/20 text-amber-200 hover:bg-amber-400 hover:text-[#1a1128] font-bold text-xs transition-colors cursor-pointer shrink-0">
                    ✕ Close
                </button>
            </div>
            <div class="max-h-[75vh] overflow-auto flex items-center justify-center bg-white rounded-2xl p-2">
                <img :src="lightboxImg" :alt="lightboxTitle" class="max-h-[72vh] w-auto object-contain rounded-xl">
            </div>
        </div>
    </div>
</div>
@endsection
