document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.getElementById('menuButton');
    const sidebar = document.getElementById('sidebar');

    if (menuButton && sidebar) {
        menuButton.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    document.querySelectorAll('[data-confirm]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (!confirm(link.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    const chart = document.getElementById('stockChart');
    if (chart) {
        drawStockChart(chart);
    }
});

function drawStockChart(canvas) {
    const labels = JSON.parse(canvas.dataset.labels || '[]');
    const values = JSON.parse(canvas.dataset.values || '[]');
    const ctx = canvas.getContext('2d');
    const width = canvas.width = canvas.offsetWidth;
    const height = canvas.height;
    const padding = 34;
    const max = Math.max.apply(null, values.concat([1]));
    const barWidth = Math.max(24, (width - padding * 2) / Math.max(values.length, 1) - 16);

    ctx.clearRect(0, 0, width, height);
    ctx.font = '12px Arial';
    ctx.fillStyle = '#6b7280';
    ctx.fillText('Stock quantity by category', padding, 18);

    values.forEach(function (value, index) {
        const x = padding + index * (barWidth + 16);
        const barHeight = (height - 80) * (value / max);
        const y = height - 42 - barHeight;

        ctx.fillStyle = '#2563eb';
        ctx.fillRect(x, y, barWidth, barHeight);
        ctx.fillStyle = '#172033';
        ctx.fillText(String(value), x, y - 8);
        ctx.save();
        ctx.translate(x, height - 26);
        ctx.rotate(-0.35);
        ctx.fillStyle = '#6b7280';
        ctx.fillText(labels[index] || '', 0, 0);
        ctx.restore();
    });
}
