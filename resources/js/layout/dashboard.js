// ==================================================
// CARTERA ACTIVA
// ==================================================
const params = new URLSearchParams(window.location.search);

let cartera = params.get("cartera");

if (!cartera) {
  cartera = localStorage.getItem("carteraActiva") || "general";
}

localStorage.setItem("carteraActiva", cartera);

const esGeneral = cartera === "general";
// ==================================================
// SINCRONIZAR URL SI NO TRAE CARTERA
// ==================================================
if (!params.get("cartera")) {
  history.replaceState(
    null,
    "",
    `${location.pathname}?cartera=${cartera}`
  );
}

// ==================================================
//  TÍTULO DE CARTERA
// ==================================================
const carteraTitulo = document.getElementById("carteraTitulo");
if (carteraTitulo) {
  carteraTitulo.innerText = cartera.toUpperCase();
}

// ==================================================
// DASHBOARD
// ==================================================
let chartRecuperacion = null;
let chartEstatus = null;
let chartAging = null;

function crearKpiCard({
  titulo,
  valor,
  icono,
  color,
  tendencia
}) {
  return `
    <div class="kpi-card">
      <div class="kpi-header">
        <div class="kpi-icon" style="background:${color}">
          <i data-lucide="${icono}"></i>
        </div>

        <div class="kpi-title">${titulo}</div>
      </div>

      <div class="kpi-value">${valor}</div>

      ${tendencia ? `<div class="kpi-trend">${tendencia}</div>` : ""}
    </div>
  `;
}

const COLORES_KPI = {
  primario: "var(--color-primario)",
  secundario: "var(--color-secundario)",
  exito: "#16a34a",
  alerta: "#dc2626",
  info: "#0284c7"
};

let filtrosDashboard = {
  cartera: "general",
  desde: null,
  hasta: null
};

function aplicarFiltrosDashboard() {

  if (esGeneral) {
    filtrosDashboard.cartera =
      document.getElementById("filtroCartera").value;
  }

  filtrosDashboard.desde =
    document.getElementById("filtroDesde").value;

  filtrosDashboard.hasta =
    document.getElementById("filtroHasta").value;
	
  if (filtrosDashboard.desde && filtrosDashboard.hasta) {
    console.info(
      "Filtro por fecha aplicado:",
      filtrosDashboard.desde,
      filtrosDashboard.hasta
    );
  }
  
  const filtros = document.getElementById("dashboardFilters");

  if (
    filtrosDashboard.cartera !== "general" ||
    filtrosDashboard.desde ||
    filtrosDashboard.hasta
  ) {
    filtros.classList.add("activo");
  } else {
    filtros.classList.remove("activo");
  }

  renderKpisDashboard();
  renderGraficaRecuperacion();
  renderGraficaEstatus();
  renderGraficaAging();
}

export function configurarFiltrosDashboard() {
  const filtros = document.getElementById("dashboardFilters");
  const selectCartera = document.getElementById("filtroCartera");

  if (!filtros) return;

  // DASHBOARD GENERAL
  if (esGeneral) {
    filtros.style.display = "flex";
    selectCartera.style.display = "block";

    filtrosDashboard.cartera = "general";
    selectCartera.value = filtrosDashboard.cartera;
  }

  else {
    filtros.style.display = "flex";
    selectCartera.style.display = "none";

    filtrosDashboard.cartera = cartera;
  }

  filtrosDashboard.desde = null;
  filtrosDashboard.hasta = null;

  const desdeInput = document.getElementById("filtroDesde");
  const hastaInput = document.getElementById("filtroHasta");
  if (desdeInput) desdeInput.value = "";
  if (hastaInput) hastaInput.value = "";
}

function limpiarFiltrosDashboard() {
  filtrosDashboard = {
    cartera: esGeneral ? "general" : cartera,
    desde: null,
    hasta: null
  };

  document.getElementById("filtroDesde").value = "";
  document.getElementById("filtroHasta").value = "";
  document.getElementById("filtroCartera").value = filtrosDashboard.cartera;

  document.getElementById("dashboardFilters")
    ?.classList.remove("activo");

  renderKpisDashboard();
  renderGraficaRecuperacion();
  renderGraficaEstatus();
  renderGraficaAging();
}

function getDataActiva() {
  if (filtrosDashboard.cartera === "general") {
    const total = {
      mora: 0,
      recuperacion: [],
      aging: { "1-30": 0, "31-60": 0, "61-90": 0, "+90": 0 }
    };

    Object.values(dataCarteras).forEach(c => {
      total.mora += c.mora;

      c.recuperacion.forEach((v, i) => {
        total.recuperacion[i] = (total.recuperacion[i] || 0) + v;
      });

      Object.keys(total.aging).forEach(k => {
        total.aging[k] += c.aging[k];
      });
    });

    return total;
  }

  return dataCarteras[filtrosDashboard.cartera];
}

function renderKpisDashboard() {
  const contenedor = document.getElementById("kpiGrid");
  if (!contenedor) return;

  const clientesFiltrados = clients.filter(c => {
    if (
      filtrosDashboard.cartera !== "general" &&
      c.cartera !== filtrosDashboard.cartera
    ) return false;
    return true;
  });

  const data = getDataActiva();

  const kpis = [
    {
      titulo: "Monto en mora",
      valor: `$${(data.mora / 1_000_000).toFixed(1)} M`,
      icono: "alert-circle",
      color: COLORES_KPI.alerta
    },
    {
      titulo: "Recuperación del mes",
      valor: `$${(data.recuperacion.reduce((a,b)=>a+b,0) / 1_000_000).toFixed(1)} M`,
      icono: "hand-coins",
      color: COLORES_KPI.exito
    },
    {
      titulo: "Clientes",
      valor: data.clientes ?? "—",
      icono: "users",
      color: COLORES_KPI.primario
    }
  ];

  contenedor.innerHTML = kpis.map(crearKpiCard).join("");
  refrescarIconos();
}

function renderGraficaRecuperacion() {
  const data = getDataActiva();

  const options = {
    chart: {type: "area", height: 280, width: "100%", toolbar: { show: false }},
    series: [{
      name: "Recuperación",
      data: data.recuperacion
    }],
    xaxis: {
      categories: ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"]
    },
    colors: ["#2563eb"],
    dataLabels: { enabled: false }
  };

  if (chartRecuperacion) {
    chartRecuperacion.updateOptions(options);
    chartRecuperacion.updateSeries(options.series);
  } else {
    chartRecuperacion = new ApexCharts(
      document.querySelector("#chartRecuperacion"),
      options
    );
    chartRecuperacion.render();
  }
}

function renderGraficaEstatus() {
  const data = getDataActiva();

  const options = {
    chart: { type: "donut", height: 280, width: "100%" },
    series: Object.values(data.aging),
    labels: Object.keys(data.aging),
    legend: { position: "bottom" }
  };

  if (chartEstatus) {
    chartEstatus.updateSeries(options.series);
    chartEstatus.updateOptions({ labels: options.labels });
  } else {
    chartEstatus = new ApexCharts(
      document.querySelector("#chartEstatus"),
      options
    );
    chartEstatus.render();
  }
}

function renderGraficaAging() {
  const data = getDataActiva();

  const options = {
    chart: { type: "bar", height: 320, width: "100%" },
    series: [{
      name: "Monto",
      data: Object.values(data.aging)
    }],
    xaxis: {
      categories: Object.keys(data.aging)
    },
    dataLabels: { enabled: false }
  };

  if (chartAging) {
    chartAging.updateSeries(options.series);
    chartAging.updateOptions({ xaxis: options.xaxis });
  } else {
    chartAging = new ApexCharts(
      document.querySelector("#chartAging"),
      options
    );
    chartAging.render();
  }
}



