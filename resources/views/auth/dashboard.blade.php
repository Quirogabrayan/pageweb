@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<main class="dashboard-container">
    
    <div class="dashboard-card">

        <header class="text-center">
            <h1 class="fw-bold">Dashboard</h1>

            <p class="welcome-text">
                Bienvenido, 
                <span class="user-name">
                    {{ auth()->user()->name ?? 'Usuario' }}
                </span> 🍩
            </p>
            
            <div class="dashboard-stats">
                <div>
                    <small>Publicaciones</small>
                    <span>{{ auth()->user()->posts->count() }}</span>
                </div>
                <div>
                    <small>Comentarios</small>
                    <span>45</span>
                </div>
                <div>
                    <small>Nivel</small>
                    <span>7-G</span>
                </div>
            </div>

            <hr>

            <div class="dashboard-actions">
                <p><strong>Acciones rápidas:</strong></p>
                <ul>
                    <li>
                        🏠 <a href="/">Volver a la Fan Page</a>
                    </li>
                    <li>
                        📄 <a href="{{ route('posts.index') }}">
                            Ver publicaciones
                        </a>
                    </li>
                    <li>
                        ➕ <a href="{{ route('posts.create') }}">
                            Crear publicación
                        </a>
                    </li>
                </ul>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout">
                    Cerrar sesión
                </button>
            </form>

        </header>

    </div>

</main>
@endsection