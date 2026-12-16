document.addEventListener('DOMContentLoaded', () => {
    const actualWeightInput = document.getElementById('actual_weight');
    const lengthInput = document.getElementById('length');
    const widthInput = document.getElementById('width');
    const heightInput = document.getElementById('height');
    const serviceInputs = document.querySelectorAll('.js-calc-service');

    const summaryActualWeight = document.getElementById('summaryActualWeight');
    const summaryVolumetricWeight = document.getElementById('summaryVolumetricWeight');
    const summaryChargeableWeight = document.getElementById('summaryChargeableWeight');
    const summaryServiceName = document.getElementById('summaryServiceName');
    const summaryServiceRate = document.getElementById('summaryServiceRate');
    const summaryShippingCost = document.getElementById('summaryShippingCost');

    if (!actualWeightInput || !lengthInput || !widthInput || !heightInput) {
        return;
    }

    const formatDecimal = (value) => {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }).format(value);
    };

    const formatInteger = (value) => {
        return new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0,
        }).format(value);
    };

    const parsePositive = (input) => {
        const parsed = parseFloat(input.value);
        return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
    };

    const updateEstimate = () => {
        const actualWeight = parsePositive(actualWeightInput);
        const length = parsePositive(lengthInput);
        const width = parsePositive(widthInput);
        const height = parsePositive(heightInput);

        const volumetricRaw = length > 0 && width > 0 && height > 0
            ? (length * width * height) / 6000
            : 0;
        const volumetricWeight = Math.round(volumetricRaw * 100) / 100;

        const maxWeight = Math.max(actualWeight, volumetricWeight);
        const chargeableWeight = maxWeight > 0 ? Math.ceil(maxWeight) : 0;

        let selectedService = 'Reguler';
        let serviceRate = 8000;

        serviceInputs.forEach((radio) => {
            if (radio.checked) {
                selectedService = radio.value;
                serviceRate = parseInt(radio.dataset.rate || '8000', 10);
            }
        });

        const totalCost = chargeableWeight * serviceRate;

        summaryActualWeight.textContent = `${formatDecimal(actualWeight)} kg`;
        summaryVolumetricWeight.textContent = `${formatDecimal(volumetricWeight)} kg`;
        summaryChargeableWeight.textContent = `${formatInteger(chargeableWeight)} kg`;
        summaryServiceName.textContent = selectedService;
        summaryServiceRate.textContent = `Rp${formatInteger(serviceRate)}/kg`;
        summaryShippingCost.textContent = `Rp${formatInteger(totalCost)}`;
    };

    document.querySelectorAll('.js-calc-input').forEach((input) => {
        input.addEventListener('input', updateEstimate);
    });

    serviceInputs.forEach((radio) => {
        radio.addEventListener('change', updateEstimate);
    });

    updateEstimate();
});
