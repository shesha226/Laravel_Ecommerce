<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Admin Panel</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Optional Custom CSS -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }

        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
            min-height: 100vh;
            transition: 0.3s;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .page-content {
            flex: 1;
            padding: 20px;
        }

        .statistic-block {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .dashtext-1 {
            color: #0d6efd;
        }

        .dashtext-2 {
            color: #198754;
        }

        .dashtext-3 {
            color: #ffc107;
        }

        .dashtext-4 {
            color: #dc3545;
        }
    </style>
</head>

<body>

    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar d-flex flex-column" id="sidebar">
            <h3 class="py-3 text-center">Admin Panel</h3>
            <a href="#"><i class="fa fa-home me-2"></i>Dashboard</a>
            <a href="#"><i class="fa fa-table me-2"></i>Tables</a>
            <a href="#"><i class="fa fa-chart-bar me-2"></i>Charts</a>

            <!-- Dropdown Trigger -->
            <a class="d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse" href="#categoryDropdown"
                role="button" aria-expanded="false" aria-controls="categoryDropdown">
                <span><i class="fa fa-file-alt me-2"></i>Category</span>
                <i class="fa fa-chevron-down"></i>
            </a>

            <!-- Dropdown Content -->

            <div class="collapse ps-3" id="categoryDropdown">
                <a href="{{ route('admin.add_category') }}" class="py-1 d-block">Add Category</a>
                <a href="{{ route('admin.view_category') }}" class="py-1 d-block">View Category</a>

            </div>

            <a class="d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse" href="#productDropdown"
                role="button" aria-expanded="false" aria-controls="productDropdown">
                <span><i class="fa fa-file-alt me-2"></i>Product</span>
                <i class="fa fa-chevron-down"></i>
            </a>

            <!-- Dropdown Content -->

            <div class="collapse ps-3" id="productDropdown">
                <a href="{{ route('admin.add_product') }}" class="py-1 d-block">Add Product</a>
                <a href="{{ route('admin.view_product') }}" class="py-1 d-block">View Product</a>
                <a href="{{ route('admin.view_category') }}" class="py-1 d-block">View Order</a>

            </div>
        </nav>

        <!-- Page Content -->
        <div class="page-content">
            <!-- Navbar -->
            <nav class="mb-4 navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <button class="btn btn-primary sidebar-toggle"><i class="fa fa-bars"></i></button>
                    <div class="d-flex ms-auto">
                        <button class="btn btn-outline-secondary me-2">Messages <span class="badge bg-primary">5</span></button>
                        <div class="btn btn-outline-secondary me-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            @yield('dashboard')
            @yield('add_category')
            @yield('view_category')
            @yield('update_category')
            @yield('add_product')
            @yield('view_product')

            <footer class="mt-4 text-center">
                <p>&copy; 2026 Admin Panel</p>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Sidebar Toggle
            document.querySelector('.sidebar-toggle').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('d-none');
            });

            // Line Chart Example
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

            // Bar Chart Example
            const barCtx = document.getElementById('barChart').getContext('2d');
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                        label: 'Votes',
                        data: [12, 19, 3, 5, 2, 3],
                        backgroundColor: 'rgba(255, 99, 132, 0.7)'
                    }]
                },
                options: {
                    responsive: true
                }
            });

            // To-Do checkbox strike-through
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
</body>

</html>