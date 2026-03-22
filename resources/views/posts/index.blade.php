@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Gestión de publicaciones</h1>

    <a href="{{ route('posts.create') }}">
        Crear publicación
    </a>

    {{-- Mensaje de éxito --}}
    @if(session('ok'))
        <div>
            {{ session('ok') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td> {{-- protegido contra XSS --}}
                    <td>{{ $post->status }}</td>
                    <td>
                        <a href="{{ route('posts.show', $post) }}">Ver</a>
                        <a href="{{ route('posts.edit', $post) }}">Editar</a>

                        <form method="POST" action="{{ route('posts.destroy', $post) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar este post?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No hay publicaciones.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Paginación --}}
    {{ $posts->links() }}
</div>
@endsection