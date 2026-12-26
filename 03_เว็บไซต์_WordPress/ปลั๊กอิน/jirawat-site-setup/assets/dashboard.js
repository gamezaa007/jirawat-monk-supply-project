/* Dashboard ผลสำรวจลูกค้า ร้านจิรวัสสังฆภัณฑ์ โคราช (รายวิชา 1101033)
 * อ่านข้อมูลจากไฟล์ CSV + schema (แบบสอบถาม 4 ตอน) แล้ววาดกราฟด้วย Chart.js กรองตามเพศและอายุได้ */
(function () {
  const root = document.getElementById('jw-dash');
  if (!root || !window.Chart) return;
  // คำแปล: หน้าอังกฤษส่ง window.JW_I18N มาจาก i18n/dashboard-en.php ส่วนหน้าไทยใช้ข้อความเดิม
  const dict = window.JW_I18N || {};
  const t = (s, v = {}) => (dict[s] || s).replace(/\{(\w+)\}/g, (m, k) => k in v ? v[k] : m).replace(/^1 respondents/, '1 respondent');
  const ts = (list) => list.map(s => t(s));
  const strong = (s) => `<strong>${s}</strong>`;
  const css = getComputedStyle(document.documentElement);
  const C = {
    ink: '#2A1A12', ink2: '#5C4636', line: '#E6D8BE', paper: '#FBF6EC',
    series: ['#8E2A1B', '#D9821E', '#B8893A', '#5E6B3A', '#3F5A6B', '#7A5A86', '#A8784F'],
  };
  Chart.defaults.font.family = "'IBM Plex Sans Thai Looped', sans-serif";
  Chart.defaults.font.size = 13;
  Chart.defaults.color = C.ink2;
  Chart.defaults.plugins.legend.labels.boxWidth = 12;
  Chart.defaults.plugins.tooltip.backgroundColor = C.ink;
  Chart.defaults.plugins.tooltip.padding = 10;

  const LEVEL = (x) => t(x >= 4.21 ? 'มากที่สุด' : x >= 3.41 ? 'มาก' : x >= 2.61 ? 'ปานกลาง' : x >= 1.81 ? 'น้อย' : 'น้อยที่สุด');
  const fmt = (x, d = 2) => Number.isFinite(x) ? x.toFixed(d) : '–';
  const pct = (a, b) => b ? (100 * a / b) : 0;

  function parseCSV(text) {
    text = text.replace(/^﻿/, '');
    const rows = []; let row = [], cur = '', q = false;
    for (let i = 0; i < text.length; i++) {
      const ch = text[i];
      if (q) { if (ch === '"') { if (text[i + 1] === '"') { cur += '"'; i++; } else q = false; } else cur += ch; }
      else if (ch === '"') q = true;
      else if (ch === ',') { row.push(cur); cur = ''; }
      else if (ch === '\n' || ch === '\r') { if (ch === '\r' && text[i + 1] === '\n') i++; row.push(cur); rows.push(row); row = []; cur = ''; }
      else cur += ch;
    }
    if (cur || row.length) { row.push(cur); rows.push(row); }
    const head = rows.shift();
    return rows.filter(r => r.length === head.length).map(r => Object.fromEntries(head.map((h, i) => [h, r[i]])));
  }

  const charts = {};
  function draw(id, cfg) {
    if (charts[id]) { charts[id].data = cfg.data; charts[id].options = cfg.options; charts[id].update(); return; }
    charts[id] = new Chart(document.getElementById(id), cfg);
  }
  const countBy = (rows, key, opts) => opts.map(o => rows.filter(r => r[key] === o).length);
  const avg = (arr) => arr.length ? arr.reduce((a, b) => a + b, 0) / arr.length : NaN;
  const sd = (arr) => { const m = avg(arr); return Math.sqrt(arr.reduce((a, b) => a + (b - m) ** 2, 0) / Math.max(1, arr.length - 1)); };

  function barCfg(labels, data, { horizontal = false, total = 0, color = C.series[0], max } = {}) {
    return {
      type: 'bar',
      data: { labels, datasets: [{ data, backgroundColor: color, borderRadius: 4, maxBarThickness: 34 }] },
      options: {
        indexAxis: horizontal ? 'y' : 'x', responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => total ? t('{n} คน ({p}%)', { n: c.raw, p: fmt(pct(c.raw, total), 1) }) : fmt(c.raw) } } },
        scales: {
          [horizontal ? 'x' : 'y']: { beginAtZero: true, max, grid: { color: C.line }, ticks: { precision: 0 } },
          [horizontal ? 'y' : 'x']: { grid: { display: false }, ticks: { autoSkip: false } },
        },
      },
    };
  }
  function donutCfg(labels, data) {
    return {
      type: 'doughnut',
      data: { labels, datasets: [{ data, backgroundColor: C.series, borderColor: C.paper, borderWidth: 3 }] },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: '62%',
        plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (c) => { const sum = c.dataset.data.reduce((a, b) => a + b, 0); return `${c.label}: ${t('{n} คน ({p}%)', { n: c.raw, p: fmt(pct(c.raw, sum), 1) })}`; } } } },
      },
    };
  }

  const top = (rows, key, opts) => { const c = countBy(rows, key, opts); return opts[c.reduce((bi, v, i, arr) => v > arr[bi] ? i : bi, 0)]; };
  function tally(rows, key, id) {
    const m = {};
    rows.forEach(r => { const s = (r[key] || '').trim(); if (s) m[s] = (m[s] || 0) + 1; });
    const list = Object.entries(m).sort((x, y) => y[1] - x[1]);
    root.querySelector(id).innerHTML = list.length
      ? list.map(([s, c]) => `<li><span>${t(s).replace(/</g, '&lt;')}</span><b>${t('{n} คน', { n: c })}</b></li>`).join('')
      : `<li><span>${t('ไม่มีคำตอบ')}</span></li>`;
  }

  function render(all, S) {
    const g = root.querySelector('#jw-f-gender').value, a = root.querySelector('#jw-f-age').value;
    const rows = all.filter(r => (!g || r.gender === g) && (!a || r.age === a));
    const n = rows.length;
    root.querySelector('#jw-n-filter').textContent = n === all.length ? t('ทั้งหมด {n} คน', { n }) : t('แสดง {n} จาก {all} คน', { n, all: all.length });
    const P = Object.fromEntries([...S.p1, ...S.p2].map(([k, l, o]) => [k, o]));

    // KPI
    const ok = S.overall[0];
    const overall = avg(rows.map(r => +r[ok]));
    const kpi = {
      n: n.toLocaleString('th-TH'),
      overall: fmt(overall), overallLv: n ? LEVEL(overall) : '–',
      repeat: fmt(pct(rows.filter(r => r.repeat === P.repeat[0]).length, n), 0) + '%',
      recommend: fmt(pct(rows.filter(r => r.recommend === P.recommend[0]).length, n), 0) + '%',
      gender: P.gender.map(o => `${t(o)} ${rows.filter(r => r.gender === o).length}`).join(' · '),
    };
    for (const [k, v] of Object.entries(kpi)) { const el = root.querySelector(`[data-kpi="${k}"]`); if (el) el.textContent = v; }

    // ส่วนที่ 1 และ 2
    const donut = ['gender', 'pay', 'time', 'repeat', 'recommend'];
    const horiz = ['occupation', 'product', 'purpose', 'know', 'reason', 'freq'];
    [...S.p1, ...S.p2].forEach(([k, l, o], i) => {
      const id = 'jw-c-' + k; if (!document.getElementById(id)) return;
      if (donut.includes(k)) draw(id, donutCfg(ts(o), countBy(rows, k, o)));
      else draw(id, barCfg(ts(o), countBy(rows, k, o), { horizontal: horiz.includes(k), total: n, color: C.series[i % 3] }));
    });

    // ส่วนที่ 3
    const items = [...S.p3, S.overall];
    const names = items.map(([, name]) => t(name));
    const means = items.map(([k]) => avg(rows.map(r => +r[k])));
    draw('jw-c-aspect', barCfg(names, means.map(x => Number.isFinite(x) ? +x.toFixed(2) : 0), { horizontal: true, max: 5, color: means.map((x, i) => i === items.length - 1 ? C.series[4] : x >= 4.21 ? C.series[0] : x >= 3.41 ? C.series[1] : C.series[2]) }));
    const levels = [5, 4, 3, 2, 1], lvName = { 5: 'มากที่สุด', 4: 'มาก', 3: 'ปานกลาง', 2: 'น้อย', 1: 'น้อยที่สุด' };
    const stackColors = ['#8E2A1B', '#C2552B', '#D9A441', '#C9BFA8', '#8C8273'];
    draw('jw-c-stack', {
      type: 'bar',
      data: {
        labels: names,
        datasets: levels.map((lv, i) => ({
          label: `${lv} ${t(lvName[lv])}`, backgroundColor: stackColors[i],
          data: items.map(([k]) => +pct(rows.filter(r => +r[k] === lv).length, n).toFixed(1)),
        })),
      },
      options: {
        indexAxis: 'y', responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (c) => `${c.dataset.label}: ${c.raw}%` } } },
        scales: { x: { stacked: true, max: 100, grid: { color: C.line }, ticks: { callback: v => v + '%' } }, y: { stacked: true, grid: { display: false }, ticks: { autoSkip: false } } },
      },
    });
    let html = `<table class="jw-table"><thead><tr><th>${t('รายการ')}</th><th class="num">${t('ค่าเฉลี่ย')}</th><th class="num">S.D.</th><th>${t('ระดับ')}</th></tr></thead><tbody>`;
    items.forEach(([k, name], j) => {
      const v = rows.map(r => +r[k]); const m = avg(v);
      html += `<tr${j === items.length - 1 ? ' class="jw-row-aspect"' : ''}><td>${t(name)}</td><td class="num">${fmt(m)}</td><td class="num">${fmt(sd(v))}</td><td><span class="jw-meter" style="--v:${Number.isFinite(m) ? (m - 1) / 4 : 0}"></span>${n ? LEVEL(m) : '–'}</td></tr>`;
    });
    root.querySelector('#jw-t-sat').innerHTML = html + '</tbody></table>';

    // สรุปอัตโนมัติ (ไม่นับข้อความพึงพอใจโดยรวม)
    const sm = means.slice(0, -1);
    const best = sm.indexOf(Math.max(...sm)), worst = sm.indexOf(Math.min(...sm));
    root.querySelector('#jw-summary').innerHTML = n ? `
      <li>${t('ความพึงพอใจโดยรวมเฉลี่ย {score} จาก 5 อยู่ในระดับ {level}', { score: strong(fmt(overall)), level: strong(LEVEL(overall)) })}</li>
      <li>${t('ข้อที่ได้คะแนนสูงสุดคือ {best} ({bestScore}) ส่วนข้อที่ควรพัฒนาคือ {worst} ({worstScore})', { best: strong(names[best]), bestScore: fmt(sm[best]), worst: strong(names[worst]), worstScore: fmt(sm[worst]) })}</li>
      <li>${t('สินค้าที่ซื้อบ่อยที่สุดคือ {product} ส่วนใหญ่มาซื้อ {freq} และมา {time}', { product: strong(t(top(rows, 'product', P.product))), freq: strong(t(top(rows, 'freq', P.freq))), time: strong(t(top(rows, 'time', P.time))) })}</li>
      <li>${t('ผู้ตอบ {repeat} จะกลับมาซื้อแน่นอน และ {recommend} จะแนะนำร้านให้คนอื่น', { repeat: strong(kpi.repeat), recommend: strong(kpi.recommend) })}</li>` : `<li>${t('ไม่มีข้อมูลตามตัวกรองที่เลือก')}</li>`;

    // ส่วนที่ 4
    tally(rows, 'want', '#jw-want');
    tally(rows, 'suggestion', '#jw-sugg');
  }

  Promise.all([
    fetch(root.dataset.csv).then(r => { if (!r.ok) throw new Error('csv'); return r.text(); }),
    fetch(root.dataset.schema).then(r => r.json()),
  ]).then(([text, S]) => {
    const all = parseCSV(text);
    const P1 = Object.fromEntries(S.p1.map(([k, l, o]) => [k, o]));
    P1.gender.forEach(o => root.querySelector('#jw-f-gender').insertAdjacentHTML('beforeend', `<option value="${o}">${t(o)}</option>`));
    P1.age.forEach(o => root.querySelector('#jw-f-age').insertAdjacentHTML('beforeend', `<option value="${o}">${t(o)}</option>`));
    root.querySelectorAll('select').forEach(s => s.addEventListener('change', () => render(all, S)));
    root.querySelector('#jw-f-reset').addEventListener('click', () => { root.querySelectorAll('select').forEach(s => s.value = ''); render(all, S); });
    root.classList.add('is-ready');
    render(all, S);
  }).catch(() => {
    root.querySelector('.jw-dash-body').innerHTML = `<p class="jw-dash-error">${t('โหลดข้อมูลแบบสอบถามไม่สำเร็จ ตรวจว่ามีไฟล์ survey CSV อยู่ในโฟลเดอร์ assets ของปลั๊กอิน แล้วรีเฟรชหน้านี้')}</p>`;
  });
})();
