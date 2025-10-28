<div class="p-4">
    <div class="row">
        <!-- ./col -->
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
                <div class="inner">
                <h3>{{ translate($users) }}</h3>
                    <p>Users</p>
                </div>
                <div class="icon">
                <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('users.index') }}" class="small-box-footer">{{ translate('More info') }} <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ translate($teams) }}</h3>
                    <p>{{ translate('Teams') }}</p>
                </div>
                <div class="icon">
                <i class="fas fa-users-cog"></i>
                </div>
                <a href="{{ route('teams.index') }}" class="small-box-footer">{{ translate('More info') }} <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ translate($staffs) }}</h3>
                    <p>{{ translate('Staffs') }}</p>
                </div>
                <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <a href="{{ route('staffs.index') }}" class="small-box-footer">{{ translate('More info') }} <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ translate($projects) }}</h3>
                    <p>{{ translate('Projects') }}</p>
                </div>
                <div class="icon">
                <i class="fas fa-clipboard-list"></i>

                </div>
                <a href="{{ route('projects.index') }}" class="small-box-footer">{{ translate('More info') }} <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <!-- ./col -->
    </div>

    <div class="row">
        <div class="p-1 col-lg-3 col-12">
            <div class="card" style="background-color: #f4f6fa;">
                <div class="card-header">
                    <h3 class="card-title">Dashboard Statistics</h3>
                </div>
                <div class="card-body" style="margin-bottom:24px;">
                    <canvas id="pieChart" style="height: 230px;"></canvas>
                </div>
            </div>
        </div>

        <div class="p-1 col-lg-6 col-12">
            <div class="card" style="background-color: #f4f6fa;">
                <div class="card-header">
                    <h3 class="card-title">Statistics Bar Graph</h3>
                </div>
                <div class="card-body">
                    <canvas id="barChart" style="height: 230px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Line Chart -->
        <div class="p-1 col-lg-3 col-12" style="margin-bottom:50px">
            <div class="card" style="background-color: #f4f6fa;">
                <div class="card-header">
                    <h3 class="card-title">Statistics Line Chart</h3>
                </div>
                <div class="card-body" style="margin-bottom:195px;">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pie Chart Script -->
<script>
    var ctx = document.getElementById('pieChart').getContext('2d');
    var pieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Users', 'Teams', 'Staffs', 'Projects'],
            datasets: [{
                label: 'Statistics',
                data: [{{ $users }}, {{ $teams }}, {{ $staffs }}, {{ $projects }}],
                backgroundColor: ['#ff4c4c', '#00c9e6', '#28a745', '#ffc107'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.label + ': ' + tooltipItem.raw;
                        }
                    }
                }
            }
        }
    });
</script>

<!-- Bar Chart Script -->
<script>
    var ctxBar = document.getElementById('barChart').getContext('2d');
    var barChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Users', 'Teams', 'Staffs', 'Projects'],
            datasets: [{
                label: 'Statistics',
                data: [{{ $users }}, {{ $teams }}, {{ $staffs }}, {{ $projects }}],
                backgroundColor: ['#ff4c4c', '#00c9e6', '#28a745', '#ffc107'],
                borderColor: ['#ff4c4c', '#00c9e6', '#28a745', '#ffc107'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.label + ': ' + tooltipItem.raw;
                        }
                    }
                }
            }
        }
    });
</script>

<!-- Line Chart Script -->
<script>
    var ctxLine = document.getElementById('lineChart').getContext('2d');
    var lineChart = new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: ['Users', 'Teams', 'Staffs', 'Projects'],
            datasets: [{
                label: 'Statistics',
                data: [{{ $users }}, {{ $teams }}, {{ $staffs }}, {{ $projects }}],
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: '#4bc0c0',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.label + ': ' + tooltipItem.raw;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
