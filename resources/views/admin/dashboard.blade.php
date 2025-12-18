@extends('layouts.admin')

@section('title', 'Панель управления')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-tachometer-alt"></i> Панель управления</h1>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Всего постов</h5>
                <h2>{{ $stats['total_posts'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Опубликовано</h5>
                <h2>{{ $stats['published_posts'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Черновики</h5>
                <h2>{{ $stats['draft_posts'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Запланировано</h5>
                <h2>{{ $stats['scheduled_posts'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Комментарии на модерации</h5>
                <h2>{{ $stats['pending_comments'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5 class="card-title">Всего пользователей</h5>
                <h2>{{ $stats['total_users'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0"><i class="fas fa-file-alt"></i> Последние посты</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Название</th>
                                <th>Статус</th>
                                <th>Дата</th>
                                <th style="width: 180px;">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_posts as $post)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-decoration-none">
                                            {{ Str::limit($post->title, 50) }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($post->status === 'published')
                                            <span class="badge bg-success">Опубликован</span>
                                        @elseif($post->status === 'scheduled')
                                            <span class="badge bg-info">Запланирован</span>
                                        @else
                                            <span class="badge bg-warning">Черновик</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($post->published_at)
                                            {{ $post->published_at->format('d.m.Y H:i') }}
                                        @elseif($post->scheduled_at)
                                            {{ $post->scheduled_at->format('d.m.Y H:i') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($post->status !== 'published')
                                                <form action="{{ route('admin.posts.publish', $post) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success" title="Опубликовать">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-warning" title="Снять с публикации">
                                                        <i class="fas fa-eye-slash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Вы уверены?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Удалить">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Постов пока нет</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($recent_posts->hasPages())
            <div class="card-footer bg-white border-0">
                {{ $recent_posts->links() }}
            </div>
            @endif
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0"><i class="fas fa-comments"></i> Комментарии на модерации</h5>
            </div>
            <div class="card-body">
                @forelse($pending_comments as $comment)
                    <div class="comment-item mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex align-items-start">
                            <div class="flex-grow-1">
                                <div class="mb-2">
                                    <strong class="text-dark">{{ $comment->author_name }}</strong>
                                    <span class="text-muted mx-2">на</span>
                                    <a href="{{ route('posts.show', $comment->post->slug) }}" target="_blank" class="text-decoration-none">
                                        {{ Str::limit($comment->post->title, 40) }}
                                        <i class="fas fa-external-link-alt fa-xs ms-1"></i>
                                    </a>
                                </div>
                                <p class="text-muted mb-2">{{ Str::limit($comment->content, 150) }}</p>
                                <div class="btn-group btn-group-sm">
                                    <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check"></i> Одобрить
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.comments.reject', $comment) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-times"></i> Отклонить
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3 d-block"></i>
                        <p class="text-muted mb-0">Нет комментариев на модерации</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .comment-item {
        animation: fadeIn 0.4s ease;
    }

    .btn-group-sm .btn {
        padding: 0.375rem 0.75rem;
    }
</style>
@endsection
