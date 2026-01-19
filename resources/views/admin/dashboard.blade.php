@extends('admin.maindesign')
@section('dashboard')

<!-- Stats Blocks -->
<div class="row g-3">
    <div class="col-md-3">
        <div class="text-center card border-primary">
            <div class="card-body">
                <h5 class="card-title">Users</h5>
                <p class="card-text display-6 text-primary">150</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center card border-success">
            <div class="card-body">
                <h5 class="card-title">Orders</h5>
                <p class="card-text display-6 text-success">375</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center card border-warning">
            <div class="card-body">
                <h5 class="card-title">Invoices</h5>
                <p class="card-text display-6 text-warning">140</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center card border-danger">
            <div class="card-body">
                <h5 class="card-title">Projects</h5>
                <p class="card-text display-6 text-danger">41</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="mt-4 row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><strong>Line Chart</strong></div>
            <div class="card-body">
                <canvas id="lineChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><strong>Bar Chart</strong></div>
            <div class="card-body">
                <canvas id="barChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- To-Do List & Messages -->
<div class="mt-4 row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="text-white card-header bg-primary"><strong>To-Do List</strong></div>
            <div class="card-body">
                <div class="form-check">
                    <input class="form-check-input todo-checkbox" type="checkbox" value="" id="todo1">
                    <label class="form-check-label" for="todo1">Task 1</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input todo-checkbox" type="checkbox" value="" id="todo2" checked>
                    <label class="form-check-label" for="todo2">Task 2</label>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="text-white card-header bg-success"><strong>Messages</strong></div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Nadia H.</strong>: Hello!</li>
                    <li class="list-group-item"><strong>Peter R.</strong>: New update available.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Line Chart
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Sales',
                    data: [12, 19, 3, 5, 2, 3],
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true
            }
        });

        // Bar Chart
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                datasets: [{
                    label: 'Votes',
                    data: [12, 19, 3, 5, 2, 3],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true
            }
        });

        // To-Do strike-through
        document.querySelectorAll('.todo-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                if (this.checked) {
                    this.nextElementSibling.style.textDecoration = 'line-through';
                    this.nextElementSibling.style.color = '#6c757d';
                } else {
                    this.nextElementSibling.style.textDecoration = 'none';
                    this.nextElementSibling.style.color = '#000';
                }
            });
        });

    });
</script>

@endsection