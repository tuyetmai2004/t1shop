@extends('admin.layout')
@section('title','Dashboard')

@section('content')
<style>
  /* --- Minimal styles, không cần Tailwind --- */
  .grid { display:grid; gap:16px; }
  .grid-2 { grid-template-columns: repeat(2, minmax(0,1fr)); }
  @media (max-width: 900px){ .grid-2 { grid-template-columns: 1fr; } }
  .card { background:#fff; border-radius:12px; padding:16px; box-shadow:0 6px 20px rgba(0,0,0,.06); }
  .kpi  { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:12px; }
  @media (max-width: 900px){ .kpi{ grid-template-columns: repeat(2, minmax(0,1fr)); } }
  .kpi .card .label { color:#6b7280; font-size:13px; margin-bottom:4px; }
  .kpi .card .value { font-size:22px; font-weight:600; }
  .toolbar { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
  .toolbar input, .toolbar select { padding:8px 10px; border:1px solid #ddd; border-radius:8px; }
  .muted { color:#6b7280; font-size:13px; }
  canvas { max-height:360px; }
  .list { display:flex; flex-direction:column; gap:8px; }
  .list-row { display:flex; align-items:center; justify-content:space-between; border-bottom:1px dashed #eee; padding:6px 0; }
  .right { text-align:right; white-space:nowrap; }
  .empty { color:#9ca3af; font-style:italic; }
</style>

<h1 style="margin:0 0 12px;">📊 Revenue Dashboard</h1>
<p class="muted" style="margin-bottom:16px">Theo dõi doanh thu theo tháng/quý, số đơn và sản phẩm bán chạy.</p>

{{-- KPI quick --}}
<div class="kpi" style="margin-bottom:16px;">
  <div class="card">
    <div class="label">Doanh thu tháng (₫)</div>
    <div class="value" id="kpiRevenueMonth">—</div>
  </div>
  <div class="card">
    <div class="label">Đơn hàng tháng</div>
    <div class="value" id="kpiOrdersMonth">—</div>
  </div>
  <div class="card">
    <div class="label">Doanh thu năm (₫)</div>
    <div class="value" id="kpiRevenueYear">—</div>
  </div>
  <div class="card">
    <div class="label">Đơn hàng năm</div>
    <div class="value" id="kpiOrdersYear">—</div>
  </div>
</div>

{{-- Bộ chọn năm + ghi chú --}}
<div class="card" style="margin-bottom:16px;">
  <div class="toolbar">
    <label for="yearPicker" class="muted">Năm</label>
    <input id="yearPicker" type="number" value="{{ now('Asia/Ho_Chi_Minh')->year }}" min="2000" max="2100" />
    <span class="muted">* Chỉ tính các trạng thái được cấu hình là “được tính doanh thu”.</span>
  </div>
</div>

{{-- Charts --}}
<div class="grid grid-2" style="margin-bottom:16px;">
  <div class="card">
    <h3 style="margin:0 0 8px;">Doanh thu theo tháng</h3>
    <canvas id="chartMonth"></canvas>
  </div>
  <div class="card">
    <h3 style="margin:0 0 8px;">Doanh thu theo quý</h3>
    <canvas id="chartQuarter"></canvas>
  </div>
</div>

{{-- Best Sellers --}}
<div class="card">
  <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:8px;">
    <h3 style="margin:0;">Top sản phẩm bán chạy</h3>
    <div class="toolbar">
      <label for="bestLimit" class="muted">Hiển thị</label>
      <select id="bestLimit">
        <option>5</option>
        <option>10</option>
        <option>15</option>
      </select>
    </div>
  </div>
  <div id="bestSellers" class="list">
    <div class="empty">Đang tải...</div>
  </div>
</div>

{{-- Script: Chart.js + fetch APIs --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function(){
  const YEAR_INPUT = document.getElementById('yearPicker');
  const LIMIT_INPUT = document.getElementById('bestLimit');

  const kpiRevenueMonth = document.getElementById('kpiRevenueMonth');
  const kpiOrdersMonth  = document.getElementById('kpiOrdersMonth');
  const kpiRevenueYear  = document.getElementById('kpiRevenueYear');
  const kpiOrdersYear   = document.getElementById('kpiOrdersYear');

  let chartMonth, chartQuarter;
  const fmt = (n)=> new Intl.NumberFormat().format(n||0);

  async function loadSummary(year){
    const r = await fetch(`/admin/analytics/summary?year=${year}`);
    if(!r.ok) throw new Error('summary HTTP '+r.status);
    const d = await r.json();
    kpiRevenueMonth.textContent = fmt(d.revenue_month) + ' ₫';
    kpiOrdersMonth.textContent  = fmt(d.orders_month);
    kpiRevenueYear.textContent  = fmt(d.revenue_year) + ' ₫';
    kpiOrdersYear.textContent   = fmt(d.orders_year);
  }

  async function loadMonth(year){
    const r = await fetch(`/admin/analytics/revenue/month?year=${year}`);
    if(!r.ok) throw new Error('month HTTP '+r.status);
    const {labels, revenue, orders} = await r.json();
    const data = {
      labels,
      datasets: [
        { label: 'Revenue (₫)', data: revenue, yAxisID: 'y1' },
        { label: 'Orders',      data: orders,  yAxisID: 'y2' }
      ]
    };
    const opts = {
      responsive:true,
      scales:{
        y1:{ type:'linear', position:'left', ticks:{ callback:v=>fmt(v) } },
        y2:{ type:'linear', position:'right', grid:{ drawOnChartArea:false } }
      },
      plugins:{ legend:{ position:'bottom' } }
    };
    if(chartMonth) chartMonth.destroy();
    chartMonth = new Chart(document.getElementById('chartMonth'), { type:'bar', data, options:opts });
  }

  async function loadQuarter(year){
    const r = await fetch(`/admin/analytics/revenue/quarter?year=${year}`);
    if(!r.ok) throw new Error('quarter HTTP '+r.status);
    const {labels, revenue, orders} = await r.json();
    const data = {
      labels,
      datasets: [
        { label: 'Revenue (₫)', data: revenue, yAxisID: 'y1' },
        { label: 'Orders',      data: orders,  yAxisID: 'y2' }
      ]
    };
    const opts = {
      responsive:true,
      scales:{
        y1:{ type:'linear', position:'left', ticks:{ callback:v=>fmt(v) } },
        y2:{ type:'linear', position:'right', grid:{ drawOnChartArea:false } }
      },
      plugins:{ legend:{ position:'bottom' } }
    };
    if(chartQuarter) chartQuarter.destroy();
    chartQuarter = new Chart(document.getElementById('chartQuarter'), { type:'line', data, options:opts });
  }

  async function loadBestSellers(year, limit=5){
    const r = await fetch(`/admin/analytics/bestsellers?year=${year}&limit=${limit}`);
    const box = document.getElementById('bestSellers');
    if(!r.ok){
      box.innerHTML = `<div class="empty">Không tải được dữ liệu.</div>`;
      return;
    }
    const {items} = await r.json();
    if(!items || !items.length){
      box.innerHTML = `<div class="empty">Chưa có dữ liệu bán hàng.</div>`;
      return;
    }
    box.innerHTML = items.map((it, i) => `
      <div class="list-row">
        <div>#${i+1} — <strong>${escapeHtml(it.name)}</strong></div>
        <div class="right">
          SL: ${fmt(it.total_qty)}&nbsp; | &nbsp;Doanh thu: ${fmt(it.revenue)} ₫
        </div>
      </div>
    `).join('');
  }

  function escapeHtml(s){
    return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
  }

  async function refreshAll(){
    const y = YEAR_INPUT.value;
    await Promise.all([
      loadSummary(y),
      loadMonth(y),
      loadQuarter(y),
      loadBestSellers(y, LIMIT_INPUT.value)
    ]);
  }

  YEAR_INPUT.addEventListener('change', refreshAll);
  LIMIT_INPUT.addEventListener('change', refreshAll);
  refreshAll();
})();
</script>
@endsection
