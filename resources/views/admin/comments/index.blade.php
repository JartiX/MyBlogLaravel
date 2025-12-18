@extends('layouts.admin')

@section('title', 'Управление комментариями')

@section('content')
<div class="mb-4">
    <h1><i class="fas fa-comments"></i> Управление комментариями</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Автор</th>
                        <th>Пост</th>
                        <th>Комментарий</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $comment)
                        <tr>
                            <td>{{ $comment->id }}</td>
                            <td>{{ $comment->author_name }}</td>
                            <td>
                                <a href="{{ route('posts.show', $comment->post->slug) }}" target="_blank">
                                    {{ Str::limit($comment->post->title, 30) }}
                                </a>
                            </td>
                            <td>{{ Str::limit($comment->content, 50) }}</td>
                            <td>
                                @if($comment->status === 'approved')
                                    <span class="badge bg-success">Одобрен</span>
                                @elseif($comment->status === 'pending')
                                    <span class="badge bg-warning">На модерации</span>
                                @else
                                    <span class="badge bg-danger">Отклонен</span>
                                @endif
                            </td>
                            <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    @if($comment->status !== 'approved')
                                        <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success" title="Одобрить">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($comment->status !== 'rejected')
                                        <form action="{{ route('admin.comments.reject', $comment) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-warning" title="Отклонить">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST"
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
                            <td colspan="7" class="text-center text-muted">Комментариев пока нет</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $comments->links() }}
</div>
@endsection
