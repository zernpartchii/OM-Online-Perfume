<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    @include('admin.topbar')
    @include('message')
    <style>
        body {
            background-color: #EAEAEA;
        }
    </style>
    <div class="container mt-3 db">
        <div class="row rounded bg-body mb-3 py-2">
            <h1 class="text-center">SALES STATUS</h1>
        </div>

        <div class="row">
            <div class="col-md-6 rounded bg-body mb-3 py-2">
                <h3 class="text-center">Today Sales</h3>
                <canvas id="todaySalesChart" width="100" height="50"></canvas>
            </div>

            <div class="col-md-6 rounded bg-body mb-3 py-2">
                <h3 class="text-center">Weekly Sales</h3>
                <canvas id="weeklySalesChart" width="100" height="50"></canvas>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 rounded bg-body mb-3 py-2">
                <h3 class="text-center">Monthly Sales</h3>
                <canvas id="monthlySalesChart" width="100" height="50"></canvas>
            </div>

            <div class="col-md-6 rounded bg-body mb-3 py-2">
                <h3 class="text-center">Yearly Sales</h3>
                <canvas id="yearlySalesChart" width="100" height="50"></canvas>
            </div>
        </div>
    </div>

    <script>
        var currentYear = new Date().getFullYear();

        // Define the number of bars in each chart
        var todayDataCount = <?php echo count($dailyData); ?>;
        var weeklyDataCount = <?php echo count($weeklyData); ?>;
        var monthlyDataCount = <?php echo count($monthlyData); ?>;
        var yearlyDataCount = <?php echo count($yearlyData); ?>;

        // Generate colors for each chart
        var todayChartColors = generateColors(todayDataCount);
        var weeklyChartColors = generateColors(weeklyDataCount);
        var monthlyChartColors = generateColors(monthlyDataCount);
        var yearlyChartColors = generateColors(yearlyDataCount);

        function generateColors(count) {
            var colors = [];
            for (var i = 0; i < count; i++) {
                var color = 'rgba(' + getRandomInt(0, 255) + ',' + getRandomInt(0, 255) + ',' + getRandomInt(0, 255) + ', 0.9)';
                colors.push(color);
            }
            return colors;
        }

        function getRandomInt(min, max) {
            min = Math.ceil(min);
            max = Math.floor(max);
            return Math.floor(Math.random() * (max - min + 1)) + min;
        }

        var todaySalesChart = document.getElementById('todaySalesChart');
        var todayChart = new Chart(todaySalesChart, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($dailyData)); ?>,
                datasets: [{
                    // label: 'Today Sales',
                    data: <?php echo json_encode(array_values($dailyData)); ?>,
                    backgroundColor: todayChartColors,
                    borderColor: todayChartColors,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        grace: '5%',
                    }
                },
                plugins: {
                    legend: {
                        display: false // Set display to false to remove the legend
                    }
                }
            }
        });

        var weeklySalesChart = document.getElementById('weeklySalesChart').getContext('2d');
        var weeklychart = new Chart(weeklySalesChart, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($daysOfWeek); ?>,
                datasets: [{
                    // label: 'Weekly Sales',
                    data: <?php echo json_encode(array_values($weeklyData)); ?>,
                    backgroundColor: weeklyChartColors,
                    borderColor: weeklyChartColors,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        grace: '5%',
                    }
                },
                plugins: {
                    legend: {
                        display: false // Set display to false to remove the legend
                    }
                }
            }
        });

        var monthlySalesChart = document.getElementById('monthlySalesChart').getContext('2d');
        var monthlyChart = new Chart(monthlySalesChart, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    // label: 'Monthly Sales',
                    data: <?php echo json_encode(array_values($monthlyData)); ?>,
                    backgroundColor: monthlyChartColors,
                    borderColor: monthlyChartColors,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        grace: '5%',
                    }
                },
                plugins: {
                    legend: {
                        display: false // Set display to false to remove the legend
                    }
                }
            }
        });

        var yearlySalesChart = document.getElementById('yearlySalesChart').getContext('2d');
        var yearlyChart = new Chart(yearlySalesChart, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(range($currentYear - $yearlyDataCount + 1, $currentYear)); ?>,
                datasets: [{
                    // label: 'Yearly Sales',
                    data: <?php echo json_encode(array_values($yearlyData)); ?>,
                    backgroundColor: yearlyChartColors,
                    borderColor: yearlyChartColors,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        grace: '5%',
                    }
                },
                plugins: {
                    legend: {
                        display: false // Set display to false to remove the legend
                    }
                }
            }
        });
    </script>
    @include('footer')
</body>

</html>