(function () {
    'use strict';

    // Mobile sidebar drawer
    var sidebar = document.getElementById('kcCustomerSidebar');
    var sidebarBackdrop = document.getElementById('kcSidebarBackdrop');
    var mobileToggle = document.getElementById('kcMobileSidebarToggle');

    function setSidebarOpen(open) {
        if (!sidebar || !sidebarBackdrop) {
            return;
        }
        sidebar.classList.toggle('is-open', open);
        sidebarBackdrop.classList.toggle('is-open', open);
    }

    if (mobileToggle) {
        mobileToggle.addEventListener('click', function () {
            setSidebarOpen(!sidebar.classList.contains('is-open'));
        });
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', function () {
            setSidebarOpen(false);
        });
    }

    if (sidebar) {
        sidebar.querySelectorAll('a.kc-nav-item').forEach(function (link) {
            link.addEventListener('click', function () {
                setSidebarOpen(false);
            });
        });
    }

    // "Gunakan data akun" quick fill
    var useAccountBtn = document.getElementById('kcUseAccountBtn');
    if (useAccountBtn) {
        useAccountBtn.addEventListener('click', function () {
            var nameInput = document.getElementById('sender_name');
            if (nameInput && useAccountBtn.dataset.accountName) {
                nameInput.value = useAccountBtn.dataset.accountName;
                nameInput.focus();
            }
        });
    }

    // Live shipping cost & volumetric estimator
    var tariffNode = document.getElementById('kcCityTariffsData');
    var cityTariffs = {};
    if (tariffNode) {
        try {
            cityTariffs = JSON.parse(tariffNode.textContent || '{}');
        } catch (e) {
            cityTariffs = {};
        }
    }

    var senderAddressEl = document.getElementById('sender_address');
    var recipientCityEl = document.getElementById('recipient_city');
    var actualWeightEl = document.getElementById('actual_weight');
    var lengthEl = document.getElementById('length');
    var widthEl = document.getElementById('width');
    var heightEl = document.getElementById('height');

    var estRouteEl = document.getElementById('kcEstRoute');
    var estActualEl = document.getElementById('kcEstActual');
    var estVolumetricEl = document.getElementById('kcEstVolumetric');
    var estChargeableEl = document.getElementById('kcEstChargeable');
    var estTariffEl = document.getElementById('kcEstTariff');
    var estFormulaLineEl = document.getElementById('kcEstFormulaLine');
    var estFormulaCalcEl = document.getElementById('kcEstFormulaCalc');
    var estTotalEl = document.getElementById('kcEstTotal');

    function formatIdNumber(num) {
        if (Math.abs(num - Math.round(num)) < 0.005) {
            return String(Math.round(num));
        }
        return num.toFixed(2).replace(/\.?0+$/, '').replace('.', ',');
    }

    function formatRupiah(amount) {
        return 'Rp' + Math.round(amount).toLocaleString('id-ID');
    }

    function detectOriginCity(address) {
        var text = String(address || '').toLowerCase();
        var cities = Object.keys(cityTariffs);
        for (var i = 0; i < cities.length; i++) {
            if (text.indexOf(cities[i].toLowerCase()) !== -1) {
                return cities[i];
            }
        }
        return 'Surabaya';
    }

    function updateEstimator() {
        if (!recipientCityEl || !estTotalEl) {
            return;
        }

        var originCity = detectOriginCity(senderAddressEl ? senderAddressEl.value : '');
        var destCity = recipientCityEl.value || 'Malang';
        var actual = parseFloat(String(actualWeightEl.value || '0').replace(',', '.')) || 0;
        var length = parseFloat(String(lengthEl.value || '0').replace(',', '.')) || 0;
        var width = parseFloat(String(widthEl.value || '0').replace(',', '.')) || 0;
        var height = parseFloat(String(heightEl.value || '0').replace(',', '.')) || 0;

        var volumetric = Math.round(((length * width * height) / 6000) * 100) / 100;
        var chargeable = Math.max(1, Math.ceil(Math.max(actual, volumetric)));
        var tariffPerKg = Number(cityTariffs[destCity]) || 8000;
        var total = chargeable * tariffPerKg;

        if (estRouteEl) {
            estRouteEl.textContent = originCity + ' \u2192 ' + destCity;
        }
        if (estActualEl) {
            estActualEl.textContent = formatIdNumber(actual) + ' kg';
        }
        if (estVolumetricEl) {
            estVolumetricEl.textContent = formatIdNumber(volumetric) + ' kg';
        }
        if (estChargeableEl) {
            estChargeableEl.textContent = formatIdNumber(chargeable) + ' kg';
        }
        if (estTariffEl) {
            estTariffEl.textContent = formatRupiah(tariffPerKg);
        }
        if (estFormulaLineEl) {
            estFormulaLineEl.textContent =
                formatIdNumber(length) + ' \u00d7 ' + formatIdNumber(width) + ' \u00d7 ' + formatIdNumber(height) +
                ' / 6000 = ' + formatIdNumber(volumetric) + ' kg volumetrik';
        }
        if (estFormulaCalcEl) {
            estFormulaCalcEl.textContent =
                formatIdNumber(chargeable) + ' kg \u00d7 ' + formatRupiah(tariffPerKg) + ' = ' + formatRupiah(total);
        }
        estTotalEl.textContent = formatRupiah(total);
    }

    [senderAddressEl, recipientCityEl, actualWeightEl, lengthEl, widthEl, heightEl].forEach(function (el) {
        if (!el) {
            return;
        }
        el.addEventListener('input', updateEstimator);
        el.addEventListener('change', updateEstimator);
    });

    updateEstimator();

    // Auto-submit status filter dropdown
    var statusFilterEl = document.getElementById('kcStatusFilter');
    if (statusFilterEl && statusFilterEl.form) {
        statusFilterEl.addEventListener('change', function () {
            statusFilterEl.form.submit();
        });
    }

    // Shipment Detail Modal
    var modalOverlay = document.getElementById('kcDetailModal');
    var modalCloseBtn = document.getElementById('kcDetailModalClose');
    var modalCloseFooterBtn = document.getElementById('kcDetailModalCloseFooter');

    function closeDetailModal() {
        if (modalOverlay) {
            modalOverlay.classList.remove('is-open');
        }
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = String(text || '');
        return div.innerHTML;
    }

    document.querySelectorAll('[data-shipment-detail]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!modalOverlay) {
                return;
            }
            var data = {};
            try {
                data = JSON.parse(btn.getAttribute('data-shipment-detail') || '{}');
            } catch (e) {
                return;
            }

            document.getElementById('kcModalTracking').textContent = data.tracking_number || '-';
            document.getElementById('kcModalMeta').textContent =
                (data.sender_city || '-') + ' \u2192 ' + (data.recipient_city || '-') + ' \u00b7 ' + (data.service_type || 'Next Day');

            var pill = document.getElementById('kcModalStatusPill');
            if (pill) {
                pill.textContent = data.status_label || data.status || '-';
                pill.className = 'kc-status-pill kc-status-pill--' + String(data.status || 'dibuat').toLowerCase();
            }

            document.getElementById('kcModalSenderName').textContent = data.sender_name || '-';
            document.getElementById('kcModalSenderMeta').textContent =
                (data.sender_phone || '-') + ' \u00b7 ' + (data.sender_address || '-');

            document.getElementById('kcModalRecipientName').textContent = data.recipient_name || '-';
            document.getElementById('kcModalRecipientMeta').textContent =
                (data.recipient_phone || '-') + ' \u00b7 ' + (data.recipient_address || '-');

            document.getElementById('kcModalPackageMeta').textContent =
                'Aktual ' + data.actual_weight + ' kg \u00b7 Volumetrik ' + data.volumetric_weight +
                ' kg \u00b7 Ditagihkan ' + data.chargeable_weight + ' kg';
            document.getElementById('kcModalCost').textContent = data.shipping_cost_formatted || '-';

            var logsWrap = document.getElementById('kcModalLogsList');
            if (logsWrap) {
                var logs = Array.isArray(data.logs) ? data.logs : [];
                if (logs.length === 0) {
                    logsWrap.innerHTML = '<div class="kc-modal-box-meta">Belum ada riwayat log status.</div>';
                } else {
                    logsWrap.innerHTML = logs.map(function (log) {
                        return (
                            '<div class="kc-modal-log-item">' +
                                '<div>' +
                                    '<strong>' + escapeHtml(log.status_label) + '</strong>' +
                                    (log.location ? ' &middot; ' + escapeHtml(log.location) : '') +
                                    '<div class="kc-modal-box-meta">' + escapeHtml(log.description) + '</div>' +
                                '</div>' +
                                '<div class="kc-cell-muted" style="white-space:nowrap;">' + escapeHtml(log.time) + '</div>' +
                            '</div>'
                        );
                    }).join('');
                }
            }

            var trackBtn = document.getElementById('kcModalTrackLink');
            if (trackBtn && data.track_url) {
                trackBtn.setAttribute('href', data.track_url);
            }

            modalOverlay.classList.add('is-open');
        });
    });

    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', closeDetailModal);
    }
    if (modalCloseFooterBtn) {
        modalCloseFooterBtn.addEventListener('click', closeDetailModal);
    }
    if (modalOverlay) {
        modalOverlay.addEventListener('click', function (e) {
            if (e.target === modalOverlay) {
                closeDetailModal();
            }
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDetailModal();
        }
    });
})();
