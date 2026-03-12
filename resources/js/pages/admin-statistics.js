import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", () => {
  const charts = window.__STATISTICS__ || {
    perDay:  { labels: [], values: [] },
    status:  { labels: [], values: [] },
    dept:    { labels: [], values: [] },
    hour:    { labels: [], values: [] },
  };

  // =====================
  // HELPERS
  // =====================
  const tooltipStyle = {
    backgroundColor: "#1e293b",
    titleColor: "#94a3b8",
    bodyColor: "#f1f5f9",
    padding: 10,
    cornerRadius: 8,
  };

  function isEmpty(values) {
    return !values || values.every((v) => v === 0);
  }

  // =====================
  // 1. LINE CHART — Kunjungan per Hari
  // =====================
  const elLine = document.getElementById("chartPerDay");
  if (elLine) {
    new Chart(elLine, {
      type: "line",
      data: {
        labels: charts.perDay.labels,
        datasets: [{
          label: "Kunjungan",
          data: charts.perDay.values,
          tension: 0.4,
          fill: true,
          backgroundColor: "rgba(59, 130, 246, 0.08)",
          borderColor: "rgba(59, 130, 246, 1)",
          pointBackgroundColor: "rgba(59, 130, 246, 1)",
          pointBorderColor: "#fff",
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            ...tooltipStyle,
            callbacks: {
              label: (item) => ` ${item.raw} Kunjungan`,
            },
          },
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: "#94a3b8", font: { size: 11 } },
          },
          y: {
            beginAtZero: true,
            grid: { color: "rgba(148,163,184,0.1)" },
            ticks: { precision: 0, color: "#94a3b8", font: { size: 11 } },
          },
        },
      },
    });
  }

  // =====================
  // 2. DOUGHNUT CHART — Komposisi Status
  // =====================
  const elDoughnut = document.getElementById("chartStatus");
  if (elDoughnut) {
    const total = charts.status.values.reduce((a, b) => a + b, 0);
    const hasData = total > 0;

    const chartData   = hasData ? charts.status.values : [1];
    const chartColors = hasData
      ? ["#10b981", "#f59e0b", "#f43f5e"]
      : ["#e2e8f0"];
    const chartLabels = hasData
      ? charts.status.labels
      : ["Belum ada data"];

    new Chart(elDoughnut, {
      type: "doughnut",
      data: {
        labels: chartLabels,
        datasets: [{
          data: chartData,
          backgroundColor: chartColors,
          borderWidth: hasData ? 2 : 0,
          borderColor: "#fff",
          hoverOffset: hasData ? 8 : 0,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: "70%",
        plugins: {
          legend: {
            display: hasData,
            position: "bottom",
            labels: {
              color: "#64748b",
              font: { size: 12 },
              padding: 16,
              usePointStyle: true,
              pointStyleWidth: 10,
            },
          },
          tooltip: {
            enabled: hasData,
            ...tooltipStyle,
            callbacks: {
              label: (item) => {
                const pct = ((item.raw / total) * 100).toFixed(1);
                return ` ${item.label}: ${item.raw} (${pct}%)`;
              },
            },
          },
        },
      },
    });

    // Angka total di tengah
    if (hasData) {
      const parent = elDoughnut.parentElement;
      parent.style.position = "relative";
      const center = document.createElement("div");
      center.style.cssText = `
        position:absolute; inset:0;
        display:flex; flex-direction:column;
        align-items:center; justify-content:center;
        pointer-events:none; padding-bottom:32px;
      `;
      center.innerHTML = `
        <span style="font-size:1.75rem;font-weight:700;color:#0f172a;line-height:1">${total}</span>
        <span style="font-size:0.7rem;color:#94a3b8;margin-top:4px">Total</span>
      `;
      parent.appendChild(center);
    }
  }

  // =====================
  // 3. BAR CHART — Top 10 Bidang/Unit
  // =====================
  const elDept = document.getElementById("chartDept");
  if (elDept) {
    const hasData = !isEmpty(charts.dept.values);
    new Chart(elDept, {
      type: "bar",
      data: {
        labels: hasData ? charts.dept.labels : ["Belum ada data"],
        datasets: [{
          label: "Kunjungan",
          data: hasData ? charts.dept.values : [0],
          backgroundColor: "rgba(99, 102, 241, 0.7)",
          borderRadius: 6,
          borderSkipped: false,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: "y", // horizontal bar — lebih mudah baca nama bidang
        plugins: {
          legend: { display: false },
          tooltip: {
            ...tooltipStyle,
            callbacks: {
              label: (item) => ` ${item.raw} Kunjungan`,
            },
          },
        },
        scales: {
          x: {
            beginAtZero: true,
            grid: { color: "rgba(148,163,184,0.1)" },
            ticks: { precision: 0, color: "#94a3b8", font: { size: 11 } },
          },
          y: {
            grid: { display: false },
            ticks: { color: "#64748b", font: { size: 11 } },
          },
        },
      },
    });
  }

  // =====================
  // 4. BAR CHART — Distribusi Jam Kunjungan
  // =====================
  const elHour = document.getElementById("chartHour");
  if (elHour) {
    const hasData = !isEmpty(charts.hour.values);
    const maxVal  = Math.max(...(charts.hour.values || [0]));

    new Chart(elHour, {
      type: "bar",
      data: {
        labels: charts.hour.labels,
        datasets: [{
          label: "Kunjungan",
          data: charts.hour.values,
          backgroundColor: charts.hour.values.map((v) =>
            v === maxVal && v > 0
              ? "rgba(59, 130, 246, 0.9)"   // jam tersibuk — biru gelap
              : "rgba(59, 130, 246, 0.2)"   // jam lain — biru tipis
          ),
          borderRadius: 4,
          borderSkipped: false,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            ...tooltipStyle,
            callbacks: {
              title: (items) => `Jam ${items[0].label}`,
              label: (item) => ` ${item.raw} Kunjungan`,
            },
          },
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: {
              color: "#94a3b8",
              font: { size: 10 },
              maxRotation: 0,
              callback: (val, i) =>
                i % 3 === 0 ? charts.hour.labels[i] : "",
            },
          },
          y: {
            beginAtZero: true,
            grid: { color: "rgba(148,163,184,0.1)" },
            ticks: { precision: 0, color: "#94a3b8", font: { size: 11 } },
          },
        },
      },
    });
  }
});