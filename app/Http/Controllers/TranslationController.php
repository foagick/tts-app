<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Translation;
use App\Services\TranslatorServiceInterface;
use App\Services\TtsServiceInterface;

use Illuminate\Support\Facades\Log;

class TranslationController extends Controller
{
    public function index()
    {
        // Show form and history
        $history = Translation::orderByDesc('created_at')->limit(10)->get();
        return view('tts', compact('history'));
    }

    public function store(Request $request, TranslatorServiceInterface $translator, TtsServiceInterface $tts)
    {
        $validated = $request->validate([
            'original_text' => 'required|string',
            'target_lang' => 'required|string',
            'voice' => 'nullable|string',
            'pitch' => 'nullable|numeric',
            'speed' => 'nullable|numeric',
        ]);

        try {
            $translated = $translator->translate($validated['original_text'], $validated['target_lang']);
            $audioPath = $tts->synthesize($translated, $validated['target_lang'], [
                'voice' => $validated['voice'] ?? null,
                'pitch' => $validated['pitch'] ?? null,
                'speed' => $validated['speed'] ?? null,
            ]);

            $translation = Translation::create([
                'original_text' => $validated['original_text'],
                'translated_text' => $translated,
                'source_lang' => 'en',
                'target_lang' => $validated['target_lang'],
                'voice' => $validated['voice'] ?? null,
                'pitch' => $validated['pitch'] ?? null,
                'speed' => $validated['speed'] ?? null,
                'audio_path' => $audioPath,
                'status' => 'done',
            ]);

            return redirect()->route('tts.index')->with('success', 'Translation and audio generated!');
        } catch (\Throwable $e) {
            // Log error and show friendly message
            Log::error('TTS/Translation error: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['tts' => 'Sorry, something went wrong. Please try again later.']);
        }
    }
}