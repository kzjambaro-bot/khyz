<?php
include('authentication.php');
include('includes/header.php');
include('config/dbcon.php');


// Total counts
$boys_total = mysqli_num_rows(mysqli_query($con, "SELECT * FROM disciples WHERE gender = 'Male'"));
$girls_total = mysqli_num_rows(mysqli_query($con, "SELECT * FROM disciples WHERE gender = 'Female'"));

// Breakdown by status & gender
$statuses = ['Active', 'Involved', 'Engaged', 'Inactive'];
$boys_status = $girls_status = [];

foreach ($statuses as $status) {
    $boys_status[$status] = mysqli_num_rows(mysqli_query($con, "SELECT * FROM disciples WHERE gender = 'Male' AND status = '$status'"));
    $girls_status[$status] = mysqli_num_rows(mysqli_query($con, "SELECT * FROM disciples WHERE gender = 'Female' AND status = '$status'"));
}

// Status by year_level
$years_result = mysqli_query($con, "SELECT DISTINCT year_level FROM disciples");
$status_by_year = [];

while ($year_row = mysqli_fetch_assoc($years_result)) {
    $year = $year_row['year_level'];
    foreach ($statuses as $status) {
        $count = mysqli_num_rows(mysqli_query($con, "SELECT * FROM disciples WHERE status = '$status' AND year_level = '$year'"));
        $status_by_year[$year][$status] = $count;
    }
}

// Helper: Series Breakdown
function getBreakdown($con, $column, $values) {
    $data = [];
    foreach ($values as $val) {
        $count = mysqli_num_rows(mysqli_query($con, "SELECT * FROM disciples WHERE `$column` = '$val'"));
        $data[$val] = $count;
    }
    return $data;
}

$gns_data = getBreakdown($con, 'gns', ['1','2','3','4','5.1','5.2','5.3','6','7']);
$bcl_data = getBreakdown($con, 'bcl', ['1.1','1.2','1.3','2','3.1','3.2','4','5','6','7']);
$evangelism_data = getBreakdown($con, 'evangelism_101', ['1','2','3','4','5','6','7']);
$disciple_data = getBreakdown($con, 'disciple_making_101', ['1','2','3','4','5','6','7']);
?>

<style>
.chart-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
  margin: 40px auto;
}
.chart-box {
  max-width: 500px;
  width: 100%;
  background: #fff;
  padding: 20px;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  text-align: center;
}
</style>

<div class="container-fluid px-4">
  <h1 class="mt-4">Discipleship Ministry</h1>

  <div class="chart-container">
    <div class="chart-box"><h4>Status: Boys</h4><canvas id="boysStatusPieChart"></canvas></div>
    <div class="chart-box"><h4>Status: Girls</h4><canvas id="girlsStatusPieChart"></canvas></div>
    <div class="chart-box"><h4>Total</h4><canvas id="genderPieChart"></canvas></div>
    <div class="chart-box"><h4>Status by Year Level</h4><canvas id="statusByYearChart"></canvas></div>
    <div class="chart-box"><h4>Good News Series</h4><canvas id="gnsChart"></canvas></div>
    <div class="chart-box"><h4>Basic Christian Living</h4><canvas id="bclChart"></canvas></div>
    <div class="chart-box"><h4>Evangelism 101</h4><canvas id="evangelismChart"></canvas></div>
    <div class="chart-box"><h4>Disciple Making 101</h4><canvas id="discipleChart"></canvas></div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

<script>
Chart.register(ChartDataLabels);
Chart.defaults.plugins.legend.position = 'bottom';

// Pie chart colors
const pieColors = ['#992A19', '#63A4B5', '#063E34', '#F5971E'];

// Boys Status Pie
new Chart(document.getElementById('boysStatusPieChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode($statuses) ?>,
    datasets: [{
      data: <?= json_encode(array_values($boys_status)) ?>,
      backgroundColor: pieColors
    }]
  },
  options: {
    plugins: {
      datalabels: {
        color: '#fff',
        formatter: value => value,
        font: { weight: 'bold', size: 14 }
      }
    }
  }
});

// Girls Status Pie
new Chart(document.getElementById('girlsStatusPieChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode($statuses) ?>,
    datasets: [{
      data: <?= json_encode(array_values($girls_status)) ?>,
      backgroundColor: pieColors
    }]
  },
  options: {
    plugins: {
      datalabels: {
        color: '#fff',
        formatter: value => value,
        font: { weight: 'bold', size: 14 }
      }
    }
  }
});

// Gender Pie
new Chart(document.getElementById('genderPieChart'), {
  type: 'pie',
  data: {
    labels: ['Boys', 'Girls'],
    datasets: [{
      data: [<?= $boys_total ?>, <?= $girls_total ?>],
      backgroundColor: ['#992A19', '#63A4B5']
    }]
  },
  options: {
    plugins: {
      datalabels: {
        color: '#fff',
        formatter: value => value,
        font: { weight: 'bold', size: 14 }
      }
    }
  }
});

// Prepare data
const statusByYearRaw = <?= json_encode($status_by_year) ?>;
const statuses = <?= json_encode($statuses) ?>;

const statusByYearLabels = Object.keys(statusByYearRaw);

// Prepare datasets for each status
const statusByYearDatasets = statuses.map((status, i) => {
  return {
    label: status,
    data: statusByYearLabels.map(year => statusByYearRaw[year]?.[status] ?? 0),
    backgroundColor: `hsl(${i * 60}, 60%, 40%)` // consistent colors
  };
});

new Chart(document.getElementById('statusByYearChart'), {
  type: 'bar',
  data: {
    labels: statusByYearLabels,
    datasets: statusByYearDatasets
  },
  options: {
    responsive: true,
    plugins: {
      datalabels: {
        anchor: 'end',
        align: 'top',
        formatter: function(value) {
          return Number.isFinite(value) ? value : '';
        },
        font: {
          weight: 'bold'
        }
      },
      tooltip: {
        callbacks: {
          label: function(context) {
            return `${context.dataset.label}: ${context.parsed.y}`;
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          precision: 0, // show whole numbers
          callback: function(value) {
            return Number(value);
          }
        }
      }
    }
  },
  plugins: [ChartDataLabels]
});


// Helper for Series Charts
function createBarChart(id, label, data, color = '#063E34') {
  new Chart(document.getElementById(id), {
    type: 'bar',
    data: {
      labels: Object.keys(data),
      datasets: [{
        label: label,
        data: Object.values(data),
        backgroundColor: color
      }]
    },
    options: {
      plugins: {
        datalabels: {
          anchor: 'end',
          align: 'top',
          formatter: Math.round,
          font: { weight: 'bold' }
        }
      },
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            precision: 0 // whole numbers only
          }
        }
      }
    },
    plugins: [ChartDataLabels]
  });
}

createBarChart('gnsChart', 'GNS', <?= json_encode($gns_data) ?>);
createBarChart('bclChart', 'BCL', <?= json_encode($bcl_data) ?>);
createBarChart('evangelismChart', 'Evangelism 101', <?= json_encode($evangelism_data) ?>);
createBarChart('discipleChart', 'Disciple Making 101', <?= json_encode($disciple_data) ?>);
</script>


<?php
include('includes/footer.php');
include('includes/scripts.php');
?>
