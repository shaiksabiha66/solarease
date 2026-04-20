document.addEventListener('DOMContentLoaded', () => {
    const calculateBtn = document.getElementById('calculateBtn');
    const billInput = document.getElementById('electricityBill');
    const sunlightSelect = document.getElementById('sunlightHours');
    const systemSizeSlider = document.getElementById('systemSize');
    const systemSizeValue = document.getElementById('systemSizeValue');
    
    if (systemSizeSlider) {
        systemSizeSlider.addEventListener('input', (e) => {
            systemSizeValue.textContent = e.target.value + ' kW';
        });
    }
    
    if (calculateBtn) {
        calculateBtn.addEventListener('click', calculateSavings);
    }
    
    // Initial calculation
    calculateSavings();
});

function calculateSavings() {
    const bill = parseFloat(document.getElementById('electricityBill')?.value) || 0;
    const sunlight = parseFloat(document.getElementById('sunlightHours')?.value) || 4.5;
    const systemSize = parseFloat(document.getElementById('systemSize')?.value) || 5;
    
    // Simple calculation logic
    const costPerKwh = 0.15; // Average $0.15 per kWh
    const monthlyKwhUsage = bill / costPerKwh;
    
    // Estimated production: systemSize kW * sunlight hours * 30 days * 0.8 (efficiency)
    const monthlyProduction = systemSize * sunlight * 30 * 0.8;
    const offset = Math.min(1, monthlyProduction / monthlyKwhUsage);
    const monthlySavings = bill * offset;
    const yearlySavings = monthlySavings * 12;
    const totalSavings = yearlySavings * 20;
    const systemCost = systemSize * 3000; // $3000 per kW
    const roi = (totalSavings / systemCost) * 100;
    
    // Update DOM
    document.getElementById('monthlySavings').textContent = '$' + monthlySavings.toFixed(0);
    document.getElementById('yearlySavings').textContent = '$' + yearlySavings.toFixed(0);
    document.getElementById('totalSavings').textContent = '$' + totalSavings.toFixed(0);
    document.getElementById('roi').textContent = roi.toFixed(0) + '%';
}