import {
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Filler,
    Legend,
    LineController,
    LineElement,
    LinearScale,
    PointElement,
    Tooltip,
} from 'chart.js';


Chart.register(
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    DoughnutController,
    Filler,
    Legend,
    LineController,
    LineElement,
    LinearScale,
    PointElement,
    Tooltip,
);


const PALETTE_LIGHT = ['#4F46E5', '#2563EB', '#0284C7', '#4338CA', '#D97706', '#E11D48', '#64748B'];
const PALETTE_DARK = ['#A5B4FC', '#60A5FA', '#38BDF8', '#C4B5FD', '#FBBF24', '#FB7185', '#A9B9CE'];

const charts = new Map();

function buildChart(canvas) {
    const config = JSON.parse(canvas.dataset.chart);
    const dark = document.documentElement.classList.contains('dark');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const textColor = dark ? '#A9B9CE' : '#475569';
    const gridColor = dark ? '#1B2940' : '#E2E8F0';
    const defaultPalette = dark ? PALETTE_DARK : PALETTE_LIGHT;
    const statusPalette = dark
        ? { amber: '#fbbf24', sky: '#38bdf8', indigo: '#a5b4fc', violet: '#c4b5fd', emerald: '#6ee7b7', red: '#fda4af', slate: '#a9b9ce' }
        : { amber: '#d97706', sky: '#0284c7', indigo: '#4f46e5', violet: '#7e22ce', emerald: '#059669', red: '#e11d48', slate: '#64748b' };
    const colors = config.colors && config.colors.length
        ? config.colors.map((color) => color.startsWith('tone:') ? statusPalette[color.slice(5)] : color)
        : defaultPalette;
    const isDoughnut = config.type === 'doughnut';

    const dataset = { label: config.label, data: config.values };

    if (isDoughnut) {
        dataset.backgroundColor = config.labels.map((_, i) => colors[i % colors.length]);
        dataset.borderWidth = 0;
    } else if (config.type === 'line') {
        dataset.borderColor = colors[0];
        dataset.backgroundColor = colors[0] + (dark ? '33' : '26');
        dataset.fill = true;
        dataset.borderWidth = 2;
        dataset.tension = 0.35;
        dataset.borderCapStyle = 'round';
        dataset.borderJoinStyle = 'round';
        dataset.pointRadius = 2.5;
        dataset.pointHoverRadius = 4;
        dataset.pointHitRadius = 8;
    } else {
        dataset.backgroundColor = colors[0] + (dark ? 'D9' : 'E0');
        dataset.hoverBackgroundColor = dark ? '#A5B4FC' : '#6366F1';
        dataset.borderRadius = 5;
        dataset.borderSkipped = false;
        dataset.maxBarThickness = 18;
        dataset.barPercentage = 0.72;
        dataset.categoryPercentage = 0.72;
    }

    const valueScale = {
        beginAtZero: true,
        ticks: { color: textColor, precision: 0, padding: 8, font: { size: 11 } },
        grid: {
            color: config.type === 'line' && !dark ? '#F1F5F9' : gridColor,
            drawBorder: false,
            drawTicks: false,
        },
        border: { display: false },
    };
    const categoryScale = {
        ticks: {
            color: textColor,
            padding: 8,
            font: { size: 11 },
            ...(config.type === 'line'
                ? { autoSkip: true, maxTicksLimit: 6, maxRotation: 0, minRotation: 0 }
                : {}),
        },
        grid: { display: false, drawBorder: false },
        border: { display: false },
    };

    let scales = {};
    if (!isDoughnut) {
        scales = config.horizontal
            ? { x: valueScale, y: categoryScale }
            : { x: categoryScale, y: valueScale };
    }

    const chart = new Chart(canvas, {
        type: config.type,
        data: { labels: config.labels, datasets: [dataset] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: config.horizontal ? 'y' : 'x',
            animation: { duration: reduceMotion ? 0 : 650, easing: 'easeOutQuart' },
            interaction: {
                mode: config.type === 'line' ? 'index' : 'nearest',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: isDoughnut,
                    position: 'bottom',
                    labels: { color: textColor },
                },
                tooltip: {
                    backgroundColor: dark ? '#111B2E' : '#1E293B',
                    titleColor: '#F8FAFC',
                    bodyColor: '#E2E8F0',
                    borderColor: dark ? '#32445F' : '#475569',
                    borderWidth: 1,
                    padding: 10,
                    displayColors: false,
                    cornerRadius: 6,
                },
            },
            scales,
        },
    });

    canvas.dataset.chartReady = 'true';
    canvas.dispatchEvent(new CustomEvent('chart:ready', { bubbles: true }));

    return chart;
}

function renderCharts() {
    charts.forEach((chart) => chart.destroy());
    charts.clear();

    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        charts.set(canvas, buildChart(canvas));
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderCharts);
} else {
    renderCharts();
}


document.addEventListener('livewire:navigated', renderCharts);

new MutationObserver(renderCharts).observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class'],
});

const pendingSubmitForms = new Set();
let livewireSubmitFeedbackAttached = false;

function clearSubmitFeedback(forms = pendingSubmitForms) {
    Array.from(forms).forEach((form) => {
        form.querySelectorAll('.submit-feedback-spinner').forEach((spinner) => spinner.remove());
        form.querySelectorAll('.submit-feedback-button').forEach((button) => {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            button.classList.remove('submit-feedback-button');
        });
        form.removeAttribute('aria-busy');
        delete form.dataset.submitting;
        pendingSubmitForms.delete(form);
    });
}

function owningLivewireComponentId(element) {
    let ancestor = element;

    while (ancestor) {
        if (ancestor.hasAttribute('wire:id')) return ancestor.getAttribute('wire:id');
        ancestor = ancestor.parentElement;
    }

    return null;
}

function attachLivewireSubmitFeedback() {
    if (!window.Livewire || livewireSubmitFeedbackAttached) return;

    livewireSubmitFeedbackAttached = true;
    window.Livewire.hook('commit', ({ component, succeed, fail }) => {
        const componentForms = Array.from(pendingSubmitForms).filter(
            (form) => owningLivewireComponentId(form) === component.id,
        );

        if (!componentForms.length) return;

        const clearComponentForms = () => clearSubmitFeedback(componentForms);
        succeed(clearComponentForms);
        fail(clearComponentForms);
    });
}

document.addEventListener('livewire:init', attachLivewireSubmitFeedback);
attachLivewireSubmitFeedback();

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() === 'get') return;

    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }

    const isLivewireForm = Array.from(form.attributes).some(({ name }) => name.startsWith('wire:submit'));

    if (!isLivewireForm && event.defaultPrevented) return;

    const button = event.submitter instanceof HTMLButtonElement
        ? event.submitter
        : form.querySelector('button[type="submit"]');

    if (!button || button.disabled) return;

    form.dataset.submitting = 'true';
    form.setAttribute('aria-busy', 'true');
    button.setAttribute('aria-busy', 'true');
    button.classList.add('submit-feedback-button');

    if (isLivewireForm) {
        pendingSubmitForms.add(form);
        button.disabled = true;
    } else {
        window.setTimeout(() => {
            if (form.isConnected && form.dataset.submitting === 'true') button.disabled = true;
        }, 0);
    }

    const spinner = document.createElement('span');
    spinner.className = 'submit-feedback-spinner';
    spinner.setAttribute('aria-hidden', 'true');
    button.prepend(spinner);
});
