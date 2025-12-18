@extends('layouts.admin')

@section('title', 'Редактировать пост')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-edit"></i> Редактировать пост</h1>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Назад
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.posts.update', $post) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Название поста *</label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="title"
                               name="title"
                               value="{{ old('title', $post->title) }}"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Содержание *</label>
                        <textarea class="form-control @error('content') is-invalid @enderror"
                                  id="content"
                                  name="content"
                                  rows="15"
                                  required>{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Статус *</label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                    id="status"
                                    name="status"
                                    required>
                                <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Черновик</option>
                                <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Опубликован</option>
                                <option value="scheduled" {{ old('status', $post->status) === 'scheduled' ? 'selected' : '' }}>Запланирован</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3" id="scheduled-date-field" style="display: {{ old('status', $post->status) === 'scheduled' ? 'block' : 'none' }};">
                            <label for="scheduled_at" class="form-label">Дата и время публикации</label>
                            <input type="datetime-local"
                                   class="form-control @error('scheduled_at') is-invalid @enderror"
                                   id="scheduled_at"
                                   name="scheduled_at"
                                   value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}">
                            @error('scheduled_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">Информация</h5>
                <ul class="list-unstyled">
                    <li><strong>Автор:</strong> {{ $post->user->name }}</li>
                    <li><strong>Создан:</strong> {{ $post->created_at->format('d.m.Y H:i') }}</li>
                    <li><strong>Обновлен:</strong> {{ $post->updated_at->format('d.m.Y H:i') }}</li>
                    @if($post->published_at)
                        <li><strong>Опубликован:</strong> {{ $post->published_at->format('d.m.Y H:i') }}</li>
                    @endif
                    <li><strong>URL:</strong> <a href="{{ route('posts.show', $post->slug) }}" target="_blank">{{ route('posts.show', $post->slug) }}</a></li>
                    <li><strong>Комментариев:</strong> {{ $post->comments->count() }} (одобрено: {{ $post->approvedComments->count() }})</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('status').addEventListener('change', function() {
        const scheduledField = document.getElementById('scheduled-date-field');
        if (this.value === 'scheduled') {
            scheduledField.style.display = 'block';
        } else {
            scheduledField.style.display = 'none';
        }
    });
</script>
@endpush
