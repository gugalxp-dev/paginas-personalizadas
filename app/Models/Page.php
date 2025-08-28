<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'token',
        'title',
        'subtitle',
        'description',
        'custom_text',
        'bible_verse',
        'bible_reference',
        'theme',
        'theme_colors',
        'theme_font',
        'theme_class',
        'music_title',
        'music_artist',
        'music_file',
        'music_url',
        'created_by',
        'user_name',
        'user_email',
        'status',
        'amount',
        'payment_status',
        'payment_id',
        'paid_at',
        'settings',
        'custom_sections',
        'show_floating_hearts',
        'show_decorative_elements',
        'background_style',
        'gallery_settings'
    ];

    protected $casts = [
        'settings' => 'array',
        'custom_sections' => 'array',
        'theme_colors' => 'array',
        'gallery_settings' => 'array',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
        'show_floating_hearts' => 'boolean',
        'show_decorative_elements' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            if (empty($page->uuid)) {
                $page->uuid = Str::uuid();
            }
            if (empty($page->token)) {
                $page->token = Str::random(32);
            }
        });
    }

    public function uploads()
    {
        return $this->hasMany(Upload::class);
    }

    public function images()
    {
        return $this->hasMany(Upload::class)->where('type', 'image')->orderBy('order');
    }

    public function audio()
    {
        return $this->hasOne(Upload::class)->where('type', 'audio');
    }

    public function isPaid()
    {
        return $this->status === 'paid' || $this->status === 'published';
    }

    public function getPublicUrl()
    {
        return url("/p/{$this->token}");
    }
    /**
     * Get theme colors with defaults
     */
    public function getThemeColorsAttribute($value)
    {
        $colors = json_decode($value, true) ?: [];

        $defaults = $this->getDefaultThemeColors($this->theme);

        return array_merge($defaults, $colors);
    }

    /**
     * Get default colors for theme
     */
    public function getDefaultThemeColors($theme)
    {
        $themes = [
            'romantic' => [
                'primary' => '#ff6b9d',
                'secondary' => '#c44569',
                'accent' => '#f8b500',
                'background' => '#ffeef8',
                'text' => '#2c3e50',
                'card_background' => 'rgba(255, 255, 255, 0.9)'
            ],
            'birthday' => [
                'primary' => '#ffa726',
                'secondary' => '#ff7043',
                'accent' => '#ffeb3b',
                'background' => '#fff3e0',
                'text' => '#2c3e50',
                'card_background' => 'rgba(255, 255, 255, 0.9)'
            ],
            'wedding' => [
                'primary' => '#e8eaf6',
                'secondary' => '#c5cae9',
                'accent' => '#3f51b5',
                'background' => '#f8f9fa',
                'text' => '#2c3e50',
                'card_background' => 'rgba(255, 255, 255, 0.95)'
            ],
            'memorial' => [
                'primary' => '#90a4ae',
                'secondary' => '#607d8b',
                'accent' => '#ffffff',
                'background' => '#eceff1',
                'text' => '#37474f',
                'card_background' => 'rgba(255, 255, 255, 0.9)'
            ],
            'celebration' => [
                'primary' => '#42a5f5',
                'secondary' => '#1e88e5',
                'accent' => '#ffeb3b',
                'background' => '#e3f2fd',
                'text' => '#1565c0',
                'card_background' => 'rgba(255, 255, 255, 0.9)'
            ]
        ];

        return $themes[$theme] ?? $themes['romantic'];
    }

    /**
     * Get theme font with default
     */
    public function getThemeFontAttribute($value)
    {
        $fonts = [
            'romantic' => 'Dancing Script',
            'birthday' => 'Poppins',
            'wedding' => 'Playfair Display',
            'memorial' => 'Poppins',
            'celebration' => 'Poppins'
        ];

        return $value ?: ($fonts[$this->theme] ?? 'Poppins');
    }

    /**
     * Get theme class with default
     */
    public function getThemeClassAttribute($value)
    {
        return $value ?: 'theme-' . ($this->theme ?: 'romantic');
    }
}
