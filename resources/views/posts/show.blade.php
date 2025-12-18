@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <article class="mb-5">
            <div class="card post-card">
                <div class="card-body p-4 p-md-5">
                    <h1 class="mb-4 fw-bold" style="font-size: 2.5rem; line-height: 1.2;">
                        {{ $post->title }}
                    </h1>
                    <div class="post-meta mb-4 pb-4 border-bottom">
                        <span class="me-3">
                            <i class="fas fa-user-circle"></i>
                            <strong>{{ $post->user->name }}</strong>
                        </span>
                        <span>
                            <i class="fas fa-calendar-alt"></i>
                            {{ $post->published_at->format('d.m.Y H:i') }}
                        </span>
                    </div>
                    <div class="post-content" style="font-size: 1.1rem; line-height: 1.8; color: #4a5568;">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </div>
        </article>

        <div class="comment-section">
            <h3 class="mb-4">
                <i class="fas fa-comments"></i>
                Комментарии ({{ $post->approvedComments->count() }})
            </h3>

            <div class="card mb-4" style="border: 2px solid #e2e8f0; border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4 fw-bold">
                        <i class="fas fa-pen-fancy me-2"></i>
                        Оставить комментарий
                    </h5>
                    <form action="{{ route('comments.store', $post) }}" method="POST">
                        @csrf
                        @guest
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="author_name" class="form-label fw-semibold">Ваше имя</label>
                                    <input type="text"
                                           name="author_name"
                                           id="author_name"
                                           class="form-control @error('author_name') is-invalid @enderror"
                                           placeholder="Введите ваше имя"
                                           value="{{ old('author_name') }}"
                                           required>
                                    @error('author_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="author_email" class="form-label fw-semibold">Email</label>
                                    <input type="email"
                                           name="author_email"
                                           id="author_email"
                                           class="form-control @error('author_email') is-invalid @enderror"
                                           placeholder="your@email.com"
                                           value="{{ old('author_email') }}"
                                           required>
                                    @error('author_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endguest
                        <div class="mb-3">
                            <label for="content" class="form-label fw-semibold">Ваш комментарий</label>
                            <textarea name="content"
                                      id="content"
                                      class="form-control @error('content') is-invalid @enderror"
                                      rows="5"
                                      placeholder="Поделитесь своими мыслями..."
                                      required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-paper-plane me-2"></i>
                            Отправить комментарий
                        </button>
                        <p class="text-muted mt-3 mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            <small>Комментарий будет опубликован после модерации</small>
                        </p>
                    </form>
                </div>
            </div>

            <div class="comments-list">
                @forelse($post->approvedComments as $comment)
                    <div class="card comment-card mb-3" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-circle me-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $comment->author_name }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $comment->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                            <p class="card-text mb-0" style="line-height: 1.6;">
                                {{ $comment->content }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-comment-slash fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted h5">Комментариев пока нет. Будьте первым!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
    }

    .post-content {
        word-wrap: break-word;
    }

    .comments-list {
        animation: fadeInUp 0.6s ease;
    }
</style>
@endsection
