<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Полиморфные отношения</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 100px; resize: vertical; }
        button { background: #2b6cb0; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #e53e3e; font-size: 0.875rem; margin-top: 5px; }
        .success { background: #c6f6d5; color: #22543d; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <!-- Сообщение об успешном добавлении -->
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('polimorph.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="target">Выберите объект для комментирования:</label>
            <select name="target" id="target" class="@error('target') is-invalid @enderror">
                <option value="">-- Выберите статью или видео --</option>
                
                <!-- Группа Статей -->
                <optgroup label="Статьи">
                    @foreach($posts as $post)
                        {{-- В value улетает строка вида post-1, post-2 --}}
                        <option value="post-{{ $post->id }}" {{ old('target') == "post-{$post->id}" ? 'selected' : '' }}>
                            {{ $post->title }}
                        </option>
                    @endforeach
                </optgroup>

                <!-- Группа Видео -->
                <optgroup label="Видео">
                    @foreach($videos as $video)
                        {{-- В value улетает строка вида video-1, video-2 --}}
                        <option value="video-{{ $video->id }}" {{ old('target') == "video-{$video->id}" ? 'selected' : '' }}>
                            {{ $video->title }}
                        </option>
                    @endforeach
                </optgroup>
            </select>
            @error('target')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="body">Текст комментария:</label>
            <textarea name="body" id="body" placeholder="Напишите что-нибудь умное...">{{ old('body') }}</textarea>
            @error('body')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Отправить комментарий</button>
    </form>
</body>
</html>