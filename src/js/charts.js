import {
  Chart, LineController, BarController, DoughnutController, LineElement, BarElement, PointElement, ArcElement,
  LinearScale, CategoryScale, Filler, Tooltip, Legend,
} from 'chart.js';

Chart.register(LineController, BarController, DoughnutController, LineElement, BarElement, PointElement, ArcElement, LinearScale, CategoryScale, Filler, Tooltip, Legend);

export const colors = {
  primary: '#006194',
  primaryContainer: '#007bb9',
  primaryFixed: '#cce5ff',
  blue: '#0284c7',
  green: '#10b981',
  secondary: '#006c49',
  amber: '#f59e0b',
  amberSoft: '#ffddb8',
  tertiary: '#825100',
  ink: '#131b2e',
  muted: '#3f4850',
  grid: 'rgba(191,199,210,0.35)',
};

Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';
Chart.defaults.font.size = 12;
Chart.defaults.color = colors.muted;
Chart.defaults.plugins.legend.display = false;
Chart.defaults.plugins.tooltip.backgroundColor = '#283044';
Chart.defaults.plugins.tooltip.padding = 10;
Chart.defaults.plugins.tooltip.cornerRadius = 8;
Chart.defaults.maintainAspectRatio = false;

const scales = (yFormat, beginAtZero = true) => ({
  x: { grid: { display: false }, border: { display: false } },
  y: {
    beginAtZero,
    grace: beginAtZero ? 0 : '5%',
    grid: { color: colors.grid },
    border: { display: false },
    ticks: { maxTicksLimit: 5, callback: yFormat || undefined },
  },
});

/** Quản lý các chart theo canvas để huỷ trước khi vẽ lại. */
const registry = new WeakMap();

export function render(canvas, config) {
  if (!canvas) return null;
  const old = registry.get(canvas);
  if (old) old.destroy();
  const chart = new Chart(canvas, config);
  registry.set(canvas, chart);
  return chart;
}

export function lineArea(canvas, labels, data, opts = {}) {
  const ctx = canvas.getContext('2d');
  const grad = ctx.createLinearGradient(0, 0, 0, canvas.clientHeight || 240);
  grad.addColorStop(0, 'rgba(0,97,148,0.25)');
  grad.addColorStop(1, 'rgba(0,97,148,0)');
  return render(canvas, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: opts.label || '',
        data,
        borderColor: colors.primary,
        backgroundColor: grad,
        fill: true,
        tension: 0.35,
        pointRadius: 4,
        pointBackgroundColor: '#fff',
        pointBorderColor: colors.primary,
        pointBorderWidth: 2,
      }],
    },
    options: { scales: scales(opts.yFormat, opts.beginAtZero !== false), plugins: { tooltip: { callbacks: opts.tooltip ? { label: opts.tooltip } : {} } } },
  });
}

/** Cột + đường (2 trục). */
export function barLine(canvas, labels, bar, line, opts = {}) {
  const s = scales(opts.yFormat);
  s.y1 = { position: 'right', beginAtZero: true, grid: { display: false }, border: { display: false }, ticks: { maxTicksLimit: 5, callback: opts.y1Format || undefined } };
  return render(canvas, {
    data: {
      labels,
      datasets: [
        { type: 'line', label: line.label, data: line.data, borderColor: line.color, backgroundColor: line.color, tension: 0.35, pointRadius: 3, yAxisID: 'y1', order: 0 },
        { type: 'bar', label: bar.label, data: bar.data, backgroundColor: bar.colors || bar.color, borderRadius: 6, maxBarThickness: 36, yAxisID: 'y', order: 1 },
      ],
    },
    options: { scales: s, plugins: { tooltip: { mode: 'index', intersect: false, callbacks: opts.tooltip ? { label: opts.tooltip } : {} } } },
  });
}

/** Nhiều nhóm cột. */
export function groupedBars(canvas, labels, sets, opts = {}) {
  return render(canvas, {
    type: 'bar',
    data: {
      labels,
      datasets: sets.map((s) => ({ label: s.label, data: s.data, backgroundColor: s.color, borderRadius: 6, maxBarThickness: 22 })),
    },
    options: { scales: scales(opts.yFormat), plugins: { tooltip: { mode: 'index', intersect: false } } },
  });
}

/** Tô đậm cột cuối (tuần hiện tại). */
export function highlightLast(n, base, strong) {
  return Array.from({ length: n }, (_, i) => (i === n - 1 ? strong : base));
}


/** Biểu đồ vòng. */
export function doughnut(canvas, labels, data, palette, tooltip) {
  return render(canvas, {
    type: 'doughnut',
    data: { labels, datasets: [{ data, backgroundColor: palette, borderWidth: 0, hoverOffset: 4 }] },
    options: { cutout: '72%', plugins: { tooltip: { callbacks: tooltip ? { label: tooltip } : {} } } },
  });
}

/** Cột đơn giản, màu theo từng cột. */
export function simpleBars(canvas, labels, data, barColors) {
  return render(canvas, {
    type: 'bar',
    data: { labels, datasets: [{ data, backgroundColor: barColors, borderRadius: 4, maxBarThickness: 18 }] },
    options: { scales: { x: { grid: { display: false }, border: { display: false } }, y: { display: false, beginAtZero: true } } },
  });
}
