@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Text-to-Speech Translator</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('tts.store') }}" class="mb-5">
        @csrf
        <div class="mb-3">
            <label for="original_text" class="form-label">Enter English Text</label>
            <textarea name="original_text" id="original_text" class="form-control" rows="3" required>{{ old('original_text') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="target_lang" class="form-label">Target Language</label>
            <select name="target_lang" id="target_lang" class="form-select" required>
                <option value="es">Spanish</option>
                <option value="fr">French</option>
                <option value="de">German</option>
                <option value="zh">Chinese</option>
                <option value="ar">Arabic</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="voice" class="form-label">Voice</label>
            <select name="voice" id="voice" class="form-select">
                <option value="">Default</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label for="pitch" class="form-label">Pitch</label>
                <input type="number" step="0.1" name="pitch" id="pitch" class="form-control" min="0.5" max="2" value="1">
            </div>
            <div class="col">
                <label for="speed" class="form-label">Speed</label>
                <input type="number" step="0.1" name="speed" id="speed" class="form-control" min="0.5" max="2" value="1">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Translate & Generate Speech</button>
    </form>

    <h2>Recent Translations</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Original</th>
                <th>Translated</th>
                <th>Language</th>
                <th>Audio</th>
            </tr>
        </thead>
        <tbody>
        @foreach($history as $item)
            <tr>
                <td>{{ $item->original_text }}</td>
                <td>{{ $item->translated_text }}</td>
                <td>{{ $item->target_lang }}</td>
                <td>
                    @if($item->audio_path)
                        <audio controls src="{{ asset($item->audio_path) }}"></audio>
                        <a href="{{ route('tts.download', ['filename' => basename($item->audio_path)]) }}" class="btn btn-sm btn-outline-secondary ms-2">Download</a>
                    @else
                        N/A
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection