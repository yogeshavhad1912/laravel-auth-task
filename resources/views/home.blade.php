@extends('layouts.app')

@section('content')
<style>
    .navbar-gradient {
        background: linear-gradient(90deg, #2b2b6b, #667eea);
    }

    .stat-card {
        background: #fff;
        border-radius: 0.75rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-3px);
    }
    .stat-icon {
        font-size: 2rem;
        padding: 0.75rem;
        border-radius: 50%;
        color: #fff;
    }
    .bg-tasks { background-color: #667eea; }
    .bg-projects { background-color: #38b2ac; }
    .bg-completed { background-color: #f6ad55; }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-gradient">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="mb-4">
        <h2>Welcome, {{ Auth::user()->name }}!</h2>
        <p class="text-muted">Here’s your current stats overview.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div>
                    <h4>12</h4>
                    <small class="text-muted">Tasks</small>
                </div>
                <div class="stat-icon bg-tasks">
                    <i class="fas fa-tasks"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div>
                    <h4>4</h4>
                    <small class="text-muted">Projects</small>
                </div>
                <div class="stat-icon bg-projects">
                    <i class="fas fa-briefcase"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div>
                    <h4>9</h4>
                    <small class="text-muted">Completed</small>
                </div>
                <div class="stat-icon bg-completed">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
