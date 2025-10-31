<?php
// dashboard.php (View)

// 1. เรียกใช้ไฟล์ process เพื่อดึงข้อมูลและฟังก์ชันที่จำเป็น
require_once 'csrf.php'; 
require_once 'dashboard_process.php';

// สมมติว่า $last_update_time ถูกกำหนดใน dashboard_process.php
// แต่ถ้าไม่มี จะใช้เวลาปัจจุบันแทน
$last_update_time = time(); // ใช้เวลาปัจจุบันชั่วคราว หากไม่มีการส่งมาจาก process.php
$last_update_display = "อัปเดตล่าสุด: " . date("H:i:s น. d/m/Y", $last_update_time);
?>


<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retail DW Dashboard (Minecraft Edition)</title>

    <!-- Favicon รูปกล่อง -->
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c8a4c' class='bi bi-box' viewBox='0 0 16 16'%3E%3Cpath d='M8.186 1.113a.5.5 0 0 0-.372 0L1.814 4.267a.5.5 0 0 0-.223.434V11.3a.5.5 0 0 0 .223.434l6 3.15a.5.5 0 0 0 .372 0l6-3.15a.5.5 0 0 0 .223-.434V4.7a.5.5 0 0 0-.223-.434L8.186 1.113zM14.5 4.673l-5.5 2.895L3.5 4.673m-3 0V11.3l5.5 2.894L11.5 11.3V4.673L8 6.273 3.5 4.673z'/%3E%3C/svg%3E">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <style>
        /* --- CSS Variables --- */
        :root {
            /* DARK MODE (Default) - Standard Dark Theme */
            --bg-main: #0f172a; --card-bg: #1e293b; --border-color: #334155;
            --text-primary: #e2e8f0; --text-secondary: #94a3b8; --text-heading: #f1f5f9; --kpi-text: #f8fafc;
            --link-color: #60a5fa; --chart-grid: rgba(255, 255, 255, 0.1); --chart-ticks: #cbd5e1;
            --danger-color: #f87171; --danger-hover-bg: #ef4444; --danger-active-bg: #dc2626;
            --kpi-icon-color: rgba(255, 255, 255, 0.05);

             /* Chart Colors (Dark) */
             --chart-bar-bg: #3b82f6; --chart-line-border: #3b82f6; --chart-line-bg: rgba(59, 130, 246, 0.3);
             --chart-pie-bg-1: #3bbbf6ff; --chart-pie-bg-2: #ef4444; --chart-pie-bg-3: #10b91eff; --chart-pie-bg-4: #eaa40cff; --chart-pie-bg-5: #8b5cf6;
             --chart-line-new: #10b981; --chart-line-return: #ef4444; --chart-bar-top: #10b981; --chart-bar-hourly: #ea580c;
        }

        /* --- MINECRAFT MODE --- */
        .minecraft-mode {
            --bg-main: #6c8a4c; /* Grass block top */
            --card-bg: #8b7454; /* Wood/Crafting table */
            --border-color: #3f2f18; /* Dark wood/dirt */
            --text-primary: #f0f0f0;
            --text-secondary: #c0c0c0;
            --text-heading: #ffffff;
            --kpi-text: #fff8e1;
            --link-color: #55aaff;
            --chart-grid: rgba(0, 0, 0, 0.2); 
            --chart-ticks: #3f2f18;
            --kpi-icon-color: rgba(0, 0, 0, 0.1);
             
             /* Chart Colors (Minecraft) - Earthy, stone, wood */
             --chart-bar-bg: #4a6c47; /* Dark green */
             --chart-line-border: #937f5d; /* Light wood */
             --chart-line-bg: rgba(147, 127, 93, 0.5);
             --chart-pie-bg-1: #4a6c47;
             --chart-pie-bg-2: #8b7454;
             --chart-pie-bg-3: #a0a0a0; /* Stone */
             --chart-pie-bg-4: #3f2f18; /* Dirt */
             --chart-pie-bg-5: #ffcc55; /* Gold */
             --chart-line-new: #4a6c47;
             --chart-line-return: #dc2626;
             --chart-bar-top: #ffcc55;
             --chart-bar-hourly: #a0a0a0;
        }

        /* --- General Styles --- */
        body { background-color: var(--bg-main); color: var(--text-primary); font-family: 'Inter', monospace; padding: 1.5rem; transition: background-color 0.3s ease, color 0.3s ease; }
        .container-fluid { max-width: 1400px; margin: 0 auto; }
        h2 { color: var(--text-heading); font-weight: 600; margin-bottom: 0.25rem; }
        .sub { color: var(--text-secondary); font-size: 0.9rem; }
        .timestamp { color: var(--text-secondary); font-size: 0.8rem; margin-top: 0.25rem; }
        
        .card {
            background-color: var(--card-bg); 
            border: 1px solid var(--border-color);
            border-radius: 0.75rem; 
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: background-color 0.3s ease, border-color 0.3s ease;
            display: flex; flex-direction: column;
            position: relative;
            overflow: hidden;
        }
        .card h5 { color: var(--text-heading); margin-bottom: 1rem; font-size: 1.1rem; font-weight: 500; position: relative; z-index: 1; }
        .kpi {
            font-size: 2.25rem; font-weight: 700; color: var(--kpi-text); 
            word-wrap: break-word; white-space: normal; flex-grow: 1;
            display: flex; align-items: center; justify-content: center; text-align: center;
            position: relative; z-index: 1;
            min-height: 70px; 
        }

        /* --- MINECRAFT MODE OVERRIDES (Blocky 3D Look) --- */
        .minecraft-mode h2, .minecraft-mode .card h5 { font-family: monospace; font-weight: 700; text-shadow: 2px 2px #3f2f18; }
        .minecraft-mode .kpi { font-family: 'VT323', monospace; text-shadow: 2px 2px #3f2f18; }
        
        .minecraft-mode .card {
            border-radius: 0.25rem; /* Slight corner for "block" look */
            border: 3px solid var(--border-color);
            box-shadow: 
                inset 0 0 0 2px var(--card-bg), /* Inner frame */
                3px 3px 0 0 var(--border-color); /* Block shadow */
            padding: 1rem;
        }
        .minecraft-mode .dropdown-menu, .minecraft-mode .dropdown-item { border-radius: 0.25rem; }


        /* --- KPI Icon --- */
        .kpi-card::after {
            content: '';
            position: absolute;
            top: 0.5rem; right: 0.5rem;
            font-family: 'bootstrap-icons';
            font-size: 5rem;
            color: var(--kpi-icon-color); 
            line-height: 1; z-index: 0;
            transition: color 0.3s ease;
        }
        .kpi-sales::after { content: '\F227'; }
        .kpi-qty::after { content: '\F1C8'; }
        .kpi-buyers::after { content: '\F4DA'; }


        /* --- Header & Dropdown --- */
        .header-actions { display: flex; align-items: center; }
        .welcome-text { color: var(--text-secondary); margin-right: 1.5rem; white-space: nowrap; }
        .dropdown-toggle::after { display: none; }
        
        /* Blocky Button Style */
        .btn-icon { background: none; border: 1px solid var(--border-color); color: var(--text-secondary); padding: 0.5rem 0.8rem; border-radius: 0.5rem; cursor: pointer; transition: background-color 0.2s ease, color 0.2s ease, transform 0.1s; }
        .btn-icon:hover { background-color: var(--card-bg); color: var(--text-primary); }
        .btn-icon i { font-size: 1.2rem; vertical-align: middle; line-height: 1; }
        
        /* Minecraft Button Override */
        .minecraft-mode .btn-icon {
            border-radius: 4px;
            border: 3px solid var(--border-color);
            background-color: var(--card-bg);
            box-shadow: 3px 3px 0 0 var(--border-color);
        }
        .minecraft-mode .btn-icon:hover {
            /* Simulates pressing the button (shifting the shadow) */
            box-shadow: 1px 1px 0 0 var(--border-color);
            transform: translate(2px, 2px);
            background-color: #6d5b43; /* Darker wood on hover */
        }

        .dropdown-menu { background-color: var(--card-bg); border-color: var(--border-color); border-radius: 0.5rem; padding: 0.5rem 0; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); --bs-dropdown-link-color: var(--text-primary); --bs-dropdown-link-hover-color: var(--text-heading); --bs-dropdown-link-hover-bg: rgba(255, 255, 255, 0.05); --bs-dropdown-link-active-color: var(--text-heading); --bs-dropdown-link-active-bg: rgba(255, 255, 255, 0.1); min-width: 10rem; }
        .minecraft-mode .dropdown-menu {
            border-radius: 4px;
            border: 3px solid var(--border-color);
            box-shadow: 3px 3px 0 0 var(--border-color);
            padding: 0;
        }
        .minecraft-mode .dropdown-item {
             border-bottom: 1px solid var(--border-color);
             padding: 0.6rem 1.2rem;
             transition: background-color 0.1s;
        }
        .minecraft-mode .dropdown-item:last-child { border-bottom: none; }
        .dropdown-item i { margin-right: 0.75rem; width: 1.2em; text-align: center; color: var(--text-secondary); }
        .dropdown-divider { border-top: 1px solid var(--border-color); }
        .theme-toggle-btn { background: none; border: none; width: 100%; text-align: left; }

        /* --- Chart Layouts (Keep same) --- */
        .charts-grid { display: flex; flex-wrap: wrap; gap: 1.5rem; }
        .charts-grid .card { flex: 1 1 calc(50% - 0.75rem); min-width: 300px; margin-bottom: 0; }
        .charts-grid .chart-large { flex: 2 1 calc(66.66% - 0.75rem); min-width: 400px; }
        .charts-grid .chart-small { flex: 1 1 calc(33.33% - 1rem); min-width: 250px; }
        .charts-grid .chart-full-width { flex-basis: 100%; }
        @media (max-width: 991px) { .charts-grid .card { flex-basis: calc(50% - 0.75rem); } .charts-grid .chart-large, .charts-grid .chart-small { flex-basis: calc(50% - 0.75rem); } }
        @media (max-width: 767px) { body { padding: 1rem; } h2 { font-size: 1.5rem; } .kpi { font-size: 1.5rem; } .kpi-grid .card { min-width: 100%; } .charts-grid .card { flex-basis: 100%; min-width: unset; } .header-actions { margin-top: 1rem; } .welcome-text { display: none; } }
        canvas { max-height: 350px; width: 100% !important; }

        /* --- Chart Overrides for Minecraft --- */
        .minecraft-mode canvas { background-color: rgba(0, 0, 0, 0.05); }

    </style>
</head>
<body class="p-3 p-md-4">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <div>
                <h2>ยอดขาย (Retail DW) — Dashboard</h2>
                <span class="sub">แหล่งข้อมูล: MySQL (Live Data)</span>
                <!-- แสดงเวลาอัปเดตข้อมูล -->
                <div class="timestamp"><?= htmlspecialchars($last_update_display, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="header-actions">
                 <span class="welcome-text">
                     สวัสดี, <?= htmlspecialchars($display_name, ENT_QUOTES, 'UTF-8') ?>
                 </span>
                 <div class="dropdown">
                     <button class="btn btn-icon dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" title="Menu">
                         <i class="bi bi-list"></i>
                     </button>
                     <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                         <li>
                             <button id="theme-toggle" class="dropdown-item theme-toggle-btn" type="button">
                                 <!-- เปลี่ยนไอคอนสำหรับโหมดสว่าง/มายคราฟ เป็นรูปบล็อก -->
                                 <i id="theme-icon-light" class="bi bi-bricks-fill" style="display: none;"></i>
                                 <i id="theme-icon-dark" class="bi bi-moon-stars-fill"></i>
                                 <span>สลับโหมด</span>
                             </button>
                         </li>
                         <li><hr class="dropdown-divider"></li>
                         <li>
                             <a class="dropdown-item" href="logout.php">
                                 <i class="bi bi-box-arrow-right"></i>
                                 ออกจากระบบ
                             </a>
                         </li>
                     </ul>
                 </div>
            </div>
        </div>

        <!-- KPI Grid -->
        <div class="kpi-grid">
            <div class="card kpi-card kpi-sales"><h5>ยอดขาย 30 วัน</h5><div class="kpi">฿<?= nf($kpi['sales_30d'] ?? 0) ?></div></div>
            <div class="card kpi-card kpi-qty"><h5>จำนวนชิ้นขาย 30 วัน</h5><div class="kpi"><?= number_format((int)($kpi['qty_30d'] ?? 0)) ?> ชิ้น</div></div>
            <div class="card kpi-card kpi-buyers"><h5>จำนวนผู้ซื้อ 30 วัน</h5><div class="kpi"><?= number_format((int)($kpi['buyers_30d'] ?? 0)) ?> คน</div></div>
        </div>

        <!-- Charts grid -->
        <div class="charts-grid">
            <div class="card chart-large"> <h5 class="mb-2">ยอดขายรายเดือน (2 ปี)</h5><canvas id="chartMonthly"></canvas></div>
            <div class="card chart-small"> <h5 class="mb-2">สัดส่วนยอดขายตามหมวด</h5><canvas id="chartCategory"></canvas></div>
            <div class="card"> <h5 class="mb-2">Top 10 สินค้าขายดี</h5><canvas id="chartTopProducts"></canvas></div>
            <div class="card"> <h5 class="mb-2">ยอดขายตามภูมิภาค</h5><canvas id="chartRegion"></canvas></div>
            <div class="card"> <h5 class="mb-2">วิธีการชำระเงิน</h5><canvas id="chartPayment"></canvas></div>
            <div class="card"> <h5 class="mb-2">ยอดขายรายชั่วโมง</h5><canvas id="chartHourly"></canvas></div>
            <div class="card chart-full-width"> <h5 class="mb-2">ลูกค้าใหม่ vs ลูกค้าเดิม (90 วันล่าสุด)</h5><canvas id="chartNewReturning"></canvas></div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// --- ส่วน JavaScript ---
const monthly = <?= json_encode($monthly ?? [], JSON_UNESCAPED_UNICODE) ?>;
const category = <?= json_encode($category ?? [], JSON_UNESCAPED_UNICODE) ?>;
const region = <?= json_encode($region ?? [], JSON_UNESCAPED_UNICODE) ?>;
const topProducts = <?= json_encode($topProducts ?? [], JSON_UNESCAPED_UNICODE) ?>;
const payment = <?= json_encode($payment ?? [], JSON_UNESCAPED_UNICODE) ?>;
const hourly = <?= json_encode($hourly ?? [], JSON_UNESCAPED_UNICODE) ?>;
const newReturning = <?= json_encode($newReturning ?? [], JSON_UNESCAPED_UNICODE) ?>;

// Theme Toggle Logic
const themeToggleBtn = document.getElementById('theme-toggle');
const themeText = themeToggleBtn.querySelector('span');
const bodyElement = document.body;
const lightIcon = document.getElementById('theme-icon-light'); // Now bi-bricks-fill
const darkIcon = document.getElementById('theme-icon-dark'); // bi-moon-stars-fill
let currentTheme = localStorage.getItem('theme') || 'dark';

// Chart.js Configuration for Minecraft Mode (Disable smooth curves)
const minecraftOptions = { elements: { line: { tension: 0, cubicInterpolationMode: 'monotone' } } };

const applyTheme = (theme) => {
    // 1. Apply CSS Class
    if (theme === 'minecraft') {
        bodyElement.classList.add('minecraft-mode');
        // Update button text and icon to show what it switches TO (Dark Mode)
        themeText.textContent = 'โหมดมืด';
        darkIcon.style.display = 'inline-block';
        lightIcon.style.display = 'none';
    } else { // 'dark'
        bodyElement.classList.remove('minecraft-mode');
        // Update button text and icon to show what it switches TO (Minecraft Mode)
        themeText.textContent = 'โหมดมายคราฟ';
        lightIcon.style.display = 'inline-block';
        darkIcon.style.display = 'none';
    }
    
    // 2. Update Chart Defaults & Re-render
    setTimeout(() => updateChartDefaults(theme), 50);
};

const updateChartDefaults = (theme) => {
    const computedStyle = getComputedStyle(document.documentElement);
    const getCssVar = (varName, defaultValue) => computedStyle.getPropertyValue(varName)?.trim() || defaultValue;
    
    // Standard Chart Defaults
    Chart.defaults.color = getCssVar('--text-primary', '#e2e8f0');
    Chart.defaults.borderColor = getCssVar('--chart-grid', 'rgba(255, 255, 255, 0.1)');
    Chart.defaults.plugins.legend.labels.color = getCssVar('--text-heading', '#f1f5f9');
    Chart.defaults.scale.ticks.color = getCssVar('--chart-ticks', '#cbd5e1');
    Chart.defaults.scale.grid.color = getCssVar('--chart-grid', 'rgba(255, 255, 255, 0.1)');

     const isMinecraft = theme === 'minecraft';

     Object.values(window.myCharts || {}).forEach(chart => {
         if (chart && typeof chart.update === 'function') {
             try {
                 // Apply Minecraft options (disable tension/smoothing)
                 if (isMinecraft && chart.config.type === 'line') {
                    chart.options.elements.line.tension = 0;
                    chart.options.elements.line.cubicInterpolationMode = 'monotone';
                 } else if (chart.config.type === 'line') {
                     // Revert tension for Dark Mode
                     chart.options.elements.line.tension = 0.25;
                     chart.options.elements.line.cubicInterpolationMode = 'default';
                 }


                 if(chart.options.scales) {
                     if(chart.options.scales.x) { chart.options.scales.x.ticks.color = Chart.defaults.scale.ticks.color; chart.options.scales.x.grid.color = Chart.defaults.scale.grid.color; }
                     if(chart.options.scales.y) { chart.options.scales.y.ticks.color = Chart.defaults.scale.ticks.color; chart.options.scales.y.grid.color = Chart.defaults.scale.grid.color; }
                 }
                 if(chart.options.plugins && chart.options.plugins.legend) { chart.options.plugins.legend.labels.color = Chart.defaults.plugins.legend.labels.color; }
                 
                 const colors = getChartColors();
                 chart.data.datasets.forEach((dataset, index) => {
                     if (chart.config.type === 'line') {
                         if (dataset.label.includes('ลูกค้าใหม่')) dataset.borderColor = colors.lineNew;
                         else if (dataset.label.includes('ลูกค้าเดิม')) dataset.borderColor = colors.lineReturn;
                         else {
                            dataset.borderColor = colors.lineBorder;
                            dataset.backgroundColor = colors.lineBg;
                         }
                     }
                     else if (chart.config.type === 'bar') {
                         if (chart.canvas.id === 'chartTopProducts') dataset.backgroundColor = colors.barTop;
                         else if (chart.canvas.id === 'chartHourly') dataset.backgroundColor = colors.barHourly;
                         else if (chart.canvas.id === 'chartRegion') dataset.backgroundColor = colors.pieBg.slice(0, chart.data.labels.length);
                         else dataset.backgroundColor = colors.barBg;
                     }
                     else if (chart.config.type === 'doughnut' || chart.config.type === 'pie') {
                         dataset.backgroundColor = colors.pieBg.slice(0, chart.data.labels.length);
                         dataset.borderColor = colors.cardBg;
                         dataset.borderWidth = isMinecraft ? 3 : 2; // Thicker border in Minecraft mode
                     }
                 });
                 chart.update('none');
             } catch (e) { console.error("Error updating chart:", chart.canvas.id, e); }
         }
     });
};

applyTheme(currentTheme);

themeToggleBtn.addEventListener('click', () => {
    // Check if body contains minecraft-mode class to determine the next theme
    currentTheme = bodyElement.classList.contains('minecraft-mode') ? 'dark' : 'minecraft';
    localStorage.setItem('theme', currentTheme);
    applyTheme(currentTheme);
});


// Chart.js Initialization
window.myCharts = {};
const toXY = (arr, x, y) => {
    if (!Array.isArray(arr)) return { labels: [], values: [] };
    return { labels: arr.map(o => o?.[x]), values: arr.map(o => parseFloat(o?.[y] || 0)) };
};
const getStandardScales = () => ({ x: { grid: { color: Chart.defaults.scale.grid.color } }, y: { grid: { color: Chart.defaults.scale.grid.color } } });
const getLineScales = () => ({ x: { ticks: { maxTicksLimit: 10 }, grid: { color: Chart.defaults.scale.grid.color } }, y: { grid: { color: Chart.defaults.scale.grid.color } } });
const getChartColors = () => { const computedStyle = getComputedStyle(document.documentElement); const getCssVar = (varName, defaultValue) => computedStyle.getPropertyValue(varName)?.trim() || defaultValue; return { barBg: getCssVar('--chart-bar-bg', '#3b82f6'), lineBorder: getCssVar('--chart-line-border', '#3b82f6'), lineBg: getCssVar('--chart-line-bg', 'rgba(59, 130, 246, 0.3)'), pieBg: [ getCssVar('--chart-pie-bg-1', '#3b82f6'), getCssVar('--chart-pie-bg-2', '#ef4444'), getCssVar('--chart-pie-bg-3', '#10b981'), getCssVar('--chart-pie-bg-4', '#f9716'), getCssVar('--chart-pie-bg-5', '#8b5cf6') ], lineNew: getCssVar('--chart-line-new', '#10b981'), lineReturn: getCssVar('--chart-line-return', '#ef4444'), barTop: getCssVar('--chart-bar-top', '#10b981'), barHourly: getCssVar('--chart-bar-hourly', '#f9716'), cardBg: getCssVar('--card-bg', '#1e293b') }; };

// Monthly
(() => { if (!monthly || monthly.length === 0) { console.warn("No data for Monthly chart"); return; } const {labels, values} = toXY(monthly, 'ym', 'net_sales'); const colors = getChartColors(); try { window.myCharts.monthly = new Chart(document.getElementById('chartMonthly'), { type: 'line', data: { labels, datasets: [{ label: 'ยอดขาย (฿)', data: values, tension: 0.25, fill: true, borderColor: colors.lineBorder, backgroundColor: colors.lineBg }] }, options: { scales: getStandardScales() } }); } catch(e) { console.error("Error creating Monthly chart:", e); } })();
// Category
(() => { if (!category || category.length === 0) { console.warn("No data for Category chart"); return; } const {labels, values} = toXY(category, 'category', 'net_sales'); const colors = getChartColors(); try { window.myCharts.category = new Chart(document.getElementById('chartCategory'), { type: 'doughnut', data: { labels, datasets: [{ data: values, backgroundColor: colors.pieBg.slice(0, labels.length), borderColor: colors.cardBg, borderWidth: 2 }] }, options: { plugins: { legend: { position: 'bottom', labels: { padding: 15 } } } } }); } catch(e) { console.error("Error creating Category chart:", e); } })();
// Top products
(() => { if (!topProducts || topProducts.length === 0) { console.warn("No data for Top Products chart"); return; } const labels = topProducts.map(o => o?.product_name); const qty = topProducts.map(o => parseInt(o?.qty_sold || 0)); const colors = getChartColors(); try { window.myCharts.topProducts = new Chart(document.getElementById('chartTopProducts'), { type: 'bar', data: { labels, datasets: [{ label: 'ชิ้นที่ขาย', data: qty, backgroundColor: colors.barTop }] }, options: { indexAxis: 'y', scales: getStandardScales(), plugins: { legend: { display: false } } } }); } catch(e) { console.error("Error creating Top Products chart:", e); } })();
// Region
(() => { if (!region || region.length === 0) { console.warn("No data for Region chart"); return; } const {labels, values} = toXY(region, 'region', 'net_sales'); const colors = getChartColors(); try { window.myCharts.region = new Chart(document.getElementById('chartRegion'), { type: 'bar', data: { labels, datasets: [{ label: 'ยอดขาย (฿)', data: values, backgroundColor: colors.pieBg.slice(0, labels.length), borderWidth: 0 }] }, options: { scales: getStandardScales(), plugins: { legend: { display: false } } } }); } catch(e) { console.error("Error creating Region chart:", e); } })();
// Payment
(() => { if (!payment || payment.length === 0) { console.warn("No data for Payment chart"); return; } const {labels, values} = toXY(payment, 'payment_method', 'net_sales'); const colors = getChartColors(); try { window.myCharts.payment = new Chart(document.getElementById('chartPayment'), { type: 'pie', data: { labels, datasets: [{ data: values, backgroundColor: colors.pieBg.slice(0, labels.length), borderColor: colors.cardBg, borderWidth: 2 }] }, options: { plugins: { legend: { position: 'bottom', labels: { padding: 15 } } } } }); } catch(e) { console.error("Error creating Payment chart:", e); } })();
// Hourly
(() => { if (!hourly || hourly.length === 0) { console.warn("No data for Hourly chart"); return; } const {labels, values} = toXY(hourly, 'hour_of_day', 'net_sales'); const colors = getChartColors(); try { window.myCharts.hourly = new Chart(document.getElementById('chartHourly'), { type: 'bar', data: { labels, datasets: [{ label: 'ยอดขาย (฿)', data: values, backgroundColor: colors.barHourly }] }, options: { scales: getStandardScales(), plugins: { legend: { display: false } } } }); } catch(e) { console.error("Error creating Hourly chart:", e); } })();
// New vs Returning
(() => { if (!newReturning || newReturning.length === 0) { console.warn("No data for New vs Returning chart"); return; } const labels = newReturning.map(o => o?.date_key); const newC = newReturning.map(o => parseFloat(o?.new_customer_sales || 0)); const retC = newReturning.map(o => parseFloat(o?.returning_sales || 0)); const colors = getChartColors(); try { window.myCharts.newReturning = new Chart(document.getElementById('chartNewReturning'), { type: 'line', data: { labels, datasets: [ { label: 'ลูกค้าใหม่ (฿)', data: newC, tension: 0.25, fill: false, borderColor: colors.lineNew }, { label: 'ลูกค้าเดิม (฿)', data: retC, tension: 0.25, fill: false, borderColor: colors.lineReturn } ] }, options: { scales: getLineScales(), plugins: { legend: { position: 'bottom', labels: { padding: 15 } } } } }); } catch(e) { console.error("Error creating New vs Returning chart:", e); } })();

</script>

</body>
</html>
