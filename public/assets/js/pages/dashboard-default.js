'use strict';
document.addEventListener('DOMContentLoaded', function () {
  setTimeout(function () {
    floatchart();
  }, 500);
});

function floatchart() {
  (function () {
    // Weekly Revenue Chart
    var weeklyChartElement = document.querySelector('#visitor-chart');
    var weeklyRevenueData = weeklyChartElement ? JSON.parse(weeklyChartElement.getAttribute('data-revenue-weekly')) : [];

    var weeklyCategories = [];
    var weeklyData = [];

    if (weeklyRevenueData.length > 0) {
      weeklyRevenueData.forEach(function(item) {
        weeklyCategories.push(item.week);
        weeklyData.push(item.revenue);
      });
    } else {
      weeklyCategories = ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'];
      weeklyData = [0, 0, 0, 0, 0, 0];
    }

    var options = {
      chart: {
        height: 450,
        type: 'area',
        toolbar: {
          show: false
        }
      },
      dataLabels: {
        enabled: false
      },
      colors: ['#1890ff'],
      series: [{
        name: 'Weekly Revenue',
        data: weeklyData
      }],
      stroke: {
        curve: 'smooth',
        width: 2
      },
      xaxis: {
        categories: weeklyCategories,
      },
      yaxis: {
        labels: {
          formatter: function(value) {
            return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
          }
        }
      },
      tooltip: {
        y: {
          formatter: function(value) {
            return 'Rp ' + value.toLocaleString('id-ID');
          }
        }
      }
    };
    var chart = new ApexCharts(weeklyChartElement, options);
    chart.render();

    // Monthly Revenue Chart
    var monthlyChartElement = document.querySelector('#visitor-chart-1');
    var monthlyRevenueData = monthlyChartElement ? JSON.parse(monthlyChartElement.getAttribute('data-revenue-monthly')) : [];

    var monthlyCategories = [];
    var monthlyData = [];

    if (monthlyRevenueData.length > 0) {
      monthlyRevenueData.forEach(function(item) {
        monthlyCategories.push(item.month);
        monthlyData.push(item.revenue);
      });
    } else {
      monthlyCategories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
      monthlyData = [0, 0, 0, 0, 0, 0];
    }

    var options1 = {
      chart: {
        height: 450,
        type: 'area',
        toolbar: {
          show: false
        }
      },
      dataLabels: {
        enabled: false
      },
      colors: ['#1890ff'],
      series: [{
        name: 'Monthly Revenue',
        data: monthlyData
      }],
      stroke: {
        curve: 'smooth',
        width: 2
      },
      xaxis: {
        categories: monthlyCategories,
      },
      yaxis: {
        labels: {
          formatter: function(value) {
            return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
          }
        }
      },
      tooltip: {
        y: {
          formatter: function(value) {
            return 'Rp ' + value.toLocaleString('id-ID');
          }
        }
      }
    };
    var chart = new ApexCharts(monthlyChartElement, options1);
    chart.render();
  })();

  (function () {
    // Daily Revenue Chart
    var dailyChartElement = document.querySelector('#income-overview-chart');
    var dailyRevenueData = dailyChartElement ? JSON.parse(dailyChartElement.getAttribute('data-revenue-daily')) : [];

    var dailyCategories = [];
    var dailyData = [];

    if (dailyRevenueData.length > 0) {
      dailyRevenueData.forEach(function(item) {
        dailyCategories.push(item.date);
        dailyData.push(item.revenue);
      });
    } else {
      dailyCategories = ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'];
      dailyData = [0, 0, 0, 0, 0, 0, 0];
    }

    var options = {
      chart: {
        type: 'bar',
        height: 365,
        toolbar: {
          show: false
        }
      },
      colors: ['#13c2c2'],
      plotOptions: {
        bar: {
          columnWidth: '45%',
          borderRadius: 4
        }
      },
      dataLabels: {
        enabled: false
      },
      series: [{
        name: 'Daily Revenue',
        data: dailyData
      }],
      stroke: {
        curve: 'smooth',
        width: 2
      },
      xaxis: {
        categories: dailyCategories,
        axisBorder: {
          show: false
        },
        axisTicks: {
          show: false
        },
        labels: {
          formatter: function(value) {
            // Show only date part for daily chart
            return value.split('-').pop();
          }
        }
      },
      yaxis: {
        labels: {
          formatter: function(value) {
            return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
          }
        }
      },
      tooltip: {
        y: {
          formatter: function(value) {
            return 'Rp ' + value.toLocaleString('id-ID');
          }
        }
      },
      grid: {
        show: false
      }
    };
    var chart = new ApexCharts(dailyChartElement, options);
    chart.render();
  })();


  (function () {
    // Revenue Analytics Chart
    var analyticsChartElement = document.querySelector('#analytics-report-chart');
    var analyticsRevenueData = analyticsChartElement ? JSON.parse(analyticsChartElement.getAttribute('data-revenue-analytics')) : [];

    var analyticsCategories = [];
    var analyticsData = [];

    if (analyticsRevenueData.length > 0) {
      analyticsRevenueData.forEach(function(item) {
        analyticsCategories.push(item.month);
        analyticsData.push(item.revenue);
      });
    } else {
      analyticsCategories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
      analyticsData = [0, 0, 0, 0, 0, 0];
    }

    var options = {
      chart: {
        type: 'line',
        height: 340,
        toolbar: {
          show: false
        }
      },
      colors: ['#faad14'],
      stroke: {
        curve: 'smooth',
        width: 1.5
      },
      grid: {
        strokeDashArray: 4
      },
      series: [{
        name: 'Monthly Revenue',
        data: analyticsData
      }],
      xaxis: {
        categories: analyticsCategories,
        axisBorder: {
          show: false
        },
        axisTicks: {
          show: false
        }
      },
      yaxis: {
        labels: {
          formatter: function(value) {
            return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
          }
        }
      },
      tooltip: {
        y: {
          formatter: function(value) {
            return 'Rp ' + value.toLocaleString('id-ID');
          }
        }
      }
    };
    var chart = new ApexCharts(analyticsChartElement, options);
    chart.render();
  })();

}
