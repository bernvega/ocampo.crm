const usersRoute = "/users"
const userId = document.getElementById("userid");
const dateFrom = document.getElementById("criteriaFrom");
const dateTo = document.getElementById("criteriaTo");


const formatter = new Intl.DateTimeFormat('es-ES', 
    {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
});


const options = {

    chart: {
        type: 'bar',
        height: 400,
        toolbar: {
            show: false
        },
        zoom: {
            enabled: false
        },
        events: {
            click: function (event, chartContext, config) {

                if (config.dataPointIndex === -1 || config.dataPointIndex === null) {
                    console.log('Null clic');
                    return
                }

                const seriesIndex = config.seriesIndex
                const dataPointIndex = config.dataPointIndex
                const clickedValue = config.config.series[seriesIndex].data[dataPointIndex]
                const summarydate = new Date(dateFrom.value);                        
                summarydate.setDate(summarydate.getDate() + (parseInt(dataPointIndex)+1));
                const url = `${window.APP_URL}${usersRoute}/${userId.value}/summary?date=${formatter.format(summarydate).replace(/\//g, '-')}`;
                window.location.href=url;
            }
        }
                        
    },

    plotOptions: {
        bar: {
        borderRadius: 5,
        dataLabels: {
            position: 'top',
        },
        },
    },
    series: chartData.series,

    xaxis: {
        categories: chartData.categories.map(x => x.label)
    },

    stroke: {
        curve: 'smooth',
        width: 3
    },

    fill: {
        opacity: .8
    },

    dataLabels: {
        enabled: false
    },

    tooltip: {
        x: {
            formatter: function(value, opts) {
                return chartData.categories[opts.dataPointIndex].tooltip;
            }
        }
    }

};

const chart = new ApexCharts(
    document.querySelector("#advisorActivity"),
    options
);

chart.render();
