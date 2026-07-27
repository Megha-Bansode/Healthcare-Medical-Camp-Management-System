/**
 * HMCMS reporting chart.
 * Uses Chart.js when available and a local canvas renderer when the CDN is offline.
 */

const performanceReportData = window.HMCMS_REPORT_SERIES || {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
    patients: [1200, 1900, 3000, 2500, 2200, 3100, 3400],
    camps: [8, 12, 18, 15, 14, 20, 22],
};

let performanceChartInstance = null;
let fallbackResizeObserver = null;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPerformanceChart);
} else {
    initPerformanceChart();
}

function reportChartColors() {
    const isDark = document.documentElement.dataset.clinicalTheme === 'dark';

    return {
        primary: '#0ea5c9',
        secondary: '#10b981',
        grid: isDark ? 'rgba(107, 137, 160, 0.24)' : '#dbe9ef',
        text: isDark ? '#a9bdcc' : '#64748b',
        surface: isDark ? '#0e1b2d' : '#ffffff',
    };
}

function initPerformanceChart() {
    const canvas = document.getElementById('performanceChart');
    if (!canvas) return;

    if (typeof window.Chart === 'function') {
        renderChartJs(canvas);
    } else {
        renderCanvasFallback(canvas);
        const chartContainer = canvas.parentElement;

        if (chartContainer && 'ResizeObserver' in window) {
            fallbackResizeObserver = new ResizeObserver(() => renderCanvasFallback(canvas));
            fallbackResizeObserver.observe(chartContainer);
        }
    }

    new MutationObserver(() => {
        if (performanceChartInstance) {
            const colors = reportChartColors();
            performanceChartInstance.options.plugins.legend.labels.color = colors.text;
            performanceChartInstance.options.scales.x.ticks.color = colors.text;
            performanceChartInstance.options.scales.y.ticks.color = colors.text;
            performanceChartInstance.options.scales.y.grid.color = colors.grid;
            performanceChartInstance.options.scales.y1.ticks.color = colors.text;
            performanceChartInstance.update();
        } else {
            renderCanvasFallback(canvas);
        }
    }).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-clinical-theme'],
    });
}

function renderChartJs(canvas) {
    const colors = reportChartColors();

    performanceChartInstance = new window.Chart(canvas, {
        type: 'bar',
        data: {
            labels: performanceReportData.labels,
            datasets: [
                {
                    label: 'Total Patients Treated',
                    data: performanceReportData.patients,
                    backgroundColor: colors.primary,
                    borderRadius: 7,
                    barPercentage: 0.58,
                },
                {
                    label: 'Camps Conducted',
                    data: performanceReportData.camps,
                    backgroundColor: colors.secondary,
                    borderColor: colors.secondary,
                    borderWidth: 3,
                    pointBackgroundColor: colors.surface,
                    pointBorderColor: colors.secondary,
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    tension: 0.4,
                    type: 'line',
                    yAxisID: 'y1',
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: colors.text,
                        font: { family: "'Inter', sans-serif" },
                        usePointStyle: true,
                        boxWidth: 8,
                    },
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleFont: { family: "'Inter', sans-serif" },
                    bodyFont: { family: "'Inter', sans-serif" },
                    padding: 12,
                    cornerRadius: 8,
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: colors.text, font: { family: "'Inter', sans-serif" } },
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    grid: { color: colors.grid, borderDash: [5, 5] },
                    ticks: { color: colors.text, font: { family: "'Inter', sans-serif" } },
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: { color: colors.text, font: { family: "'Inter', sans-serif" } },
                },
            },
        },
    });
}

function renderCanvasFallback(canvas) {
    if (!canvas || typeof window.Chart === 'function') return;

    const context = canvas.getContext('2d');
    const container = canvas.parentElement;
    const width = Math.max(container?.clientWidth || 620, 300);
    const height = Math.max(container?.clientHeight || 340, 230);
    const scale = Math.min(window.devicePixelRatio || 1, 2);
    const colors = reportChartColors();
    const padding = {
        top: width < 520 ? 58 : 48,
        right: width < 520 ? 30 : 52,
        bottom: 38,
        left: width < 520 ? 42 : 54,
    };

    canvas.width = Math.round(width * scale);
    canvas.height = Math.round(height * scale);
    canvas.style.width = `${width}px`;
    canvas.style.height = `${height}px`;
    context.setTransform(scale, 0, 0, scale, 0, 0);
    context.clearRect(0, 0, width, height);

    const chartWidth = width - padding.left - padding.right;
    const chartHeight = height - padding.top - padding.bottom;
    const baseline = padding.top + chartHeight;
    const groupWidth = chartWidth / performanceReportData.labels.length;
    const barWidth = Math.min(groupWidth * 0.42, 38);

    context.font = "600 11px Inter, sans-serif";
    context.textBaseline = 'middle';

    for (let tick = 0; tick <= 4; tick += 1) {
        const value = tick * 1000;
        const y = baseline - (value / 4000) * chartHeight;

        context.beginPath();
        context.setLineDash([5, 5]);
        context.strokeStyle = colors.grid;
        context.moveTo(padding.left, y);
        context.lineTo(width - padding.right, y);
        context.stroke();
        context.setLineDash([]);
        context.fillStyle = colors.text;
        context.textAlign = 'right';
        context.fillText(value === 0 ? '0' : `${value / 1000}k`, padding.left - 10, y);
    }

    performanceReportData.patients.forEach((value, index) => {
        const x = padding.left + groupWidth * index + (groupWidth - barWidth) / 2;
        const barHeight = (value / 4000) * chartHeight;
        const y = baseline - barHeight;
        const radius = Math.min(7, barWidth / 3);

        context.beginPath();
        context.roundRect(x, y, barWidth, barHeight, [radius, radius, 2, 2]);
        context.fillStyle = colors.primary;
        context.fill();

        context.fillStyle = colors.text;
        context.textAlign = 'center';
        context.fillText(performanceReportData.labels[index], x + barWidth / 2, baseline + 21);
    });

    context.beginPath();
    performanceReportData.camps.forEach((value, index) => {
        const x = padding.left + groupWidth * index + groupWidth / 2;
        const y = baseline - (value / 25) * chartHeight;

        if (index === 0) context.moveTo(x, y);
        else context.lineTo(x, y);
    });
    context.lineWidth = 3;
    context.lineJoin = 'round';
    context.lineCap = 'round';
    context.strokeStyle = colors.secondary;
    context.stroke();

    performanceReportData.camps.forEach((value, index) => {
        const x = padding.left + groupWidth * index + groupWidth / 2;
        const y = baseline - (value / 25) * chartHeight;

        context.beginPath();
        context.arc(x, y, 4, 0, Math.PI * 2);
        context.fillStyle = colors.surface;
        context.fill();
        context.lineWidth = 2;
        context.strokeStyle = colors.secondary;
        context.stroke();
    });

    drawFallbackLegend(context, padding.left, 17, colors.primary, 'Total Patients Treated');
    drawFallbackLegend(
        context,
        width < 520 ? padding.left : Math.min(padding.left + 190, width - 160),
        width < 520 ? 38 : 17,
        colors.secondary,
        'Camps Conducted'
    );

    canvas.dataset.chartRendered = 'fallback';
}

function drawFallbackLegend(context, x, y, color, label) {
    context.beginPath();
    context.arc(x + 5, y, 5, 0, Math.PI * 2);
    context.fillStyle = color;
    context.fill();
    context.fillStyle = reportChartColors().text;
    context.font = "600 10px Inter, sans-serif";
    context.textAlign = 'left';
    context.fillText(label, x + 16, y);
}
