const dailyPaymentsChartElement = document.getElementById("dailyPaymentsChart");
const advisorRankingMetric = document.querySelectorAll(".advisorrankingmetric");
const advisorRankingList = document.getElementById("advisorRankingList");
const advisorRankingTableBody = advisorRankingList?.querySelector("tbody");
const datecharts = document.getElementById("datecharts");
const previousMonthAction = document.getElementById("previousMonthAction");
const nextMonthAction = document.getElementById("nextMonthAction");

const formatterInteger = new Intl.NumberFormat("es-MX", {
    maximumFractionDigits: 0,
});

const formatterCurrency = new Intl.NumberFormat("es-MX", {
    style: "currency",
    currency: "MXN",
});

function closeAllDropDownMenus(e) {
    const btndropdownmenus = document.querySelectorAll('.button-dropdown-container');
    btndropdownmenus.forEach((dropdown) => {
        dropdown.open = false;
    });
}

document.addEventListener("DOMContentLoaded", () => {

    advisorRankingMetric.forEach((e) => {
        e.addEventListener('click', (event) => {
            closeAllDropDownMenus(event);
            sortAdvisorRanking(event.target.dataset['name']);
        });            
    });

    renderDailyPaymentsChart(window.dashboardPaymentsChart);
    sortAdvisorRanking("negotiatedAmount");

    /*advisorRankingMetric?.addEventListener("change", (event) => {
        sortAdvisorRanking(event.target.value);
    });*/

    previousMonthAction?.addEventListener("click", () => {
        navigateMonth(-1);
    });

    nextMonthAction?.addEventListener("click", () => {
        navigateMonth(1);
    });

    document.querySelectorAll(".skeleton").forEach((element) => {
        element.classList.remove("skeleton");
    });

});

function navigateMonth(monthOffset) {
    if (!datecharts?.value || !datecharts.dataset.dashboardUrl) {
        return;
    }

    const [year, month] = datecharts.value.split("-").map(Number);
    const date = new Date(year, month - 1, 1);

    date.setMonth(date.getMonth() + monthOffset);

    const formattedDate = [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, "0"),
        "01",
    ].join("-");

    const dashboardUrl = new URL(
        datecharts.dataset.dashboardUrl,
        window.location.origin
    );

    dashboardUrl.searchParams.set("date", formattedDate);

    window.location.assign(dashboardUrl.toString());
}

function sortAdvisorRanking(metric) {
    if (!advisorRankingTableBody) {
        return;
    }

    const rows = [...advisorRankingTableBody.querySelectorAll(".advisor-ranking-row")];

    rows.sort((first, second) => {
        const dataKey = metric.replace(/-([a-z])/g, (_, letter) => letter.toUpperCase());
        const difference = Number(second.dataset[dataKey] || 0) - Number(first.dataset[dataKey] || 0);

        if (difference !== 0) {
            return difference;
        }

        const amountDifference = Number(second.dataset.negotiatedAmount || 0) - Number(first.dataset.negotiatedAmount || 0);
        return amountDifference || first.dataset.name.localeCompare(second.dataset.name, "es");
    });

    rows.forEach((row, index) => {
        row.querySelector(".advisor-ranking-position").textContent = `#${index + 1}`;
        advisorRankingTableBody.appendChild(row);
    });
}

function renderDailyPaymentsChart(chartData) {
    if (!dailyPaymentsChartElement || !window.ApexCharts || !chartData?.series?.length) {
        return;
    }

    const categories = (chartData.categories || []).map((item) => item.label);
    const tooltips = (chartData.categories || []).map((item) => item.tooltip);

    const chart = new ApexCharts(dailyPaymentsChartElement, {
        chart: {
            type: "area",
            height: 360,
            toolbar: {
                show: false,
            },
        },
        series: chartData.series,
        colors: ["#00D8B6", "#008FFB"],
        stroke: {
            curve: "smooth",
            width: 3,
        },
        fill: {
            type: "gradient",
            gradient: {
                opacityFrom: 0.45,
                opacityTo: 0.08,
            },
        },
        dataLabels: {
            enabled: false,
        },
        xaxis: {
            categories,
            labels: {
                rotate: -45,
            },
        },
        yaxis: {
            labels: {
                formatter: (value) => formatterCurrency.format(value),
            },
        },
        tooltip: {
            x: {
                formatter: (_, { dataPointIndex }) => tooltips[dataPointIndex] || "",
            },
            y: {
                formatter: (value) => formatterCurrency.format(value),
            },
        },
        noData: {
            text: "Sin pagos en el periodo seleccionado",
        },
    });

    chart.render();
}
