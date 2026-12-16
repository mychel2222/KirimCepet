(function () {
    'use strict';

    // Mobile navigation toggle
    var navToggle = document.getElementById('kcNavToggle');
    var mobileMenu = document.getElementById('kcMobileMenu');

    if (navToggle && mobileMenu) {
        navToggle.addEventListener('click', function () {
            var isOpen = mobileMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Tab switching (Cek Ongkir / Lacak Resi)
    var tabButtons = document.querySelectorAll('[data-tab-target]');
    var tabPanels = {
        'cek-ongkir': document.getElementById('panel-cek-ongkir'),
        'lacak-resi': document.getElementById('panel-lacak-resi')
    };

    function activateTab(tabName, shouldFocus) {
        tabButtons.forEach(function (btn) {
            var isActive = btn.getAttribute('data-tab-target') === tabName;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        Object.keys(tabPanels).forEach(function (key) {
            if (tabPanels[key]) {
                tabPanels[key].classList.toggle('is-active', key === tabName);
            }
        });

        if (shouldFocus) {
            var card = document.getElementById('cek-pengiriman');
            if (card) {
                card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            if (tabName === 'lacak-resi') {
                var trackingInput = document.getElementById('kcTrackingNumber');
                if (trackingInput) {
                    setTimeout(function () { trackingInput.focus(); }, 250);
                }
            }
        }
    }

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activateTab(btn.getAttribute('data-tab-target'), false);
        });
    });

    document.querySelectorAll('[data-open-tab]').forEach(function (trigger) {
        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            activateTab(trigger.getAttribute('data-open-tab'), true);
        });
    });

    // Zone map for realistic East Java tariff estimation
    var cityZones = {
        Surabaya: 1, Sidoarjo: 1, Gresik: 1, Mojokerto: 1, Lamongan: 1,
        Malang: 2, Batu: 2, Pasuruan: 2, Probolinggo: 2, Lumajang: 2,
        Kediri: 3, Blitar: 3, Tulungagung: 3, Jombang: 3, Nganjuk: 3, Trenggalek: 3,
        Madiun: 4, Ponorogo: 4, Ngawi: 4, Magetan: 4, Pacitan: 4, Bojonegoro: 4, Tuban: 4,
        Jember: 5, Banyuwangi: 5, Bondowoso: 5, Situbondo: 5,
        Bangkalan: 6, Sampang: 6, Pamekasan: 6, Sumenep: 6
    };

    function formatRupiah(amount) {
        return 'Rp' + Math.round(amount).toLocaleString('id-ID');
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
    }

    var ongkirForm = document.getElementById('kcOngkirForm');
    var ongkirResult = document.getElementById('kcOngkirResult');

    function renderOngkir(highlightService) {
        if (!ongkirForm || !ongkirResult) {
            return;
        }

        var origin = document.getElementById('kcOriginCity').value;
        var destination = document.getElementById('kcDestinationCity').value;
        var rawWeight = parseFloat(document.getElementById('kcWeight').value);

        if (isNaN(rawWeight) || rawWeight <= 0) {
            rawWeight = 1;
            document.getElementById('kcWeight').value = '1';
        }

        var billableWeight = Math.max(1, Math.ceil(rawWeight));
        var sameCity = origin === destination;
        var zoneA = cityZones[origin] || 1;
        var zoneB = cityZones[destination] || 2;
        var zoneDiff = sameCity ? 0 : (zoneA === zoneB ? 1 : Math.min(3, Math.abs(zoneA - zoneB) + 1));

        var sameDayPrice = sameCity
            ? 12000 * billableWeight
            : (12000 + zoneDiff * 4000) * billableWeight;
        var nextDayPrice = sameCity
            ? 8000 * billableWeight
            : (8000 + zoneDiff * 2500) * billableWeight;
        var kargoBillable = Math.max(5, billableWeight);
        var kargoPrice = (4500 + zoneDiff * 500) * kargoBillable;

        var services = [
            {
                name: 'Same Day',
                eta: sameCity ? 'Estimasi 6–8 jam' : 'Estimasi 8–12 jam',
                price: sameDayPrice
            },
            {
                name: 'Next Day',
                eta: 'Estimasi 1–2 hari',
                price: nextDayPrice
            },
            {
                name: 'Kargo',
                eta: 'Estimasi 2–4 hari (min. 5 kg)',
                price: kargoPrice
            }
        ];

        var rowsHtml = services.map(function (svc) {
            var isSelected = highlightService && svc.name === highlightService;
            var borderStyle = isSelected ? ' style="border-color:#F36B21;background-color:#FFF9F5;"' : '';
            return (
                '<div class="kc-rate-item"' + borderStyle + '>' +
                    '<div>' +
                        '<div class="kc-rate-name">' + escapeHtml(svc.name) + '</div>' +
                        '<div class="kc-rate-eta">' + escapeHtml(svc.eta) + '</div>' +
                    '</div>' +
                    '<div class="kc-rate-price">' + escapeHtml(formatRupiah(svc.price)) + '</div>' +
                '</div>'
            );
        }).join('');

        ongkirResult.innerHTML =
            '<div class="kc-result-header">' +
                '<strong>' + escapeHtml(origin) + ' &rarr; ' + escapeHtml(destination) + '</strong>' +
                '<span>' + escapeHtml(billableWeight) + ' kg</span>' +
            '</div>' +
            '<div class="kc-rate-list">' + rowsHtml + '</div>';

        ongkirResult.classList.add('is-visible');
    }

    if (ongkirForm) {
        ongkirForm.addEventListener('submit', function (e) {
            e.preventDefault();
            renderOngkir(null);
        });
    }

    document.querySelectorAll('[data-select-service]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            var serviceName = link.getAttribute('data-select-service');
            activateTab('cek-ongkir', true);
            renderOngkir(serviceName);
        });
    });

    // Interactive Lacak Resi lookup
    var resiForm = document.getElementById('kcResiForm');
    var resiResult = document.getElementById('kcResiResult');

    var sampleShipments = {
        KC240520123456: {
            tracking_number: 'KC240520123456',
            status_label: 'Diproses',
            badge_class: 'kc-status-badge--process',
            route: 'Surabaya → Malang',
            service: 'Same Day',
            note: 'Paket sedang dalam proses pengantaran menuju alamat penerima.'
        },
        KC240520118902: {
            tracking_number: 'KC240520118902',
            status_label: 'Diproses',
            badge_class: 'kc-status-badge--process',
            route: 'Sidoarjo → Kediri',
            service: 'Next Day',
            note: 'Paket telah diterima di hub sortir Surabaya dan menuju kota tujuan.'
        },
        KC240519994201: {
            tracking_number: 'KC240519994201',
            status_label: 'Terkirim',
            badge_class: 'kc-status-badge--done',
            route: 'Surabaya → Jember',
            service: 'Next Day',
            note: 'Paket telah diterima dengan baik oleh penerima.'
        }
    };

    function renderTrackingCard(data) {
        resiResult.innerHTML =
            '<div class="kc-track-card">' +
                '<div class="kc-track-top">' +
                    '<span class="kc-track-code">' + escapeHtml(data.tracking_number) + '</span>' +
                    '<span class="kc-status-badge ' + escapeHtml(data.badge_class) + '">' + escapeHtml(data.status_label) + '</span>' +
                '</div>' +
                '<div class="kc-track-meta">' +
                    '<div><strong>' + escapeHtml(data.route) + '</strong> &middot; ' + escapeHtml(data.service) + '</div>' +
                    '<div>' + escapeHtml(data.note) + '</div>' +
                '</div>' +
            '</div>';
        resiResult.classList.add('is-visible');
    }

    if (resiForm && resiResult) {
        resiForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var input = document.getElementById('kcTrackingNumber');
            var code = (input ? input.value : '').trim().toUpperCase();

            if (!code) {
                resiResult.innerHTML = '<div class="kc-track-meta">Masukkan nomor resi terlebih dahulu untuk melacak paket.</div>';
                resiResult.classList.add('is-visible');
                return;
            }

            var trackUrl = resiForm.getAttribute('data-track-url') || '/cek-resi';

            fetch(trackUrl + '?tracking_number=' + encodeURIComponent(code), {
                headers: { 'Accept': 'application/json' }
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('not_found');
                    }
                    return response.json();
                })
                .then(function (payload) {
                    if (payload && payload.found) {
                        var isDone = payload.status === 'DITERIMA';
                        renderTrackingCard({
                            tracking_number: payload.tracking_number,
                            status_label: isDone ? 'Terkirim' : payload.status,
                            badge_class: isDone ? 'kc-status-badge--done' : 'kc-status-badge--process',
                            route: payload.sender_city + ' → ' + payload.recipient_city,
                            service: payload.service_type || 'Reguler',
                            note: payload.latest_description || 'Paket tercatat dalam sistem KirimCepat.'
                        });
                        return;
                    }

                    if (sampleShipments[code]) {
                        renderTrackingCard(sampleShipments[code]);
                        return;
                    }

                    resiResult.innerHTML =
                        '<div class="kc-track-meta">' +
                            'Nomor resi <strong>' + escapeHtml(code) + '</strong> tidak ditemukan. Periksa kembali kode resi Anda.' +
                        '</div>';
                    resiResult.classList.add('is-visible');
                })
                .catch(function () {
                    if (sampleShipments[code]) {
                        renderTrackingCard(sampleShipments[code]);
                        return;
                    }

                    resiResult.innerHTML =
                        '<div class="kc-track-meta">' +
                            'Nomor resi <strong>' + escapeHtml(code) + '</strong> tidak ditemukan. Periksa kembali kode resi Anda.' +
                        '</div>';
                    resiResult.classList.add('is-visible');
                });
        });
    }
})();
