<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Stock Transfer Management System')</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark main-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('transfers.index') }}">
                Stock Transfer System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transfers.index') ? 'active fw-semibold' : '' }}" href="{{ route('transfers.index') }}">
                            All Transfers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transfers.create') ? 'active fw-semibold' : '' }}" href="{{ route('transfers.create') }}">
                            Add Transfer
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content py-4">
        <div class="container">
            <div id="flashAlertContainer"></div>
            @yield('content')
        </div>
    </main>

    <footer class="footer-bar py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span>Stock Transfer Management System</span>
            <span>Data stored locally in browser LocalStorage (No Database)</span>
        </div>
    </footer>

    <!-- Shared Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="deleteConfirmMessage">Are you sure you want to delete this stock transfer record?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Record</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.STOCK_TRANSFER_CONFIG = {
            indexUrl: @json(route('transfers.index')),
            createUrl: @json(route('transfers.create')),
            showUrlTemplate: @json(url('/transfers/__ID__')),
            editUrlTemplate: @json(url('/transfers/__ID__/edit'))
        };
    </script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/transfers.js') }}"></script>
</body>
</html>
