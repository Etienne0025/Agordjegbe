<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'type', 'title', 'starts_at', 'location', 'link_mode',
        'max_guests', 'rsvp_deadline', 'requires_approval',
        'person1_name', 'person1_photo', 'person2_name', 'person2_photo',
        'story', 'program', 'dress_code',
        'person1_family', 'person2_family', 'ceremonies', 'contacts', 'color_main', 'color_accent', 'card_image', 'template', 'cover_photo', 'age',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'rsvp_deadline' => 'datetime',
            'requires_approval' => 'boolean',
            'ceremonies' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            $event->slug = Str::slug($event->title).'-'.Str::lower(Str::random(8));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    // « au mariage de », « à l'anniversaire de »...
    public function occasion(): string
    {
        return match ($this->type) {
            'mariage' => 'au mariage de',
            'anniversaire' => 'à l’anniversaire de',
            'bapteme' => 'au baptême de',
            'deuil' => 'aux obsèques de',
            default => 'à l’événement',
        };
    }

    public function honorees(): string
    {
        return collect([$this->person1_name, $this->person2_name])->filter()->join(' et ') ?: $this->title;
    }

    public function photos(): array
    {
        return array_values(array_filter([$this->person1_photo, $this->person2_photo]));
    }

    // Toutes les images de l'événement (pour les effacer avec lui)
    public function files(): array
    {
        return array_values(array_filter([...$this->photos(), $this->card_image, $this->cover_photo]));
    }

    public function mainColor(): string
    {
        return $this->color_main ?: '#7f9a76';
    }

    public function accentColor(): string
    {
        return $this->color_accent ?: '#8b1e2d';
    }

    // Texte clair ou foncé selon la couleur choisie, pour rester lisible
    public function inkOn(string $hex): string
    {
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');

        return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 150 ? '#2b2420' : '#fffaf2';
    }

    // Textes et décor propres à chaque type d'événement
    public function theme(): array
    {
        return match ($this->type) {
            'mariage' => ['to' => 'Une invitation spéciale vous est adressée', 'label' => 'MARIAGE DE', 'intro' => 'Avec la bénédiction de leurs familles', 'invite' => 'ont la joie de vous convier à leur mariage', 'save' => 'Save', 'sub' => 'The Date', 'wait' => 'Nous vous attendons', 'seal' => '♥', 'mark' => '♥', 'shape' => 'heart', 'party' => true],
            'anniversaire' => ['to' => 'Surprise ! Vous êtes de la fête', 'label' => 'ANNIVERSAIRE DE', 'intro' => 'Une bougie de plus', 'invite' => 'vous invite à souffler les bougies', 'save' => 'La fête', 'sub' => 'à ne pas manquer', 'wait' => 'On vous attend pour la fête', 'seal' => '★', 'mark' => '●', 'shape' => 'balloon', 'party' => true],
            'bapteme' => ['to' => 'Une douce nouvelle vous est adressée', 'label' => 'BAPTÊME DE', 'intro' => 'Avec une grande joie', 'invite' => 'La famille vous invite à partager ce jour de grâce', 'save' => 'Jour béni', 'sub' => 'à retenir', 'wait' => 'Nous vous attendons avec joie', 'seal' => '✚', 'mark' => '✦', 'shape' => 'dove', 'party' => true],
            'deuil' => ['to' => 'Un faire-part vous est adressé', 'label' => 'EN MÉMOIRE DE', 'intro' => 'C’est avec une profonde tristesse', 'invite' => 'La famille vous convie aux obsèques', 'save' => 'Les dates', 'sub' => 'du recueillement', 'wait' => 'Merci de votre présence à nos côtés', 'seal' => '✦', 'mark' => '●', 'shape' => null, 'party' => false],
            default => ['to' => 'Une invitation vous est adressée', 'label' => 'INVITATION', 'intro' => 'Nous avons le plaisir de vous convier', 'invite' => 'Votre présence nous ferait plaisir', 'save' => 'La date', 'sub' => 'à retenir', 'wait' => 'Nous vous attendons', 'seal' => '✦', 'mark' => '●', 'shape' => null, 'party' => true],
        };
    }
}
