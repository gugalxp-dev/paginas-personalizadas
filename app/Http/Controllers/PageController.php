<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Upload;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function start()
    {
        Log::info('Iniciando o Wizard de Criação de Páginas');
        return view('pages.start');
    }

    public function store(Request $request)
    {
        $page = Page::create([
            'title' => 'Nova Página',
            'user_name' => '',
            'user_email' => '',
            'amount' => 29.90,
            'theme' => 'romantic', // Definir um tema padrão inicial
            'theme_colors' => Page::getDefaultThemeColors('romantic'),
            'theme_font' => Page::getThemeFontAttribute(null, 'romantic'),
            'theme_class' => 'theme-romantic',
            'show_floating_hearts' => true,
            'show_decorative_elements' => true,
            'background_style' => 'gradient',
        ]);

        return redirect()->route('page.step1', $page->uuid);
    }

    public function step1($uuid)
    {
        $page = Page::where('uuid', $uuid)->firstOrFail();
        return view('pages.step1', compact('page'));
    }

    public function updateStep1(Request $request, $uuid)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'custom_text' => 'nullable|string|max:1000',
            'bible_verse' => 'nullable|string|max:500',
            'bible_reference' => 'nullable|string|max:100',
            'custom_sections' => 'nullable|array|max:4',
            'custom_sections.*.title' => 'required_with:custom_sections.*|string|max:100',
            'custom_sections.*.content' => 'required_with:custom_sections.*|string|max:500'
        ]);

        $page = Page::where('uuid', $uuid)->firstOrFail();
        
        // Filtrar seções vazias
        $customSections = collect($request->custom_sections ?? [])
            ->filter(function ($section) {
                return !empty($section['title']) && !empty($section['content']);
            })
            ->values()
            ->toArray();

            $page->update([
                'title' => $request->title,
                'subtitle' => $request->subtitle,
                'description' => $request->description,
                'custom_text' => $request->custom_text,
                'bible_verse' => $request->bible_verse,
                'bible_reference' => $request->bible_reference,
                'show_floating_hearts' => $request->has('show_floating_hearts'),
                'show_decorative_elements' => $request->has('show_decorative_elements'),
                'background_style' => $request->input('background_style', 'gradient'), // Garante que não seja nulo
                'custom_sections' => $customSections
            ]);

        return redirect()->route('page.step2', $uuid);
    }

    public function step2($uuid)
    {
        $page = Page::where('uuid', $uuid)->firstOrFail();
        $themes = [
            'romantic' => 'Romântico',
            'birthday' => 'Aniversário',
            'wedding' => 'Casamento',
            'memorial' => 'Memorial',
            'celebration' => 'Celebração',
            'default' => 'Clássico'
        ];
        return view('pages.step2', compact('page', 'themes'));
    }

    public function updateStep2(Request $request, $uuid)
    {
        $request->validate([
            'theme' => 'required|string'
        ]);

        $page = Page::where('uuid', $uuid)->firstOrFail();
        
        // Definir as cores do tema com base no tema selecionado
        $themeColors = $page->getDefaultThemeColors($request->theme);

        $page->update([
            'theme' => $request->theme,
            'theme_colors' => $themeColors,
            'theme_font' => $page->getThemeFontAttribute(null), // Pega a fonte padrão do tema
            'theme_class' => 'theme-' . $request->theme // Define a classe do tema
        ]);

        return redirect()->route('page.step3', $uuid);
    }

    public function step3($uuid)
    {
        $page = Page::where('uuid', $uuid)->with('images')->firstOrFail();
        return view('pages.step3', compact('page'));
    }

    public function updateStep3(Request $request, $uuid)
    {
        return redirect()->route('page.step4', $uuid);
    }

    public function step4($uuid)
    {
        $page = Page::where('uuid', $uuid)->with('audio')->firstOrFail();
        return view('pages.step4', compact('page'));
    }

    public function updateStep4(Request $request, $uuid)
    {
        $request->validate([
            'music_title' => 'required_with:music_file,music_url|string|max:255',
            'music_artist' => 'nullable|string|max:255',
            'music_url' => 'nullable|url|max:255',
        ]);

        $page = Page::where('uuid', $uuid)->firstOrFail();
        $page->update($request->only(['music_title', 'music_artist', 'music_url']));

        return redirect()->route('page.step5', $uuid);
    }

    public function step5($uuid)
    {
        $page = Page::where('uuid', $uuid)->with(['images', 'audio'])->firstOrFail();
        return view('pages.step5', compact('page'));
    }

    public function step6($uuid)
    {
        $page = Page::where('uuid', $uuid)->firstOrFail();
        return view('pages.step6', compact('page'));
    }

    public function updateStep6(Request $request, $uuid)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'created_by' => 'nullable|string|max:100'
        ]);

        $page = Page::where('uuid', $uuid)->firstOrFail();
        $page->update($request->only(['user_name', 'user_email', 'created_by']));

        return redirect()->route('payment.show', $uuid);
    }

    public function uploadImage(Request $request, $uuid)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $page = Page::where('uuid', $uuid)->firstOrFail();
        $file = $request->file('image');
        
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('pages/' . $page->uuid . '/images', $filename, 'public');

        $upload = Upload::create([
            'page_id' => $page->id,
            'type' => 'image',
            'original_name' => $file->getClientOriginalName(),
            'filename' => $filename,
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'order' => $page->images()->count()
        ]);

        return response()->json([
            'success' => true,
            'upload' => $upload,
            'url' => $upload->getUrl()
        ]);
    }

    public function uploadAudio(Request $request, $uuid)
    {
        $request->validate([
            'audio' => 'required|mimes:mp3,wav,ogg|max:10240'
        ]);

        $page = Page::where('uuid', $uuid)->firstOrFail();
        
        // Remove áudio anterior se existir
        if ($page->audio) {
            Storage::disk('public')->delete($page->audio->path);
            $page->audio->delete();
        }

        $file = $request->file('audio');
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('pages/' . $page->uuid . '/audio', $filename, 'public');

        $upload = Upload::create([
            'page_id' => $page->id,
            'type' => 'audio',
            'original_name' => $file->getClientOriginalName(),
            'filename' => $filename,
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize()
        ]);

        return response()->json([
            'success' => true,
            'upload' => $upload,
            'url' => $upload->getUrl()
        ]);
    }

    public function deleteUpload(Upload $upload)
    {
        Storage::disk('public')->delete($upload->path);
        $upload->delete();

        return response()->json(['success' => true]);
    }
}
