@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Dashboard</h4>
            </div>
            <div class="card-body">
                <p class="mb-4">Selamat datang di <strong>Task Management System</strong> 🎯</p>

                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Proyek</h5>
                                <p class="card-text">Kelola daftar proyek yang sedang dikerjakan.</p>
                                <a href="{{ route('projects.index') }}" class="btn btn-outline-primary btn-sm">Lihat Proyek</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Tugas</h5>
                                <p class="card-text">Buat dan pantau tugas tim kamu.</p>
                                <a href="{{ route('tasks.index') }}" class="btn btn-outline-success btn-sm">Lihat Tugas</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Anggota</h5>
                                <p class="card-text">Atur anggota tim yang terlibat dalam proyek.</p>
                                <a href="{{ route('users.index') }}" class="btn btn-outline-warning btn-sm">Lihat Anggota</a>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                    <small class="text-muted">© 2025 Task Manager</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
