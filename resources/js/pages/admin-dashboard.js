import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", () => {
  const data = window.__DASHBOARD__ || {
    trendLabels: [],
    trendValues: [],
    statusCounts: { diterima: 0, diajukan: 0, ditolak: 0 },
  };

  // =====================
  // 1. LINE CHART - 7 Hari Terakhir
  // =====================
  const elLine = document.getElementById("chartLast7Days");
  if (elLine) {
    new Chart(elLine, {
      type: "line",
      data: {
        labels: data.trendLabels,
        datasets: [
          {
            label: "Kunjungan",
            data: data.trendValues,
            tension: 0.4,
            fill: true,
            backgroundColor: "rgba(59, 130, 246, 0.08)",
            borderColor: "rgba(59, 130, 246, 1)",
            pointBackgroundColor: "rgba(59, 130, 246, 1)",
            pointBorderColor: "#fff",
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: "#1e293b",
            titleColor: "#94a3b8",
            bodyColor: "#f1f5f9",
            padding: 10,
            callbacks: {
              label: (item) => ` ${item.raw} Kunjungan`,
            },
          },
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: "#94a3b8", font: { size: 12 } },
          },
          y: {
            beginAtZero: true,
            grid: { color: "rgba(148,163,184,0.1)" },
            ticks: { precision: 0, color: "#94a3b8", font: { size: 12 } },
          },
        },
      },
    });
  }

  // =====================
  // 2. DOUGHNUT CHART - Status Kunjungan
  // =====================
  const elDoughnut = document.getElementById("chartStatus");
  if (elDoughnut) {
    const diterima = data.statusCounts.diterima || 0;
    const diajukan = data.statusCounts.diajukan || 0;
    const ditolak  = data.statusCounts.ditolak  || 0;
    const total    = diterima + diajukan + ditolak;

    const chartData  = total > 0 ? [diterima, diajukan, ditolak] : [1];
    const chartColor = total > 0 ? ["#10b981", "#f59e0b", "#f43f5e"] : ["#e2e8f0"];
    const chartLabel = total > 0 ? ["Diterima", "Diajukan", "Ditolak"] : ["Belum ada data"];

    new Chart(elDoughnut, {
      type: "doughnut",
      data: {
        labels: chartLabel,
        datasets: [{
          data: chartData,
          backgroundColor: chartColor,
          borderWidth: total > 0 ? 2 : 0,
          borderColor: "#fff",
          hoverOffset: total > 0 ? 8 : 0,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: "72%",
        plugins: {
          legend: { display: false },
          tooltip: {
            enabled: total > 0,
            backgroundColor: "#1e293b",
            titleColor: "#94a3b8",
            bodyColor: "#f1f5f9",
            padding: 10,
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

    // Angka total di tengah doughnut
    if (total > 0) {
      const parent = elDoughnut.parentElement;
      const centerDiv = document.createElement("div");
      centerDiv.style.cssText = `
        position: absolute; inset: 0;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        pointer-events: none;
      `;
      centerDiv.innerHTML = `
        <span style="font-size:2rem;font-weight:700;color:#0f172a;line-height:1">${total}</span>
        <span style="font-size:0.75rem;color:#94a3b8;margin-top:4px">Total Bulan Ini</span>
      `;
      parent.style.position = "relative";
      parent.appendChild(centerDiv);
    }
  }

});