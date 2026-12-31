import { apiRequest } from "./utils/apiclient.js";
import BucketStore from "./stores/BucketStore.js";
import BucketService from "./services/BucketService.js";

const dashboardRoute = "/api/dashboard";
const bucketStore = new BucketStore();
const kpiGrid = document.getElementById("kpiGrid");
const datecharts = document.getElementById("datecharts");
const previousMonthAction = document.getElementById("previousMonthAction");
const nextMonthAction = document.getElementById("nextMonthAction");
const dashboardmaincard = document.querySelector(".dashboard-main-card");
const dashboardmaincardheader = document.querySelector(".dashboard-main-card-header");
const dashboardmaincardcontent = document.querySelector(".dashboard-main-card-content");
const monthShowed = document.getElementById("monthShowed");

const totalPaymentsByBucketChart = document.getElementById(
    "totalpaymentsbybucketchart",
);

const colorPalette = [
    "#00D8B6",
    "#008FFB",
    "#FEB019",
    "#FF4560",
    "#775DD0",
    "#118DAA",
    "#AB2290",
];
let chartElements = new Array();
let chartElementsByDay = new Array();

let categories = []; // buckets
let seriesMap = {}; // dias → array de valores
let orderedDays = [];

let seriesagreements = [];
let categoriesagreements = [];

const formatterCurrency = new Intl.NumberFormat("es-MX", {
    style: "currency",
    currency: "MXN",
});

const formatterInteger = new Intl.NumberFormat("es-MX", {
    style: "decimal",
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
});


Apex.grid = {
    padding: {
        right: 0,
        left: 0,
    },
};

Apex.dataLabels = {
    enabled: false,
};

document.addEventListener("DOMContentLoaded", async () => {
    const buckets = await BucketService.getAllWithMetrics();
    console.log(buckets);
    bucketStore.loadWithMetrics(buckets);
    PreviewCharts();
    await ShowDashboardCharts();
});

function PreviewCharts() {
    totalPaymentsByBucketChart.innerHTML = "";
    chartEstatus.innerHTML="";
    seriesagreements = [];
    categoriesagreements = [];

    for (const b of bucketStore.buckets) {
        console.log(b);
        let newcharttab = document.createElement("div");
        let kpiname = "chart" + b.id;
        newcharttab.classList.add("chart-card", "skeleton");
        newcharttab.innerHTML = `<h4 class='hidden'>${b.name}</h4><div id=${kpiname}></div><div class="kpi-card-subtitle hidden">${formatterInteger.format(b.accounts)} cuentas</div>`;
        kpiGrid.appendChild(newcharttab);

    }

    setLoadingToElements();
}

function setLoadingToElements() {
    dashboardmaincard.classList.add('skeleton');
    dashboardmaincardheader.classList.add('hidden');
    dashboardmaincardcontent.classList.add('hidden');
    let sep =dashboardmaincard.querySelector('hr');
    sep.classList.add('hidden');
    const chartbigcards = document.querySelectorAll(".chart-big-card");
    chartbigcards.forEach((el) => {
        let le = el.querySelectorAll("h4");
        le.forEach((e) => e.classList.add('hidden'));
    });
    chartbigcards.forEach((el) => el.classList.add("skeleton"));
}

async function ShowDashboardCharts() {
    chartElements = [];
    categories = [];
    seriesMap = {};
    orderedDays = [];

    for (const b of bucketStore.buckets) {
        let response = await apiRequest({
            route: `${dashboardRoute}/payments`,
            method: "POST",
            data: {
                bucket: b.id,
                date: datecharts.value,
            },
        });

        if (!response.empty) {
            PopolatePaymentsByBucket(b, response.data);
            addBucketData(b.name, response.data.paymentsbyday);
            addBucketAgreements(b.name, response.data.agreements);
            monthShowed.innerHTML = response.data.month;
        }
    }

    const elements = document.querySelectorAll(".skeleton");
    elements.forEach((el) => el.classList.remove("skeleton"));

    const headers = kpiGrid.querySelectorAll("h4");
    headers.forEach((el) => el.classList.remove("hidden"));

    const subtitles = kpiGrid.querySelectorAll(".kpi-card-subtitle");
    subtitles.forEach((el) => el.classList.remove("hidden"));

    for (let i = 0; i < chartElements.length; i++) {
        chartElements[i].render();
    }

    dashboardmaincardheader.classList.remove('hidden');
    dashboardmaincardcontent.classList.remove('hidden');
    let sep =dashboardmaincard.querySelector('hr');
    sep.classList.remove('hidden');

    const chartbigcards = document.querySelectorAll(".chart-big-card");
    chartbigcards.forEach((el) => {
        let le = el.querySelectorAll("h4");
        le.forEach((e) => e.classList.remove('hidden'));
    });

    const series = buildSeries();

    RenderTotalPaymentsByBucket(series, categories);
    RenderAgreementsByDay(seriesagreements, categoriesagreements);
}

function addBucketAgreements(bucketName, data) {
    if (categoriesagreements.length === 0) {
        categoriesagreements = data.map((item) => item.dia); // [1,2,3...]
    }
    const totals = data.map((item) => Number(item.total));
    seriesagreements.push({
        name: bucketName,
        data: totals,
    });
}

function buildSeries() {
    return orderedDays.map((dia) => ({
        name: dia,
        data: seriesMap[dia],
    }));
}

function addBucketData(bucketName, data) {
    categories.push(bucketName);

    if (orderedDays.length === 0) {
        orderedDays = data.map((item) => item.dia);
        orderedDays.forEach((dia) => {
            seriesMap[dia] = [];
        });
    }

    data.forEach((item) => {
        seriesMap[item.dia].push(Number(item.total));
    });
}

function RenderAgreementsByDay(series, categories) {

    const sumagreements = series.reduce((acc, item) => {
        return acc + item.data.reduce((accumulator, currentValue) => accumulator + currentValue, 0);
    }, 0);

    var optionsLine = {
        chart: {
            height: 550,
            type: "area",
            zoom: {
                enabled: false,
            },
        },
        plotOptions: {
            stroke: {
                width: 4,
                curve: "smooth",
            },
        },
        colors: colorPalette,
        series: series,
        subtitle: {
            text: `${formatterInteger.format(sumagreements)} convenios`,
            align: "center",
            margin: 80,
            offsetY: 40,
            style: {
                color: "#222",
                fontSize: "24px",
            },
        },
        markers: {
            size: 0,
        },

        grid: {},
        xaxis: {
            labels: {
                show: false,
            },
            axisTicks: {
                show: false,
            },
            tooltip: {
                enabled: false,
            },
        },
        yaxis: {
            tickAmount: 2,
            labels: {
                show: false,
            },
            axisBorder: {
                show: false,
            },
            axisTicks: {
                show: false,
            },
            min: 0,
        },
        legend: {
            position: "top",
            horizontalAlign: "left",
            offsetY: -20,
            offsetX: -30,
        },
    };

    var chartLine = new ApexCharts(document.querySelector("#chartEstatus"),
        optionsLine,
    );

    chartLine.render().then(function () {
        var ifr = document.querySelector("#chartEstatus");
        if (ifr.contentDocument) {
            ifr.style.height =
                ifr.contentDocument.body.scrollHeight + 20 + "px";
        }
    });
}

function RenderTotalPaymentsByBucket(series, categories) {
    var options = {
        colors: colorPalette,
        series: series,
        chart: {
            type: "bar",
            height: 550,
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: "55%",
                borderRadius: 5,
                borderRadiusApplication: "end",
            },
        },
        dataLabels: {
            enabled: false,
        },
        stroke: {
            show: true,
            width: 2,
            colors: ["transparent"],
        },
        xaxis: {
            categories: categories,
        },
        yaxis: {
            title: {
                text: "$ (pagos)",
            },
        },
        fill: {
            opacity: 1,
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " pagos";
                },
            },
        },
    };

    var chart = new ApexCharts(
        document.querySelector("#totalpaymentsbybucketchart"),
        options,
    );
    chart.render();
}

async function PopolatePaymentsByBucket(bckt, data) {
    const totalpayments = data.payments.map((item) => item.TOTALPAGOS);
    const numberpayments = data.payments.map((item) => item.NUMEROPAGOS);

    const sumpayments = data.payments.reduce((acc, item) => {
        return acc + Number(item.TOTALPAGOS);
    }, 0);

    const dates = data.payments.map((item) => item.date);
    var spark1 = {
        chart: {
            id: "sparkline1",
            group: "sparklines",
            type: "area",
            height: 160,
            sparkline: {
                enabled: true,
            },
        },
        stroke: {
            curve: "straight",
        },
        fill: {
            opacity: 1,
        },
        series: [
            {
                name: "Importe Pagos",
                data: totalpayments,
            },
        ],
        labels: dates,
        yaxis: {
            min: 0,
        },
        xaxis: {
            type: "datetime",
        },
        colors: ["#008FFB", "#00D8B6"],
        title: {
            text: `${formatterCurrency.format(sumpayments)}`,
            offsetX: 30,
            style: {
                fontSize: "24px",
                cssClass: "apexcharts-yaxis-title",
            },
        },
        subtitle: {
            text: "Total recuperación",
            offsetX: 30,
            style: {
                fontSize: "14px",
                cssClass: "apexcharts-yaxis-title",
            },
        },
    };

    const kpiname = "chart" + bckt.id;
    const newelement = document.getElementById(kpiname);
    chartElements.push(
        new ApexCharts(document.querySelector("#" + kpiname), spark1),
    );
}

previousMonthAction.addEventListener("click", async function () {
    removeAllChartCards();
    PreviewCharts();
    incrementDecrementMonth(-1);
    await ShowDashboardCharts();
});

nextMonthAction.addEventListener("click", async function () {
    removeAllChartCards();
    PreviewCharts();
    incrementDecrementMonth(1);
    await ShowDashboardCharts();
});

function removeAllChartCards() {
    kpiGrid.innerHTML = "";
}

function incrementDecrementMonth(value) {
    const date = new Date(datecharts.value.replace(/-/g, "\/"));
    date.setMonth(date.getMonth() + value);
    const formattedDate = date.toISOString().split("T")[0];
    datecharts.value = formattedDate;
}
