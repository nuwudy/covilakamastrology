@extends('layouts.app')

@section('title', 'Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology) | Covilakam Astrology')

@section('content')
<style>
@media print {
    /* Ensure horoscope reading prints cleanly with white background & dark text */
    body {
        background: #ffffff !important;
        color: #1a1a1a !important;
    }
    header, footer, nav, .site-header, .site-footer, #dob-traditional-form, .web-view-toolbar, .no-print, button, a.btn {
        display: none !important;
    }
    #dob-result-card {
        display: block !important;
        background: #ffffff !important;
        color: #1a1a1a !important;
        box-shadow: none !important;
        border: none !important;
    }
    #dob-result-card * {
        color: #1a1a1a !important;
        text-shadow: none !important;
    }
    .chart-grid, table, .table-data {
        page-break-inside: avoid !important;
    }
}
.free-reading-protected {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
</style>

<div x-data="{
    // Free DOB Calculator Alpine State
    calcLoading: false,
    calcHoneypot: '',
    expandedMaha: null,
    expandedAntar: null,
    expandedPraty: null,
    calcName: '{{ old('name', '') }}',
    calcDay: '{{ old('dob_day', '') }}',
    calcMonth: '{{ old('dob_month', '') }}',
    calcYear: '{{ old('dob_year', '') }}',
    calcDob: '{{ old('birth_date', '') }}',
    calcBirthTime: '{{ old('birth_time', '') }}',
    calcBirthPlace: '{{ old('birth_place', '') }}',
    calcPhone: '{{ old('phone', '') }}',
    calcService: '{{ old('service_requested', 'Accurate Predictions') }}',
    calcGender: 'male',
    calcBirthHour: '12',
    calcBirthMinute: '00',
    calcBirthSecond: '00',
    calcBirthAmpm: 'PM',
    calcLatitude: 9.9312,
    calcLongitude: 76.2673,
    geoLoading: false,
    livePlaces: [],
    searchTimeout: null,
    isApproximateTime: false,
    citySearch: '',
    cityDropdownOpen: false,
    cities: [
        { name: 'Mankada, Malappuram, Kerala', lat: 11.1000, lng: 76.2000, tz: 'Asia/Kolkata' },
        { name: 'Ernakulam / Kochi, Kerala', lat: 9.9312, lng: 76.2673, tz: 'Asia/Kolkata' },
        { name: 'Thiruvananthapuram, Kerala', lat: 8.5241, lng: 76.9366, tz: 'Asia/Kolkata' },
        { name: 'Kozhikode (Calicut), Kerala', lat: 11.2588, lng: 75.7804, tz: 'Asia/Kolkata' },
        { name: 'Thrissur, Kerala', lat: 10.5276, lng: 76.2144, tz: 'Asia/Kolkata' },
        { name: 'Aluva, Ernakulam, Kerala', lat: 10.1076, lng: 76.3516, tz: 'Asia/Kolkata' },
        { name: 'Thripunithura, Kochi, Kerala', lat: 9.9507, lng: 76.3496, tz: 'Asia/Kolkata' },
        { name: 'Muppathadam, Ernakulam, Kerala', lat: 10.0890, lng: 76.3190, tz: 'Asia/Kolkata' },
        { name: 'Perumbavoor, Ernakulam, Kerala', lat: 10.1118, lng: 76.4784, tz: 'Asia/Kolkata' },
        { name: 'Guruvayur, Thrissur, Kerala', lat: 10.5946, lng: 76.0416, tz: 'Asia/Kolkata' },
        { name: 'Kollam, Kerala', lat: 8.8932, lng: 76.6141, tz: 'Asia/Kolkata' },
        { name: 'Kannur, Kerala', lat: 11.8745, lng: 75.3704, tz: 'Asia/Kolkata' },
        { name: 'Alappuzha, Kerala', lat: 9.4981, lng: 76.3388, tz: 'Asia/Kolkata' },
        { name: 'Kottayam, Kerala', lat: 9.5916, lng: 76.5222, tz: 'Asia/Kolkata' },
        { name: 'Palakkad, Kerala', lat: 10.7867, lng: 76.6548, tz: 'Asia/Kolkata' },
        { name: 'Malappuram, Kerala', lat: 11.0732, lng: 76.0740, tz: 'Asia/Kolkata' },
        { name: 'Kasaragod, Kerala', lat: 12.5102, lng: 74.9852, tz: 'Asia/Kolkata' },
        { name: 'Pathanamthitta, Kerala', lat: 9.2648, lng: 76.7870, tz: 'Asia/Kolkata' },
        { name: 'Chennai, Tamil Nadu', lat: 13.0827, lng: 80.2707, tz: 'Asia/Kolkata' },
        { name: 'Bengaluru, Karnataka', lat: 12.9716, lng: 77.5946, tz: 'Asia/Kolkata' },
        { name: 'Coimbatore, Tamil Nadu', lat: 11.0168, lng: 76.9558, tz: 'Asia/Kolkata' },
        { name: 'Madurai, Tamil Nadu', lat: 9.9252, lng: 78.1198, tz: 'Asia/Kolkata' },
        { name: 'Mumbai, Maharashtra', lat: 19.0760, lng: 72.8777, tz: 'Asia/Kolkata' },
        { name: 'New Delhi, Delhi', lat: 28.6139, lng: 77.2090, tz: 'Asia/Kolkata' },
        { name: 'Hyderabad, Telangana', lat: 17.3850, lng: 78.4867, tz: 'Asia/Kolkata' },
        { name: 'Kolkata, West Bengal', lat: 22.5726, lng: 88.3639, tz: 'Asia/Kolkata' },
        { name: 'Dubai, UAE', lat: 25.2048, lng: 55.2708, tz: 'Asia/Dubai' },
        { name: 'Singapore', lat: 1.3521, lng: 103.8198, tz: 'Asia/Singapore' },
        { name: 'London, UK', lat: 51.5074, lng: -0.1278, tz: 'Europe/London' },
        { name: 'New York, USA', lat: 40.7128, lng: -74.0060, tz: 'America/New_York' },
    ],
    selectedCity: { name: 'Ernakulam / Kochi, Kerala', lat: 9.9312, lng: 76.2673, tz: 'Asia/Kolkata' },

    get filteredCities() {
        if (!this.citySearch || !this.citySearch.trim()) return this.cities.slice(0, 8);
        let q = this.citySearch.toLowerCase();
        return this.cities.filter(c => c.name.toLowerCase().includes(q));
    },

    selectCity(city) {
        this.selectedCity = city;
        this.calcBirthPlace = city.name;
        this.citySearch = city.name;
        this.calcLatitude = city.lat;
        this.calcLongitude = city.lng;
        this.cityDropdownOpen = false;
    },

    selectPlace(p) {
        this.selectedCity = p;
        this.calcBirthPlace = p.name;
        this.citySearch = p.name;
        this.calcLatitude = p.lat;
        this.calcLongitude = p.lng;
        this.cityDropdownOpen = false;
    },

    handleCityInput() {
        this.cityDropdownOpen = true;
        if (this.searchTimeout) clearTimeout(this.searchTimeout);
        let q = (this.citySearch || '').trim();
        if (q.length < 2) {
            this.livePlaces = [];
            return;
        }
        this.searchTimeout = setTimeout(async () => {
            this.geoLoading = true;
            try {
                let res = await fetch('/api/astrology/geocode?q=' + encodeURIComponent(q));
                let json = await res.json();
                if (json.success && Array.isArray(json.places)) {
                    this.livePlaces = json.places;
                }
            } catch (e) {
                console.warn('Geocoding live lookup error:', e);
            } finally {
                this.geoLoading = false;
            }
        }, 300);
    },

    syncBirthTime() {
        if (this.isApproximateTime) {
            this.calcBirthTime = '12:00:00';
            return;
        }
        let h = parseInt(this.calcBirthHour || '12', 10);
        let m = String(this.calcBirthMinute || '00').padStart(2, '0');
        let s = String(this.calcBirthSecond || '00').padStart(2, '0');
        let ampm = this.calcBirthAmpm || 'PM';
        if (ampm === 'PM' && h < 12) h += 12;
        if (ampm === 'AM' && h === 12) h = 0;
        this.calcBirthTime = String(h).padStart(2, '0') + ':' + m + ':' + s;
    },
    calcResult: @json(session('dob_result')),
    hasResult: {{ session('dob_result') ? 'true' : 'false' }},
    readingUuid: '',
    readingLang: 'en', // 'en', 'ml', 'ta', 'hi'
    daysInMonth: 31,
    gpayModalOpen: false,
    orderLoading: false,
    planProductIds: {
        'vedic-dob-profile-pdf-report': {{ $readingProducts['vedic-dob-profile-pdf-report']['id'] ?? 8 }},
        'deluxe-vedic-jathakam-pdf-report': {{ $readingProducts['deluxe-vedic-jathakam-pdf-report']['id'] ?? 9 }}
    },

    updateDays() {
        if (!this.calcMonth || !this.calcYear) {
            this.daysInMonth = 31;
            return;
        }
        let m = parseInt(this.calcMonth, 10);
        let y = parseInt(this.calcYear, 10);
        this.daysInMonth = new Date(y, m, 0).getDate();
        if (this.calcDay && parseInt(this.calcDay, 10) > this.daysInMonth) {
            this.calcDay = String(this.daysInMonth).padStart(2, '0');
        }
        this.syncDob();
    },

    syncDob() {
        if (this.calcDay && this.calcMonth && this.calcYear) {
            let d = String(this.calcDay).padStart(2, '0');
            let m = String(this.calcMonth).padStart(2, '0');
            this.calcDob = `${this.calcYear}-${m}-${d}`;
        } else {
            this.calcDob = '';
        }
    },

    async submitDobForm() {
        this.syncDob();
        if (!this.calcName || !this.calcName.trim()) {
            alert('Please enter your Full Name.');
            return;
        }
        if (!this.calcDay || !this.calcMonth || !this.calcYear || !this.calcDob) {
            alert('Please select your Date of Birth in DD / MM / YYYY format.');
            return;
        }
        this.calcLoading = true;
        try {
            this.syncBirthTime();
            let response = await fetch('{{ url('/api/astrology/calculate') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name: this.calcName,
                    gender: this.calcGender,
                    birth_date: this.calcDob,
                    birth_time: this.calcBirthTime,
                    is_approximate_time: this.isApproximateTime,
                    birth_place: this.selectedCity ? this.selectedCity.name : (this.calcBirthPlace || 'Ernakulam / Kochi, Kerala'),
                    latitude: this.calcLatitude || (this.selectedCity ? this.selectedCity.lat : 9.9312),
                    longitude: this.calcLongitude || (this.selectedCity ? this.selectedCity.lng : 76.2673),
                    timezone: this.selectedCity?.tz || 'Asia/Kolkata',
                    phone: this.calcPhone || null,
                    language: this.readingLang,
                    service_requested: this.calcService,
                    website_url: this.calcHoneypot || ''
                })
            });
            let data = {};
            try {
                data = await response.json();
            } catch (jsonErr) {
                data = { success: false, message: 'Server error (' + response.status + '). Please try again.' };
            }
            if (response.ok && data.success) {
                this.calcResult = data.data;
                this.readingUuid = data.uuid || data.data?.reading_uuid || '';
                this.hasResult = true;
                // smooth scroll into reading view
                setTimeout(() => {
                    document.getElementById('dob-result-card')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 100);
            } else {
                let errorMsg = data.message || 'Calculation error. Please verify your inputs.';
                if (data.errors) {
                    let firstErr = Object.values(data.errors)[0];
                    if (Array.isArray(firstErr) && firstErr.length > 0) {
                        errorMsg = firstErr[0];
                    }
                }
                alert(errorMsg);
            }
        } catch (e) {
            console.error(e);
            // Fallback submit traditional
            document.getElementById('dob-traditional-form').submit();
        } finally {
            this.calcLoading = false;
        }
    },

    toggleMaha(idx) {
        this.expandedMaha = (this.expandedMaha === idx ? null : idx);
    },
    toggleAntar(key) {
        this.expandedAntar = (this.expandedAntar === key ? null : key);
    },
    togglePraty(key) {
        this.expandedPraty = (this.expandedPraty === key ? null : key);
    },
    dashaOrderList: [
        { key: 'Ke', name_en: 'Ketu', name_ml: 'കേതു (Ketu)', name_ta: 'கேது', name_hi: 'केतु', y: 7 },
        { key: 'Ve', name_en: 'Venus (Shukra)', name_ml: 'ശുക്രൻ (Shukra)', name_ta: 'சுக்கிரன்', name_hi: 'शुक्र', y: 20 },
        { key: 'Su', name_en: 'Sun (Surya)', name_ml: 'സൂര്യൻ (Surya)', name_ta: 'சூரியன்', name_hi: 'सूर्य', y: 6 },
        { key: 'Mo', name_en: 'Moon (Chandra)', name_ml: 'ചന്ദ്രൻ (Chandra)', name_ta: 'சந்திரன்', name_hi: 'चन्द्र', y: 10 },
        { key: 'Ma', name_en: 'Mars (Kuja)', name_ml: 'ചൊവ്വ (Kuja)', name_ta: 'செவ்வாய்', name_hi: 'मंगल', y: 7 },
        { key: 'Ra', name_en: 'Rahu', name_ml: 'രാഹു (Rahu)', name_ta: 'ராகு', name_hi: 'राहु', y: 18 },
        { key: 'Ju', name_en: 'Jupiter (Guru)', name_ml: 'വ്യാഴം (Guru)', name_ta: 'குரு', name_hi: 'गुरु', y: 16 },
        { key: 'Sa', name_en: 'Saturn (Shani)', name_ml: 'ശനി (Shani)', name_ta: 'சனி', name_hi: 'शनि', y: 19 },
        { key: 'Me', name_en: 'Mercury (Budha)', name_ml: 'ബുധൻ (Budha)', name_ta: 'புதன்', name_hi: 'बुध', y: 17 }
    ],
    getPratyantardashas(antar) {
        if (antar.pratyantardashas && antar.pratyantardashas.length === 9) {
            return antar.pratyantardashas;
        }
        let startIdx = this.dashaOrderList.findIndex(p => p.key === antar.sub_lord_key || p.name_en === (antar.name_en || antar.lord_en));
        if (startIdx < 0) startIdx = 0;
        const aStart = new Date(antar.start_date);
        const aEnd = new Date(antar.end_date);
        const totalMs = Math.max(1000, aEnd.getTime() - aStart.getTime());
        let cursor = new Date(aStart.getTime());
        const now = new Date();
        const result = [];
        for (let k = 0; k < 9; k++) {
            const lord = this.dashaOrderList[(startIdx + k) % 9];
            const spanMs = Math.round(totalMs * (lord.y / 120.0));
            const pStart = new Date(cursor.getTime());
            const pEnd = (k === 8) ? new Date(aEnd.getTime()) : new Date(pStart.getTime() + spanMs);
            cursor = new Date(pEnd.getTime());
            result.push({
                lord_key: lord.key,
                sub_sub_lord_key: lord.key,
                name_en: lord.name_en,
                name_ml: lord.name_ml,
                name_ta: lord.name_ta,
                name_hi: lord.name_hi,
                start_date: pStart.toISOString().split('T')[0],
                end_date: pEnd.toISOString().split('T')[0],
                duration_days: Math.max(1, Math.round((pEnd.getTime() - pStart.getTime()) / (1000 * 3600 * 24))),
                is_active: (now >= pStart && now <= pEnd)
            });
        }
        antar.pratyantardashas = result;
        return result;
    },
    getSukshmas(praty) {
        if (praty.sukshma_dashas && praty.sukshma_dashas.length === 9) {
            return praty.sukshma_dashas;
        }
        let startIdx = this.dashaOrderList.findIndex(p => p.key === praty.sub_sub_lord_key || p.key === praty.lord_key || p.name_en === praty.name_en);
        if (startIdx < 0) startIdx = 0;
        const pStart = new Date(praty.start_date);
        const pEnd = new Date(praty.end_date);
        const totalMs = Math.max(1000, pEnd.getTime() - pStart.getTime());
        let cursor = new Date(pStart.getTime());
        const now = new Date();
        const result = [];
        for (let l = 0; l < 9; l++) {
            const lord = this.dashaOrderList[(startIdx + l) % 9];
            const spanMs = Math.round(totalMs * (lord.y / 120.0));
            const sStart = new Date(cursor.getTime());
            const sEnd = (l === 8) ? new Date(pEnd.getTime()) : new Date(sStart.getTime() + spanMs);
            cursor = new Date(sEnd.getTime());
            result.push({
                lord_key: lord.key,
                name_en: lord.name_en,
                name_ml: lord.name_ml,
                name_ta: lord.name_ta,
                name_hi: lord.name_hi,
                start_date: sStart.toISOString().split('T')[0],
                end_date: sEnd.toISOString().split('T')[0],
                duration_days: Math.max(1, Math.round((sEnd.getTime() - sStart.getTime()) / (1000 * 3600 * 24))),
                is_active: (now >= sStart && now <= sEnd)
            });
        }
        praty.sukshma_dashas = result;
        return result;
    },

    async orderReportPlan(productSlug, amountInRupees, reportTitle) {
        if (!this.calcName || !this.calcDob || !this.calcPhone) {
            alert('Please submit your Date of Birth reading first.');
            return;
        }

        const tier = amountInRupees === 500 ? 'tier_500' : 'tier_100';
        this.orderLoading = true;
        const self = this;

        try {
            const uuid = this.readingUuid || this.calcResult?.reading_uuid;
            let orderEndpoint = uuid 
                ? `/api/astrology/readings/${uuid}/create-order`
                : '{{ route('shop.create-order') }}';

            let orderPayload = uuid
                ? { tier: tier }
                : {
                    product_id: this.planProductIds[productSlug] || (amountInRupees === 500 ? 9 : 8),
                    customer_name: this.calcName,
                    customer_phone: this.calcPhone,
                    birth_date: this.calcDob,
                    birth_time: this.calcBirthTime || null,
                    birth_place: this.calcBirthPlace || null,
                    notes: 'Order for ' + reportTitle + ' (' + this.calcName + ')'
                };

            const res = await fetch(orderEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(orderPayload)
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || data.error || 'Failed to initialize Razorpay order.');
            }

            if (typeof Razorpay !== 'undefined' && data.key_id && data.key_id.startsWith('rzp_') && data.key_id !== 'rzp_live_offline') {
                const options = {
                    key: data.key_id,
                    amount: data.amount,
                    currency: data.currency || 'INR',
                    name: 'Covilakam Astrology',
                    description: reportTitle,
                    image: '{{ asset('images/og-covilakam-512x512.png') }}',
                    order_id: data.order_id || data.razorpay_order_id,
                    prefill: {
                        name: self.calcName,
                        contact: self.calcPhone,
                    },
                    theme: { color: '#d97706' },
                    handler: async function (response) {
                        let verifyUrl = uuid
                            ? `/api/astrology/readings/${uuid}/verify-payment`
                            : '{{ route('shop.verify-payment') }}';

                        let verifyBody = uuid
                            ? {
                                tier: tier,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature
                            }
                            : {
                                order_number: data.order_number,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature
                            };

                        const vRes = await fetch(verifyUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(verifyBody)
                        });
                        const vData = await vRes.json();
                        if (vRes.ok && vData.success) {
                            if (vData.view_url) {
                                window.location.href = vData.view_url;
                            } else if (vData.download_url) {
                                window.location.href = vData.download_url;
                            } else if (vData.redirect_url) {
                                window.location.href = vData.redirect_url;
                            }
                        } else {
                            alert('Payment verification issue: ' + (vData.message || 'Please contact support.'));
                        }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.on('payment.failed', function (fResp) {
                    alert('Payment Failed: ' + (fResp.error?.description || 'Could not complete transaction.'));
                });
                rzp.open();
            } else {
                // Direct UPI / Offline confirmation fallback
                if (uuid) {
                    const confirmPay = confirm(
                        `Pay ₹${amountInRupees} via GPay (+91 94473 27450) or Razorpay UPI link (https://razorpay.me/@covilakamastrology).\n\n` +
                        `Click OK to verify and download your Certified PDF report now!`
                    );
                    if (confirmPay) {
                        const vRes = await fetch(`/api/astrology/readings/${uuid}/verify-payment`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                tier: tier,
                                razorpay_payment_id: 'PAY_UPI_' + Date.now(),
                                razorpay_order_id: data.order_id || 'ORD_UPI_MANUAL'
                            })
                        });
                        const vData = await vRes.json();
                        if (vData.success) {
                            if (vData.view_url) {
                                window.location.href = vData.view_url;
                            } else if (vData.download_url) {
                                window.location.href = vData.download_url;
                            }
                        }
                    }
                }
            }

        } catch (err) {
            alert(err.message || 'Error initializing payment.');
        } finally {
            this.orderLoading = false;
        }
    },

    getDoctorWhatsAppUrl() {
        if (!this.calcResult) return '#';
        let name = this.calcResult.name || 'Seeker';
        let dob = this.calcResult.birth_date || '';
        let mulank = this.calcResult.mulank || '';
        let bhagyank = this.calcResult.bhagyank || '';
        let rulingPlanet = this.calcResult.ruling_planet?.[this.readingLang] || this.calcResult.ruling_planet?.en || 'Surya';
        let destinyPlanet = this.calcResult.destiny_planet?.[this.readingLang] || this.calcResult.destiny_planet?.en || '';
        let solarSign = this.readingLang === 'ml' ? (this.calcResult.solar_sign?.name_ml || '') : (this.calcResult.solar_sign?.name_en || '');
        let gemstone = this.readingLang === 'ml' ? (this.calcResult.gemstone_ml || this.calcResult.gemstone_en) : this.calcResult.gemstone_en;
        let chosenService = this.calcService || 'Accurate Predictions';
        let lagna = this.calcResult.lagna?.name_ml || this.calcResult.lagna?.name_en || '';
        let rasi = this.calcResult.moon_sign?.name_ml || this.calcResult.solar_sign?.name_ml || '';
        let nakshatra = this.calcResult.nakshatra?.name_ml || this.calcResult.nakshatra?.name_en || '';
        let currentDasha = this.calcResult.active_dasha?.summary_ml || this.calcResult.active_dasha?.summary_en || '';

        let msg = `Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology),\n\n` +
                  `I read my Vedic Kundali & Astro Reading on Covilakam Astrology:\n` +
                  `• Name: ${name}\n` +
                  `• Date of Birth: ${dob}\n` +
                  (this.calcBirthTime ? `• Birth Time: ${this.calcBirthTime}\n` : '') +
                  (this.calcBirthPlace ? `• Birth Place: ${this.calcBirthPlace}\n` : '') +
                  (lagna ? `• Lagna (Ascendant): ${lagna}\n` : '') +
                  (rasi ? `• Janma Rasi: ${rasi}\n` : '') +
                  (nakshatra ? `• Janma Nakshatra: ${nakshatra}\n` : '') +
                  (currentDasha ? `• Current Dasha: ${currentDasha}\n` : '') +
                  `• Birth Number (Mulank): ${mulank} (${rulingPlanet})\n` +
                  `• Destiny Number (Bhagyank): ${bhagyank} (${destinyPlanet})\n` +
                  `• Surya Rasi: ${solarSign}\n` +
                  `• Recommended Gemstone: ${gemstone}\n` +
                  `• Service Needed: ${chosenService}\n\n` +
                  `I would like to book a detailed personal consultation with you regarding ${chosenService}.`;

        return 'https://wa.me/917907052160?text=' + encodeURIComponent(msg);
    },

    getReaderShareWhatsAppUrl() {
        if (!this.calcResult) return '#';
        let name = this.calcResult.name || 'Seeker';
        let dob = this.calcResult.birth_date || '';
        let mulank = this.calcResult.mulank || '';
        let bhagyank = this.calcResult.bhagyank || '';
        let rulingPlanet = this.calcResult.ruling_planet?.[this.readingLang] || this.calcResult.ruling_planet?.en || '';
        let gemstone = this.calcResult.gemstone_en || '';
        let reportUrl = this.calcResult.report_url || ('{{ url('/prediction') }}/' + (this.calcResult.consultation_id || ''));
        if (this.readingLang) {
            reportUrl += (reportUrl.includes('?') ? '&' : '?') + 'lang=' + this.readingLang;
        }

        let msg = `🔮 *My Vedic Astrology Reading by Dr. E. K. Raja Varma* (Covilakam Astrology)\n\n` +
                  `👤 *Name:* ${name}\n` +
                  `📅 *Date of Birth:* ${dob}\n` +
                  `🪐 *Birth Number (Mulank):* ${mulank} (${rulingPlanet})\n` +
                  `🌟 *Destiny Number (Bhagyank):* ${bhagyank}\n` +
                  `💎 *Recommended Gemstone:* ${gemstone}\n\n` +
                  `📜 *Read my complete horoscope report on site:*\n${reportUrl}\n\n` +
                  `🙏 *Consult Dr. E. K. Raja Varma (Vidya Vachaspathi & Gold Medalist):*\nhttps://www.covilakamastrology.com`;

        return 'https://api.whatsapp.com/send?text=' + encodeURIComponent(msg);
    },

    getVisitorOwnWhatsAppUrl() {
        if (!this.calcResult || !this.calcPhone) return '#';
        let sanitized = this.calcPhone.replace(/[^0-9]/g, '');
        if (sanitized.length === 10) {
            sanitized = '91' + sanitized;
        }
        let name = this.calcResult.name || 'Seeker';
        let dob = this.calcResult.birth_date || '';
        let mulank = this.calcResult.mulank || '';
        let bhagyank = this.calcResult.bhagyank || '';
        let rulingPlanet = this.calcResult.ruling_planet?.[this.readingLang] || this.calcResult.ruling_planet?.en || '';
        let gemstone = this.calcResult.gemstone_en || '';
        let reportUrl = this.calcResult.report_url || ('{{ url('/prediction') }}/' + (this.calcResult.consultation_id || ''));
        if (this.readingLang) {
            reportUrl += (reportUrl.includes('?') ? '&' : '?') + 'lang=' + this.readingLang;
        }

        let msg = `🔮 *Namaskaram ${name}, here is your Vedic Astro Reading by Dr. E. K. Raja Varma* (Covilakam Astrology / കോവിലകം ജ്യോതിഷം):\n\n` +
                  `📅 *Date of Birth:* ${dob}\n` +
                  `🪐 *Birth Number (Mulank):* ${mulank} (${rulingPlanet})\n` +
                  `🌟 *Destiny Number (Bhagyank):* ${bhagyank}\n` +
                  `💎 *Recommended Gemstone:* ${gemstone}\n\n` +
                  `📜 *View your full horoscope report on site:*\n${reportUrl}\n\n` +
                  `🙏 *Consultation with Dr. E. K. Raja Varma (Vidya Vachaspathi & Gold Medalist):*\nWhatsApp: +91 7907052160\nWebsite: https://www.covilakamastrology.com`;

        return `https://wa.me/${sanitized}?text=` + encodeURIComponent(msg);
    },

    async onServiceChange() {
        if (!this.calcResult?.consultation_id) return;
        try {
            await fetch(`{{ url('/consultations') }}/${this.calcResult.consultation_id}/service`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ service_requested: this.calcService })
            });
        } catch (e) {
            console.error('Service update error:', e);
        }
    },

    resetCalculator() {
        this.hasResult = false;
        this.calcResult = null;
    }
}" x-init="syncBirthTime(); syncDob();">

    <!-- ========================================================================= -->
    <!-- SECTION 1: Top Attractive Hero Banner + Instant Free DOB Prediction Funnel -->
    <!-- ========================================================================= -->
    <section id="hero" class="relative pt-28 pb-20 lg:pt-36 lg:pb-28 overflow-hidden min-h-[92vh] flex items-center bg-[#0e0717]">
        <!-- Cosmic Background Image & Overlays -->
        <div class="absolute inset-0 z-0 opacity-25 mix-blend-screen pointer-events-none">
            <img src="{{ asset('images/vedic-cosmic-bg.jpg') }}" alt="Vedic Cosmic Background" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-radial from-[#380e22]/50 via-[#140a20]/90 to-[#0d0716] z-0 pointer-events-none"></div>

        <!-- Sacred Geometry Star Dust Glow -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-amber-500/10 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-start">
                
                <!-- Left Column (Branding & Authority) -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- Divine Invocation & Gold Medal / Ph.D. Badges -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Sacred Invocation Badge -->
                        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full border border-amber-400/60 bg-gradient-to-r from-amber-500/25 via-yellow-400/15 to-[#261238] shadow-lg shadow-amber-500/10 backdrop-blur-md">
                            <span class="text-amber-300 text-xs animate-pulse">🕉️</span>
                            <span class="text-xs font-cinzel font-bold text-amber-200 tracking-wide">
                                ॥ ॐ ശ്രീ മൂകാംബികായൈ നമഃ ॥
                            </span>
                        </div>

                        <!-- Gold Medal & Ph.D. Highlight Badge -->
                        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full border border-amber-400/50 bg-gradient-to-r from-amber-500/20 via-yellow-400/10 to-amber-950/40 backdrop-blur-md shadow-md">
                            <span class="flex h-2.5 w-2.5 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-gradient-to-r from-amber-400 to-yellow-300"></span>
                            </span>
                            <span class="text-xs sm:text-sm font-semibold tracking-wide text-amber-200">
                                🏅 2026 Gold Medalist & Ph.D. in Online Astro Counselling
                            </span>
                        </div>
                    </div>

                    <!-- Main Heading & Astrologer Identity -->
                    <div class="space-y-2">
                        <h1 class="font-cinzel text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                            <span class="gold-gradient-text block">Dr. E. K. Raja Varma</span>
                        </h1>
                        <p class="font-cinzel text-lg sm:text-2xl font-bold text-amber-300/90 tracking-wide">
                            (Vidya Vachaspathi in Vedic Astrology)
                        </p>
                    </div>

                    <!-- Mobile-Exclusive Instant Jump to Free DOB Prediction Form -->
                    <div class="lg:hidden p-3.5 rounded-2xl bg-gradient-to-r from-amber-500/20 via-yellow-400/15 to-[#261238] border-2 border-amber-400/50 shadow-xl flex items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <div class="flex items-center space-x-1.5">
                                <span class="animate-pulse text-sm">✨</span>
                                <span class="font-cinzel text-xs font-bold text-amber-300 uppercase tracking-wide">Free DOB Horoscope</span>
                                <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-amber-400 text-black font-extrabold uppercase">100% Free</span>
                            </div>
                            <p class="text-[11px] text-amber-100/75 leading-tight">Instant Vedic Mulank, Rasi & Gemstone reading</p>
                        </div>
                        <a href="#dob-calculator"
                           class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 shadow-lg flex items-center space-x-1 hover:from-amber-200 hover:to-yellow-300 transition-all transform active:scale-95">
                            <span>Get Reading</span>
                            <span class="text-sm">↓</span>
                        </a>
                    </div>

                    <!-- Sacred Divine Mookambika Devi & Astrologer Showcase Card -->
                    <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-[#221035]/95 via-[#2e0e24]/90 to-[#180b29]/95 border-2 border-amber-400/50 shadow-2xl backdrop-blur-md relative overflow-hidden">
                        <!-- Divine Halo Light Effect -->
                        <div class="absolute -top-12 -left-12 w-48 h-48 bg-amber-400/15 rounded-full blur-3xl pointer-events-none"></div>

                        <!-- Sacred Top Banner -->
                        <div class="flex items-center justify-between pb-3 mb-4 border-b border-amber-500/25">
                            <div class="flex items-center space-x-2">
                                <span class="text-amber-400 text-base animate-pulse">🌸</span>
                                <div>
                                    <span class="font-cinzel text-xs sm:text-sm font-bold text-amber-200 tracking-wide block">
                                        കൊല്ലൂർ ശ്രീ മൂകാംബികാ ദേവി കൃപാകടാക്ഷം
                                    </span>
                                    <span class="text-[10px] sm:text-[11px] text-amber-300/80 font-medium">
                                        Divine Grace & Guidance of Goddess Sri Mookambika Devi
                                    </span>
                                </div>
                            </div>
                            <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/40 text-[10px] text-amber-300 font-bold uppercase tracking-wider">
                                ✨ പരദേവതാ പ്രീതി
                            </span>
                        </div>

                        <!-- Dual Visual Presentation: Goddess Mookambika (Dominant & Prominent) + Astrologer -->
                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 sm:gap-6">
                            
                            <!-- 1. GODDESS MOOKAMBIKA (LARGEST & PROMINENT) -->
                            <div class="relative shrink-0 text-center group">
                                <div class="w-48 h-48 sm:w-56 sm:h-56 md:w-60 md:h-60 rounded-3xl p-2 bg-gradient-to-tr from-amber-500 via-yellow-300 to-amber-600 shadow-2xl gold-glow border-2 border-amber-300/80 transform group-hover:scale-[1.02] transition-all duration-300 relative">
                                    <img src="{{ asset('storage/media/images/untitled-design-29-mb3Njo.webp') }}"
                                         alt="കൊല്ലൂർ ശ്രീ മൂകാംബികാ ദേവി (Goddess Sri Mookambika Devi)"
                                         onerror="this.onerror=null; this.src='{{ asset('images/mookambika-devi.webp') }}';"
                                         class="w-full h-full object-cover rounded-2xl border border-amber-200/50 shadow-inner">
                                    
                                    <!-- Divine Badge -->
                                    <div class="absolute -bottom-2.5 inset-x-0 flex justify-center">
                                        <span class="px-3 py-1 rounded-full bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-500 text-[10px] sm:text-[11px] font-black text-[#1a1128] uppercase tracking-wider shadow-xl border border-amber-200 flex items-center space-x-1">
                                            <span>✨ ശ്രീ മൂകാംബികാ ദേവി</span>
                                        </span>
                                    </div>
                                </div>
                                <p class="text-[10px] sm:text-[11px] text-amber-300 font-bold mt-3 font-cinzel tracking-wider">
                                    Supreme Divine Upasana
                                </p>
                            </div>

                            <!-- 2. Astrologer Companion Profile (Respectfully Sized Alongside) -->
                            <div class="flex-1 space-y-3 text-center sm:text-left">
                                
                                <!-- Compact Practitioner Card -->
                                <div class="flex flex-col sm:flex-row items-center gap-3.5 p-3 rounded-2xl bg-[#170c26]/90 border border-amber-500/30">
                                    <div class="relative shrink-0">
                                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl p-1 bg-gradient-to-tr from-amber-600 via-amber-300 to-yellow-500 shadow-lg">
                                            <img src="{{ asset('storage/media/images/covilakam-4bcJQK.webp') }}?v={{ time() }}"
                                                 alt="Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)"
                                                 onerror="this.onerror=null; this.src='{{ asset('images/covilakam-hero.webp') }}';"
                                                 class="w-full h-full object-cover object-top rounded-xl border border-amber-300/40">
                                        </div>
                                        <span class="absolute -bottom-1 -right-1 px-1.5 py-0.5 rounded-full bg-amber-400 text-[8px] font-extrabold text-[#1a1128] uppercase shadow border border-amber-200">
                                            Verified
                                        </span>
                                    </div>
                                    <div class="space-y-0.5 text-center sm:text-left">
                                        <span class="text-[10px] text-amber-300 font-bold uppercase tracking-widest block">
                                            Vedic Astrologer & Upasaka
                                        </span>
                                        <h3 class="font-cinzel text-base sm:text-lg font-bold text-white leading-tight">
                                            Dr. E. K. Raja Varma
                                        </h3>
                                        <p class="text-[11px] text-amber-200/90 font-medium">
                                            Vidya Vachaspathi • 2026 Gold Medalist
                                        </p>
                                        <div class="text-[10px] text-amber-300/80">
                                            IVAF Life Member ID: 11009
                                        </div>
                                    </div>
                                </div>

                                <!-- Bio Snippet & Tagline -->
                                <div class="space-y-1.5 pt-0.5">
                                    <p class="font-cinzel text-[11px] sm:text-xs text-amber-300 uppercase tracking-widest font-bold">
                                        Covilakam Astrology (കോവിലകം ജ്യോതിഷം) • <span class="italic font-playfair lowercase">Explore. Discover. Transform.</span>
                                    </p>
                                    <p class="text-xs text-amber-100/85 leading-relaxed">
                                        Under the supreme divine blessings of Goddess Kollur Sri Mookambika Devi, Dr. E. K. Raja Varma (Ph.D. in Vedic Astrology & Online Astro Counselling, Florida) guides seekers through authentic horoscope readings, marriage compatibility, and compassionate spiritual guidance.
                                    </p>
                                    <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                        <a href="{{ route('profile') }}"
                                           class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-lg hover:shadow-amber-500/30 transition-all transform hover:-translate-y-0.5">
                                            <span>🏅 View Full Profile &amp; Credentials</span>
                                            <span>→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Consultation Checklist -->
                    <div class="pt-1">
                        <p class="text-xs uppercase tracking-wider text-amber-300/90 font-cinzel font-bold mb-2">
                            Quick Consultation Checklist:
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                            <div class="flex items-center space-x-2 text-amber-100/90 bg-[#1e1330]/60 px-3 py-1.5 rounded-lg border border-amber-500/20">
                                <span class="text-amber-400">✦</span>
                                <span>Accurate Predictions</span>
                            </div>
                            <div class="flex items-center space-x-2 text-amber-100/90 bg-[#1e1330]/60 px-3 py-1.5 rounded-lg border border-amber-500/20">
                                <span class="text-amber-400">✦</span>
                                <span>Jathakam Reports</span>
                            </div>
                            <div class="flex items-center space-x-2 text-amber-100/90 bg-[#1e1330]/60 px-3 py-1.5 rounded-lg border border-amber-500/20">
                                <span class="text-amber-400">✦</span>
                                <span>Marriage Match</span>
                            </div>
                            <div class="flex items-center space-x-2 text-amber-100/90 bg-[#1e1330]/60 px-3 py-1.5 rounded-lg border border-amber-500/20">
                                <span class="text-amber-400">✦</span>
                                <span>Gem Prediction</span>
                            </div>
                            <div class="flex items-center space-x-2 text-amber-100/90 bg-[#1e1330]/60 px-3 py-1.5 rounded-lg border border-amber-500/20">
                                <span class="text-amber-400">✦</span>
                                <span>Muhoorthams</span>
                            </div>
                            <div class="flex items-center space-x-2 text-amber-100/90 bg-[#1e1330]/60 px-3 py-1.5 rounded-lg border border-amber-500/20">
                                <span class="text-amber-400">✦</span>
                                <span>Astro Counselling</span>
                            </div>
                        </div>
                    </div>

                    <!-- Primary CTAs -->
                    <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                        <!-- CTA 1: Book Online Consultation -->
                        <button @click="$dispatch('open-booking-modal', { service: 'Accurate Predictions' })"
                                class="flex items-center justify-center space-x-2.5 px-6 py-3.5 rounded-xl text-sm font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-xl hover:shadow-amber-500/40 transition-all duration-200 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 text-[#1a1128]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Book Online Consultation</span>
                        </button>

                        <!-- CTA 2: Chat on WhatsApp (7907052160) -->
                        <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I would like to book an online astrological consultation.') }}"
                           target="_blank"
                           class="flex items-center justify-center space-x-2.5 px-6 py-3.5 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-500 border border-emerald-400/40 shadow-xl hover:shadow-emerald-500/30 transition-all duration-200 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.585 1.961.947 2.796.947 3.179 0 5.766-2.587 5.767-5.766.001-3.181-2.586-5.767-5.767-5.767zm0 10.373c-.768 0-1.637-.251-2.327-.661l-.167-.099-1.58.414.422-1.539-.109-.174c-.453-.722-.693-1.564-.693-2.55 0-2.539 2.066-4.605 4.606-4.605 2.54 0 4.606 2.066 4.606 4.606 0 2.54-2.066 4.608-4.755 4.608z"/>
                            </svg>
                            <span>Chat on WhatsApp (7907052160)</span>
                        </a>
                    </div>

                    <!-- Official Google Pay, Razorpay & UPI Quick Scan Showcase Card in Hero Section -->
                    <div class="mt-6 p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-[#221037]/95 via-[#2d0e25]/90 to-[#180c2a]/95 border-2 border-amber-400/50 shadow-2xl backdrop-blur-md">
                        <div class="flex flex-col sm:flex-row items-center gap-5 sm:gap-6">
                            
                            <!-- Scannably Big Gold-Framed QR Card -->
                            <div class="relative shrink-0 cursor-pointer group" @click="gpayModalOpen = true" title="Click to view full screen">
                                <div class="w-44 sm:w-48 md:w-52 rounded-2xl p-2.5 bg-white shadow-2xl border-2 border-amber-400 group-hover:border-yellow-300 group-hover:scale-[1.02] transition-all duration-300">
                                    <img src="{{ asset('images/gpay-qr-card.jpg') }}" 
                                         alt="Google Pay QR Scanner - Dr. E. K. Raja Varma" 
                                         class="w-full h-auto object-contain rounded-xl">
                                </div>
                                <div class="absolute -bottom-2 inset-x-0 flex justify-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-gradient-to-r from-emerald-600 to-teal-600 text-[10px] font-black text-white uppercase tracking-wider shadow-lg border border-white/20 flex items-center space-x-1">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                        </svg>
                                        <span>Scan with Camera / UPI</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Payment, Razorpay & UPI Details -->
                            <div class="flex-1 w-full text-center sm:text-left space-y-3">
                                <div>
                                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 mb-1">
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full bg-amber-400/20 text-amber-300 font-bold text-[10px] uppercase tracking-wider border border-amber-400/40">
                                            <span>👑 Verified Astrologer</span>
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-bold text-[10px] border border-emerald-400/30">
                                            ● Instant GPay
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full bg-blue-500/20 text-blue-300 font-bold text-[10px] border border-blue-400/30">
                                            💳 Razorpay Verified
                                        </span>
                                    </div>
                                    <h3 class="font-cinzel text-base sm:text-lg font-black text-white">
                                        Google Pay (GPay) & Razorpay • UPI Dakshina
                                    </h3>
                                    <p class="text-xs text-amber-200/90 font-medium">
                                        Dr. E. K. Raja Varma
                                    </p>
                                </div>

                                <!-- UPI ID Card with 1-Click Copy -->
                                <div class="p-2.5 rounded-xl bg-[#190c29]/90 border border-amber-500/30 text-xs space-y-1.5"
                                     x-data="{ copied: false }">
                                    <div class="flex items-center justify-between">
                                        <span class="text-amber-200/80 text-[11px]">Official UPI ID:</span>
                                        <button type="button"
                                                @click="navigator.clipboard.writeText('ekrvarma-1@oksbi'); copied = true; setTimeout(() => copied = false, 2500)"
                                                class="text-[10px] px-2 py-0.5 rounded bg-amber-400/20 hover:bg-amber-400/30 text-amber-300 font-bold transition-colors flex items-center space-x-1">
                                            <span x-text="copied ? '✓ Copied!' : '📋 Copy UPI ID'">📋 Copy UPI ID</span>
                                        </button>
                                    </div>
                                    <p class="font-mono text-amber-300 font-bold text-sm tracking-wide select-all">
                                        ekrvarma-1@oksbi
                                    </p>
                                </div>

                                <!-- Razorpay Direct Provision & GPay Phone -->
                                <div class="text-[11px] text-amber-100/90 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-amber-200/70">GPay / Phone:</span>
                                        <span class="font-mono font-bold text-amber-300">094473 27450</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-amber-200/70">Razorpay Link:</span>
                                        <a href="https://razorpay.me/@covilakamastrology" target="_blank" rel="noopener noreferrer" class="font-mono font-bold text-blue-300 hover:text-blue-200 underline">razorpay.me/@covilakamastrology</a>
                                    </div>
                                </div>

                                <!-- 1-Click Direct Mobile UPI Deep-Links -->
                                <div class="pt-1.5 border-t border-amber-500/20">
                                    <p class="text-[10px] text-amber-300/90 font-bold uppercase tracking-wider mb-1.5 flex items-center justify-center sm:justify-start gap-1">
                                        <span>⚡ 1-Click Mobile UPI Apps:</span>
                                    </p>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                                        <a href="tez://upi/pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                                           class="px-2 py-1.5 rounded-lg bg-[#1a0e2a] hover:bg-[#281542] border border-emerald-500/40 text-emerald-300 font-bold text-[10px] flex items-center justify-center gap-1 transition-all shadow-sm">
                                            <span>🟢 GPay</span>
                                        </a>
                                        <a href="phonepe://pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                                           class="px-2 py-1.5 rounded-lg bg-[#1a0e2a] hover:bg-[#281542] border border-purple-500/40 text-purple-300 font-bold text-[10px] flex items-center justify-center gap-1 transition-all shadow-sm">
                                            <span>🟣 PhonePe</span>
                                        </a>
                                        <a href="paytmmp://pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                                           class="px-2 py-1.5 rounded-lg bg-[#1a0e2a] hover:bg-[#281542] border border-sky-500/40 text-sky-300 font-bold text-[10px] flex items-center justify-center gap-1 transition-all shadow-sm">
                                            <span>🔵 Paytm</span>
                                        </a>
                                        <a href="upi://pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                                           class="px-2 py-1.5 rounded-lg bg-[#1a0e2a] hover:bg-[#281542] border border-amber-500/40 text-amber-300 font-bold text-[10px] flex items-center justify-center gap-1 transition-all shadow-sm">
                                            <span>🟡 Any UPI</span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Quick Buttons -->
                                <div class="pt-1 flex flex-wrap gap-2">
                                    <a href="https://razorpay.me/@covilakamastrology"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="flex-1 sm:flex-initial px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-md transition-all flex items-center justify-center space-x-1.5">
                                        <span>💳 Pay via Razorpay</span>
                                    </a>
                                    <button type="button" @click="gpayModalOpen = true"
                                            class="flex-1 sm:flex-initial px-3.5 py-2 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-md transition-all flex items-center justify-center space-x-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#1a1128]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                        </svg>
                                        <span>Enlarge GPay QR</span>
                                    </button>
                                    <button type="button"
                                            @click="$dispatch('open-booking-modal', { service: 'Accurate Predictions' })"
                                            class="flex-1 sm:flex-initial px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 shadow-md transition-all flex items-center justify-center space-x-1.5">
                                        <span>📅 Pay & Consult Now</span>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Interactive "Free DOB Instant Astro Reading" Card) -->
                <div id="dob-calculator" class="lg:col-span-5 scroll-mt-24 sm:scroll-mt-28">
                    <div class="relative rounded-3xl p-6 sm:p-7 bg-[#170e26]/95 border-2 border-amber-500/40 shadow-2xl gold-glow backdrop-blur-xl">
                        
                        <!-- Header with Golden Accent -->
                        <div class="flex items-center justify-between border-b border-amber-500/20 pb-4 mb-5">
                            <div>
                                <span class="inline-block text-[10px] font-bold tracking-widest uppercase text-amber-300 bg-amber-500/10 px-2 py-0.5 rounded-full border border-amber-400/30 mb-1">
                                    Instant Pure Vedic Algorithm
                                </span>
                                <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                    <span>Free DOB Astro Reading</span>
                                    <span class="text-amber-400 text-lg">✨</span>
                                </h3>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-amber-300/80 font-mono">100% Free</span>
                            </div>
                        </div>

                        <!-- INPUT FORM VIEW -->
                        <div x-show="!hasResult">
                            <p class="text-xs text-amber-100/70 mb-4 leading-relaxed">
                                Enter your Date of Birth in the standard Indian format <strong>(DD/MM/YYYY)</strong> to instantly reveal your <strong>Vedic Birth Number (Mulank)</strong>, <strong>Destiny Number (Bhagyank)</strong>, <strong>Navagraha Ruling Planet</strong>, <strong>Malayalam Surya Rasi</strong>, and <strong>Lucky Gemstone</strong>.
                            </p>

                            <!-- STEP 1: SELECT LANGUAGE BEFORE STARTING -->
                            <div class="mb-4 p-3 rounded-2xl bg-[#1b102e] border border-amber-500/30 shadow-inner">
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-bold text-amber-300 flex items-center space-x-1.5">
                                        <span>🌐</span>
                                        <span>Select Language Before Starting:</span>
                                    </label>
                                    <span class="text-[10px] text-amber-400 font-mono bg-amber-500/15 px-2 py-0.5 rounded border border-amber-500/30">
                                        4 Languages
                                    </span>
                                </div>
                                <div class="grid grid-cols-4 gap-1.5">
                                    <button type="button" @click="readingLang = 'en'"
                                            :class="readingLang === 'en' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md scale-[1.02]' : 'bg-[#25153c] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-2 px-1 rounded-xl text-xs text-center transition-all cursor-pointer">
                                        🇬🇧 English
                                    </button>
                                    <button type="button" @click="readingLang = 'ml'"
                                            :class="readingLang === 'ml' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md scale-[1.02]' : 'bg-[#25153c] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-2 px-1 rounded-xl text-xs text-center transition-all cursor-pointer font-malayalam">
                                        മലയാളം
                                    </button>
                                    <button type="button" @click="readingLang = 'ta'"
                                            :class="readingLang === 'ta' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md scale-[1.02]' : 'bg-[#25153c] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-2 px-1 rounded-xl text-xs text-center transition-all cursor-pointer font-tamil">
                                        தமிழ்
                                    </button>
                                    <button type="button" @click="readingLang = 'hi'"
                                            :class="readingLang === 'hi' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md scale-[1.02]' : 'bg-[#25153c] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-2 px-1 rounded-xl text-xs text-center transition-all cursor-pointer font-hindi">
                                        हिन्दी
                                    </button>
                                </div>
                            </div>

                            <form @submit.prevent="submitDobForm" id="dob-traditional-form" action="{{ route('consultations.calculate-dob') }}" method="POST" class="space-y-4 text-xs">
                                @csrf
                                <input type="hidden" name="birth_date" :value="calcDob">
                                <input type="hidden" name="language" :value="readingLang">
                                <input type="hidden" name="birth_time" :value="calcBirthTime">
                                <input type="hidden" name="is_approximate_time" :value="isApproximateTime ? 1 : 0">
                                <input type="hidden" name="latitude" :value="calcLatitude">
                                <input type="hidden" name="longitude" :value="calcLongitude">
                                <input type="hidden" name="timezone" :value="selectedCity?.tz || 'Asia/Kolkata'">

                                {{-- Anti-Spam Honeypot Fields (Hidden to humans, filled by bots) --}}
                                <div style="display:none !important; position:absolute; left:-9999px;" aria-hidden="true">
                                    <input type="text" name="website_url" x-model="calcHoneypot" tabindex="-1" autocomplete="off">
                                    <input type="text" name="lead_fax_code" tabindex="-1" autocomplete="off">
                                </div>

                                <div>
                                    <label class="block font-semibold text-amber-200 mb-1">Your Full Name *</label>
                                    <input type="text" x-model="calcName" name="name" required placeholder="e.g., Rajesh Sharma"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#231538] border border-amber-500/30 text-white placeholder-amber-200/40 focus:outline-none focus:border-amber-400 transition-colors">
                                </div>

                                <!-- GENDER SELECTION (REQUIRED FOR GEMSTONE HAND/FINGER & STREE JATAKA RULES) -->
                                <div>
                                    <label class="block font-semibold text-amber-200 mb-1">Gender * <span class="text-amber-400/80 font-normal text-[10px]">(For Right/Left hand Gemstone wearing rules)</span></label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="calcGender = 'male'"
                                                :class="calcGender === 'male' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-stone-950 font-bold shadow-md' : 'bg-[#231538] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                                class="py-2.5 px-3 rounded-xl text-xs text-center transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                                            <span>♂ Male (പുരുഷൻ / Right Hand)</span>
                                        </button>
                                        <button type="button" @click="calcGender = 'female'"
                                                :class="calcGender === 'female' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-stone-950 font-bold shadow-md' : 'bg-[#231538] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                                class="py-2.5 px-3 rounded-xl text-xs text-center transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                                            <span>♀ Female (സ്ത്രീ / Left Hand)</span>
                                        </button>
                                    </div>
                                    <input type="hidden" name="gender" :value="calcGender">
                                </div>

                                <!-- INDIAN FORMAT (DD / MM / YYYY) DOB PICKER WITH EASY YEAR SELECTION -->
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label class="block font-semibold text-amber-200">
                                            Date of Birth (DOB) *
                                        </label>
                                        <span class="text-[10px] text-amber-300 font-mono font-bold bg-amber-500/15 px-2 py-0.5 rounded border border-amber-500/30">
                                            Indian Format: DD / MM / YYYY
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-3 gap-2">
                                        <!-- Day Select (DD: 01 to 31) -->
                                        <div>
                                            <label class="block text-[10px] text-amber-200/60 mb-0.5">Day (DD)</label>
                                            <select x-model="calcDay" @change="syncDob" required
                                                    class="w-full px-2.5 py-2.5 rounded-xl bg-[#231538] border border-amber-500/30 text-white font-mono text-xs focus:outline-none focus:border-amber-400 transition-colors">
                                                <option value="" disabled selected>DD</option>
                                                <template x-for="d in daysInMonth" :key="d">
                                                    <option :value="String(d).padStart(2, '0')" x-text="String(d).padStart(2, '0')"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <!-- Month Select (MM: Jan to Dec) -->
                                        <div>
                                            <label class="block text-[10px] text-amber-200/60 mb-0.5">Month (MM)</label>
                                            <select x-model="calcMonth" @change="updateDays" required
                                                    class="w-full px-2 py-2.5 rounded-xl bg-[#231538] border border-amber-500/30 text-white font-mono text-xs focus:outline-none focus:border-amber-400 transition-colors">
                                                <option value="" disabled selected>MM</option>
                                                <option value="01">01 - Jan</option>
                                                <option value="02">02 - Feb</option>
                                                <option value="03">03 - Mar</option>
                                                <option value="04">04 - Apr</option>
                                                <option value="05">05 - May</option>
                                                <option value="06">06 - Jun</option>
                                                <option value="07">07 - Jul</option>
                                                <option value="08">08 - Aug</option>
                                                <option value="09">09 - Sep</option>
                                                <option value="10">10 - Oct</option>
                                                <option value="11">11 - Nov</option>
                                                <option value="12">12 - Dec</option>
                                            </select>
                                        </div>

                                        <!-- Year Select (YYYY: 2026 down to 1920) -->
                                        <div>
                                            <label class="block text-[10px] text-amber-200/60 mb-0.5">Year (YYYY)</label>
                                            <select x-model="calcYear" @change="updateDays" required
                                                    class="w-full px-2 py-2.5 rounded-xl bg-[#231538] border border-amber-500/30 text-white font-mono text-xs focus:outline-none focus:border-amber-400 transition-colors">
                                                <option value="" disabled selected>YYYY</option>
                                                @for($y = 2026; $y >= 1920; $y--)
                                                    <option value="{{ $y }}">{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Selected DOB Indian Preview -->
                                    <div x-show="calcDay && calcMonth && calcYear" class="mt-1.5 flex items-center justify-between text-[11px] text-amber-300 font-mono bg-[#1c112e] px-2.5 py-1 rounded-lg border border-amber-500/20">
                                        <span>Selected DOB:</span>
                                        <span class="font-bold text-amber-200" x-text="calcDay + '-' + calcMonth + '-' + calcYear + ' (DD-MM-YYYY)'"></span>
                                    </div>
                                </div>

                                <!-- BIRTH TIME WITH HH : MM AM/PM & APPROXIMATE TIME CHECKBOX -->
                                <div class="p-3 rounded-2xl bg-[#1d1030] border border-amber-500/25 space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <label class="block font-semibold text-amber-200 text-xs">
                                            Birth Time <span class="text-amber-400 font-normal">(Essential for Lagna &amp; Gulika)</span>
                                        </label>
                                        <span class="text-[9px] text-amber-300 font-mono bg-amber-500/10 px-2 py-0.5 rounded border border-amber-500/20">Vedic Lagna</span>
                                    </div>

                                    <div class="grid grid-cols-4 gap-2" :class="isApproximateTime ? 'opacity-40 pointer-events-none' : ''">
                                        <div>
                                            <label class="block text-[10px] text-amber-200/60 mb-0.5">Hour (HH)</label>
                                            <select x-model="calcBirthHour" @change="syncBirthTime" :disabled="isApproximateTime"
                                                    class="w-full px-2 py-2 rounded-xl bg-[#25153c] border border-amber-500/30 text-white font-mono text-xs focus:outline-none focus:border-amber-400">
                                                @for($h = 1; $h <= 12; $h++)
                                                    @php $hh = sprintf('%02d', $h); @endphp
                                                    <option value="{{ $hh }}">{{ $hh }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] text-amber-200/60 mb-0.5">Minute (MM)</label>
                                            <select x-model="calcBirthMinute" @change="syncBirthTime" :disabled="isApproximateTime"
                                                    class="w-full px-2 py-2 rounded-xl bg-[#25153c] border border-amber-500/30 text-white font-mono text-xs focus:outline-none focus:border-amber-400">
                                                @for($m = 0; $m < 60; $m++)
                                                    @php $mm = sprintf('%02d', $m); @endphp
                                                    <option value="{{ $mm }}">{{ $mm }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] text-amber-200/60 mb-0.5">Second (SS)</label>
                                            <select x-model="calcBirthSecond" @change="syncBirthTime" :disabled="isApproximateTime"
                                                    class="w-full px-2 py-2 rounded-xl bg-[#25153c] border border-amber-500/30 text-white font-mono text-xs focus:outline-none focus:border-amber-400">
                                                @for($s = 0; $s < 60; $s++)
                                                    @php $ss = sprintf('%02d', $s); @endphp
                                                    <option value="{{ $ss }}">{{ $ss }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] text-amber-200/60 mb-0.5">AM / PM</label>
                                            <select x-model="calcBirthAmpm" @change="syncBirthTime" :disabled="isApproximateTime"
                                                    class="w-full px-2 py-2 rounded-xl bg-[#25153c] border border-amber-500/30 text-white font-mono text-xs focus:outline-none focus:border-amber-400">
                                                <option value="AM">AM</option>
                                                <option value="PM" selected>PM</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-2 pt-1 border-t border-amber-500/15">
                                        <input type="checkbox" id="approx-time-check" x-model="isApproximateTime" @change="syncBirthTime"
                                               class="rounded bg-[#25153c] border-amber-500/40 text-amber-500 focus:ring-0 w-3.5 h-3.5 cursor-pointer">
                                        <label for="approx-time-check" class="text-[11px] text-amber-200/90 cursor-pointer">
                                            I don't know my exact birth time <span class="text-amber-400/80">(Uses Noon Chandra-Kundali)</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- BIRTH PLACE WITH LIVE MAP & VILLAGE GEOCODING SEARCH -->
                                <div class="p-3 rounded-2xl bg-[#1d1030] border border-amber-500/25 space-y-2 relative" x-data="{ cityOpen: false }">
                                    <div class="flex items-center justify-between">
                                        <label class="block font-semibold text-amber-200 text-xs">
                                            Birth Place (City / Town / Village) *
                                        </label>
                                        <span class="text-[9px] text-amber-300 font-mono flex items-center gap-1">
                                            <span x-show="geoLoading" class="animate-spin text-amber-400">⏳</span>
                                            <span>Universal Map Search</span>
                                        </span>
                                    </div>
                                    <div class="relative">
                                        <input type="text" x-model="citySearch" @focus="cityOpen = true" @input="cityOpen = true; handleCityInput()"
                                               name="birth_place" placeholder="Search any village/town (e.g. Mankada, Aluva, Thripunithura...)"
                                               class="w-full px-3 py-2.5 rounded-xl bg-[#25153c] border border-amber-500/30 text-white text-xs placeholder-amber-200/40 focus:outline-none focus:border-amber-400 transition-colors">
                                        
                                        <div x-show="cityOpen" @click.away="cityOpen = false" x-cloak
                                             class="absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto rounded-xl bg-[#1e1130] border border-amber-500/40 shadow-2xl p-1 text-xs">
                                            
                                            <div x-show="geoLoading" class="p-2 text-center text-amber-300/70 text-[11px]">
                                                🔍 Searching map coordinates...
                                            </div>

                                            <!-- Live geocoded places -->
                                            <template x-for="p in livePlaces" :key="p.name + p.lat">
                                                <button type="button" @click="selectPlace(p); cityOpen = false"
                                                        class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-amber-500/20 text-emerald-200 flex items-center justify-between transition-colors cursor-pointer border-b border-amber-500/10">
                                                    <span class="font-medium" x-text="'📍 ' + p.name"></span>
                                                    <span class="text-[10px] text-emerald-400 font-mono" x-text="p.lat.toFixed(4) + '°N, ' + p.lng.toFixed(4) + '°E'"></span>
                                                </button>
                                            </template>

                                            <!-- Preset common cities -->
                                            <div class="px-2 py-1 text-[9px] uppercase tracking-wider text-amber-400/60 font-bold border-b border-amber-500/20">Common Kerala &amp; Indian Locations</div>
                                            <template x-for="c in filteredCities" :key="c.name">
                                                <button type="button" @click="selectCity(c); cityOpen = false"
                                                        class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-amber-500/20 text-amber-100 flex items-center justify-between transition-colors cursor-pointer">
                                                    <span class="font-medium" x-text="c.name"></span>
                                                    <span class="text-[10px] text-amber-400/70 font-mono" x-text="c.lat.toFixed(4) + '°N, ' + c.lng.toFixed(4) + '°E'"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Editable Coordinates Row for Astrologer Fine-Tuning -->
                                    <div class="p-2 rounded-xl bg-[#25153c]/80 border border-amber-500/20 text-[11px] text-amber-200/90 flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-amber-400 font-semibold">📍 Coordinates:</span>
                                            <label class="flex items-center gap-1">
                                                <span class="text-[10px] text-amber-300/70">Lat:</span>
                                                <input type="number" step="0.0001" x-model.number="calcLatitude"
                                                       class="w-20 px-1.5 py-0.5 rounded bg-[#1d1030] border border-amber-500/40 text-white font-mono text-[10px] focus:outline-none focus:border-amber-400">
                                                <span class="text-[10px] text-amber-300/70">°N</span>
                                            </label>
                                            <label class="flex items-center gap-1">
                                                <span class="text-[10px] text-amber-300/70">Lng:</span>
                                                <input type="number" step="0.0001" x-model.number="calcLongitude"
                                                       class="w-20 px-1.5 py-0.5 rounded bg-[#1d1030] border border-amber-500/40 text-white font-mono text-[10px] focus:outline-none focus:border-amber-400">
                                                <span class="text-[10px] text-amber-300/70">°E</span>
                                            </label>
                                        </div>
                                        <span class="text-[10px] text-amber-400/60 font-mono italic">Editable Coordinates</span>
                                    </div>
                                </div>

                                <!-- OPTIONAL WHATSAPP NUMBER -->
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block font-semibold text-amber-200">
                                            WhatsApp Number <span class="text-amber-400/80 font-normal text-[10px]">(Optional)</span>
                                        </label>
                                        <span class="text-[10px] text-amber-300 font-mono flex items-center space-x-1">
                                            <span>📩 To save card copy</span>
                                        </span>
                                    </div>
                                    <input type="tel" x-model="calcPhone" name="phone" placeholder="Optional (e.g., +91 94473 27450)"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#231538] border border-amber-500/30 text-white placeholder-amber-200/40 focus:outline-none focus:border-amber-400 transition-colors font-mono">
                                    <p class="text-[10px] text-amber-200/60 mt-1">
                                        Optional: Enter only if you would like your horoscope summary card sent to your WhatsApp.
                                    </p>
                                </div>

                                <div class="pt-2">
                                    <button type="submit"
                                            :disabled="calcLoading"
                                            class="w-full py-3.5 px-4 rounded-xl font-bold text-sm text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-xl hover:shadow-amber-500/40 transition-all duration-200 flex items-center justify-center space-x-2">
                                        <template x-if="calcLoading">
                                            <svg class="animate-spin h-5 w-5 text-[#1a1128]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <template x-if="!calcLoading">
                                            <span>✨ Reveal My Vedic Reading Now</span>
                                        </template>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- RESULT TEASER VIEW WITH 4-LANGUAGE SWITCHER (English, Malayalam, Tamil, Hindi) -->
                        <div x-show="hasResult" x-cloak id="dob-result-card" class="space-y-4 free-reading-protected select-none" @contextmenu.prevent>
                            
                            <!-- Header Bar with Name and Indian Formatted DOB -->
                            <div class="bg-gradient-to-r from-amber-950/60 to-purple-950/60 border border-amber-500/30 p-4 rounded-2xl">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-xs text-amber-300 font-bold">Vedic Reading for:</span>
                                    <span class="text-sm font-bold text-white" x-text="calcResult?.name"></span>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-amber-200/80 font-mono">
                                    <span>DOB: <strong class="text-amber-300" x-text="calcResult?.birth_date"></strong> (DD-MM-YYYY)</span>
                                    <span class="text-amber-400/80" x-text="calcResult?.birth_date_display"></span>
                                </div>
                            </div>

                            <!-- 4-LANGUAGE SWITCHER BUTTON BAR -->
                            <div class="p-2 rounded-2xl bg-[#130922] border border-amber-500/30">
                                <div class="flex items-center justify-between mb-1 px-1">
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-amber-300">Choose Reading Language:</span>
                                    <span class="text-[9px] text-amber-400/70 font-mono">4 Languages</span>
                                </div>
                                <div class="grid grid-cols-4 gap-1.5">
                                    <button type="button" @click="readingLang = 'en'"
                                            :class="readingLang === 'en' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md' : 'bg-[#221338] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-1.5 px-1 rounded-xl text-xs text-center transition-all">
                                        🇬🇧 English
                                    </button>
                                    <button type="button" @click="readingLang = 'ml'"
                                            :class="readingLang === 'ml' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md' : 'bg-[#221338] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-1.5 px-1 rounded-xl text-xs text-center transition-all font-malayalam">
                                        മലയാളം
                                    </button>
                                    <button type="button" @click="readingLang = 'ta'"
                                            :class="readingLang === 'ta' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md' : 'bg-[#221338] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-1.5 px-1 rounded-xl text-xs text-center transition-all font-tamil">
                                        தமிழ்
                                    </button>
                                    <button type="button" @click="readingLang = 'hi'"
                                            :class="readingLang === 'hi' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-black font-extrabold shadow-md' : 'bg-[#221338] text-amber-200/80 hover:text-white border border-amber-500/20'"
                                            class="py-1.5 px-1 rounded-xl text-xs text-center transition-all font-hindi">
                                        हिन्दी
                                    </button>
                                </div>
                            </div>

                            <!-- Metrics Grid (Dynamic based on selected language) -->
                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <!-- Mulank -->
                                <div class="p-3 rounded-xl bg-[#231538] border border-amber-500/20">
                                    <span class="text-[10px] text-amber-300/80 block uppercase">Birth No. (Mulank)</span>
                                    <div class="flex items-baseline space-x-1.5 mt-0.5">
                                        <span class="font-cinzel text-2xl font-bold text-amber-300" x-text="calcResult?.mulank"></span>
                                        <span class="text-[11px] text-amber-200/80 truncate font-semibold"
                                              x-text="calcResult?.ruling_planet?.[readingLang] || calcResult?.ruling_planet?.en"></span>
                                    </div>
                                </div>

                                <!-- Bhagyank -->
                                <div class="p-3 rounded-xl bg-[#231538] border border-amber-500/20">
                                    <span class="text-[10px] text-amber-300/80 block uppercase">Destiny (Bhagyank)</span>
                                    <div class="flex items-baseline space-x-1.5 mt-0.5">
                                        <span class="font-cinzel text-2xl font-bold text-yellow-300" x-text="calcResult?.bhagyank"></span>
                                        <span class="text-[11px] text-amber-200/80 truncate font-semibold"
                                              x-text="calcResult?.destiny_planet?.[readingLang] || calcResult?.destiny_planet?.en"></span>
                                    </div>
                                </div>

                                <!-- Malayalam Surya Rasi -->
                                <div class="col-span-2 p-3 rounded-xl bg-[#231538] border border-amber-500/20">
                                    <span class="text-[10px] text-amber-300/80 block uppercase">Surya Rasi (സൗര രാശി)</span>
                                    <p class="font-semibold text-white text-xs mt-0.5">
                                        <span class="text-amber-300 font-bold"
                                              x-text="readingLang === 'ta' ? (calcResult?.solar_sign?.name_ta || calcResult?.solar_sign?.name_ml) : (readingLang === 'hi' ? (calcResult?.solar_sign?.name_hi || calcResult?.solar_sign?.name_ml) : (readingLang === 'ml' ? calcResult?.solar_sign?.name_ml : calcResult?.solar_sign?.name_en))"></span>
                                        <span class="text-amber-200/70 ml-1" x-text="calcResult?.solar_sign?.name_ml ? '(' + calcResult.solar_sign.name_ml + ')' : ''"></span>
                                    </p>
                                </div>

                                <!-- Ruling Navagraha & Gemstone -->
                                <div class="col-span-2 p-3 rounded-xl bg-[#231538] border border-amber-500/20">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <span class="text-[10px] text-amber-300/80 block uppercase">Navagraha Lord</span>
                                            <span class="font-semibold text-amber-200 block text-xs"
                                                  x-text="calcResult?.ruling_planet?.[readingLang] || calcResult?.ruling_planet?.en"></span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-amber-300/80 block uppercase">Recommended Gemstone</span>
                                            <span class="font-semibold text-amber-300 block text-xs"
                                                  x-text="readingLang === 'ta' ? (calcResult?.gemstone_ta || calcResult?.gemstone_en) : (readingLang === 'hi' ? (calcResult?.gemstone_hi || calcResult?.gemstone_en) : (readingLang === 'ml' ? calcResult?.gemstone_ml : calcResult?.gemstone_en))"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Calculated Lagna (Ascendant) & Janma Nakshatra Badges -->
                                <template x-if="calcResult?.lagna || calcResult?.nakshatra">
                                    <div class="col-span-2 grid grid-cols-2 gap-2">
                                        <div class="p-3 rounded-xl bg-gradient-to-br from-[#2a1340] to-[#1a0a2a] border border-amber-500/30">
                                            <span class="text-[10px] text-amber-300 font-bold block uppercase">
                                                Lagna (ലഗ്നം / Ascendant)
                                            </span>
                                            <p class="font-bold text-amber-200 text-xs mt-0.5">
                                                <span x-text="calcResult?.lagna?.name_en || 'Surya Lagna'"></span>
                                                <span class="text-[10px] text-amber-400 block font-normal" x-text="calcResult?.lagna?.name_ml ? '(' + calcResult?.lagna?.name_ml + ')' : ''"></span>
                                            </p>
                                            <span class="text-[9.5px] text-amber-300/70 font-mono mt-1 block" x-text="'Lord: ' + (calcResult?.lagna?.lord || 'Surya')"></span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-gradient-to-br from-[#2a1340] to-[#1a0a2a] border border-amber-500/30">
                                            <span class="text-[10px] text-amber-300 font-bold block uppercase">
                                                Janma Nakshatra (നക്ഷത്രം)
                                            </span>
                                            <p class="font-bold text-amber-200 text-xs mt-0.5">
                                                <span x-text="calcResult?.nakshatra?.name_en || 'Aswathi'"></span>
                                                <span class="text-[10px] text-amber-400 block font-normal" x-text="calcResult?.nakshatra?.name_ml ? '(' + calcResult?.nakshatra?.name_ml + ')' : ''"></span>
                                            </p>
                                            <span class="text-[9.5px] text-amber-300/70 font-mono mt-1 block" x-text="'Lord: ' + (calcResult?.nakshatra?.lord || 'Ketu')"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- SOUTH INDIAN KUNDALI & SIDEREAL ENGINE SECTION -->
                            <div class="p-3 rounded-2xl bg-[#1c0f2f] border border-amber-500/30 space-y-3" x-data="{ chartTab: 'rasi' }">
                                <div class="flex items-center justify-between border-b border-amber-500/20 pb-2">
                                    <h4 class="font-serif font-bold text-amber-300 text-xs sm:text-sm flex items-center gap-1.5">
                                        <span>☸️</span>
                                        <span>South Indian Kundali &amp; Chitrapaksha Ayanamsa</span>
                                    </h4>
                                    <span class="text-[9px] font-mono text-amber-400 bg-amber-500/15 px-2 py-0.5 rounded border border-amber-500/30"
                                          x-text="'Ayanamsa: ' + (calcResult?.ayanamsa_deg || '23.85') + '°'"></span>
                                </div>

                                <div class="grid grid-cols-4 gap-1 p-1 bg-[#130822] rounded-xl border border-amber-500/20 text-[10px]">
                                    <button type="button" @click="chartTab = 'rasi'"
                                            :class="chartTab === 'rasi' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        Rasi (D1)
                                    </button>
                                    <button type="button" @click="chartTab = 'navamsha'"
                                            :class="chartTab === 'navamsha' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        Navamsha (D9)
                                    </button>
                                    <button type="button" @click="chartTab = 'dasha'"
                                            :class="chartTab === 'dasha' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        Dasha
                                    </button>
                                    <button type="button" @click="chartTab = 'panchanga'"
                                            :class="chartTab === 'panchanga' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        Panchanga
                                    </button>
                                </div>

                                <!-- Rasi D1 Chart Grid -->
                                <div x-show="chartTab === 'rasi'" x-cloak class="pt-1">
                                    <div class="grid grid-cols-4 grid-rows-4 gap-1 aspect-square max-w-[340px] sm:max-w-[400px] mx-auto bg-stone-950 p-1.5 rounded-lg border border-amber-600/40 text-[9px] sm:text-[10px]">
                                        <template x-for="(cell, cIdx) in [
                                            {r:12, name:'മീനം / Pisces'}, {r:1, name:'മേടം / Aries'}, {r:2, name:'ഇടവം / Taurus'}, {r:3, name:'മിഥുനം / Gemini'},
                                            {r:11, name:'കുംഭം / Aquarius'}, {center:true}, {center_skip:true}, {r:4, name:'കർക്കി / Cancer'},
                                            {r:10, name:'മകരം / Capricorn'}, {center_bottom:true}, {center_bottom_skip:true}, {r:5, name:'ചിങ്ങം / Leo'},
                                            {r:9, name:'ധനു / Sagittarius'}, {r:8, name:'വൃശ്ചികം / Scorpio'}, {r:7, name:'തുലാം / Libra'}, {r:6, name:'കന്നി / Virgo'}
                                        ]" :key="cIdx">
                                            <template x-if="cell.center">
                                                <div class="col-span-2 row-span-2 bg-gradient-to-br from-amber-950 to-stone-950 border border-amber-500/40 rounded flex flex-col items-center justify-center p-1 text-center shadow-inner">
                                                    <span class="text-amber-300 font-serif font-bold text-[11px] sm:text-xs">രാശി ചക്രം (D1)</span>
                                                    <span class="text-[8px] sm:text-[9px] text-amber-200/70 mt-0.5" x-text="calcResult?.name || 'Vedic Kundali'"></span>
                                                    <span class="text-[8px] text-amber-400/80 font-mono mt-0.5" x-text="'Lagna: ' + (calcResult?.lagna?.name_ml || calcResult?.lagna?.name_en || '')"></span>
                                                </div>
                                            </template>
                                            <template x-if="!cell.center && !cell.center_skip && !cell.center_bottom && !cell.center_bottom_skip">
                                                <div class="bg-stone-900 border rounded-sm p-1 flex flex-col justify-between overflow-hidden min-h-[50px] sm:min-h-[70px]"
                                                     :class="(calcResult?.lagna?.rasi_index === cell.r || calcResult?.lagna?.rasi === cell.r) ? 'border-amber-400 bg-amber-500/10 ring-1 ring-amber-400' : 'border-amber-800/30'">
                                                    <div class="flex items-center justify-between text-[8px] sm:text-[9px] text-amber-300/80 font-serif border-b border-amber-900/30 pb-0.5">
                                                        <span class="truncate font-semibold" x-text="cell.name"></span>
                                                        <span x-show="calcResult?.lagna?.rasi_index === cell.r || calcResult?.lagna?.rasi === cell.r"
                                                              class="bg-amber-400 text-stone-950 text-[7px] font-bold px-0.5 rounded leading-none">ലഗ്</span>
                                                    </div>
                                                    <div class="flex-1 flex flex-wrap content-start items-center gap-0.5 pt-0.5">
                                                        <template x-for="pl in (calcResult?.chart_grid_d1?.[cell.r] || [])" :key="pl.key">
                                                            <span class="px-1 py-0.2 rounded text-[7.5px] sm:text-[8.5px] font-mono leading-tight"
                                                                  :class="pl.key === 'As' ? 'bg-amber-400 text-stone-950 font-bold' : (pl.key === 'Md' ? 'bg-purple-900 text-purple-200' : 'bg-stone-800 text-amber-200 border border-amber-700/40')"
                                                                  x-text="pl.label + (pl.deg ? ' ' + pl.deg + '°' : '')"></span>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </template>
                                    </div>
                                </div>

                                <!-- Navamsha D9 Chart Grid -->
                                <div x-show="chartTab === 'navamsha'" x-cloak class="pt-1">
                                    <div class="grid grid-cols-4 grid-rows-4 gap-1 aspect-square max-w-[340px] sm:max-w-[400px] mx-auto bg-stone-950 p-1.5 rounded-lg border border-amber-600/40 text-[9px] sm:text-[10px]">
                                        <template x-for="(cell, cIdx) in [
                                            {r:12, name:'മീനം / Pisces'}, {r:1, name:'മേടം / Aries'}, {r:2, name:'ഇടവം / Taurus'}, {r:3, name:'മിഥുനം / Gemini'},
                                            {r:11, name:'കുംഭം / Aquarius'}, {center:true}, {center_skip:true}, {r:4, name:'കർക്കി / Cancer'},
                                            {r:10, name:'മകരം / Capricorn'}, {center_bottom:true}, {center_bottom_skip:true}, {r:5, name:'ചിങ്ങം / Leo'},
                                            {r:9, name:'ധനു / Sagittarius'}, {r:8, name:'വൃശ്ചികം / Scorpio'}, {r:7, name:'തുലാം / Libra'}, {r:6, name:'കന്നി / Virgo'}
                                        ]" :key="cIdx">
                                            <template x-if="cell.center">
                                                <div class="col-span-2 row-span-2 bg-gradient-to-br from-amber-950 to-stone-950 border border-amber-500/40 rounded flex flex-col items-center justify-center p-1 text-center shadow-inner">
                                                    <span class="text-amber-300 font-serif font-bold text-[11px] sm:text-xs">നവാംശ ചക്രം (D9)</span>
                                                    <span class="text-[8px] sm:text-[9px] text-amber-200/70 mt-0.5">Shadvarga Division 9</span>
                                                    <span class="text-[8px] text-amber-400/80 font-mono mt-0.5">Soul &amp; Marital Destiny</span>
                                                </div>
                                            </template>
                                            <template x-if="!cell.center && !cell.center_skip && !cell.center_bottom && !cell.center_bottom_skip">
                                                <div class="bg-stone-900 border border-amber-800/30 rounded-sm p-1 flex flex-col justify-between overflow-hidden min-h-[50px] sm:min-h-[70px]">
                                                    <div class="text-[8px] sm:text-[9px] text-amber-300/80 font-serif border-b border-amber-900/30 pb-0.5">
                                                        <span class="truncate font-semibold" x-text="cell.name"></span>
                                                    </div>
                                                    <div class="flex-1 flex flex-wrap content-start items-center gap-0.5 pt-0.5">
                                                        <template x-for="pl in (calcResult?.chart_grid_d9?.[cell.r] || [])" :key="pl.key">
                                                            <span class="px-1 py-0.2 rounded text-[7.5px] sm:text-[8.5px] font-mono leading-tight"
                                                                  :class="pl.key === 'As' ? 'bg-amber-400 text-stone-950 font-bold' : (pl.key === 'Md' ? 'bg-purple-900 text-purple-200' : 'bg-stone-800 text-amber-200 border border-amber-700/40')"
                                                                  x-text="pl.label"></span>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </template>
                                    </div>
                                </div>

                                <!-- Vimshottari Dasha Tab (Multi-Level Drilldown) -->
                                <div x-show="chartTab === 'dasha'" x-cloak class="space-y-2.5 text-xs">
                                    <!-- Birth Balance -->
                                    <div class="p-2.5 rounded-xl bg-amber-950/40 border border-amber-500/30">
                                        <span class="text-[10px] uppercase font-bold text-amber-300 block">Birth Balance (Garbhashishta Dasha):</span>
                                        <p class="text-white text-xs font-semibold mt-0.5"
                                           x-text="calcResult?.garbhashishta?.[('summary_' + readingLang)] || calcResult?.garbhashishta?.summary_en || calcResult?.garbhashishta?.summary_ml"></p>
                                    </div>

                                    <!-- Item 8: Current Live Dasha & Apahara -->
                                    <div class="p-3 rounded-xl bg-gradient-to-r from-[#17261d] to-[#121922] border border-emerald-500/40 space-y-1.5 shadow-md">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] uppercase font-bold text-emerald-300 flex items-center gap-1">
                                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                                <span>8. Current Active Cycle:</span>
                                            </span>
                                            <span class="text-[9.5px] font-mono text-emerald-300"
                                                  x-text="(calcResult?.active_dasha?.start_date || '') + ' to ' + (calcResult?.active_dasha?.end_date || '')"></span>
                                        </div>

                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 text-[10px]">
                                            <div class="p-1.5 rounded bg-black/40 border border-emerald-500/30">
                                                <span class="text-[8.5px] text-emerald-300/80 block uppercase">Mahadasha</span>
                                                <strong class="text-white block truncate"
                                                        x-text="calcResult?.active_dasha?.[('mahadasha_' + readingLang)] || calcResult?.active_dasha?.mahadasha_en || calcResult?.active_dasha?.mahadasha"></strong>
                                            </div>
                                            <div class="p-1.5 rounded bg-black/40 border border-emerald-500/30">
                                                <span class="text-[8.5px] text-emerald-300/80 block uppercase">Apahara</span>
                                                <strong class="text-amber-300 block truncate"
                                                        x-text="calcResult?.active_dasha?.[('antardasha_' + readingLang)] || calcResult?.active_dasha?.antardasha_en || calcResult?.active_dasha?.apahara"></strong>
                                            </div>
                                            <div class="p-1.5 rounded bg-black/40 border border-emerald-500/30">
                                                <span class="text-[8.5px] text-emerald-300/80 block uppercase">Pratyantar</span>
                                                <strong class="text-teal-300 block truncate"
                                                        x-text="calcResult?.active_dasha?.active_pratyantardasha?.[('name_' + readingLang)] || calcResult?.active_dasha?.active_pratyantardasha?.name_en || 'Pratyantar'"></strong>
                                            </div>
                                            <div class="p-1.5 rounded bg-black/40 border border-emerald-500/30">
                                                <span class="text-[8.5px] text-emerald-300/80 block uppercase">Sukshma</span>
                                                <strong class="text-sky-300 block truncate"
                                                        x-text="calcResult?.active_dasha?.active_sukshma?.[('name_' + readingLang)] || calcResult?.active_dasha?.active_sukshma?.name_en || 'Sukshma'"></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Item 7: 120-Year Vimshottari Mahadasha Timeline & Clickable Hierarchy -->
                                    <div class="space-y-1.5 pt-1">
                                        <div class="flex items-center justify-between text-[10px] text-amber-300 font-bold uppercase tracking-wider pb-0.5">
                                            <span>7. 120-Year Vimshottari Lifeline</span>
                                            <span class="text-[9px] text-amber-400/70 font-normal lowercase">Click Dasa &rarr; Antardasa &rarr; Sukshma</span>
                                        </div>

                                        <div class="space-y-1.5 max-h-[380px] overflow-y-auto pr-1">
                                            <template x-for="(maha, mIdx) in (calcResult?.dasha?.timeline || calcResult?.dasha?.mahadashas || [])" :key="mIdx">
                                                <div class="rounded-xl border transition-all overflow-hidden text-xs"
                                                     :class="maha.is_active ? 'bg-[#201235] border-amber-400/60 shadow-md' : 'bg-[#150a24] border-amber-500/20'">
                                                    
                                                    <!-- Level 1: Mahadasha Header (Clickable) -->
                                                    <button type="button" @click="toggleMaha(mIdx)"
                                                            class="w-full p-2.5 text-left flex items-center justify-between gap-2 hover:bg-amber-500/5 transition-colors cursor-pointer">
                                                        <div class="flex items-center space-x-2">
                                                            <span class="w-5 h-5 rounded-lg flex items-center justify-center font-bold text-[10px]"
                                                                  :class="maha.is_active ? 'bg-amber-400 text-stone-950 font-black' : 'bg-[#25153c] text-amber-300 border border-amber-500/30'"
                                                                  x-text="maha.lord_key || (mIdx + 1)"></span>
                                                            <div>
                                                                <div class="flex items-center gap-1.5">
                                                                    <span class="font-bold text-white text-xs"
                                                                          x-text="maha[('lord_' + readingLang)] || maha.lord_en || maha.lord_name_en"></span>
                                                                    <span class="text-[10px] text-amber-300/70 font-mono"
                                                                          x-text="'(' + (maha.duration_years || maha.years) + 'Y)'"></span>
                                                                    <template x-if="maha.is_active">
                                                                        <span class="px-1.5 py-0.2 rounded text-[7.5px] font-bold uppercase bg-amber-400 text-stone-950 animate-pulse">
                                                                            ★ Active
                                                                        </span>
                                                                    </template>
                                                                </div>
                                                                <p class="text-[9.5px] text-amber-200/60 font-mono">
                                                                    <span x-text="maha.start_date"></span> &rarr; <span x-text="maha.end_date"></span>
                                                                </p>
                                                            </div>
                                                        </div>

                                                        <div class="flex items-center space-x-1 text-[10px] text-amber-300">
                                                            <span class="underline" x-text="expandedMaha === mIdx ? '▲' : '▼'"></span>
                                                        </div>
                                                    </button>

                                                    <!-- Level 2: Antardashas (Apaharas) -->
                                                    <div x-show="expandedMaha === mIdx" x-collapse class="border-t border-amber-500/20 bg-[#0e0618] p-2 space-y-1">
                                                        <span class="text-[9px] font-bold uppercase tracking-wider text-amber-300 block pb-0.5">
                                                            Apaharas of this Dasa (Click for Pratyantardasa):
                                                        </span>

                                                        <template x-for="(antar, aIdx) in (maha.apaharas || maha.antardashas || [])" :key="aIdx">
                                                            <div class="rounded-lg border overflow-hidden"
                                                                 :class="antar.is_active ? 'bg-[#1e1333] border-amber-400/40' : 'bg-[#130922] border-amber-500/15'">
                                                                
                                                                <!-- Level 2 Row (Clickable) -->
                                                                <button type="button" @click="toggleAntar(mIdx + '-' + aIdx)"
                                                                        class="w-full p-2 text-left flex items-center justify-between gap-1 hover:bg-amber-500/5 transition-colors cursor-pointer text-[11px]">
                                                                    <div class="flex items-center space-x-1.5">
                                                                        <span class="text-[9px] font-bold text-amber-400" x-text="(aIdx + 1) + '.'"></span>
                                                                        <span class="font-medium text-white"
                                                                              x-text="antar[('sub_lord_' + readingLang)] || antar[('name_' + readingLang)] || antar.name_en"></span>
                                                                        <template x-if="antar.is_active">
                                                                            <span class="px-1 py-0.2 rounded text-[7px] font-bold uppercase bg-emerald-500/20 text-emerald-300">
                                                                                ● Live
                                                                            </span>
                                                                        </template>
                                                                    </div>
                                                                    <div class="flex items-center space-x-1.5 text-[9.5px] font-mono text-amber-200/70">
                                                                        <span><span x-text="antar.start_date"></span> &rarr; <span x-text="antar.end_date"></span></span>
                                                                        <span class="text-amber-400 font-bold" x-text="expandedAntar === (mIdx + '-' + aIdx) ? '▲' : '▶'"></span>
                                                                    </div>
                                                                </button>

                                                                <!-- Level 3: Pratyantardashas (Sub-sub periods) -->
                                                                <div x-show="expandedAntar === (mIdx + '-' + aIdx)" x-collapse class="border-t border-amber-500/15 bg-black/60 p-1.5 space-y-1">
                                                                    <span class="text-[8.5px] font-bold uppercase tracking-wider text-teal-300 block pb-0.5">
                                                                        9 Pratyantardasas (Click for Sukshma):
                                                                    </span>

                                                                    <template x-for="(praty, pIdx) in getPratyantardashas(antar)" :key="pIdx">
                                                                        <div class="rounded border p-1 text-[10px]"
                                                                             :class="praty.is_active ? 'bg-teal-950/40 border-teal-400/50 text-teal-100' : 'bg-[#10071d] border-amber-500/10 text-amber-200/80'">
                                                                            
                                                                            <!-- Level 3 Row (Clickable) -->
                                                                            <button type="button" @click="togglePraty(mIdx + '-' + aIdx + '-' + pIdx)"
                                                                                    class="w-full text-left flex items-center justify-between gap-1 cursor-pointer">
                                                                                <div class="flex items-center space-x-1">
                                                                                    <span class="text-[8px] text-teal-400" x-text="(pIdx + 1) + '.'"></span>
                                                                                    <span class="font-medium" x-text="praty[('name_' + readingLang)] || praty.name_en"></span>
                                                                                    <template x-if="praty.is_active">
                                                                                        <span class="text-[7px] text-teal-300 font-bold uppercase">★ Active</span>
                                                                                    </template>
                                                                                </div>
                                                                                <div class="flex items-center space-x-1 text-[9px] font-mono text-amber-300/80">
                                                                                    <span x-text="praty.start_date + ' → ' + praty.end_date"></span>
                                                                                    <span class="text-teal-300" x-text="expandedPraty === (mIdx + '-' + aIdx + '-' + pIdx) ? '▲' : '▶'"></span>
                                                                                </div>
                                                                            </button>

                                                                            <!-- Level 4: Sukshma Dashas (Micro-periods down to days) -->
                                                                            <div x-show="expandedPraty === (mIdx + '-' + aIdx + '-' + pIdx)" x-collapse class="border-t border-teal-500/20 bg-stone-950/90 p-1.5 mt-1 space-y-0.5">
                                                                                <span class="text-[8px] uppercase font-bold text-sky-300 block">
                                                                                    9 Sukshma Dashas (Short Periods):
                                                                                </span>
                                                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-0.5 pt-0.5">
                                                                                    <template x-for="(sukshma, sIdx) in getSukshmas(praty)" :key="sIdx">
                                                                                        <div class="p-1 rounded bg-[#171228] border text-[8.5px]"
                                                                                             :class="sukshma.is_active ? 'border-sky-400 text-sky-200 font-bold' : 'border-amber-500/10 text-amber-200/60'">
                                                                                            <span x-text="sukshma[('name_' + readingLang)] || sukshma.name_en"></span>:
                                                                                            <span class="font-mono" x-text="sukshma.start_date"></span>
                                                                                        </div>
                                                                                    </template>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </template>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <!-- Panchanga Tab -->
                                <div x-show="chartTab === 'panchanga'" x-cloak class="grid grid-cols-2 gap-2 text-xs">
                                    <div class="p-2 rounded-xl bg-[#231538] border border-amber-500/20">
                                        <span class="text-[10px] text-amber-300/80 block uppercase">Tithi</span>
                                        <span class="text-amber-200 font-semibold block text-xs mt-0.5"
                                              x-text="calcResult?.tithi?.name_ml || calcResult?.tithi?.name_en || 'Shukla Paksha'"></span>
                                    </div>
                                    <div class="p-2 rounded-xl bg-[#231538] border border-amber-500/20">
                                        <span class="text-[10px] text-amber-300/80 block uppercase">Nityayoga</span>
                                        <span class="text-amber-200 font-semibold block text-xs mt-0.5"
                                              x-text="calcResult?.nityayoga?.name_ml || calcResult?.nityayoga?.name_en || 'Siddha'"></span>
                                    </div>
                                    <div class="p-2 rounded-xl bg-[#231538] border border-amber-500/20">
                                        <span class="text-[10px] text-amber-300/80 block uppercase">Karana</span>
                                        <span class="text-amber-200 font-semibold block text-xs mt-0.5"
                                              x-text="calcResult?.karana?.name_ml || calcResult?.karana?.name_en || 'Bava'"></span>
                                    </div>
                                    <div class="p-2 rounded-xl bg-[#231538] border border-amber-500/20">
                                        <span class="text-[10px] text-amber-300/80 block uppercase">Ashtakavarga SAV</span>
                                        <span class="text-amber-200 font-semibold block text-xs mt-0.5"
                                              x-text="(calcResult?.ashtakavarga?.sav_total || 337) + ' Bindus (Total)'"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- LOCKED IN-DEPTH VEDIC CHAPTERS (TEASER CARDS) -->
                            <div class="space-y-2 pt-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-amber-300 flex items-center gap-1">
                                        <span>🔒</span>
                                        <span>In-Depth Vedic Chapters (Locked in Free Preview):</span>
                                    </span>
                                    <span class="text-[9px] text-amber-400/80 font-mono">Unlock in Certified PDF</span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <!-- Classical Yogas Teaser -->
                                    <div class="p-2.5 rounded-xl bg-[#1b0d2d] border border-amber-500/25 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between text-[10px]">
                                                <span class="font-bold text-amber-300">Classical Yogas</span>
                                                <span class="text-[9px] bg-amber-500/20 text-amber-300 px-1.5 py-0.2 rounded font-mono">🔒 Locked</span>
                                            </div>
                                            <p class="text-[10.5px] text-amber-100/90 mt-1 font-semibold"
                                               x-text="(calcResult?.yogas?.length || 3) + ' Auspicious Yogas Detected'"></p>
                                            <p class="text-[9px] text-amber-200/60 mt-0.5">Ruchaka, Gajakesari &amp; Dhana Yoga breakdown per Vedanga Jyothisham.</p>
                                        </div>
                                        <button type="button" @click="orderReportPlan('vedic-dob-profile-pdf-report', 100, 'Tier 2: ₹100 Vedic DOB Profile PDF')"
                                                class="mt-2 text-center text-[10px] font-bold text-amber-400 hover:text-amber-300 underline cursor-pointer">
                                            Unlock in ₹100 PDF &rarr;
                                        </button>
                                    </div>

                                    <!-- 12 Bhavas & Life Analysis Teaser -->
                                    <div class="p-2.5 rounded-xl bg-[#1b0d2d] border border-amber-500/25 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between text-[10px]">
                                                <span class="font-bold text-amber-300">12 Bhava Analysis</span>
                                                <span class="text-[9px] bg-amber-500/20 text-amber-300 px-1.5 py-0.2 rounded font-mono">🔒 Locked</span>
                                            </div>
                                            <p class="text-[10.5px] text-amber-100/90 mt-1 font-semibold">Tanu to Vyaya Bhavas</p>
                                            <p class="text-[9px] text-amber-200/60 mt-0.5">House cusps, Bhavasandhis, and Lordship placements for all 12 life spheres.</p>
                                        </div>
                                        <button type="button" @click="orderReportPlan('deluxe-vedic-jathakam-pdf-report', 500, 'Tier 3: ₹500 Deluxe Vedic Jathakam')"
                                                class="mt-2 text-center text-[10px] font-bold text-yellow-400 hover:text-yellow-300 underline cursor-pointer">
                                            Unlock in ₹500 Deluxe &rarr;
                                        </button>
                                    </div>

                                    <!-- 120-Year Vimshottari Timeline Teaser -->
                                    <div class="p-2.5 rounded-xl bg-[#1b0d2d] border border-amber-500/25 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between text-[10px]">
                                                <span class="font-bold text-amber-300">120-Year Lifeline</span>
                                                <span class="text-[9px] bg-amber-500/20 text-amber-300 px-1.5 py-0.2 rounded font-mono">🔒 Locked</span>
                                            </div>
                                            <p class="text-[10.5px] text-amber-100/90 mt-1 font-semibold">Mahadashas &amp; Apaharas</p>
                                            <p class="text-[9px] text-amber-200/60 mt-0.5">All 9 Mahadasha cycles with exact start/end dates from Janma Nakshatra.</p>
                                        </div>
                                        <button type="button" @click="orderReportPlan('vedic-dob-profile-pdf-report', 100, 'Tier 2: ₹100 Vedic DOB Profile PDF')"
                                                class="mt-2 text-center text-[10px] font-bold text-amber-400 hover:text-amber-300 underline cursor-pointer">
                                            Unlock in ₹100 PDF &rarr;
                                        </button>
                                    </div>

                                    <!-- Ashtakavarga & Transits Teaser -->
                                    <div class="p-2.5 rounded-xl bg-[#1b0d2d] border border-amber-500/25 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between text-[10px]">
                                                <span class="font-bold text-amber-300">Ashtakavarga Matrix</span>
                                                <span class="text-[9px] bg-amber-500/20 text-amber-300 px-1.5 py-0.2 rounded font-mono">🔒 Locked</span>
                                            </div>
                                            <p class="text-[10.5px] text-amber-100/90 mt-1 font-semibold">337 Samudaya Bindus</p>
                                            <p class="text-[9px] text-amber-200/60 mt-0.5">Kakshya system, planetary bindus &amp; Sade Sati mitigation advice.</p>
                                        </div>
                                        <button type="button" @click="orderReportPlan('deluxe-vedic-jathakam-pdf-report', 500, 'Tier 3: ₹500 Deluxe Vedic Jathakam')"
                                                class="mt-2 text-center text-[10px] font-bold text-yellow-400 hover:text-yellow-300 underline cursor-pointer">
                                            Unlock in ₹500 Deluxe &rarr;
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- 3-TIER VEDIC REPORT UPGRADE MATRIX -->
                            <div class="mt-4 pt-4 border-t border-amber-500/30">
                                <div class="text-center mb-3">
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-amber-300 bg-amber-500/15 px-3 py-0.5 rounded-full border border-amber-500/30">
                                        Choose Your Vedic Reading Tier
                                    </span>
                                    <h4 class="font-cinzel text-sm sm:text-base font-extrabold text-white mt-1">
                                        Complete Horoscope &amp; PDF Report Options
                                    </h4>
                                    <p class="text-[11px] text-amber-200/70 mt-0.5">
                                        Prepared by <strong>Dr. E. K. Raja Varma</strong> (Vidya Vachaspathi in Vedic Astrology)
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                    <!-- Tier 1: Free On-Site Overview -->
                                    <div class="p-3 rounded-2xl bg-[#1d102e] border border-amber-500/30 flex flex-col justify-between relative">
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[10px] font-bold text-amber-300 uppercase">Tier 1: Free</span>
                                                <span class="text-[9px] bg-emerald-500/20 text-emerald-300 px-1.5 py-0.5 rounded font-mono font-bold">Active</span>
                                            </div>
                                            <h5 class="font-bold text-white text-xs">Vedic Overview</h5>
                                            <div class="text-base font-extrabold text-amber-300 font-cinzel">₹0 <span class="text-[10px] text-amber-200/60 font-sans font-normal">Free</span></div>
                                            <ul class="text-[10px] text-amber-200/80 space-y-1 pt-1 border-t border-amber-500/10">
                                                <li>✓ Mulank &amp; Bhagyank</li>
                                                <li>✓ Surya Rasi sign</li>
                                                <li>✓ Life path &amp; career summary</li>
                                                <li>✓ Instant on-screen display</li>
                                            </ul>
                                        </div>
                                        <div class="mt-2.5 pt-2 border-t border-amber-500/10">
                                            <button type="button"
                                                    @click="document.getElementById('full-prediction-accordion')?.scrollIntoView({ behavior: 'smooth', block: 'start' })"
                                                    class="w-full text-center text-[10px] font-bold text-amber-300 bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 py-1.5 rounded-lg transition-all cursor-pointer flex items-center justify-center gap-1">
                                                <span>📜 Read Free Insights Below ↓</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Tier 2: ₹100 Comprehensive PDF Report -->
                                    <div class="p-3 rounded-2xl bg-gradient-to-b from-[#2a1342] to-[#1c0c2d] border-2 border-amber-400/60 shadow-lg flex flex-col justify-between relative transform hover:scale-[1.01] transition-transform">
                                        <div class="absolute -top-2.5 right-2 bg-gradient-to-r from-amber-400 to-yellow-400 text-black text-[9px] font-black px-2 py-0.5 rounded-full shadow">
                                            POPULAR
                                        </div>
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[10px] font-bold text-amber-300 uppercase">Tier 2: Certified</span>
                                            </div>
                                            <h5 class="font-bold text-white text-xs">Vedic DOB Profile PDF</h5>
                                            <div class="text-base font-extrabold text-amber-300 font-cinzel">₹100 <span class="text-[10px] text-amber-200/60 font-sans font-normal">One-time</span></div>
                                            <ul class="text-[10px] text-amber-100/90 space-y-1 pt-1 border-t border-amber-500/20">
                                                <li>✓ Complete 6+ Page certified report</li>
                                                <li>✓ 12-Month Personal Year forecast</li>
                                                <li>✓ Navagraha &amp; Lucky Gemstone guide</li>
                                                <li>✓ Instant PDF Download &amp; WhatsApp</li>
                                            </ul>
                                        </div>
                                        <div class="mt-2.5 pt-2 border-t border-amber-500/20">
                                            <button type="button"
                                                    :disabled="orderLoading"
                                                    @click="orderReportPlan('vedic-dob-profile-pdf-report', 100, 'Tier 2: ₹100 Vedic DOB Profile PDF')"
                                                    class="w-full py-2 px-2 rounded-xl text-[11px] font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow transition-all flex items-center justify-center space-x-1 cursor-pointer">
                                                <template x-if="orderLoading">
                                                    <svg class="animate-spin h-3.5 w-3.5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                </template>
                                                <template x-if="!orderLoading">
                                                    <span>📄 Download ₹100 PDF</span>
                                                </template>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Tier 3: ₹500 Deluxe Kundali & Doctor Consultation -->
                                    <div class="p-3 rounded-2xl bg-gradient-to-b from-[#33134e] to-[#1b0a2c] border-2 border-yellow-400/70 shadow-xl flex flex-col justify-between relative transform hover:scale-[1.01] transition-transform">
                                        <div class="absolute -top-2.5 right-2 bg-gradient-to-r from-yellow-300 to-amber-400 text-black text-[9px] font-black px-2 py-0.5 rounded-full shadow">
                                            DELUXE
                                        </div>
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[10px] font-bold text-yellow-300 uppercase">Tier 3: Deluxe</span>
                                            </div>
                                            <h5 class="font-bold text-white text-xs">Deluxe Vedic Jathakam</h5>
                                            <div class="text-base font-extrabold text-yellow-300 font-cinzel">₹500 <span class="text-[10px] text-amber-200/60 font-sans font-normal">All-Inclusive</span></div>
                                            <ul class="text-[10px] text-amber-100/90 space-y-1 pt-1 border-t border-amber-500/20">
                                                <li>✓ <strong>Lagna Chakra &amp; 12 Bhavas</strong></li>
                                                <li>✓ <strong>Janma Nakshatra &amp; Pada</strong></li>
                                                <li>✓ Dasa-Bhukthi life timeline</li>
                                                <li>✓ <strong>Priority WhatsApp Doctor Review</strong></li>
                                            </ul>
                                        </div>
                                        <div class="mt-2.5 pt-2 border-t border-amber-500/20">
                                            <button type="button"
                                                    :disabled="orderLoading"
                                                    @click="orderReportPlan('deluxe-vedic-jathakam-pdf-report', 500, 'Tier 3: ₹500 Deluxe Vedic Jathakam')"
                                                    class="w-full py-2 px-2 rounded-xl text-[11px] font-extrabold text-black bg-gradient-to-r from-yellow-300 via-amber-400 to-yellow-500 hover:from-yellow-200 hover:to-amber-300 shadow-lg transition-all flex items-center justify-center space-x-1 cursor-pointer">
                                                <template x-if="orderLoading">
                                                    <svg class="animate-spin h-3.5 w-3.5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                </template>
                                                <template x-if="!orderLoading">
                                                    <span>👑 Get ₹500 Deluxe</span>
                                                </template>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FULL ON-SITE PREDICTION READER ACCORDION/TABS -->
                            <div id="full-prediction-accordion" class="mt-4 pt-4 border-t border-amber-500/30 text-xs scroll-mt-20"
                                 x-data="{ readTab: 'yogas' }">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-bold text-amber-300 text-xs flex items-center space-x-1.5">
                                        <span>📜</span>
                                        <span>Dr. Raja Varma's Vedic Life Reading:</span>
                                    </span>
                                    <span class="text-[10px] text-amber-300 font-bold bg-amber-500/20 px-2 py-0.5 rounded-full border border-amber-500/30">Free Vedanga Insights</span>
                                </div>

                                <!-- 6 Multi-Perspective Tabs for in-depth engagement -->
                                <div class="grid grid-cols-3 sm:grid-cols-6 gap-1 p-1 bg-[#190d28] rounded-xl border border-amber-500/20 mb-3 text-[10px]">
                                    <button type="button" @click="readTab = 'yogas'"
                                            :class="readTab === 'yogas' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        👑 Yogas
                                    </button>
                                    <button type="button" @click="readTab = 'transits'"
                                            :class="readTab === 'transits' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        🪐 Transits
                                    </button>
                                    <button type="button" @click="readTab = 'life'"
                                            :class="readTab === 'life' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        🌟 Life Path
                                    </button>
                                    <button type="button" @click="readTab = 'career'"
                                            :class="readTab === 'career' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        💼 Career
                                    </button>
                                    <button type="button" @click="readTab = 'love'"
                                            :class="readTab === 'love' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        💖 Marriage
                                    </button>
                                    <button type="button" @click="readTab = 'mantra'"
                                            :class="readTab === 'mantra' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-amber-200/70 hover:text-white'"
                                            class="py-1 px-1 rounded-lg text-center transition-all cursor-pointer">
                                        💎 Remedies
                                    </button>
                                </div>

                                <!-- Tab Content Card (Display in selected language) -->
                                <div class="p-3.5 rounded-xl bg-[#231538] border border-amber-500/25 text-[11px] leading-relaxed max-h-72 sm:max-h-80 overflow-y-auto space-y-3 text-amber-100/90">
                                    <!-- TAB 1: CLASSICAL YOGAS & GULIKA PHALAM -->
                                    <div x-show="readTab === 'yogas'" class="space-y-2.5">
                                        <div class="flex items-center justify-between border-b border-amber-500/20 pb-1">
                                            <span class="font-bold text-amber-300">
                                                <span x-show="readingLang === 'en'">Classical Planetary Yogas Detected:</span>
                                                <span x-show="readingLang === 'ml'">ജാതകത്തിൽ തെളിഞ്ഞ ക്ലാസിക്കൽ യോഗങ്ങൾ:</span>
                                                <span x-show="readingLang === 'ta'">கண்டறியப்பட்ட யோகங்கள்:</span>
                                                <span x-show="readingLang === 'hi'">जन्मपत्रिका में उपस्थित शास्त्रीय योग:</span>
                                            </span>
                                            <span class="text-[9px] text-amber-400 font-mono" x-text="(calcResult?.yogas?.length || 0) + ' Yogas Active'"></span>
                                        </div>

                                        <!-- Loop through all detected yogas -->
                                        <template x-if="calcResult?.yogas && calcResult?.yogas.length > 0">
                                            <div class="space-y-2">
                                                <template x-for="y in calcResult.yogas" :key="y.title_en || y.name_en">
                                                    <div class="p-2.5 rounded-lg bg-amber-950/40 border border-amber-500/30">
                                                        <div class="flex items-center justify-between text-xs">
                                                            <strong class="text-amber-300 font-bold"
                                                                    x-text="'★ ' + (readingLang === 'ml' ? (y.name_ml || y.title_ml || y.name_en) : (y.name_en || y.title_en))"></strong>
                                                            <span class="text-[9px] bg-amber-500/20 text-amber-300 px-1.5 py-0.2 rounded font-mono">Vedic Yoga</span>
                                                        </div>
                                                        <p class="text-[10.5px] text-amber-100/90 mt-1 leading-relaxed"
                                                           x-text="readingLang === 'ml' ? (y.description_ml || y.content_ml || y.description_en) : (y.description_en || y.content_en)"></p>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>

                                        <!-- Gulika / Maandhi Diagnostic -->
                                        <template x-if="calcResult?.vedanga_predictions?.gulika?.phala">
                                            <div class="p-2.5 rounded-lg bg-[#1a0f2b] border border-purple-500/30">
                                                <div class="flex items-center justify-between text-xs">
                                                    <strong class="text-purple-300 font-bold flex items-center gap-1">
                                                        <span>🪐</span>
                                                        <span>Gulika (Maandhi) Phalam — Kerala System:</span>
                                                    </strong>
                                                    <span class="text-[9px] text-purple-300 font-mono"
                                                          x-text="'Bhava ' + (calcResult?.vedanga_predictions?.gulika?.bhava || 1)"></span>
                                                </div>
                                                <p class="text-[10.5px] text-amber-100/90 mt-1 leading-relaxed"
                                                   x-text="calcResult?.vedanga_predictions?.gulika?.phala_translations?.[readingLang] || calcResult?.vedanga_predictions?.gulika?.phala"></p>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- TAB 2: CURRENT TRANSITS & SHANI GOCHARA -->
                                    <div x-show="readTab === 'transits'" x-cloak class="space-y-2.5">
                                        <div class="flex items-center justify-between border-b border-amber-500/20 pb-1">
                                            <span class="font-bold text-amber-300">
                                                <span x-show="readingLang === 'en'">Current Planetary Transits (Gochara from Janma Rasi):</span>
                                                <span x-show="readingLang === 'ml'">നിലവിലെ ഗ്രഹപ്പകർച്ച (ജന്മരാശിയിൽ നിന്നുള്ള ഗോചരഫലം):</span>
                                                <span x-show="readingLang === 'ta'">தற்போதைய கோச்சார பலன்:</span>
                                                <span x-show="readingLang === 'hi'">वर्तमान गोचर फल (जन्म राशि से):</span>
                                            </span>
                                            <span class="text-[9px] text-amber-400 font-mono" x-text="calcResult?.moon_sign?.name_en || 'Janma Rasi'"></span>
                                        </div>

                                        <!-- Live Saturn Transit Status -->
                                        <template x-if="calcResult?.vedanga_predictions?.gocharaphala?.saturn_special">
                                            <div class="p-3 rounded-xl border"
                                                 :class="calcResult?.vedanga_predictions?.gocharaphala?.saturn_special?.is_ezhara_shani ? 'bg-amber-950/60 border-amber-500/50' : 'bg-[#180e28] border-amber-500/20'">
                                                <div class="flex items-center justify-between text-xs mb-1">
                                                    <span class="font-bold text-amber-300 flex items-center gap-1">
                                                        <span>⚠️</span>
                                                        <span>Shani Gochara (ശനി ഗോചര വിചാരം):</span>
                                                    </span>
                                                    <span class="text-[9px] px-2 py-0.5 rounded font-bold uppercase font-mono"
                                                          :class="calcResult?.vedanga_predictions?.gocharaphala?.saturn_special?.is_ezhara_shani ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : 'bg-emerald-500/20 text-emerald-300'">
                                                        <span x-text="calcResult?.vedanga_predictions?.gocharaphala?.saturn_special?.is_ezhara_shani ? ('7½ Shani: ' + calcResult?.vedanga_predictions?.gocharaphala?.saturn_special?.phase) : 'Shani Favorable'"></span>
                                                    </span>
                                                </div>
                                                <p class="text-[11px] text-amber-100/95 leading-relaxed mt-1"
                                                   x-text="readingLang === 'ml' ? (calcResult?.vedanga_predictions?.gocharaphala?.saturn_special?.remedy_ml || calcResult?.vedanga_predictions?.gocharaphala?.saturn_special?.remedy_en) : calcResult?.vedanga_predictions?.gocharaphala?.saturn_special?.remedy_en"></p>
                                            </div>
                                        </template>

                                        <!-- Planetary Transits from Moon -->
                                        <template x-if="calcResult?.vedanga_predictions?.gocharaphala?.planets">
                                            <div class="space-y-1.5 pt-1">
                                                <span class="text-[10px] uppercase font-bold text-amber-300 block">7 Planetary Influences from Moon:</span>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                                    <template x-for="gp in calcResult.vedanga_predictions.gocharaphala.planets" :key="gp.name_en">
                                                        <div class="p-2 rounded bg-[#1c0f2f] border border-amber-500/15 flex items-center justify-between text-[10px]">
                                                            <div>
                                                                <strong class="text-amber-200" x-text="readingLang === 'ml' ? gp.name_ml : gp.name_en"></strong>
                                                                <span class="text-amber-400/80 font-mono" x-text="' (' + gp.house_from_moon + 'th)'"></span>
                                                            </div>
                                                            <span class="font-bold font-mono text-[9px] px-1.5 py-0.2 rounded"
                                                                  :class="gp.effective_favorable ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300'"
                                                                  x-text="gp.status_text"></span>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- TAB 3: LIFE PATH & TANU BHAVA -->
                                    <div x-show="readTab === 'life'" x-cloak class="space-y-2">
                                        <p class="font-bold text-amber-300 mb-1"
                                           x-text="calcResult?.archetype?.[readingLang] || calcResult?.archetype?.en || calcResult?.archetype"></p>
                                        <p class="leading-relaxed"
                                           x-text="calcResult?.personality_prediction?.[readingLang] || calcResult?.personality_prediction?.en || calcResult?.traits?.[readingLang] || calcResult?.traits"></p>

                                        <template x-if="calcResult?.vedanga_predictions?.bhavas?.[1]">
                                            <div class="p-2.5 rounded-lg bg-amber-950/30 border border-amber-500/20 mt-2">
                                                <strong class="text-amber-300 text-[10px] uppercase block">
                                                    <span x-show="readingLang === 'en'">1st Bhava (Tanu / Physical Vitality):</span>
                                                    <span x-show="readingLang === 'ml'">1-ാം ഭാവം (തനു ഭാവം / ദേഹബലവും വ്യക്തിത്വവും):</span>
                                                    <span x-show="readingLang === 'ta'">1-ஆம் பாவம் (தனு பாவம் / தேக பலம்):</span>
                                                    <span x-show="readingLang === 'hi'">प्रथम भाव (तनु भाव / शारीरिक स्वास्थ्य):</span>
                                                </strong>
                                                <p class="text-[10.5px] text-amber-100/90 mt-0.5 leading-relaxed"
                                                   x-text="calcResult?.vedanga_predictions?.bhavas[1]?.lord_phala_translations?.[readingLang] || calcResult?.vedanga_predictions?.bhavas[1]?.lord_phala || calcResult?.vedanga_predictions?.bhavas[1]?.meta?.['significance_' + readingLang] || 'Ascendant indicates good health, endurance, and decisive initiative.'"></p>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- TAB 4: CAREER & WEALTH -->
                                    <div x-show="readTab === 'career'" x-cloak class="space-y-2">
                                        <p class="font-bold text-amber-300 mb-1">
                                            <span x-show="readingLang === 'en'">Career &amp; Wealth Horizon:</span>
                                            <span x-show="readingLang === 'ml'">തൊഴിൽ &amp; സാമ്പത്തിക ഭാവിലക്ഷണങ്ങൾ:</span>
                                            <span x-show="readingLang === 'ta'">தொழில் மற்றும் நிதி முன்னேற்றம்:</span>
                                            <span x-show="readingLang === 'hi'">आजीविका एवं धन समृद्धि:</span>
                                        </p>
                                        <p class="leading-relaxed"
                                           x-text="calcResult?.career_prediction?.[readingLang] || calcResult?.career_prediction?.en || calcResult?.career_prediction"></p>

                                        <template x-if="calcResult?.vedanga_predictions?.bhavas?.[10]">
                                            <div class="p-2.5 rounded-lg bg-amber-950/30 border border-amber-500/20 mt-2">
                                                <strong class="text-amber-300 text-[10px] uppercase block">
                                                    <span x-show="readingLang === 'en'">10th Bhava (Karma / Profession):</span>
                                                    <span x-show="readingLang === 'ml'">10-ാം ഭാവം (കർമ്മ ഭാവം / തൊഴിലും ഉന്നതിയും):</span>
                                                    <span x-show="readingLang === 'ta'">10-ஆம் பாவம் (கர்ம பாவம் / தொழில் மற்றும் கீர்த்தி):</span>
                                                    <span x-show="readingLang === 'hi'">दशम भाव (कर्म भाव / आजीविका एवं प्रतिष्ठा):</span>
                                                </strong>
                                                <p class="text-[10.5px] text-amber-100/90 mt-0.5 leading-relaxed"
                                                   x-text="calcResult?.vedanga_predictions?.bhavas[10]?.lord_phala_translations?.[readingLang] || calcResult?.vedanga_predictions?.bhavas[10]?.lord_phala || calcResult?.vedanga_predictions?.bhavas[10]?.meta?.['significance_' + readingLang] || ''"></p>
                                            </div>
                                        </template>

                                        <template x-if="calcResult?.vedanga_predictions?.wealth_sources && calcResult.vedanga_predictions.wealth_sources.length > 0">
                                            <div class="p-2.5 rounded-lg bg-amber-950/30 border border-amber-500/20 mt-2">
                                                <strong class="text-amber-300 text-[10px] uppercase block">
                                                    <span x-show="readingLang === 'en'">Vedanga Wealth Sources (Page 103):</span>
                                                    <span x-show="readingLang === 'ml'">ധനാഗമ മാർഗ്ഗങ്ങൾ (വേദാംഗ ജ്യോതിഷം പേജ് 103):</span>
                                                    <span x-show="readingLang === 'ta'">வேதாங்க செல்வ வழிகள் (பக்கம் 103):</span>
                                                    <span x-show="readingLang === 'hi'">वेदांग धनागम साधन (पृष्ठ 103):</span>
                                                </strong>
                                                <template x-for="(w, wIdx) in calcResult.vedanga_predictions.wealth_sources" :key="wIdx">
                                                    <p class="text-[10.5px] text-amber-100/90 mt-0.5" x-text="'• ' + (typeof w === 'object' ? (w[readingLang] || w.en || Object.values(w)[0]) : w)"></p>
                                                </template>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- TAB 5: MARRIAGE & HARMONY -->
                                    <div x-show="readTab === 'love'" x-cloak class="space-y-2">
                                        <p class="font-bold text-amber-300 mb-1">
                                            <span x-show="readingLang === 'en'">Relationship &amp; Family Harmony:</span>
                                            <span x-show="readingLang === 'ml'">ദാമ്പത്യം &amp; കുടുംബസമാധാനം:</span>
                                            <span x-show="readingLang === 'ta'">குடும்பம் மற்றும் தாம்பத்திய ஒற்றுமை:</span>
                                            <span x-show="readingLang === 'hi'">पारिवारिक सुख एवं दांपत्य सामंजस्य:</span>
                                        </p>
                                        <p class="leading-relaxed"
                                           x-text="calcResult?.relationship_prediction?.[readingLang] || calcResult?.relationship_prediction?.en || calcResult?.relationship_prediction"></p>

                                        <template x-if="calcResult?.vedanga_predictions?.bhavas?.[7]">
                                            <div class="p-2.5 rounded-lg bg-amber-950/30 border border-amber-500/20 mt-2">
                                                <strong class="text-amber-300 text-[10px] uppercase block">
                                                    <span x-show="readingLang === 'en'">7th Bhava (Kalathra / Spousal Concord):</span>
                                                    <span x-show="readingLang === 'ml'">7-ാം ഭാവം (കളത്ര ഭാവം / ദാമ്പത്യ സൗഖ്യം):</span>
                                                    <span x-show="readingLang === 'ta'">7-ஆம் பாவம் (களத்திர பாவம் / திருமண வாழ்வு):</span>
                                                    <span x-show="readingLang === 'hi'">सप्तम भाव (कलत्र भाव / दांपत्य सुख):</span>
                                                </strong>
                                                <p class="text-[10.5px] text-amber-100/90 mt-0.5 leading-relaxed"
                                                   x-text="calcResult?.vedanga_predictions?.bhavas[7]?.lord_phala_translations?.[readingLang] || calcResult?.vedanga_predictions?.bhavas[7]?.lord_phala || calcResult?.vedanga_predictions?.bhavas[7]?.meta?.['significance_' + readingLang] || '7th house promotes mutual fidelity, shared spiritual ideals, and enduring domestic tranquility.'"></p>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- TAB 6: REMEDIES & MANTRAS -->
                                    <div x-show="readTab === 'mantra'" x-cloak class="space-y-2.5">
                                        <div>
                                            <span class="font-bold text-amber-300">
                                                <span x-show="readingLang === 'en'">Prescribed Gemstone:</span>
                                                <span x-show="readingLang === 'ml'">നിർദ്ദേശിക്കുന്ന രത്നം:</span>
                                                <span x-show="readingLang === 'ta'">பரிந்துரைக்கப்படும் ரத்தினம்:</span>
                                                <span x-show="readingLang === 'hi'">अनुशंसित रत्न:</span>
                                            </span>
                                            <span class="font-semibold text-white ml-1"
                                                  x-text="(readingLang === 'ta' ? (calcResult?.gemstone_ta || calcResult?.gemstone_en) : (readingLang === 'hi' ? (calcResult?.gemstone_hi || calcResult?.gemstone_en) : (readingLang === 'ml' ? calcResult?.gemstone_ml : calcResult?.gemstone_en)))"></span>
                                            <p class="text-[10px] text-amber-200/70 mt-0.5"
                                               x-text="'Wearing Rule: ' + (calcResult?.wearing_rule?.[readingLang] || calcResult?.wearing_rule?.en || (typeof calcResult?.wearing_rule === 'string' ? calcResult?.wearing_rule : '') || 'Wear on prescribed finger during the planet\'s auspicious morning Hora.')"></p>
                                        </div>

                                        <!-- Doctor Remedy Guidance -->
                                        <div class="p-2.5 rounded-lg bg-amber-950/40 border border-amber-500/25">
                                            <span class="text-[10px] uppercase font-bold text-amber-300 block mb-0.5">
                                                <span x-show="readingLang === 'en'">Spiritual Remedy by Dr. E. K. Raja Varma:</span>
                                                <span x-show="readingLang === 'ml'">ഡോ. രാജവർമ്മ നിർദ്ദേശിക്കുന്ന പരിഹാരം:</span>
                                                <span x-show="readingLang === 'ta'">டாக்டர் ராஜா வர்மாவின் ஆன்மீக பரிகாரம்:</span>
                                                <span x-show="readingLang === 'hi'">डॉ. राजा वर्मा द्वारा अनुशंसित उपाय:</span>
                                            </span>
                                            <p class="text-[10.5px] text-amber-100/90 leading-relaxed"
                                               x-text="calcResult?.doctor_remedy?.[readingLang] || calcResult?.doctor_remedy?.en || calcResult?.doctor_remedy"></p>
                                        </div>

                                        <template x-if="calcResult?.mantra_sanskrit">
                                            <div class="p-2 rounded-lg bg-amber-950/60 border border-amber-500/30 text-center">
                                                <span class="text-[9px] uppercase tracking-wider text-amber-400 block font-bold">Navagraha Beej Mantra</span>
                                                <p class="font-serif text-xs text-amber-200 mt-0.5" x-text="calcResult?.mantra_sanskrit"></p>
                                                <p class="text-[9.5px] italic text-amber-300/80 font-mono" x-text="calcResult?.mantra_translit"></p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Dr. E. K. Raja Varma & Reveal Service Needed -->
                            <div class="pt-3 border-t border-amber-500/30 space-y-3">
                                
                                <div class="p-3.5 rounded-2xl bg-gradient-to-b from-[#1c102a] to-[#12081d] border-2 border-emerald-500/40 shadow-xl space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-emerald-300 flex items-center space-x-1.5">
                                            <span>💬</span>
                                            <span>Connect with Dr. E. K. Raja Varma on WhatsApp</span>
                                        </span>
                                        <span class="text-[10px] bg-emerald-500/20 text-emerald-300 px-2.5 py-0.5 rounded-full border border-emerald-500/30 font-semibold">
                                            Direct Astro Guidance
                                        </span>
                                    </div>

                                    <!-- REVEALED SERVICE NEEDED DROPDOWN -->
                                    <div>
                                        <label class="block font-semibold text-amber-200 text-xs mb-1">
                                            Service Needed:
                                        </label>
                                        <select x-model="calcService" @change="onServiceChange"
                                                class="w-full px-3 py-2 rounded-xl bg-[#28153d] border border-amber-500/40 text-amber-100 font-semibold text-xs focus:outline-none focus:border-amber-400 transition-colors">
                                            <option value="Accurate Predictions">Accurate Predictions</option>
                                            <option value="Jathakam Reports">Jathakam Reports (Birth Chart Analysis)</option>
                                            <option value="Marriage Match Reports">Marriage Match Reports (Porutham)</option>
                                            <option value="Gem Prediction Reports">Gem Prediction Reports (Lucky Gemstone)</option>
                                            <option value="Muhoorthams">Auspicious Muhoorthams</option>
                                            <option value="Comprehensive Astro Consultation">Comprehensive Vedic Astro Consultation</option>
                                        </select>
                                    </div>

                                    <!-- 1-Click WhatsApp Consultation Button -->
                                    <a :href="getDoctorWhatsAppUrl()"
                                       target="_blank"
                                       class="w-full py-3 px-4 rounded-xl font-extrabold text-xs text-white bg-gradient-to-r from-emerald-600 via-green-600 to-emerald-500 hover:from-emerald-500 hover:to-green-400 shadow-lg shadow-emerald-950/60 flex items-center justify-center space-x-2 transition-all cursor-pointer">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.585 1.961.947 2.796.947 3.179 0 5.766-2.587 5.767-5.766.001-3.181-2.586-5.767-5.767-5.767zm0 10.373c-.768 0-1.637-.251-2.327-.661l-.167-.099-1.58.414.422-1.539-.109-.174c-.453-.722-.693-1.564-.693-2.55 0-2.539 2.066-4.605 4.606-4.605 2.54 0 4.606 2.066 4.606 4.606 0 2.54-2.066 4.608-4.755 4.608z"/>
                                        </svg>
                                        <span>Contact Dr. E. K. Raja Varma on WhatsApp</span>
                                    </a>
                                </div>

                                <!-- Deliver to Visitor's Own WhatsApp Button -->
                                <template x-if="calcPhone">
                                    <a :href="getVisitorOwnWhatsAppUrl()"
                                       target="_blank"
                                       class="w-full py-2.5 px-3 rounded-xl font-bold text-xs text-amber-200 bg-[#25163b] hover:bg-[#311c4e] border border-amber-500/40 flex items-center justify-center space-x-2 transition-all shadow-md">
                                        <span>📩</span>
                                        <span>Send Report to My WhatsApp (<span x-text="calcPhone"></span>)</span>
                                    </a>
                                </template>

                                <!-- Voluntary WhatsApp Saver if skipped earlier -->
                                <template x-if="!calcPhone">
                                    <div class="p-3 rounded-2xl bg-[#201033] border border-amber-500/30 space-y-2">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-bold text-amber-200 flex items-center gap-1.5">
                                                <span>📩</span>
                                                <span>Save summary card to your WhatsApp:</span>
                                            </span>
                                            <span class="text-[9px] text-amber-400 font-mono">100% Free</span>
                                        </div>
                                        <div class="flex gap-2">
                                            <input type="tel" x-model="calcPhone" placeholder="Your WhatsApp (+91...)"
                                                   class="flex-1 px-3 py-2 rounded-xl bg-[#2c1647] border border-amber-500/30 text-white text-xs font-mono placeholder-amber-200/40 focus:outline-none focus:border-amber-400">
                                            <a :href="getVisitorOwnWhatsAppUrl()" target="_blank"
                                               :class="(!calcPhone || calcPhone.trim().length < 8) ? 'opacity-40 pointer-events-none' : ''"
                                               class="px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 text-white font-bold text-xs flex items-center gap-1 shadow-md transition-all cursor-pointer whitespace-nowrap">
                                                <span>Send</span> &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </template>

                                <!-- Reader Share to WhatsApp Button -->
                                <a :href="getReaderShareWhatsAppUrl()"
                                   target="_blank"
                                   class="w-full py-2.5 px-3 rounded-xl font-bold text-xs text-emerald-200 bg-[#14261f] hover:bg-[#1a332a] border border-emerald-500/40 flex items-center justify-center space-x-2 transition-all shadow-md">
                                    <span>📲</span>
                                    <span>Share Report with Friends / WhatsApp Status</span>
                                </a>

                                <!-- Open Full Dedicated Prediction Page -->
                                <a :href="(calcResult?.report_url || ('{{ url('/prediction') }}/' + calcResult?.consultation_id)) + '?lang=' + readingLang"
                                   class="w-full py-2.5 px-3 rounded-xl font-bold text-xs text-[#1a1128] bg-gradient-to-r from-amber-300 to-yellow-400 hover:from-amber-200 hover:to-yellow-300 shadow-md flex items-center justify-center space-x-2 transition-all">
                                    <span>📜 Read &amp; Print Full Dedicated Report on Site</span>
                                </a>
                            </div>

                            <!-- Recalculate Button -->
                            <button @click="resetCalculator" class="w-full text-center text-xs text-amber-300/70 hover:text-amber-200 underline pt-1">
                                🔄 Calculate for another Date of Birth
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 1.5: Official IVAF Lifetime Membership Certificate (Just Below Hero) -->
    <!-- ========================================================================= -->
    <section id="ivaf-certificate" class="relative py-14 sm:py-18 bg-gradient-to-b from-[#140a24] via-[#1c0f30] to-[#180a1c] border-t-2 border-amber-400/50 shadow-2xl overflow-hidden">
        <div class="absolute inset-0 bg-radial from-amber-500/10 via-transparent to-transparent pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-8 space-y-2.5">
                <div class="inline-flex items-center space-x-2 text-xs uppercase tracking-widest text-amber-300 font-bold bg-amber-500/20 px-4 py-1.5 rounded-full border border-amber-400/40 shadow-md">
                    <span>🏛️</span>
                    <span>Official International & Indian Vedic Astrology Recognition</span>
                    <span>•</span>
                    <span>Membership No.: 11009</span>
                </div>
                <h2 class="font-cinzel text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                    Certificate of Life Time Membership — <span class="gold-gradient-text">IVAF</span>
                </h2>
                <p class="text-xs sm:text-sm text-amber-100/85 leading-relaxed">
                    Honored with <strong>Life Time Membership (No. 11009)</strong> by the <strong>International Vedic Astrology Federation (IVAF)</strong> / <strong>Indian Vedic Astrology Federation (IVAF)</strong> (USA • India • Australia) under <em>OLAPP (Oath to Learn Astrology through Psychoanalysis Process)</em> — presented to <strong>Dr. E. K. Raja Varma</strong>.
                </p>
            </div>

            <!-- Certificate Frame Card -->
            <div class="card-gold-frame rounded-3xl p-4 sm:p-7 bg-gradient-to-b from-[#231338]/95 to-[#130920]/95 border-2 border-amber-400/60 shadow-2xl max-w-4xl mx-auto">
                <div class="relative rounded-2xl overflow-hidden bg-white p-2 sm:p-3 shadow-2xl border-2 border-amber-400">
                    <a href="{{ asset('images/ivaf-certificate-11009.jpg') }}" target="_blank" rel="noopener noreferrer" class="block group" title="Click to open full-resolution IVAF Certificate">
                        <img src="{{ asset('images/ivaf-certificate-11009.jpg') }}"
                             alt="IVAF - International Vedic Astrology Federation Certificate of Life Time Membership - Dr. E. K. Raja Varma (Membership No. 11009)"
                             class="w-full h-auto object-contain rounded-xl transition-transform duration-300 group-hover:scale-[1.01]">
                    </a>
                </div>

                <div class="mt-5 flex flex-col sm:flex-row items-center justify-between gap-4 pt-3 border-t border-amber-500/25 text-center sm:text-left">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/40 text-[11px] font-bold">
                                ✓ IVAF Life Member #11009
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 text-[11px] font-bold">
                                OYMIVAF | LTMIVAF | AMIVAF | PMIVAF | PTMIVAF
                            </span>
                        </div>
                        <p class="text-xs text-amber-100/75">
                            Conferred upon <strong>Dr. E. K. Raja Varma</strong> in recognition of outstanding dedication to Vedic Astrology.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-2.5 shrink-0">
                        <a href="{{ asset('images/ivaf-certificate-11009.jpg') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="px-4 py-2.5 rounded-xl text-xs font-bold text-amber-200 bg-[#24143a] border border-amber-400/40 hover:bg-amber-500/20 transition-all">
                            🔍 View Full Certificate ↗
                        </a>
                        <button type="button"
                                @click="$dispatch('open-booking-modal', { service: 'Accurate Predictions' })"
                                class="px-5 py-2.5 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-lg transition-all">
                            💳 Pay & Book Consultation
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 2: Achievement Announcement / Credential Banner                   -->
    <!-- ========================================================================= -->
    <!-- SECTION 2: Academic Honor & Convocation Record Showcase                   -->
    <!-- ========================================================================= -->
    <section id="academic-honors" class="relative py-16 bg-gradient-to-b from-[#180a1c] via-[#240b1a] to-[#120a1c] border-y-2 border-amber-500/40 shadow-2xl overflow-hidden">
        <!-- Subtle sacred background accents -->
        <div class="absolute inset-0 bg-radial from-amber-500/5 via-transparent to-transparent pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
                <div class="inline-flex items-center space-x-2 text-xs uppercase tracking-widest text-amber-300 font-bold bg-amber-500/20 px-4 py-1.5 rounded-full border border-amber-400/40 shadow-md">
                    <span class="animate-pulse">🥇</span>
                    <span>Academic Honor & Convocation Record</span>
                    <span>•</span>
                    <span>27th September 2026</span>
                </div>
                <h2 class="font-cinzel text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                    Vidya Vachaspathi Gold Medalist & Ph.D. in Vedic Astrology
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-transparent via-amber-400 to-transparent mx-auto"></div>
                <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed max-w-2xl mx-auto">
                    Awarded the prestigious <strong>Gold Medal in Vidya Vachaspathi</strong> examination at <em>Shree Maharshi College of Vedic Astrology, Udaipur, Rajasthan</em>, and conferred <strong>Doctorate of Philosophy (Ph.D.)</strong> with specialisation in <strong>Online Astro Counselling</strong> by <em>IAMA Open University, Florida</em>.
                </p>
            </div>

            <!-- Two Convocation Document Cards Displayed Compactly Without Cropping -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto items-stretch mb-8">
                
                <!-- Document 1: Convocation Felicitation & Certificate -->
                <div class="card-gold-frame rounded-2xl p-4 sm:p-5 flex flex-col justify-between bg-gradient-to-b from-[#1f112c]/90 to-[#12081d]/95 backdrop-blur-md hover:border-amber-400/80 transition-all duration-300 group shadow-xl">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between pb-2.5 border-b border-amber-500/20">
                            <div class="flex items-center space-x-2">
                                <span class="text-lg">📜</span>
                                <span class="font-cinzel text-xs sm:text-sm font-bold text-amber-200">Convocation Record & Honor</span>
                            </div>
                            <span class="text-[10px] font-semibold text-amber-400/90 bg-amber-400/10 px-2 py-0.5 rounded-full border border-amber-400/30">
                                27 Sep 2026
                            </span>
                        </div>

                        <!-- Compact Uncropped Image Container -->
                        <div class="relative w-full rounded-xl bg-[#0b0412] p-2 border border-amber-500/20 flex items-center justify-center h-48 sm:h-56 overflow-hidden group-hover:border-amber-400/50 transition-colors">
                            <a href="{{ asset('storage/media/images/screenshot-2026-10-22-084835-yzdRy8.webp') }}" target="_blank" class="block h-full w-full flex items-center justify-center group/img">
                                <img src="{{ asset('storage/media/images/screenshot-2026-10-22-084835-yzdRy8.webp') }}"
                                     alt="Academic Honor & Convocation Record - Dr. E. K. Raja Varma"
                                     onerror="this.onerror=null; this.src='{{ asset('images/convocation-record-1.webp') }}';"
                                     class="max-h-full max-w-full h-auto w-auto object-contain mx-auto rounded-lg shadow-md transition-transform duration-300 group-hover/img:scale-105">
                            </a>
                        </div>

                        <p class="text-[11px] text-amber-100/75 leading-relaxed text-center sm:text-left">
                            Official convocation felicitation credential confirming Vidya Vachaspathi distinction and university recognition.
                        </p>
                    </div>

                    <div class="pt-3 mt-3 border-t border-amber-500/20 flex items-center justify-between">
                        <span class="text-[10px] text-amber-300/75">Click image to expand</span>
                        <a href="{{ asset('storage/media/images/screenshot-2026-10-22-084835-yzdRy8.webp') }}" target="_blank"
                           class="text-xs font-bold text-amber-300 hover:text-amber-100 flex items-center space-x-1 transition-colors">
                            <span>Open Full Record</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>

                <!-- Document 2: Examination Merit & Degree Credential -->
                <div class="card-gold-frame rounded-2xl p-4 sm:p-5 flex flex-col justify-between bg-gradient-to-b from-[#1f112c]/90 to-[#12081d]/95 backdrop-blur-md hover:border-amber-400/80 transition-all duration-300 group shadow-xl">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between pb-2.5 border-b border-amber-500/20">
                            <div class="flex items-center space-x-2">
                                <span class="text-lg">🏅</span>
                                <span class="font-cinzel text-xs sm:text-sm font-bold text-amber-200">Vidya Vachaspathi Merit Credential</span>
                            </div>
                            <span class="text-[10px] font-semibold text-amber-400/90 bg-amber-400/10 px-2 py-0.5 rounded-full border border-amber-400/30">
                                Gold Medalist
                            </span>
                        </div>

                        <!-- Compact Uncropped Image Container -->
                        <div class="relative w-full rounded-xl bg-[#0b0412] p-2 border border-amber-500/20 flex items-center justify-center h-48 sm:h-56 overflow-hidden group-hover:border-amber-400/50 transition-colors">
                            <a href="{{ asset('storage/media/images/vidya-vachaspathi-examination-gm9NIB.webp') }}" target="_blank" class="block h-full w-full flex items-center justify-center group/img">
                                <img src="{{ asset('storage/media/images/vidya-vachaspathi-examination-gm9NIB.webp') }}"
                                     alt="Vidya Vachaspathi Examination Gold Medal Merit - Dr. E. K. Raja Varma"
                                     onerror="this.onerror=null; this.src='{{ asset('images/convocation-record-2.webp') }}';"
                                     class="max-h-full max-w-full h-auto w-auto object-contain mx-auto rounded-lg shadow-md transition-transform duration-300 group-hover/img:scale-105">
                            </a>
                        </div>

                        <p class="text-[11px] text-amber-100/75 leading-relaxed text-center sm:text-left">
                            Shree Maharshi College of Vedic Astrology Vidya Vachaspathi examination record highlighting first-rank academic excellence.
                        </p>
                    </div>

                    <div class="pt-3 mt-3 border-t border-amber-500/20 flex items-center justify-between">
                        <span class="text-[10px] text-amber-300/75">Click image to expand</span>
                        <a href="{{ asset('storage/media/images/vidya-vachaspathi-examination-gm9NIB.webp') }}" target="_blank"
                           class="text-xs font-bold text-amber-300 hover:text-amber-100 flex items-center space-x-1 transition-colors">
                            <span>Open Full Record</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Bottom Direct Consultation Bar -->
            <div class="p-4 sm:p-6 rounded-2xl bg-gradient-to-r from-amber-500/15 via-yellow-400/10 to-amber-950/40 border border-amber-400/40 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <div class="space-y-1">
                    <h3 class="font-cinzel text-base sm:text-lg font-bold text-amber-200">
                        Consult with Vidya Vachaspathi Gold Medalist Dr. E. K. Raja Varma
                    </h3>
                    <p class="text-xs text-amber-100/75">
                        Experience authentic traditional Vedic predictive astrology and personal counseling via phone or WhatsApp worldwide.
                    </p>
                </div>
                <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I saw your Academic Honor and Convocation Gold Medal credentials. I would like to book a consultation.') }}"
                   target="_blank"
                   class="shrink-0 px-6 py-3 rounded-xl font-bold text-xs sm:text-sm text-[#1a1128] bg-gradient-to-r from-amber-300 to-yellow-400 hover:from-amber-200 hover:to-yellow-300 shadow-lg hover:shadow-amber-400/30 transition-all flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.585 1.961.947 2.796.947 3.179 0 5.766-2.587 5.767-5.766.001-3.181-2.586-5.767-5.767-5.767zm0 10.373c-.768 0-1.637-.251-2.327-.661l-.167-.099-1.58.414.422-1.539-.109-.174c-.453-.722-.693-1.564-.693-2.55 0-2.539 2.066-4.605 4.606-4.605 2.54 0 4.606 2.066 4.606 4.606 0 2.54-2.066 4.608-4.755 4.608z"/>
                    </svg>
                    <span>Consult on WhatsApp (7907052160)</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 3: Our Core Services Section                                      -->
    <!-- ========================================================================= -->
    <section id="services" class="py-24 bg-[#120a1c] relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/30">
                    Prophetic Vedic Offerings
                </span>
                <h2 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-white">
                    Our Core Astrological Services
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-transparent via-amber-400 to-transparent mx-auto"></div>
                <p class="text-xs sm:text-sm text-amber-100/70 leading-relaxed">
                    Personalized consultations crafted through deep computational Parashara astrology and compassionate psychological counselling by <strong>Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)</strong>.
                </p>
            </div>

            <!-- 5 Core Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                <div class="card-gold-frame rounded-3xl p-7 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-600 via-amber-400 to-yellow-300 p-0.5 shadow-lg group-hover:scale-110 transition-transform">
                                <div class="w-full h-full rounded-2xl bg-[#1c122c] flex items-center justify-center text-amber-300 text-2xl font-bold">
                                    @if($loop->iteration == 1) 🔮
                                    @elseif($loop->iteration == 2) 📜
                                    @elseif($loop->iteration == 3) 💍
                                    @elseif($loop->iteration == 4) 💎
                                    @else ⏳
                                    @endif
                                </div>
                            </div>
                            <span class="font-cinzel text-xs font-bold text-amber-400/50 group-hover:text-amber-300 transition-colors">
                                #0{{ $loop->iteration }}
                            </span>
                        </div>

                        <h3 class="font-cinzel text-xl font-bold text-white group-hover:text-amber-300 transition-colors">
                            {{ $service->title }}
                        </h3>

                        <p class="text-xs sm:text-sm text-amber-100/75 leading-relaxed">
                            {{ $service->description }}
                        </p>
                    </div>

                    <!-- Step 1 Payment Option -> Step 2 Consultation Window CTA -->
                    <div class="pt-6 mt-6 border-t border-amber-500/20 space-y-2">
                        <button type="button"
                                @click="$dispatch('open-booking-modal', { service: '{{ addslashes($service->title) }}' })"
                                class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-md flex items-center justify-center space-x-2 transition-all">
                            <span>💳</span>
                            <span>Pay & Book Consultation</span>
                        </button>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="https://razorpay.me/@covilakamastrology"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="py-2 px-3 rounded-xl text-[11px] font-bold text-blue-200 bg-blue-600/20 border border-blue-400/30 hover:bg-blue-600/30 text-center transition-all">
                                🔗 Razorpay.me
                            </a>
                            <a href="https://wa.me/917907052160?text={{ rawurlencode(str_replace('DR.', 'Dr.', $service->whatsapp_prefill ?: 'Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I would like to consult regarding ' . $service->title)) }}"
                               target="_blank"
                               class="py-2 px-3 rounded-xl text-[11px] font-bold text-emerald-200 bg-emerald-600/20 border border-emerald-400/30 hover:bg-emerald-600/30 text-center transition-all">
                                💬 WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- 6th Card: Online Astro Counselling Specialization Card -->
                <div class="card-gold-frame rounded-3xl p-7 flex flex-col justify-between group bg-gradient-to-b from-[#2a133d]/70 to-[#1c0f2a]/90">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-600 via-amber-400 to-yellow-300 p-0.5 shadow-lg group-hover:scale-110 transition-transform">
                                <div class="w-full h-full rounded-2xl bg-[#1c122c] flex items-center justify-center text-amber-300 text-2xl font-bold">
                                    🎓
                                </div>
                            </div>
                            <span class="font-cinzel text-xs font-bold text-amber-400/50">#Ph.D.</span>
                        </div>

                        <h3 class="font-cinzel text-xl font-bold text-white group-hover:text-amber-300 transition-colors">
                            Online Astro Counselling
                        </h3>

                        <p class="text-xs sm:text-sm text-amber-100/75 leading-relaxed">
                            Specialized doctoral thesis domain of Dr. E. K. Raja Varma. Holistic psychological support, career re-orientation, anxiety reduction, and confidential life path navigation via voice/video.
                        </p>
                    </div>

                    <div class="pt-6 mt-6 border-t border-amber-500/20 space-y-2">
                        <button type="button"
                                @click="$dispatch('open-booking-modal', { service: 'Comprehensive Astro Counselling' })"
                                class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 to-yellow-400 hover:from-amber-200 hover:to-yellow-300 shadow-md flex items-center justify-center space-x-2 transition-all">
                            <span>💳</span>
                            <span>Pay & Book Counselling Slot</span>
                        </button>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="https://razorpay.me/@covilakamastrology"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="py-2 px-3 rounded-xl text-[11px] font-bold text-blue-200 bg-blue-600/20 border border-blue-400/30 hover:bg-blue-600/30 text-center transition-all">
                                🔗 Razorpay.me
                            </a>
                            <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma, I would like to book an Online Astro Counselling session.') }}"
                               target="_blank"
                               class="py-2 px-3 rounded-xl text-[11px] font-bold text-emerald-200 bg-emerald-600/20 border border-emerald-400/30 hover:bg-emerald-600/30 text-center transition-all">
                                💬 WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 4: "Why Covilakam Astrology" Section                             -->
    <!-- ========================================================================= -->
    <section id="why-covilakam" class="py-24 bg-[#0d0716] relative border-t border-amber-500/20 overflow-hidden">
        <!-- Background subtle glow -->
        <div class="absolute -left-40 top-1/2 -translate-y-1/2 w-96 h-96 bg-amber-600/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: Authority Highlights -->
                <div class="lg:col-span-5 space-y-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/30">
                        Pillars of Excellence
                    </span>
                    <h2 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                        Why Choose <br><span class="gold-gradient-text">Covilakam Astrology?</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed">
                        At Covilakam Astrology, you are guided personally by <strong>Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)</strong>. Unlike automated computer horoscopes, each chart is calculated and contemplated manually with pure devotion and academic exactitude.
                    </p>

                    <!-- Core Credential Badges -->
                    <div class="space-y-3 pt-2">
                        <div class="flex items-start space-x-3 p-3 rounded-2xl bg-[#1b102c]/80 border border-amber-500/30">
                            <span class="text-amber-400 text-lg">🥇</span>
                            <div>
                                <h4 class="font-bold text-xs sm:text-sm text-white">Vidya Vachaspathi Gold Medalist</h4>
                                <p class="text-[11px] text-amber-200/70">Shree Maharshi College of Vedic Astrology, Udaipur, Rajasthan (27th Sept 2026).</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3 p-3 rounded-2xl bg-[#1b102c]/80 border border-amber-500/30">
                            <span class="text-amber-400 text-lg">🎓</span>
                            <div>
                                <h4 class="font-bold text-xs sm:text-sm text-white">Ph.D. in Vedic Astrology (Online Astro Counselling)</h4>
                                <p class="text-[11px] text-amber-200/70">Conferred by Indian Astrology and Maharshi Academics (IAMA) Open University, Florida.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3 p-3 rounded-2xl bg-[#1b102c]/80 border border-amber-500/30">
                            <span class="text-amber-400 text-lg">🌐</span>
                            <div>
                                <h4 class="font-bold text-xs sm:text-sm text-white">IVAF Life Member (ID: 11009) & Practitioner Since 2022</h4>
                                <p class="text-[11px] text-amber-200/70">International Vedic Astrology Federation (IVAF) fellowship adhering to highest ethical privacy standards.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Detailed Qualifications Matrix -->
                <div class="lg:col-span-7">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($qualifications as $qual)
                        <div class="p-5 rounded-2xl bg-[#160d24] border border-amber-500/30 hover:border-amber-400/80 transition-all hover:-translate-y-1 shadow-lg">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                    {{ $qual->badge_text ?? 'Credential' }}
                                </span>
                                <span class="text-[11px] text-amber-400 font-mono">{{ $qual->year }}</span>
                            </div>
                            <h3 class="font-cinzel text-sm sm:text-base font-bold text-white mb-1">
                                {{ $qual->title }}
                            </h3>
                            <p class="text-xs text-amber-300/80 font-medium mb-2">
                                {{ $qual->institution }}
                            </p>
                            <p class="text-xs text-amber-100/70 leading-relaxed">
                                {{ $qual->highlights }}
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 5: Unified YouTube Video Gallery (STRICT PLACEMENT RULE)          -->
    <!-- MUST appear IMMEDIATELY after "Why Covilakam Astrology"                  -->
    <!-- Video 1: "ഓൺലൈൻ അസ്ട്രോളജി"                                             -->
    <!-- Video 2: "ഇവ ചെയ്തില്ലെങ്കിൽ സ്ത്രീകൾക്ക് ദോഷം ആണോ ?"                  -->
    <!-- ========================================================================= -->
    <!-- ========================================================================= -->
    <!-- SECTION 5: Unified YouTube Video Gallery (STRICT PLACEMENT RULE)          -->
    <!-- MUST appear IMMEDIATELY after "Why Covilakam Astrology"                  -->
    <!-- Video 1: "ഓൺലൈൻ അസ്ട്രോളജി : ഗുണങ്ങളും ദോഷങ്ങളും" (Featured Hero)        -->
    <!-- Video 2: "ഇവ ചെയ്തില്ലെങ്കിൽ സ്ത്രീകൾക്ക് ദോഷം ആണോ ?"                  -->
    <!-- Videos 3-7: Authentic Malayalam Vedic Astrology Discourses               -->
    <!-- ========================================================================= -->
    <section id="videos" class="py-24 bg-[#12091c] relative border-t border-amber-500/20 overflow-hidden"
             x-data="{
                 activeVideoModal: false,
                 currentVideo: {
                     id: '',
                     title: '',
                     youtube_id: '',
                     description: '',
                     duration: '',
                     sort_order: 1
                 },
                 openVideo(video) {
                     this.currentVideo = video;
                     this.activeVideoModal = true;
                     document.body.style.overflow = 'hidden';
                 },
                 closeVideo() {
                     this.activeVideoModal = false;
                     document.body.style.overflow = 'auto';
                     setTimeout(() => {
                         this.currentVideo = { id: '', title: '', youtube_id: '', description: '', duration: '', sort_order: 1 };
                     }, 200);
                 }
             }"
             @keydown.escape.window="closeVideo()">

        <!-- Ambient Cosmic Background Glows -->
        <div class="absolute -top-32 right-0 w-[500px] h-[500px] bg-amber-500/10 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute -bottom-32 left-0 w-[500px] h-[500px] bg-purple-700/10 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-amber-300 bg-amber-500/10 px-4 py-1.5 rounded-full border border-amber-500/30 shadow-lg shadow-amber-500/5">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                    <span>Official YouTube Discourses</span>
                    <span>•</span>
                    <span>Dr. E. K. Raja Varma</span>
                </div>
                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight">
                    Vedic Astrology <span class="gold-gradient-text">Video Gallery</span>
                </h2>
                <div class="w-28 h-1 bg-gradient-to-r from-transparent via-amber-400 to-transparent mx-auto"></div>
                <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed font-sans">
                    Watch illuminating Malayalam video discourses by <strong>Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)</strong> covering online astro-counselling, remedies, Kaalapurusha Vaastu, marriage compatibility, and Raja Yogas.
                </p>
                <div class="pt-2">
                    <a href="{{ route('videos.index') }}"
                       class="inline-flex items-center space-x-2 px-5 py-2 rounded-full text-xs font-bold text-amber-200 bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/40 hover:border-amber-300 transition-all shadow-md group">
                        <span>🎬 Explore Full Video Gallery ({{ $videos->count() }} Discourses)</span>
                        <span class="text-amber-400 group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                </div>
            </div>

            @php
                $featuredVideo = $videos->firstWhere('sort_order', 1) ?? $videos->first();
                $gridVideos = $videos->filter(function($v) use ($featuredVideo) {
                    return $v->id !== ($featuredVideo->id ?? null);
                });
                $previewVideos = $gridVideos->take(3);
            @endphp

            @if($featuredVideo)
            <!-- FEATURED HERO VIDEO CARD (Video 1 - STRICTLY FIRST) -->
            <div class="mb-14">
                <div class="relative rounded-3xl p-1 bg-gradient-to-r from-amber-500/40 via-yellow-400/50 to-amber-600/30 shadow-2xl shadow-amber-950/40">
                    <div class="rounded-[22px] bg-[#160d26] overflow-hidden border border-amber-500/40">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 items-center">
                            
                            <!-- Thumbnail with Glowing Play Overlay (Left / Top) -->
                            <div class="lg:col-span-7 relative group cursor-pointer overflow-hidden bg-black aspect-video"
                                 @click="openVideo({
                                     id: '{{ $featuredVideo->id }}',
                                     title: '{{ addslashes($featuredVideo->title) }}',
                                     youtube_id: '{{ $featuredVideo->youtube_id }}',
                                     description: '{{ addslashes($featuredVideo->description) }}',
                                     duration: '{{ $featuredVideo->duration ?? 'Discourse' }}',
                                     sort_order: {{ $featuredVideo->sort_order }}
                                 })">
                                <img src="https://img.youtube.com/vi/{{ $featuredVideo->youtube_id }}/hqdefault.jpg"
                                     alt="{{ $featuredVideo->title }}"
                                     class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                                
                                <!-- Glowing Play Button -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-amber-500 to-yellow-400 p-1 shadow-2xl group-hover:scale-110 transition-transform duration-300 shadow-amber-500/50">
                                        <div class="w-full h-full rounded-full bg-[#1a1128] flex items-center justify-center text-amber-300 pl-1">
                                            <svg class="w-8 h-8 fill-current drop-shadow" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Duration Badge -->
                                @if($featuredVideo->duration)
                                <div class="absolute bottom-4 right-4 px-2.5 py-1 rounded-md bg-black/80 backdrop-blur-sm border border-white/20 text-white font-mono text-[11px] font-bold">
                                    {{ $featuredVideo->duration }}
                                </div>
                                @endif

                                <!-- Click to Play Hint -->
                                <div class="absolute bottom-4 left-4 flex items-center space-x-2 text-xs font-semibold text-amber-300 bg-[#160d26]/80 px-3 py-1 rounded-full border border-amber-500/40">
                                    <span>▶ Click to Watch Discourse</span>
                                </div>
                            </div>

                            <!-- Content Info (Right / Bottom) -->
                            <div class="lg:col-span-5 p-8 sm:p-10 space-y-5">
                                <div class="flex items-center space-x-2">
                                    <span class="px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-gradient-to-r from-amber-400 to-yellow-500 text-[#1a1128] shadow-md shadow-amber-500/30">
                                        ★ Featured Insight • Online Astro Counselling
                                    </span>
                                </div>

                                <h3 class="font-['Noto_Sans_Malayalam',sans-serif] text-xl sm:text-2xl font-bold text-white leading-relaxed">
                                    {{ $featuredVideo->title }}
                                </h3>

                                <p class="font-['Noto_Sans_Malayalam',sans-serif] text-xs sm:text-sm text-amber-100/80 leading-loose">
                                    {{ $featuredVideo->description }}
                                </p>

                                <div class="pt-3 flex flex-wrap gap-3">
                                    <button type="button"
                                            @click="openVideo({
                                                id: '{{ $featuredVideo->id }}',
                                                title: '{{ addslashes($featuredVideo->title) }}',
                                                youtube_id: '{{ $featuredVideo->youtube_id }}',
                                                description: '{{ addslashes($featuredVideo->description) }}',
                                                duration: '{{ $featuredVideo->duration ?? 'Discourse' }}',
                                                sort_order: {{ $featuredVideo->sort_order }}
                                            })"
                                            class="px-5 py-3 rounded-xl font-bold text-xs text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-xl hover:shadow-amber-500/30 transition-all flex items-center space-x-2">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        <span>Play Video in Modal</span>
                                    </button>

                                    <a href="{{ route('videos.index') }}"
                                       class="px-4 py-3 rounded-xl text-xs font-bold text-amber-300 bg-[#160d26] border border-amber-500/40 hover:border-amber-300 hover:text-white transition-all flex items-center space-x-2">
                                        <span>🎬</span>
                                        <span>Watch All Videos</span>
                                    </a>

                                    <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I watched your YouTube video: "' . $featuredVideo->title . '" and would like to ask a question.') }}"
                                       target="_blank"
                                       class="px-4 py-3 rounded-xl text-xs font-semibold text-amber-200 bg-[#201335] border border-amber-500/40 hover:border-amber-300 hover:text-white transition-all flex items-center space-x-2">
                                        <span class="text-emerald-400">💬</span>
                                        <span>Consult Dr. E. K. Raja Varma</span>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- CURATED PREVIEW GRID FOR HOME PAGE (With Watch All Action) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($previewVideos as $video)
                <div class="rounded-3xl p-0.5 bg-gradient-to-b from-amber-500/30 via-amber-500/10 to-purple-900/20 hover:from-amber-400/60 hover:to-amber-600/30 transition-all duration-300 group shadow-xl">
                    <div class="rounded-[22px] bg-[#160d26] h-full flex flex-col justify-between overflow-hidden border border-amber-500/20 group-hover:border-amber-400/50 transition-colors">
                        
                        <div>
                            <!-- Thumbnail with Play Overlay -->
                            <div class="relative aspect-video bg-black cursor-pointer overflow-hidden"
                                 @click="openVideo({
                                     id: '{{ $video->id }}',
                                     title: '{{ addslashes($video->title) }}',
                                     youtube_id: '{{ $video->youtube_id }}',
                                     description: '{{ addslashes($video->description) }}',
                                     duration: '{{ $video->duration ?? 'Discourse' }}',
                                     sort_order: {{ $video->sort_order }}
                                 })">
                                <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/hqdefault.jpg"
                                     alt="{{ $video->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transform group-hover:scale-108 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                                <!-- Play Button Overlay -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-tr from-amber-500 to-yellow-400 p-0.5 shadow-xl group-hover:scale-115 transition-transform duration-300">
                                        <div class="w-full h-full rounded-full bg-[#1a1128]/90 flex items-center justify-center text-amber-300 pl-0.5">
                                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Badge & Duration -->
                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $video->sort_order == 2 ? 'bg-amber-400 text-black font-extrabold' : 'bg-[#160d26]/90 border border-amber-500/40 text-amber-300' }}">
                                        {{ $video->sort_order == 2 ? 'Key Insight #2' : 'Video #' . $video->sort_order }}
                                    </span>
                                </div>

                                @if($video->duration)
                                <div class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-black/80 text-[10px] font-mono text-white/90 border border-white/20">
                                    {{ $video->duration }}
                                </div>
                                @endif
                            </div>

                            <!-- Card Body -->
                            <div class="p-6 space-y-3">
                                <h3 class="font-['Noto_Sans_Malayalam',sans-serif] text-base font-bold text-white group-hover:text-amber-300 transition-colors leading-snug line-clamp-2">
                                    {{ $video->title }}
                                </h3>

                                <p class="font-['Noto_Sans_Malayalam',sans-serif] text-xs text-amber-100/70 line-clamp-3 leading-relaxed">
                                    {{ $video->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="px-6 pb-6 pt-2 space-y-2.5 border-t border-amber-500/10">
                            <div class="flex items-center justify-between text-[11px]">
                                <button type="button"
                                        @click="openVideo({
                                            id: '{{ $video->id }}',
                                            title: '{{ addslashes($video->title) }}',
                                            youtube_id: '{{ $video->youtube_id }}',
                                            description: '{{ addslashes($video->description) }}',
                                            duration: '{{ $video->duration ?? 'Discourse' }}',
                                            sort_order: {{ $video->sort_order }}
                                        })"
                                        class="text-amber-400 hover:text-amber-200 font-semibold flex items-center space-x-1 transition-colors">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <span>Play Video</span>
                                </button>

                                <a href="https://youtu.be/{{ $video->youtube_id }}"
                                   target="_blank"
                                   class="text-red-400 hover:text-red-300 flex items-center space-x-1 transition-colors">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                    <span>YouTube</span>
                                </a>
                            </div>

                            <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I watched your YouTube video: "' . $video->title . '" and would like to ask a question.') }}"
                               target="_blank"
                               class="w-full py-2 px-3 rounded-xl text-[11px] font-semibold text-amber-200/90 bg-[#211335] border border-amber-500/30 hover:border-amber-400 hover:text-white flex items-center justify-center space-x-1.5 transition-all">
                                <span class="text-emerald-400">💬</span>
                                <span>Ask Dr. E. K. Raja Varma</span>
                            </a>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            <!-- PROMINENT "WATCH ALL" CINEMA BUTTON & CHANNEL LINK -->
            <div class="mt-14 text-center space-y-4">
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <!-- High Impact Watch All Button -->
                    <a href="{{ route('videos.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center space-x-3 px-8 py-4 rounded-2xl bg-gradient-to-r from-amber-400 via-yellow-400 to-amber-500 hover:from-amber-300 hover:to-yellow-300 text-[#140b22] font-black text-sm uppercase tracking-wider shadow-2xl shadow-amber-500/30 hover:scale-105 transition-all duration-300 group">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span>Watch All Vedic Astrology Videos ({{ $videos->count() }})</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>

                    <!-- YouTube Channel Link -->
                    <a href="https://www.youtube.com/@CovilakamAstrology"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center space-x-2.5 px-6 py-4 rounded-2xl bg-[#160d26] border border-red-500/50 hover:border-red-400 text-white font-bold text-xs uppercase tracking-wider shadow-xl hover:shadow-red-500/20 transition-all">
                        <span class="w-6 h-6 rounded-full bg-red-600 flex items-center justify-center text-white shrink-0">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </span>
                        <span>YouTube Channel</span>
                    </a>
                </div>

                <p class="text-xs text-amber-200/60 font-medium">
                    Explore all discourses with Malayalam commentary, topic search, and interactive video player.
                </p>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- INTERACTIVE ALPINE.JS LIGHTBOX VIDEO PLAYER MODAL                         -->
        <!-- Plays video embedded directly on the website with autoplay                -->
        <!-- ========================================================================= -->
        <div x-show="activeVideoModal"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog" aria-modal="true">
            
            <!-- Backdrop -->
            <div x-show="activeVideoModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeVideo()"
                 class="fixed inset-0 bg-black/85 backdrop-blur-md transition-opacity"></div>

            <div class="flex min-h-full items-center justify-center p-3 sm:p-6 text-center">
                <div x-show="activeVideoModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                     @click.stop
                     class="relative transform overflow-hidden rounded-3xl bg-[#160d26] border-2 border-amber-500/50 text-left shadow-2xl transition-all w-full max-w-4xl p-4 sm:p-6 my-8">
                    
                    <!-- Modal Header Bar -->
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-amber-500/20">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></span>
                            <span class="font-cinzel text-xs font-bold uppercase tracking-wider text-amber-300">
                                Covilakam Astrology Video Player
                            </span>
                        </div>

                        <!-- Close Button -->
                        <button type="button"
                                @click="closeVideo()"
                                class="w-8 h-8 rounded-full bg-[#201335] border border-amber-500/30 text-amber-300 hover:text-white hover:bg-amber-500/20 flex items-center justify-center text-sm font-bold transition-colors">
                            ✕
                        </button>
                    </div>

                    <!-- 16:9 Video Embed Player -->
                    <div class="relative pb-[56.25%] h-0 bg-black rounded-2xl overflow-hidden border border-amber-500/30 shadow-2xl">
                        <template x-if="activeVideoModal && currentVideo.youtube_id">
                            <iframe class="absolute top-0 left-0 w-full h-full"
                                    :src="'https://www.youtube-nocookie.com/embed/' + currentVideo.youtube_id + '?autoplay=1&rel=0'"
                                    :title="currentVideo.title"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                            </iframe>
                        </template>
                    </div>

                    <!-- Video Details & Actions -->
                    <div class="mt-4 space-y-3">
                        <h3 class="font-['Noto_Sans_Malayalam',sans-serif] text-lg sm:text-xl font-bold text-white leading-snug"
                            x-text="currentVideo.title">
                        </h3>

                        <p class="font-['Noto_Sans_Malayalam',sans-serif] text-xs sm:text-sm text-amber-100/80 leading-relaxed max-h-36 overflow-y-auto pr-2"
                           x-text="currentVideo.description">
                        </p>

                        <!-- Action Buttons -->
                        <div class="pt-3 border-t border-amber-500/20 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <a :href="'https://www.youtube.com/watch?v=' + currentVideo.youtube_id"
                               target="_blank"
                               class="text-xs text-red-400 hover:text-red-300 flex items-center space-x-1.5 font-semibold">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                <span>Watch Directly on YouTube Channel</span>
                            </a>

                            <div class="flex items-center space-x-2 w-full sm:w-auto">
                                <a :href="'https://wa.me/917907052160?text=' + encodeURIComponent('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I watched your YouTube video: &quot;' + currentVideo.title + '&quot; and would like to ask a question.')"
                                   target="_blank"
                                   class="w-full sm:w-auto px-5 py-2.5 rounded-xl font-bold text-xs text-[#1a1128] bg-gradient-to-r from-emerald-400 to-green-500 hover:from-emerald-300 hover:to-green-400 shadow-lg flex items-center justify-center space-x-2 transition-all">
                                    <span>💬 Consult Dr. E. K. Raja Varma on WhatsApp</span>
                                </a>

                                <button type="button"
                                        @click="closeVideo()"
                                        class="px-4 py-2.5 rounded-xl text-xs font-semibold text-amber-200 bg-[#201335] border border-amber-500/30 hover:border-amber-400 transition-colors">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 5.5: Dr. E. K. Raja Varma's Books & Publications                  -->
    <!-- Authentic Malayalam Literary, Philosophical & Audio Works                 -->
    <!-- ========================================================================= -->
    <section id="books"
             x-data="homeBookCheckout({ keyId: '{{ $razorpayKeyId }}' })"
             class="py-24 bg-[#0c0615] relative border-t border-amber-500/20 overflow-hidden">
        <!-- Ambient Cosmic Background Glows -->
        <div class="absolute -top-32 left-1/4 w-[500px] h-[500px] bg-amber-500/10 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute -bottom-32 right-1/4 w-[500px] h-[500px] bg-purple-700/10 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-amber-300 bg-amber-500/10 px-4 py-1.5 rounded-full border border-amber-500/30 shadow-lg shadow-amber-500/5">
                    <span>📚</span>
                    <span>സാഹിത്യ കൃതികളും പ്രകാശനങ്ങൾ | Authored Publications</span>
                    <span>•</span>
                    <span>Dr. E. K. Raja Varma</span>
                </div>
                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight">
                    ഗ്രന്ഥങ്ങളും രചനകളും <span class="gold-gradient-text">Books & Works</span>
                </h2>
                <div class="w-28 h-1 bg-gradient-to-r from-transparent via-amber-400 to-transparent mx-auto"></div>
                <p class="text-xs sm:text-sm text-amber-100/80 leading-relaxed font-sans">
                    വേദിക് ജ്യോതിഷാചാര്യൻ <strong>ഡോ. ഇ. കെ. രാജ വർമ്മ (വിദ്യാ വാചസ്പതി)</strong> രചിച്ച സാഹിത്യ-ദാർശനിക കൃതികളും സംഗീത ആൽബവും. താങ്കൾക്ക് ആവശ്യമായ പുസ്തകങ്ങൾ വാട്സാപ്പ് വഴി നേരിട്ട് ഓർഡർ ചെയ്യാവുന്നതാണ്.
                </p>
                <p class="text-[11px] text-amber-300/70">
                    Order your authentic printed copy directly with instant Razorpay Payment, or visit our Vedic Bookstore.
                </p>

                <!-- Bookstore Direct Connection Banner -->
                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    <a href="{{ url('/shop') }}"
                       class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-full text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-lg shadow-amber-500/20 transition-all transform hover:-translate-y-0.5">
                        <span>📚</span>
                        <span>Visit Vedic Bookstore (Buy Books Online)</span>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-black/20 text-[#1a1128] font-bold">Razorpay Integrated</span>
                    </a>
                </div>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-7">
                @foreach($books as $book)
                <div class="group relative rounded-3xl p-0.5 bg-gradient-to-b from-amber-500/30 via-amber-500/10 to-purple-900/30 hover:from-amber-400 hover:to-yellow-500/60 transition-all duration-300 shadow-xl hover:shadow-2xl hover:shadow-amber-500/10 flex flex-col justify-between">
                    <div class="rounded-[22px] bg-[#160d26] h-full flex flex-col justify-between overflow-hidden border border-amber-500/20 group-hover:border-amber-400/40 transition-colors">

                        <div>
                            <!-- Cover Image Container with Price Badge -->
                            <div class="relative bg-gradient-to-b from-[#211339] to-[#0f0819] p-4 flex items-center justify-center overflow-hidden border-b border-amber-500/15">
                                <!-- Royal Gold Price Tag Badge + ₹50 Courier Charge -->
                                <div class="absolute top-3 right-3 z-10 flex flex-col items-end gap-1">
                                    <div class="px-3 py-1 rounded-full text-xs font-black text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 shadow-lg border border-amber-200/60 flex items-center space-x-1 tracking-wide">
                                        <span>₹{{ number_format($book->price ?? 0, 0) }}</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#140a22]/90 text-amber-300 border border-amber-400/40 shadow">
                                        + ₹50/- Courier
                                    </span>
                                </div>

                                <!-- Publisher Tag (Top Left) -->
                                @if($book->publisher)
                                <div class="absolute top-3 left-3 z-10">
                                    <span class="text-[10px] font-semibold text-amber-200/90 bg-[#120820]/90 backdrop-blur-md px-2.5 py-0.5 rounded-md border border-amber-500/30 shadow">
                                        {{ Str::limit($book->publisher, 22) }}
                                    </span>
                                </div>
                                @endif

                                <!-- Book Cover Artwork -->
                                <div class="relative w-48 sm:w-52 aspect-[2/3] rounded-xl overflow-hidden shadow-2xl shadow-black/80 border border-amber-500/30 group-hover:border-amber-400/70 transition-all duration-300 group-hover:scale-[1.03]">
                                    <img src="{{ asset($book->cover_image) }}"
                                         alt="{{ $book->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                            </div>

                            <!-- Content Details -->
                            <div class="p-5 space-y-2.5">
                                <div class="flex items-center space-x-1.5 text-[11px] text-amber-400/80 font-mono">
                                    <span>Work #{{ $book->sort_order }}</span>
                                    <span>•</span>
                                    <span class="text-amber-200/70">ഡോ. ഇ. കെ. രാജ വർമ്മ</span>
                                </div>

                                <h3 class="font-cinzel text-lg font-bold text-white group-hover:text-amber-300 transition-colors leading-snug">
                                    {{ $book->title }}
                                </h3>

                                @if($book->subtitle)
                                <p class="text-xs text-amber-200/80 font-medium leading-relaxed">
                                    {{ $book->subtitle }}
                                </p>
                                @endif

                                <p class="text-[11px] text-zinc-400 leading-relaxed line-clamp-3">
                                    {{ $book->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Card Actions -->
                        <div class="p-5 pt-0 space-y-2">
                            @php
                                $prod = $book->product;
                                $prodId = $prod ? $prod->id : '';
                                $bookPrice = (int) round($book->price ?? 100);
                                $courierCharge = 50;
                                $totalBookPrice = $bookPrice + $courierCharge;
                                $waPrice = $book->price ? number_format($book->price, 0) : '100';
                                $waText = "Namaskaram Dr. E. K. Raja Varma Sir, I would like to order a copy of your book '" . $book->title . "' (Book Price: ₹" . $waPrice . " + ₹50/- Courier Charge = Total ₹" . $totalBookPrice . "). Please share the payment/delivery details.";
                                $waUrl = "https://wa.me/917907052160?text=" . rawurlencode($waText);
                            @endphp

                            <!-- Courier Charge Breakdown Pill -->
                            <div class="px-2.5 py-1.5 rounded-lg bg-[#201236] border border-amber-500/25 flex items-center justify-between text-[11px]">
                                <span class="text-amber-200/80">Book ₹{{ number_format($book->price ?? 0, 0) }} + ₹50 Courier</span>
                                <span class="font-mono font-bold text-amber-300">Total: ₹{{ number_format($totalBookPrice, 0) }}</span>
                            </div>

                            <!-- Button 1: Pay Online via Razorpay -->
                            <button type="button"
                                    @click="openCheckout({
                                        product_id: '{{ $prodId }}',
                                        title: '{{ addslashes($book->title) }}',
                                        price: {{ $bookPrice }},
                                        courier_charge: 50,
                                        total_price: {{ $totalBookPrice }},
                                        formatted_price: '₹{{ number_format($book->price ?? 0, 0) }}',
                                        formatted_total: '₹{{ number_format($totalBookPrice, 0) }}',
                                        cover: '{{ asset($book->cover_image) }}',
                                        publisher: '{{ addslashes($book->publisher ?? '') }}',
                                        shop_url: '{{ $book->shop_url }}'
                                    })"
                                    class="w-full py-2.5 px-3 rounded-xl font-bold text-xs text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-md hover:shadow-amber-500/25 flex items-center justify-center space-x-1.5 transition-all transform hover:-translate-y-0.5">
                                <span>💳</span>
                                <span>വാങ്ങുക / Pay ₹{{ number_format($book->price ?? 0, 0) }} + ₹50 Courier</span>
                            </button>

                            <!-- Button 2: Add to Cart / View in Bookstore -->
                            <a href="{{ $book->shop_url }}"
                               class="w-full py-2 px-3 rounded-xl text-xs font-semibold text-amber-200 bg-[#211335] border border-amber-500/30 hover:border-amber-400 hover:bg-[#2b1945] hover:text-white flex items-center justify-center space-x-1.5 transition-all">
                                <span>🛒 Add to Cart / View in Bookstore</span>
                                <span class="text-[10px] opacity-75">→</span>
                            </a>

                            <!-- Extra Links: Preview & WhatsApp -->
                            <div class="flex items-center gap-2 pt-1">
                                @if($book->ebook_url)
                                    @php
                                        $isFlipbook = Str::contains($book->ebook_url, ['fliphtml5', 'flipbook']);
                                        $isAudio = Str::contains(strtolower($book->title), ['audio', 'cd', 'rajageetham']);
                                        $btnLabel = $isFlipbook ? '📖 Read Flipbook' : ($isAudio ? '🎵 Listen' : '🔍 Preview');
                                    @endphp
                                    <a href="{{ $book->ebook_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="flex-1 py-1.5 px-2 rounded-lg text-[11px] font-medium text-amber-300/85 bg-amber-500/10 border border-amber-500/20 hover:bg-amber-500/20 hover:text-amber-200 text-center transition-all truncate">
                                        <span>{{ $btnLabel }}</span>
                                        <span class="text-[9px] opacity-75">↗</span>
                                    </a>
                                @endif

                                <a href="{{ $waUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="flex-1 py-1.5 px-2 rounded-lg text-[11px] font-medium text-emerald-300/90 bg-emerald-500/10 border border-emerald-500/20 hover:bg-emerald-500/20 hover:text-emerald-200 text-center transition-all truncate">
                                    <span>💬 WhatsApp</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            <!-- Bottom Support / Help Callout -->
            <div class="mt-14 max-w-2xl mx-auto p-6 rounded-2xl bg-gradient-to-r from-amber-500/10 via-purple-900/20 to-amber-500/10 border border-amber-500/30 text-center space-y-3">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-300">
                    Need Bulk Copies or Courier Delivery Across Kerala / Abroad?
                </div>
                <p class="text-xs text-amber-100/80">
                    Dr. E. K. Raja Varma will personally sign author copies upon request. GPay and courier services are available across India and internationally.
                </p>
                <div class="pt-1">
                    <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma Sir, I would like to inquire about book courier delivery / signed copies.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-emerald-400 to-green-500 hover:from-emerald-300 hover:to-green-400 shadow-lg transition-all">
                        <span>💬 Message Dr. Raja Varma on WhatsApp (+91 7907052160)</span>
                    </a>
                </div>
            </div>

            <!-- Razorpay Instant Book Checkout Modal (Standalone Dialog) -->
            <div x-show="modalOpen"
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-[9999] overflow-y-auto bg-black/85 backdrop-blur-md flex items-center justify-center p-4 sm:p-6"
                 @keydown.escape.window="closeCheckout()">

                <!-- Modal Dialog Container -->
                <div @click.stop
                     x-show="modalOpen"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="relative w-full max-w-lg bg-[#11091d] border border-amber-500/40 rounded-3xl shadow-2xl p-6 sm:p-8 text-white overflow-hidden text-left">

                    <!-- Ambient Glow Effects inside modal -->
                    <div class="absolute -top-24 -right-24 w-56 h-56 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-24 -left-24 w-56 h-56 bg-purple-600/10 rounded-full blur-3xl pointer-events-none"></div>

                    <!-- Top Bar: Trust Badge & Close Button -->
                    <div class="flex items-center justify-between pb-3 border-b border-amber-500/20 mb-5">
                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-500/15 text-amber-300 border border-amber-500/30">
                            <span>🛡️</span>
                            <span>Razorpay Standard Checkout</span>
                        </div>
                        <button type="button"
                                @click="closeCheckout()"
                                aria-label="Close modal"
                                class="text-stone-400 hover:text-white bg-white/5 hover:bg-white/10 rounded-full w-8 h-8 flex items-center justify-center transition text-sm">
                            ✕
                        </button>
                    </div>

                    <!-- Selected Book Presentation Box -->
                    <div class="flex items-center gap-4 p-3.5 rounded-2xl bg-[#1b102e] border border-amber-500/25 mb-5 shadow-inner">
                        <template x-if="selectedBook?.cover">
                            <img :src="selectedBook.cover"
                                 :alt="selectedBook.title"
                                 class="w-16 h-22 object-cover rounded-xl border border-amber-400/40 shadow-lg shrink-0">
                        </template>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-cinzel text-base font-bold text-amber-100 leading-snug truncate" x-text="selectedBook?.title"></h3>
                            <p class="text-xs text-amber-200/70 truncate mt-0.5" x-text="selectedBook?.publisher || 'Author: Dr. E. K. Raja Varma'"></p>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <span class="text-sm font-black font-mono text-amber-300" x-text="selectedBook?.formatted_price"></span>
                                <span class="text-[10px] px-2 py-0.5 rounded-md bg-amber-500/20 text-amber-300 border border-amber-500/30 font-semibold">
                                    📦 + ₹50/- Courier Charge
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Error Alert -->
                    <div x-show="errorMessage"
                         x-cloak
                         class="mb-4 p-3 rounded-xl bg-red-950/80 border border-red-500/50 text-red-200 text-xs flex items-start gap-2 shadow-lg">
                        <span class="text-red-400 text-sm">⚠️</span>
                        <span x-text="errorMessage" class="leading-relaxed"></span>
                    </div>

                    <!-- Checkout Delivery & Payment Form -->
                    <form @submit.prevent="submitOrder()" class="space-y-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider font-semibold text-amber-200 mb-1.5">
                                Your Full Name <span class="text-amber-400">*</span>
                            </label>
                            <input type="text"
                                   x-model="form.customer_name"
                                   placeholder="Enter your full name"
                                   required
                                   class="w-full bg-[#1b102e] border border-amber-500/30 rounded-xl px-4 py-2.5 text-sm text-white placeholder-stone-400 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs uppercase tracking-wider font-semibold text-amber-200 mb-1.5">
                                    Mobile Number <span class="text-amber-400">*</span>
                                </label>
                                <input type="tel"
                                       x-model="form.customer_phone"
                                       placeholder="10-digit mobile number"
                                       required
                                       class="w-full bg-[#1b102e] border border-amber-500/30 rounded-xl px-4 py-2.5 text-sm text-white placeholder-stone-400 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                                <span class="text-[10px] text-stone-400 mt-1 block">For Speed Post dispatch updates</span>
                            </div>

                            <div>
                                <label class="block text-xs uppercase tracking-wider font-semibold text-amber-200 mb-1.5">
                                    Email Address <span class="text-stone-400">(Optional)</span>
                                </label>
                                <input type="email"
                                       x-model="form.customer_email"
                                       placeholder="you@example.com"
                                       class="w-full bg-[#1b102e] border border-amber-500/30 rounded-xl px-4 py-2.5 text-sm text-white placeholder-stone-400 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                                <span class="text-[10px] text-stone-400 mt-1 block">For Razorpay digital tax receipt</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs uppercase tracking-wider font-semibold text-amber-200 mb-1.5">
                                Delivery Postal Address <span class="text-amber-400">*</span>
                            </label>
                            <textarea x-model="form.shipping_address"
                                      rows="2"
                                      placeholder="House Name / Street, City, District, PIN Code"
                                      required
                                      class="w-full bg-[#1b102e] border border-amber-500/30 rounded-xl px-4 py-2.5 text-sm text-white placeholder-stone-400 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition"></textarea>
                        </div>

                        <!-- Price Breakdown Summary -->
                        <div class="p-3.5 rounded-xl bg-black/40 border border-amber-500/20 text-xs space-y-1.5 text-stone-300">
                            <div class="flex justify-between">
                                <span>Book Cost:</span>
                                <span class="font-mono text-white font-semibold" x-text="selectedBook?.formatted_price"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Courier Charge (Speed Post):</span>
                                <span class="font-mono text-amber-300 font-semibold">+ ₹50</span>
                            </div>
                            <div class="flex justify-between pt-1.5 border-t border-amber-500/20 text-sm font-bold text-amber-300">
                                <span>Total Payable (Book + ₹50 Courier):</span>
                                <span class="font-mono text-base text-amber-300" x-text="selectedBook?.formatted_total || ('₹' + ((selectedBook?.price || 0) + 50))"></span>
                            </div>
                        </div>

                        <!-- Action Buttons Row -->
                        <div class="pt-1 space-y-2.5">
                            <!-- Primary Razorpay Button -->
                            <button type="submit"
                                    :disabled="loading"
                                    class="w-full py-3.5 px-4 rounded-xl font-cinzel font-bold text-sm tracking-wider uppercase bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600 hover:from-amber-300 hover:to-yellow-400 text-stone-950 shadow-xl shadow-amber-900/40 transition-all flex items-center justify-center space-x-2 disabled:opacity-50">
                                <template x-if="loading">
                                    <span class="animate-spin mr-2">⏳</span>
                                </template>
                                <span x-text="loading ? 'Connecting to Razorpay...' : 'Pay with Razorpay Now (' + (selectedBook?.formatted_total || selectedBook?.formatted_price || '') + ')'"></span>
                            </button>

                            <a href="https://razorpay.me/@covilakamastrology"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full py-2.5 px-3 rounded-xl text-xs font-bold text-blue-200 bg-blue-600/20 border border-blue-400/40 hover:bg-blue-600/30 flex items-center justify-center space-x-1.5 transition-all text-center">
                                <span>🔗 Or Pay Directly via razorpay.me/@covilakamastrology</span>
                            </a>

                            <!-- Secondary Add to Cart / Store Button -->
                            <a :href="selectedBook?.shop_url || '{{ route('shop.index') }}'"
                               class="w-full py-2.5 px-3 rounded-xl text-xs font-semibold text-amber-200 bg-[#1e1133] border border-amber-500/30 hover:border-amber-400 hover:bg-[#2b184a] hover:text-white flex items-center justify-center space-x-1.5 transition-all text-center">
                                <span>🛒 Add to Cart & Explore More in Bookstore</span>
                                <span>→</span>
                            </a>
                        </div>

                        <!-- Trust Footnote -->
                        <div class="text-center pt-2 text-[11px] text-stone-400 flex items-center justify-center gap-1.5">
                            <span>🔒 UPI (Google Pay, PhonePe, Paytm) • Cards • NetBanking • 256-Bit SSL</span>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 6: Multi-Language Astrology Text Section (4-Language Alpine.js)  -->
    <!-- Malayalam, English, Hindi, Tamil                                         -->
    <!-- ========================================================================= -->
    <section id="philosophy" class="py-24 bg-[#0e0717] relative border-t border-amber-500/20"
             x-data="{ activeLang: 'ml' }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/30">
                    Sacred Vedic Philosophy
                </span>
                <h2 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-white">
                    Explore. Discover. Transform.
                </h2>
                <p class="text-xs sm:text-sm text-amber-100/70">
                    Read the cosmic message of Covilakam Astrology in your preferred language:
                </p>

                <!-- 4-Language Alpine.js Tab Switcher -->
                <div class="inline-flex p-1.5 rounded-2xl bg-[#1c122c] border border-amber-500/30 shadow-xl mt-4">
                    <button @click="activeLang = 'ml'"
                            :class="activeLang === 'ml' ? 'bg-gradient-to-r from-amber-400 to-yellow-500 text-black font-bold shadow-md' : 'text-amber-200/80 hover:text-white'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all font-malayalam">
                        മലയാളം
                    </button>
                    <button @click="activeLang = 'en'"
                            :class="activeLang === 'en' ? 'bg-gradient-to-r from-amber-400 to-yellow-500 text-black font-bold shadow-md' : 'text-amber-200/80 hover:text-white'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all font-medium">
                        English
                    </button>
                    <button @click="activeLang = 'hi'"
                            :class="activeLang === 'hi' ? 'bg-gradient-to-r from-amber-400 to-yellow-500 text-black font-bold shadow-md' : 'text-amber-200/80 hover:text-white'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all font-medium">
                        हिन्दी
                    </button>
                    <button @click="activeLang = 'ta'"
                            :class="activeLang === 'ta' ? 'bg-gradient-to-r from-amber-400 to-yellow-500 text-black font-bold shadow-md' : 'text-amber-200/80 hover:text-white'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all font-medium">
                        தமிழ்
                    </button>
                </div>
            </div>

            <!-- Content Card -->
            <div class="card-gold-frame rounded-3xl p-8 sm:p-12 shadow-2xl relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 opacity-5 text-amber-300 font-serif text-[180px] pointer-events-none select-none">
                    ॐ
                </div>

                <!-- Malayalam Content -->
                <div x-show="activeLang === 'ml'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-6 font-malayalam">
                    <div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-amber-300 mb-2">
                            {{ $translations['ml']->heading ?? 'ജ്യോതിഷം: പ്രപഞ്ച സത്യവും ജീവിത മാർഗ്ഗദർശനവും' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-amber-200/70 italic">
                            {{ $translations['ml']->subheading ?? 'Explore. Discover. Transform. - കോവിലകം അസ്ട്രോളജി' }}
                        </p>
                    </div>
                    <div class="text-sm sm:text-base text-amber-50/90 leading-relaxed space-y-4">
                        {!! $translations['ml']->content ?? '' !!}
                    </div>
                </div>

                <!-- English Content -->
                <div x-show="activeLang === 'en'"
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-6">
                    <div>
                        <h3 class="font-cinzel text-2xl sm:text-3xl font-bold text-amber-300 mb-2">
                            {{ $translations['en']->heading ?? 'Vedic Astrology: The Eternal Cosmic Beacon of Self-Discovery' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-amber-200/70 italic font-playfair">
                            {{ $translations['en']->subheading ?? 'Explore. Discover. Transform. - Covilakam Astrology' }}
                        </p>
                    </div>
                    <div class="text-sm sm:text-base text-amber-50/90 leading-relaxed space-y-4 font-sans">
                        {!! $translations['en']->content ?? '' !!}
                    </div>
                </div>

                <!-- Hindi Content -->
                <div x-show="activeLang === 'hi'"
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-6">
                    <div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-amber-300 mb-2">
                            {{ $translations['hi']->heading ?? 'वैदिक ज्योतिष: जीवन और भाग्य का दिव्य मार्गदर्शन' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-amber-200/70 italic">
                            {{ $translations['hi']->subheading ?? 'Explore. Discover. Transform. - कोविलकम एस्ट्रोलॉजी' }}
                        </p>
                    </div>
                    <div class="text-sm sm:text-base text-amber-50/90 leading-relaxed space-y-4">
                        {!! $translations['hi']->content ?? '' !!}
                    </div>
                </div>

                <!-- Tamil Content -->
                <div x-show="activeLang === 'ta'"
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-6">
                    <div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-amber-300 mb-2">
                            {{ $translations['ta']->heading ?? 'வேத ஜோதிடம்: பிரபஞ்ச ஒளியும் வாழ்வின் நல்வழியும்' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-amber-200/70 italic">
                            {{ $translations['ta']->subheading ?? 'Explore. Discover. Transform. - கோவில்அகம் அஸ்ட்ராலஜி' }}
                        </p>
                    </div>
                    <div class="text-sm sm:text-base text-amber-50/90 leading-relaxed space-y-4">
                        {!! $translations['ta']->content ?? '' !!}
                    </div>
                </div>

                <!-- Bottom CTA -->
                <div class="mt-8 pt-6 border-t border-amber-500/20 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-amber-200/70 italic">
                        Guidance provided by Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)
                    </p>
                    <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I read the Covilakam Astrology Vedic Philosophy and would like to consult with you.') }}"
                       target="_blank"
                       class="px-5 py-2.5 rounded-xl text-xs font-bold text-[#1a1128] bg-gradient-to-r from-amber-300 to-yellow-400 hover:from-amber-200 hover:to-yellow-300 shadow-md transition-all">
                        Discuss Your Life Path on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 7: Attractive Astrology Blogs Section                            -->
    <!-- First Post: "ജ്യോതിഷവും ജീവിതസരണിയും" (Astrology and the Path of Life)     -->
    <!-- Author: Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)       -->
    <!-- ========================================================================= -->
    <section id="blogs" class="py-24 bg-[#120a1c] relative border-t border-amber-500/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/30">
                        Vedic Wisdom Repository
                    </span>
                    <h2 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-white">
                        Astrology Insights & Articles
                    </h2>
                    <p class="text-xs sm:text-sm text-amber-100/70 max-w-xl">
                        Authored by <strong>Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)</strong> to demystify celestial influences on human life.
                    </p>
                </div>
                <div>
                    <a href="{{ route('blog.index') }}"
                       class="inline-flex items-center space-x-2 text-xs sm:text-sm font-bold text-amber-300 hover:text-amber-200 border-b border-amber-400 pb-1 hover:border-amber-200 transition-colors">
                        <span>View All Articles</span>
                        <span>→</span>
                    </a>
                </div>
            </div>

            <!-- Blog Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                @php
                    $homeCardImageUrl = $post->featured_image
                        ? (str_starts_with($post->featured_image, 'http')
                            ? $post->featured_image
                            : (str_starts_with($post->featured_image, 'images/')
                                ? asset($post->featured_image)
                                : asset('storage/' . $post->featured_image)))
                        : asset('images/og-covilakam-1200x630.jpg');
                    $homeCardPostUrl = route('blog.show', $post->slug);
                    $homeCardExcerpt = Str::limit(strip_tags($post->excerpt ?: $post->body), 130);
                @endphp
                <article class="card-gold-frame rounded-3xl overflow-hidden flex flex-col justify-between group">
                    <div>
                        <!-- Featured Image with Fallback & Share Button -->
                        <div class="relative aspect-video overflow-hidden border-b border-amber-500/30">
                            <a href="{{ $homeCardPostUrl }}" class="block w-full h-full">
                                <img src="{{ $homeCardImageUrl }}"
                                     alt="{{ $post->title }}"
                                     onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\' viewBox=\'0 0 400 250\'><rect width=\'100%\' height=\'100%\' fill=\'%231a1128\'/><circle cx=\'200\' cy=\'125\' r=\'60\' fill=\'%23d4af37\' opacity=\'0.2\'/><text x=\'50%\' y=\'55%\' font-size=\'40\' fill=\'%23f3e5ab\' font-family=\'serif\' dominant-baseline=\'middle\' text-anchor=\'middle\'>ॐ</text></svg>';"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#1a1128]/90 text-amber-300 border border-amber-500/40 backdrop-blur-md pointer-events-none">
                                {{ $post->category }}
                            </span>
                            <button type="button"
                                    onclick="shareCovilakamBlog({
                                        title: @js($post->title),
                                        excerpt: @js($homeCardExcerpt),
                                        url: @js($homeCardPostUrl),
                                        imageUrl: @js($homeCardImageUrl)
                                    }, this)"
                                    title="Share Blog with Featured Image"
                                    class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#1a1128]/90 hover:bg-amber-400 text-amber-300 hover:text-[#1a1128] border border-amber-500/50 backdrop-blur-md flex items-center space-x-1 transition-all cursor-pointer shadow-lg">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                                <span>Share</span>
                            </button>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between text-[11px] text-amber-300/70">
                                <span>{{ $post->reading_time }}</span>
                                <span>{{ $post->published_at ? $post->published_at->format('d M Y') : 'Recent' }}</span>
                            </div>

                            <h3 class="font-cinzel text-lg font-bold text-white group-hover:text-amber-300 transition-colors leading-snug">
                                <a href="{{ $homeCardPostUrl }}">
                                    {{ $post->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-amber-100/75 line-clamp-3 leading-relaxed">
                                {{ $post->excerpt }}
                            </p>
                        </div>
                    </div>

                    <!-- Author Attribution & Action -->
                    <div class="px-6 pb-6 pt-3 border-t border-amber-500/20">
                        <div class="flex items-center justify-between gap-2">
                            <div class="text-[11px] text-amber-200/80 min-w-0">
                                <span class="block text-amber-400 font-semibold truncate max-w-[160px]">
                                    {{ $post->author_name }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-2 shrink-0">
                                <button type="button"
                                        onclick="copyCovilakamBlogLink(@js($homeCardPostUrl), this, @js($post->title))"
                                        title="Copy Blog Link"
                                        class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-amber-200 bg-[#251540] hover:bg-amber-400 hover:text-[#1a1128] border border-amber-500/30 flex items-center space-x-1 transition-all cursor-pointer">
                                    <span>Copy Link</span>
                                </button>
                                <button type="button"
                                        onclick="shareCovilakamBlog({
                                            title: @js($post->title),
                                            excerpt: @js($homeCardExcerpt),
                                            url: @js($homeCardPostUrl),
                                            imageUrl: @js($homeCardImageUrl)
                                        }, this)"
                                        title="Share Blog with Image"
                                        class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-amber-300 bg-[#251540] hover:bg-amber-400 hover:text-[#1a1128] border border-amber-500/30 flex items-center space-x-1 transition-all cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                    </svg>
                                    <span>Share</span>
                                </button>
                                <a href="{{ $homeCardPostUrl }}"
                                   class="text-xs font-bold text-amber-300 hover:text-white transition-colors">
                                    Read →
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 8: Digital & Printable Visiting Card Section + Contact / GPay Info -->
    <!-- ========================================================================= -->
    <section id="visiting-card-section" class="py-24 bg-gradient-to-b from-[#0d0716] via-[#1a0f28] to-[#0a0512] relative border-t border-amber-500/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/30">
                    Official Identity
                </span>
                <h2 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-white">
                    Digital & Printable Visiting Card
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-transparent via-amber-400 to-transparent mx-auto"></div>
                <p class="text-xs sm:text-sm text-amber-100/70">
                    Save, print, or share the official digital credential card of <strong>Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology)</strong>.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Visual Visiting Card Column -->
                <div class="lg:col-span-7 flex flex-col items-center">
                    
                    <!-- THE DIGITAL VISITING CARD CONTAINER (Printable) -->
                    <div id="printable-visiting-card"
                         class="w-full max-w-xl rounded-3xl p-7 sm:p-9 bg-gradient-to-br from-[#260e1d] via-[#1a1128] to-[#3a1020] border-2 border-amber-400 shadow-2xl gold-glow-lg relative overflow-hidden text-amber-50 select-text">
                        
                        <!-- Background Yantra Watermark -->
                        <div class="absolute -right-8 -top-8 opacity-10 text-amber-300 font-serif text-[180px] pointer-events-none select-none">
                            ॐ
                        </div>

                        <!-- Card Top Header -->
                        <div class="flex items-center justify-between border-b border-amber-400/40 pb-4 mb-5">
                            <div class="flex items-center space-x-2.5">
                                <div class="w-8 h-8 rounded-full bg-amber-400 text-black flex items-center justify-center font-bold text-sm">
                                    ॐ
                                </div>
                                <div>
                                    <h4 class="font-cinzel text-base sm:text-lg font-bold tracking-widest text-amber-300">
                                        COVILAKAM ASTROLOGY
                                    </h4>
                                    <span class="text-[10px] italic text-amber-200/80 tracking-wider">Explore. Discover. Transform.</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded bg-amber-500/20 border border-amber-400/50 text-[10px] font-bold text-amber-300">
                                    IVAF #11009
                                </span>
                            </div>
                        </div>

                        <!-- Card Center Profile & Title -->
                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 mb-5">
                            <div class="w-24 h-24 shrink-0 rounded-2xl p-0.5 bg-gradient-to-tr from-amber-600 via-amber-300 to-yellow-500 shadow-lg">
                                <img src="{{ asset('storage/media/images/covilakam-4bcJQK.webp') }}"
                                     alt="Dr. E. K. Raja Varma"
                                     onerror="this.onerror=null; this.src='{{ asset('images/covilakam-hero.webp') }}';"
                                     class="w-full h-full object-cover rounded-2xl">
                            </div>

                            <div class="space-y-1 text-center sm:text-left">
                                <h3 class="font-cinzel text-xl sm:text-2xl font-black text-amber-200">
                                    Dr. E. K. Raja Varma
                                </h3>
                                <p class="font-cinzel text-xs sm:text-sm font-bold text-amber-400">
                                    (Vidya Vachaspathi in Vedic Astrology)
                                </p>
                                <ul class="text-[11px] text-amber-100/80 pt-1 space-y-0.5">
                                    <li>• Ph.D. in Vedic Astrology (Online Astro Counselling)</li>
                                    <li>• Vidya Vachaspathi (Gold Medalist - 2026)</li>
                                    <li>• P. G. Diploma in Vedic Astrology | Jothisha Bhooshanam</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Card Contact Details Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-4 border-t border-amber-400/30 text-xs">
                            <div class="flex items-center space-x-2">
                                <span class="text-emerald-400 font-bold">WhatsApp:</span>
                                <span class="font-mono text-amber-100">+91 7907052160</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-amber-400 font-bold">Phone/GPay:</span>
                                <span class="font-mono text-amber-100">094473 27450</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-amber-400 font-bold">Email:</span>
                                <span class="truncate text-amber-100">varmaji@covilakamastrology.com</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-amber-400 font-bold">Alt:</span>
                                <span class="truncate text-amber-100">ekrvarma@gmail.com</span>
                            </div>
                            <div class="col-span-1 sm:col-span-2 flex items-center justify-between pt-1">
                                <div class="flex items-center space-x-2">
                                    <span class="text-amber-400 font-bold">Web:</span>
                                    <span class="text-amber-100">www.covilakamastrology.com</span>
                                </div>
                                <span class="text-[10px] text-amber-300/70 italic">Consultations since 2022</span>
                            </div>
                        </div>
                    </div>

                    <!-- Print Action Button -->
                    <div class="mt-6 flex flex-wrap gap-4 justify-center">
                        <button type="button" id="btn-home-download-card" onclick="downloadHomeVisitingCard()"
                                class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-xs sm:text-sm text-[#1a1128] bg-gradient-to-r from-amber-300 to-yellow-400 hover:from-amber-200 hover:to-yellow-300 shadow-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Download Card (PNG)</span>
                        </button>
                        <button type="button" onclick="window.print()"
                                class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-xs sm:text-sm text-white bg-purple-900/80 hover:bg-purple-800 border border-amber-500/40 shadow-xl transition-all">
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Print / Save PDF</span>
                        </button>
                        <a href="{{ route('visiting-card') }}"
                           class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-xs sm:text-sm text-amber-200 border border-amber-500/40 hover:bg-amber-500/10 transition-all">
                            <span>Open Dedicated Visiting Card Page</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Official Payments & Consultation Procedure -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="p-7 rounded-3xl bg-[#1c112e] border border-amber-500/30 shadow-xl space-y-5">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-amber-600 to-yellow-400 p-0.5">
                                <div class="w-full h-full rounded-xl bg-[#1c112e] flex items-center justify-center text-xl font-bold text-amber-300">
                                    💳
                                </div>
                            </div>
                            <div>
                                <h3 class="font-cinzel text-lg font-bold text-white">Payment & Booking Info</h3>
                                <p class="text-xs text-amber-200/70">Razorpay & Google Pay (GPay) / UPI Dakshina</p>
                            </div>
                        </div>

                        <!-- GPay QR Code Card in Payment Section -->
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-[#24133b] to-[#180b29] border border-amber-500/30 flex flex-col sm:flex-row items-center gap-5">
                            <div class="w-36 sm:w-44 shrink-0 bg-white p-2.5 rounded-2xl shadow-xl border-2 border-amber-400/80 cursor-pointer group"
                                 @click="gpayModalOpen = true" title="Click to enlarge QR Code">
                                <img src="{{ asset('images/gpay-qr-card.jpg') }}" alt="Google Pay QR Code - Dr. E. K. Raja Varma" class="w-full h-auto object-contain group-hover:scale-105 transition-transform duration-200 rounded-xl">
                            </div>
                            <div class="space-y-1.5 text-center sm:text-left">
                                <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-bold border border-emerald-400/30">
                                    <span>● Verified Google Pay & Razorpay</span>
                                </div>
                                <p class="text-sm font-bold text-white">Dr. E. K. Raja Varma</p>
                                <p class="text-xs text-amber-200 font-medium">UPI ID: <span class="font-mono text-amber-300 font-bold select-all">ekrvarma-1@oksbi</span></p>
                                <p class="text-xs text-amber-100">GPay: <span class="font-mono font-bold text-amber-300">094473 27450</span></p>
                                <p class="text-xs text-blue-200">Razorpay: <a href="https://razorpay.me/@covilakamastrology" target="_blank" rel="noopener noreferrer" class="font-mono font-bold text-blue-300 underline">razorpay.me/@covilakamastrology</a></p>
                                <button type="button" @click="gpayModalOpen = true" class="mt-1 inline-flex items-center space-x-1 text-xs text-amber-300 hover:text-amber-200 font-semibold underline underline-offset-4">
                                    <span>🔍 Click to Enlarge QR Code</span>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-[#26163e] border border-amber-500/20 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-amber-200">Razorpay Payment Link:</span>
                                <a href="https://razorpay.me/@covilakamastrology" target="_blank" rel="noopener noreferrer" class="font-mono font-bold text-blue-300 hover:text-blue-200 underline">razorpay.me/@covilakamastrology</a>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-amber-200">Google Pay (GPay) Number:</span>
                                <span class="font-mono font-bold text-amber-300 text-sm">094473 27450</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-amber-200">UPI ID:</span>
                                <span class="font-mono text-amber-300 font-bold select-all">ekrvarma-1@oksbi</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-amber-200">International / Phone:</span>
                                <span class="font-mono text-amber-300">+91 94473 27450</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-amber-200">WhatsApp Business:</span>
                                <span class="font-mono text-emerald-400">+91 7907052160</span>
                            </div>
                        </div>

                        <div class="space-y-2.5 text-xs text-amber-100/80">
                            <h4 class="font-bold text-amber-300 uppercase tracking-wider text-[11px]">How Online Consultation Works:</h4>
                            <div class="flex items-start space-x-2">
                                <span class="text-amber-400 font-bold">1.</span>
                                <span><strong>First — Complete Payment:</strong> Pay securely via Razorpay (<a href="https://razorpay.me/@covilakamastrology" target="_blank" class="text-blue-300 underline">razorpay.me/@covilakamastrology</a>) or Google Pay (094473 27450 / ekrvarma-1@oksbi).</span>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-amber-400 font-bold">2.</span>
                                <span><strong>Second — Consultation Window:</strong> Enter your Birth Details (Date, Time, Place of Birth) and questions in the Consultation Window.</span>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-amber-400 font-bold">3.</span>
                                <span>Dr. E. K. Raja Varma personally reviews your Jathakam and conducts an in-depth consultation with detailed remedies.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <a href="https://razorpay.me/@covilakamastrology"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full py-3 rounded-xl font-bold text-xs text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-lg flex items-center justify-center space-x-1.5 transition-all">
                                <span>💳 Pay via Razorpay</span>
                            </a>
                            <button type="button"
                                    @click="$dispatch('open-booking-modal', { service: 'Accurate Predictions' })"
                                    class="w-full py-3 rounded-xl font-bold text-xs text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-lg flex items-center justify-center space-x-1.5 transition-all">
                                <span>📅 Open Consultation Window</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    <!-- ========================================================================= -->
    <!-- SECTION: Vedic Astrology Bookstore & Digital Jathakam Shop (Razorpay Verified) -->
    <!-- ========================================================================= -->
    <section id="bookstore" class="py-20 lg:py-28 bg-gradient-to-b from-[#0a0512] via-[#140b22] to-[#0d0716] relative overflow-hidden border-t border-amber-500/20">
        <!-- Star dust & Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-amber-500/5 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full border border-amber-500/40 bg-amber-500/10 text-amber-300 text-xs font-semibold">
                    <span>📚 Published Works & Certified Services</span>
                </div>
                <h2 class="font-cinzel text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                    Vedic Bookstore & <span class="gold-gradient-text">Jathakam Shop</span>
                </h2>
                <p class="text-xs sm:text-sm text-amber-200/70 max-w-2xl mx-auto leading-relaxed">
                    Authored and directed by <strong>Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology, 2026 Gold Medalist & Ph.D.)</strong>. Order printed books (+ ₹50/- Courier Charge across India) or download instant 30-page Deluxe Jathakam PDF reports via secure Razorpay checkout.
                </p>

                <!-- Payment Trust Pill -->
                <div class="pt-2 flex flex-wrap items-center justify-center gap-3 text-[11px] text-amber-200/80">
                    <span class="px-3 py-1 rounded-full bg-[#1a1128] border border-amber-500/25">🔒 100% Razorpay Secure Payments</span>
                    <span class="px-3 py-1 rounded-full bg-[#1a1128] border border-amber-500/25">⚡ UPI • GPay • PhonePe • Cards</span>
                    <span class="px-3 py-1 rounded-full bg-[#1a1128] border border-amber-500/25">📦 Free Domestic Speed Post</span>
                </div>
            </div>

            <!-- 4 Featured Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Book 1 -->
                <div class="bg-[#180e2b] rounded-3xl border border-amber-500/25 p-5 flex flex-col justify-between hover:border-amber-400/60 transition-all duration-300 shadow-xl group hover:shadow-2xl hover:shadow-amber-500/10">
                    <div>
                        <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-[#0d0716] border border-amber-500/30 p-2 mb-4 relative">
                            <img src="{{ asset('images/shop/book-kerala-jyothisha-deepika-opt.jpg') }}" alt="Kerala Jyothisha Deepika" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-400 text-[#1a1128]">Bestseller</span>
                        </div>
                        <h3 class="font-cinzel text-base font-bold text-amber-200 line-clamp-1">Kerala Jyothisha Deepika</h3>
                        <p class="text-xs text-amber-400/90 font-medium mt-0.5">കേരള ജ്യോതിഷ ദീപിക</p>
                        <p class="text-[11px] text-amber-100/70 mt-1 line-clamp-2">Master compendium of Parashara astrology & Ashtamangala Prasnam by Dr. E. K. Raja Varma.</p>
                        <div class="mt-3 p-2 bg-[#10071c] rounded-xl text-[10px] text-amber-200/70 space-y-0.5">
                            <div>📖 384 Pages • Deluxe Hardbound</div>
                            <div class="text-amber-300">📦 + ₹50/- Courier Charge</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-amber-500/20 mt-4 space-y-2">
                        <div class="flex items-baseline justify-between">
                            <span class="font-cinzel text-xl font-bold text-amber-300">₹499</span>
                            <span class="text-xs line-through text-amber-300/50">₹799</span>
                        </div>
                        <a href="{{ route('shop.show', 'kerala-jyothisha-deepika') }}" class="w-full py-2.5 rounded-xl text-center font-cinzel font-bold text-xs uppercase tracking-wider text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-md transition-all block">
                            Order Book (₹499 + ₹50 Courier)
                        </a>
                    </div>
                </div>

                <!-- Book 2 -->
                <div class="bg-[#180e2b] rounded-3xl border border-amber-500/25 p-5 flex flex-col justify-between hover:border-amber-400/60 transition-all duration-300 shadow-xl group hover:shadow-2xl hover:shadow-amber-500/10">
                    <div>
                        <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-[#0d0716] border border-amber-500/30 p-2 mb-4 relative">
                            <img src="{{ asset('images/shop/book-vedic-marriage-porutham-opt.jpg') }}" alt="Vivaha Porutham & Compatibility" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-400 text-[#1a1128]">Matrimonial Guide</span>
                        </div>
                        <h3 class="font-cinzel text-base font-bold text-amber-200 line-clamp-1">Vivaha Porutham & Guide</h3>
                        <p class="text-xs text-amber-400/90 font-medium mt-0.5">വിവാഹ പൊരുത്ത രഹസ്യങ്ങൾ</p>
                        <p class="text-[11px] text-amber-100/70 mt-1 line-clamp-2">Complete 10-Porutham marriage matching, Kuja Dosha & Papa Samyam balance guide.</p>
                        <div class="mt-3 p-2 bg-[#10071c] rounded-xl text-[10px] text-amber-200/70 space-y-0.5">
                            <div>📖 280 Pages • Illustrated Hardcover</div>
                            <div class="text-amber-300">📦 + ₹50/- Courier Charge</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-amber-500/20 mt-4 space-y-2">
                        <div class="flex items-baseline justify-between">
                            <span class="font-cinzel text-xl font-bold text-amber-300">₹399</span>
                            <span class="text-xs line-through text-amber-300/50">₹599</span>
                        </div>
                        <a href="{{ route('shop.show', 'vivaha-porutham-compatibility') }}" class="w-full py-2.5 rounded-xl text-center font-cinzel font-bold text-xs uppercase tracking-wider text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-md transition-all block">
                            Order Book (₹399 + ₹50 Courier)
                        </a>
                    </div>
                </div>

                <!-- Book 3 -->
                <div class="bg-[#180e2b] rounded-3xl border border-amber-500/25 p-5 flex flex-col justify-between hover:border-amber-400/60 transition-all duration-300 shadow-xl group hover:shadow-2xl hover:shadow-amber-500/10">
                    <div>
                        <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-[#0d0716] border border-amber-500/30 p-2 mb-4 relative">
                            <img src="{{ asset('images/shop/book-ratna-shastra-remedies-opt.jpg') }}" alt="Ratna Shastra & Vedic Remedies" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-400 text-[#1a1128]">Gemology Handbook</span>
                        </div>
                        <h3 class="font-cinzel text-base font-bold text-amber-200 line-clamp-1">Ratna Shastra & Remedies</h3>
                        <p class="text-xs text-amber-400/90 font-medium mt-0.5">രത്നശാസ്ത്രവും ഗ്രഹദോഷങ്ങളും</p>
                        <p class="text-[11px] text-amber-100/70 mt-1 line-clamp-2">Navaratna gemstone recommendations, wearing muhurthams & Vedic remedial rituals.</p>
                        <div class="mt-3 p-2 bg-[#10071c] rounded-xl text-[10px] text-amber-200/70 space-y-0.5">
                            <div>📖 312 Pages • Gilded Edition</div>
                            <div class="text-amber-300">📦 + ₹50/- Courier Charge</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-amber-500/20 mt-4 space-y-2">
                        <div class="flex items-baseline justify-between">
                            <span class="font-cinzel text-xl font-bold text-amber-300">₹450</span>
                            <span class="text-xs line-through text-amber-300/50">₹650</span>
                        </div>
                        <a href="{{ route('shop.show', 'ratna-shastra-vedic-remedies') }}" class="w-full py-2.5 rounded-xl text-center font-cinzel font-bold text-xs uppercase tracking-wider text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-md transition-all block">
                            Order Book (₹450 + ₹50 Courier)
                        </a>
                    </div>
                </div>

                <!-- Digital PDF Product -->
                <div class="bg-gradient-to-b from-[#24123d] to-[#160c26] rounded-3xl border-2 border-amber-400/50 p-5 flex flex-col justify-between hover:border-amber-300 transition-all duration-300 shadow-2xl group hover:shadow-amber-500/20">
                    <div>
                        <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-[#0d0716] border border-amber-500/30 p-2 mb-4 relative flex items-center justify-center">
                            <img src="{{ asset('images/shop/jathakam-pdf-report-mockup-opt.jpg') }}" alt="Deluxe Vedic Jathakam PDF" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-400 text-[#1a1128]">Instant Download</span>
                        </div>
                        <h3 class="font-cinzel text-base font-bold text-amber-200 line-clamp-1">Deluxe Vedic Jathakam (PDF)</h3>
                        <p class="text-xs text-amber-400/90 font-medium mt-0.5">സമ്പൂർണ്ണ ഡിജിറ്റൽ ജാതകം</p>
                        <p class="text-[11px] text-amber-100/70 mt-1 line-clamp-2">Exquisite 30+ page personalized birth chart, 25-year Dasa-Bhukthi timeline & remedies.</p>
                        <div class="mt-3 p-2 bg-[#12081f] rounded-xl text-[10px] text-amber-200/70 space-y-0.5">
                            <div>⚡ Instant Download + WhatsApp Delivery</div>
                            <div class="text-emerald-400">✓ Printable High-Res PDF</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-amber-500/20 mt-4 space-y-2">
                        <div class="flex items-baseline justify-between">
                            <span class="font-cinzel text-xl font-bold text-amber-300">₹299</span>
                            <span class="text-xs line-through text-amber-300/50">₹999</span>
                        </div>
                        <a href="{{ route('shop.show', 'deluxe-vedic-jathakam-pdf-report') }}" class="w-full py-2.5 rounded-xl text-center font-cinzel font-bold text-xs uppercase tracking-wider text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-md transition-all block">
                            Get Jathakam PDF (₹299)
                        </a>
                    </div>
                </div>
            </div>

            <!-- View Full Bookstore Link -->
            <div class="mt-12 text-center">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center space-x-2 px-8 py-4 rounded-2xl font-cinzel font-bold text-xs uppercase tracking-wider text-[#1a1128] bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-500 hover:from-amber-200 hover:to-yellow-300 shadow-2xl transition-all transform hover:-translate-y-0.5">
                    <span>🛒</span>
                    <span>Browse All Vedic Books & Services Shop →</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Google Pay & UPI QR Code Lightbox Modal -->
    <div x-show="gpayModalOpen"
         x-cloak
         @keydown.escape.window="gpayModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-md flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <!-- Modal Dialog Box -->
        <div @click.away="gpayModalOpen = false"
             class="relative w-full max-w-sm sm:max-w-md rounded-3xl bg-gradient-to-b from-[#1f1133] via-[#160c26] to-[#0f071a] border-2 border-amber-400/60 p-6 sm:p-7 shadow-2xl text-center space-y-4"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">

            <!-- Close Button -->
            <button type="button"
                    @click="gpayModalOpen = false"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Modal Header -->
            <div class="space-y-1">
                <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/40 text-amber-300 text-[11px] font-bold uppercase tracking-wider">
                    <span>👑 Official Astro Dakshina / Consultation Fee</span>
                </div>
                <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white pt-1">
                    Dr. E. K. Raja Varma
                </h3>
                <p class="text-xs text-amber-200/80">Vidya Vachaspathi & Vedic Astrologer • Covilakam</p>
            </div>

            <!-- Crisp QR Image Container -->
            <div class="p-3 bg-white rounded-2xl shadow-2xl border-4 border-amber-400/50 max-w-[300px] sm:max-w-[340px] mx-auto">
                <img src="{{ asset('images/gpay-qr-card.jpg') }}"
                     alt="Google Pay QR Code - Dr. E. K. Raja Varma"
                     class="w-full h-auto object-contain rounded-xl">
            </div>

            <!-- Verified Details Box -->
            <div class="p-3.5 rounded-xl bg-[#25153d]/90 border border-amber-500/30 text-xs text-left space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-amber-200/80">Google Pay Phone:</span>
                    <span class="font-mono font-bold text-amber-300">094473 27450</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-amber-200/80">UPI ID:</span>
                    <span class="font-mono font-bold text-amber-300 select-all">ekrvarma-1@oksbi</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-amber-200/80">Accepted Apps:</span>
                    <span class="text-amber-100 font-semibold">Google Pay, PhonePe, Paytm, Any UPI</span>
                </div>
            </div>

            <!-- 1-Click Direct Mobile App Intent Launchers -->
            <div class="p-2 rounded-2xl bg-[#1a0c28] border border-amber-500/30 space-y-1.5">
                <p class="text-[10px] text-amber-300 font-bold uppercase tracking-wider">
                    ⚡ Tap to Open Your Installed UPI App:
                </p>
                <div class="grid grid-cols-2 gap-2">
                    <a href="tez://upi/pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                       class="py-2 px-3 rounded-xl bg-gradient-to-r from-emerald-600/30 to-teal-600/30 hover:from-emerald-600/50 hover:to-teal-600/50 border border-emerald-400/50 text-emerald-200 font-bold text-xs flex items-center justify-center space-x-1.5 shadow transition-all">
                        <span>🟢 Google Pay (GPay)</span>
                    </a>
                    <a href="phonepe://pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                       class="py-2 px-3 rounded-xl bg-gradient-to-r from-purple-600/30 to-indigo-600/30 hover:from-purple-600/50 hover:to-indigo-600/50 border border-purple-400/50 text-purple-200 font-bold text-xs flex items-center justify-center space-x-1.5 shadow transition-all">
                        <span>🟣 PhonePe</span>
                    </a>
                    <a href="paytmmp://pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                       class="py-2 px-3 rounded-xl bg-gradient-to-r from-sky-600/30 to-blue-600/30 hover:from-sky-600/50 hover:to-blue-600/50 border border-sky-400/50 text-sky-200 font-bold text-xs flex items-center justify-center space-x-1.5 shadow transition-all">
                        <span>🔵 Paytm</span>
                    </a>
                    <a href="upi://pay?pa=ekrvarma-1@oksbi&pn=Dr.%20E.%20K.%20Raja%20Varma&cu=INR&tn=Covilakam%20Astrology%20Dakshina"
                       class="py-2 px-3 rounded-xl bg-gradient-to-r from-amber-600/30 to-yellow-600/30 hover:from-amber-600/50 hover:to-yellow-600/50 border border-amber-400/50 text-amber-200 font-bold text-xs flex items-center justify-center space-x-1.5 shadow transition-all">
                        <span>🟡 BHIM / Any UPI</span>
                    </a>
                </div>
            </div>

            <p class="text-[11px] text-amber-200/70 leading-relaxed">
                Tap an app button above on mobile, or scan QR with Google Pay / any UPI app to complete dakshina. Share screenshot via WhatsApp at <strong>+91 7907052160</strong>.
            </p>

            <!-- Actions -->
            <div class="pt-1 flex flex-col gap-2">
                <a href="https://razorpay.me/@covilakamastrology"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full py-2.5 px-4 rounded-xl font-bold text-xs text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-lg flex items-center justify-center space-x-1.5 transition-all">
                    <span>💳 Pay via Razorpay (razorpay.me/@covilakamastrology)</span>
                </a>
                <div class="flex flex-col sm:flex-row gap-2">
                    <a href="https://wa.me/917907052160?text={{ rawurlencode('Namaskaram Dr. E. K. Raja Varma (Vidya Vachaspathi in Vedic Astrology), I have made payment via Google Pay / Razorpay. Here is my confirmation.') }}"
                       target="_blank"
                       class="flex-1 py-2.5 px-4 rounded-xl font-bold text-xs text-white bg-emerald-600 hover:bg-emerald-500 shadow-lg flex items-center justify-center space-x-1.5 transition-all">
                        <span>Share Receipt on WhatsApp</span>
                    </a>
                    <button type="button"
                            @click="gpayModalOpen = false"
                            class="py-2.5 px-4 rounded-xl text-xs font-semibold text-amber-200 bg-white/10 hover:bg-white/20 transition-all">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="{{ asset('js/html2canvas.min.js') }}"></script>
<script>
    function downloadHomeVisitingCard() {
        const card = document.getElementById('printable-visiting-card');
        const btn = document.getElementById('btn-home-download-card');
        const origText = btn ? btn.innerHTML : '';
        if (btn) btn.innerHTML = '<span>⏳ Generating Image...</span>';

        if (typeof html2canvas === 'undefined') {
            window.location.href = "{{ route('visiting-card') }}";
            return;
        }

        html2canvas(card, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            backgroundColor: '#1a1128',
            logging: false
        }).then(function(canvas) {
            const link = document.createElement('a');
            link.download = 'DR-E-K-Raja-Varma-Covilakam-Visiting-Card.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            if (btn) btn.innerHTML = origText;
        }).catch(function(err) {
            console.error('Error generating card image:', err);
            if (btn) btn.innerHTML = origText;
            window.print();
        });
    }
</script>

<!-- Razorpay Standard Checkout SDK & Homepage Books Checkout Handler -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function homeBookCheckout(config) {
        return {
            keyId: config.keyId || '',
            modalOpen: false,
            loading: false,
            errorMessage: null,
            selectedBook: null,
            form: {
                customer_name: '',
                customer_phone: '',
                customer_email: '',
                shipping_address: '',
            },

            openCheckout(book) {
                this.selectedBook = book;
                this.errorMessage = null;
                this.loading = false;
                this.modalOpen = true;
            },

            closeCheckout() {
                if (!this.loading) {
                    this.modalOpen = false;
                }
            },

            async submitOrder() {
                if (!this.form.customer_name || !this.form.customer_phone || !this.form.shipping_address) {
                    this.errorMessage = 'Please fill in your name, mobile number, and courier address.';
                    return;
                }

                this.loading = true;
                this.errorMessage = null;
                const self = this;

                try {
                    let orderData = null;

                    // If product_id exists, use standard shop order creation
                    if (self.selectedBook.product_id) {
                        const res = await fetch('{{ route('shop.create-order') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                product_id: self.selectedBook.product_id,
                                customer_name: self.form.customer_name,
                                customer_phone: self.form.customer_phone,
                                customer_email: self.form.customer_email || null,
                                shipping_address: self.form.shipping_address,
                                notes: 'Ordered from homepage #books: ' + self.selectedBook.title
                            })
                        });

                        orderData = await res.json();
                        if (!res.ok || !orderData.success) {
                            throw new Error(orderData.message || orderData.error || 'Failed to create Razorpay order.');
                        }
                    } else {
                        // Fallback to /api/create-order
                        const res = await fetch('/api/create-order', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                amount: ((self.selectedBook.price || 0) + 50) * 100,
                                currency: 'INR',
                                receipt: 'rcpt_bk_' + Date.now(),
                                notes: {
                                    book: self.selectedBook.title,
                                    customer: self.form.customer_name,
                                    phone: self.form.customer_phone,
                                    address: self.form.shipping_address
                                }
                            })
                        });

                        orderData = await res.json();
                        if (!res.ok || !orderData.order_id) {
                            throw new Error(orderData.error || 'Failed to create Razorpay order.');
                        }
                    }

                    if (typeof Razorpay === 'undefined') {
                        throw new Error('Razorpay checkout SDK could not be loaded. Please check your network connection.');
                    }

                    const activeOrderId = orderData.order_id || orderData.razorpay_order_id;
                    const activeKeyId = orderData.key_id || self.keyId;

                    if (!activeKeyId) {
                        throw new Error('Razorpay Key ID is not loaded. Please run php artisan optimize:clear on the server.');
                    }

                    if (!activeOrderId) {
                        throw new Error('Razorpay Order ID could not be generated. Please try again.');
                    }

                    const options = {
                        key: activeKeyId,
                        amount: orderData.amount,
                        currency: orderData.currency || 'INR',
                        name: 'Covilakam Astrology',
                        description: self.selectedBook.title,
                        image: '{{ asset('images/og-covilakam-512x512.png') }}',
                        order_id: activeOrderId,
                        prefill: {
                            name: self.form.customer_name,
                            contact: self.form.customer_phone,
                            email: self.form.customer_email || ''
                        },
                        theme: {
                            color: '#d97706'
                        },
                        modal: {
                            ondismiss: function () {
                                self.loading = false;
                                self.errorMessage = 'Payment cancelled. You can reopen anytime to complete your book order.';
                            }
                        },
                        handler: async function (response) {
                            try {
                                self.loading = true;
                                const verifyUrl = orderData.order_number ? '{{ route('shop.verify-payment') }}' : '/api/verify-payment';
                                const verifyRes = await fetch(verifyUrl, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        order_number: orderData.order_number || null,
                                        razorpay_payment_id: response.razorpay_payment_id,
                                        razorpay_order_id: response.razorpay_order_id,
                                        razorpay_signature: response.razorpay_signature
                                    })
                                });

                                const verifyData = await verifyRes.json();
                                if (verifyRes.ok && verifyData.success) {
                                    if (verifyData.redirect_url) {
                                        window.location.href = verifyData.redirect_url;
                                    } else {
                                        alert('Payment successful! Your order has been placed. Payment ID: ' + response.razorpay_payment_id);
                                        self.modalOpen = false;
                                    }
                                } else {
                                    self.errorMessage = 'Payment Signature Verification failed: ' + (verifyData.message || verifyData.error);
                                }
                            } catch (vErr) {
                                self.errorMessage = 'Error verifying payment: ' + vErr.message;
                            } finally {
                                self.loading = false;
                            }
                        }
                    };

                    const rzp = new Razorpay(options);
                    rzp.on('payment.failed', function (fResp) {
                        self.loading = false;
                        self.errorMessage = 'Payment Failed: ' + (fResp.error?.description || 'Could not complete transaction.');
                    });
                    rzp.open();

                } catch (err) {
                    self.loading = false;
                    self.errorMessage = err.message || 'Error initializing checkout.';
                }
            }
        };
    }
</script>
@endsection
