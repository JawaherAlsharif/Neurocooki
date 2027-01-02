import './busy.js';
import './shrink.js';
import './confirm.js';
import {
  Chart,
  LineController,
  LineElement,
  PointElement,
  BarController,
  BarElement,
  DoughnutController,
  ArcElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
  Filler,
} from 'chart.js';

Chart.register(
  LineController,
  LineElement,
  PointElement,
  BarController,
  BarElement,
  DoughnutController,
  ArcElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
  Filler,
);

Chart.defaults.font.family = "'IBM Plex Sans Arabic', sans-serif";
Chart.defaults.color = '#844f3f';
Chart.defaults.borderColor = 'rgba(132, 79, 63, .12)';

const rtl = document.documentElement.dir === 'rtl';

// charts read their data from a json attribute on the canvas
document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
  const { type, labels, datasets, money } = JSON.parse(canvas.dataset.chart);
  const num = (v) => Number(v).toLocaleString('en');
  const sar = (v) => `${num(v)} ${document.documentElement.lang === 'ar' ? 'ر.س' : 'SAR'}`;
  const fmt = (v) => (money ? sar(v) : num(v));

  new Chart(canvas, {
    type,
    data: { labels, datasets },
    options: {
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: {
          display: type === 'doughnut' || datasets.length > 1,
          position: 'bottom',
          rtl,
          labels: { boxWidth: 10, usePointStyle: true },
        },
        tooltip: {
          rtl,
          callbacks: {
            label: (c) => ` ${c.dataset.label || c.label}: ${c.dataset.isMoney ? sar(c.raw) : num(c.raw)}`,
          },
        },
      },
      scales:
        type === 'doughnut'
          ? {}
          : {
              x: { reverse: rtl, grid: { display: false } },
              y: {
                beginAtZero: true,
                position: rtl ? 'right' : 'left',
                ticks: { precision: 0, callback: (v) => fmt(v) },
              },
              ...(datasets.some((d) => d.yAxisID === 'y2')
                ? {
                    y2: {
                      beginAtZero: true,
                      position: rtl ? 'left' : 'right',
                      grid: { display: false },
                      ticks: { precision: 0 },
                    },
                  }
                : {}),
            },
      cutout: type === 'doughnut' ? '68%' : undefined,
    },
  });
});

// mobile sidebar
document
  .querySelectorAll('[data-toggle-nav]')
  .forEach((btn) =>
    btn.addEventListener('click', () =>
      document.getElementById('adminNav').classList.toggle('max-lg:hidden'),
    ),
  );

// custom period inputs show only when needed
const period = document.querySelector('[data-period]');
if (period) {
  const sync = () =>
    document
      .querySelectorAll('[data-custom]')
      .forEach((el) => el.classList.toggle('hidden', period.value !== 'custom'));
  period.addEventListener('change', () => (period.value === 'custom' ? sync() : period.form.submit()));
  sync();
}

// live preview for image inputs
document.querySelectorAll('input[type=file][data-preview]').forEach((input) =>
  input.addEventListener('change', () => {
    const img = document.getElementById(input.dataset.preview);
    if (img && input.files[0]) {
      img.src = URL.createObjectURL(input.files[0]);
      img.classList.remove('hidden');
    }
  }),
);

// product form: switch between sizes and one price, add or remove size rows
document.querySelectorAll('[data-pricing]').forEach((radio) =>
  radio.addEventListener('change', () => {
    document.getElementById('pSizes').hidden = radio.value !== 'sizes';
    document.getElementById('pOne').hidden = radio.value === 'sizes';
  }),
);
const sizeRows = document.getElementById('sizeRows');
if (sizeRows) {
  document.querySelector('[data-add-size]').addEventListener('click', () => {
    const rows = sizeRows.querySelectorAll('[data-size-row]');
    if (rows.length >= 6) return;
    const row = rows[rows.length - 1].cloneNode(true);
    const i = Date.now();
    row.querySelectorAll('input').forEach((input) => {
      input.name = input.name.replace(/sizes\[[^\]]+\]/, `sizes[${i}]`);
      input.value = '';
    });
    sizeRows.append(row);
    row.querySelector('input:not([type=hidden])').focus();
  });
  sizeRows.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-remove-size]');
    if (btn && sizeRows.querySelectorAll('[data-size-row]').length > 1)
      btn.closest('[data-size-row]').remove();
  });
}

// small boxes inside a page (e.g. "receipt problem"): data-open="id" opens, data-close closes
document.addEventListener('click', (e) => {
  const opener = e.target.closest('[data-open]');
  if (opener) document.getElementById(opener.dataset.open)?.showModal();
  if (e.target.closest('[data-close]')) e.target.closest('dialog')?.close();
});
document.querySelectorAll('dialog[data-auto-open]').forEach((d) => d.showModal());
