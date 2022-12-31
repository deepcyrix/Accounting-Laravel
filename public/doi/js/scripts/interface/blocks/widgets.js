// Radial bar 

// @formatter:off
document.addEventListener("DOMContentLoaded", function () {
  window.ApexCharts && (new ApexCharts(document.getElementById('sparkline-sales'), {
    chart: {
      type: "radialBar",
      fontFamily: 'inherit',
      height: 40,
      width: 40,
      animations: {
        enabled: false
      },
      sparkline: {
        enabled: true
      },
    },
    tooltip: {
      enabled: false,
    },
    plotOptions: {
      radialBar: {
        hollow: {
          margin: 0,
          size: '75%'
        },
        track: {
          margin: 0
        },
        dataLabels: {
          show: false
        }
      }
    },
    colors: ["#206bc4"],
    series: [56],
  })).render();
});
// @formatter:on

// @formatter:off
document.addEventListener("DOMContentLoaded", function () {
  window.ApexCharts && (new ApexCharts(document.getElementById('sparkline-orders'), {
    chart: {
      type: "radialBar",
      fontFamily: 'inherit',
      height: 40,
      width: 40,
      animations: {
        enabled: false
      },
      sparkline: {
        enabled: true
      },
    },
    tooltip: {
      enabled: false,
    },
    plotOptions: {
      radialBar: {
        hollow: {
          margin: 0,
          size: '75%'
        },
        track: {
          margin: 0
        },
        dataLabels: {
          show: false
        }
      }
    },
    colors: ["#5eba00"],
    series: [56],
  })).render();
});
// @formatter:on

// @formatter:off
document.addEventListener("DOMContentLoaded", function () {
  window.ApexCharts && (new ApexCharts(document.getElementById('sparkline-members'), {
    chart: {
      type: "radialBar",
      fontFamily: 'inherit',
      height: 40,
      width: 40,
      animations: {
        enabled: false
      },
      sparkline: {
        enabled: true
      },
    },
    tooltip: {
      enabled: false,
    },
    plotOptions: {
      radialBar: {
        hollow: {
          margin: 0,
          size: '75%'
        },
        track: {
          margin: 0
        },
        dataLabels: {
          show: false
        }
      }
    },
    colors: ["#cd201f"],
    series: [56],
  })).render();
});
// @formatter:on

// @formatter:off
document.addEventListener("DOMContentLoaded", function () {
  window.ApexCharts && (new ApexCharts(document.getElementById('sparkline-comments'), {
    chart: {
      type: "radialBar",
      fontFamily: 'inherit',
      height: 40,
      width: 40,
      animations: {
        enabled: false
      },
      sparkline: {
        enabled: true
      },
    },
    tooltip: {
      enabled: false,
    },
    plotOptions: {
      radialBar: {
        hollow: {
          margin: 0,
          size: '75%'
        },
        track: {
          margin: 0
        },
        dataLabels: {
          show: false
        }
      }
    },
    colors: ["#fab005"],
    series: [56],
  })).render();
});
// @formatter:on
