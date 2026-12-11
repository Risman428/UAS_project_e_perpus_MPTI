import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
Alpine.start();
createIcons({ icons });

// Chart.js hanya dimuat di halaman yang punya grafik.
const canvas = document.getElementById('loan-chart');

if (canvas) {
    import('chart.js/auto').then(({ default: Chart }) => new Chart(canvas, {
        type: 'bar',
        data: JSON.parse(canvas.dataset.chart),
        options: { maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
    }));
}
