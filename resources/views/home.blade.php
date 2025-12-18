@extends('layouts.app')

@section('title', 'Главная - Блог')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h1 class="display-4">Добро пожаловать в блог</h1>
        <p class="lead">Читайте интересные статьи и делитесь своими мыслями</p>
    </div>

    @forelse($posts as $post)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card post-card h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark">
                            {{ $post->title }}
                        </a>
                    </h5>
                    <p class="card-text text-muted small">
                        <i class="fas fa-user"></i> {{ $post->user->name }}
                        <span class="mx-2">|</span>
                        <i class="fas fa-calendar"></i> {{ $post->published_at->format('d.m.Y') }}
                    </p>
                    <p class="card-text">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-sm">
                            Читать далее
                        </a>
                        <span class="text-muted small">
                            <i class="fas fa-comments"></i> {{ $post->approvedComments->count() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Пока нет опубликованных постов
            </div>
        </div>
    @endforelse
</div>

<div class="row">
    <div class="col-12">
        {{ $posts->links() }}
    </div>
</div>
@endsection
