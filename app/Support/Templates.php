<?php

namespace App\Support;

// Pour ajouter un modèle, il suffit d'ajouter une ligne ici.
class Templates
{
    public const BASE = ['classique' => 'Classique', 'jardin' => 'Jardin fleuri', 'royal' => 'Royal', 'moderne' => 'Moderne', 'pagne' => 'Pagne'];

    // nom, fond de page, fond de carte, texte, couleur des décors, police des noms, cadre, fleurs
    public const EXTRA = [
        'romantique' => ['Romantique', 'linear-gradient(160deg,#fde4ea,#fff5f0)', '#fffafb', '#6d2b45', '#d4798f', "'Great Vibes',cursive", '2px solid #e9a8b8', true],
        'aquarelle' => ['Aquarelle', 'radial-gradient(circle at 15% 20%,#cfe3f5,transparent 45%),radial-gradient(circle at 85% 75%,#f6d3e0,transparent 45%),#fbf8f4', '#ffffff', '#3f4a66', '#8c9fc4', "'Great Vibes',cursive", '1px solid #c9d4ea', true],
        'kente' => ['Kente', 'repeating-linear-gradient(90deg,#c8102e 0 22px,#f2a900 22px 44px,#00703c 44px 66px,#111 66px 72px)', '#fff8e7', '#2b1a0a', '#b87400', "'Cinzel',serif", '8px double #00703c', false],
        'bogolan' => ['Bogolan', 'repeating-linear-gradient(45deg,transparent 0 14px,#e9dcc0 14px 17px),repeating-linear-gradient(-45deg,transparent 0 14px,#e9dcc0 14px 17px),#4a2c17', '#f3e8d0', '#3a2313', '#8a5a2b', "'Cinzel',serif", '6px dashed #4a2c17', false],
        'champagne' => ['Champagne', 'radial-gradient(circle at top,#fff6dc,#d9c08a)', '#fffdf6', '#5c4718', '#b8902f', "'Cormorant Garamond',serif", '6px double #b8902f', false],
        'nuit' => ['Nuit étoilée', 'radial-gradient(#fff 1px,transparent 1.5px) 0 0/38px 38px,linear-gradient(#120a2e,#2b1757)', '#1c1240', '#f1ecff', '#cdb6ff', "'Great Vibes',cursive", '1px solid #8f76d6', false],
        'minimal' => ['Épuré', '#ffffff', '#ffffff', '#222222', '#999999', "'Cormorant Garamond',serif", '1px solid #dddddd', false],
        'ocean' => ['Océan', 'linear-gradient(#bfe9ee,#f6efe0)', '#ffffff', '#0e4a5c', '#2a9d9f', "'Montserrat',sans-serif", '3px solid #2a9d9f', false],
        'confettis' => ['Confettis', 'radial-gradient(#ff5d8f 4px,transparent 5px) 0 0/54px 54px,radial-gradient(#ffc300 4px,transparent 5px) 27px 27px/54px 54px,#fff4e6', '#ffffff', '#4b1d6b', '#ff7a00', "'Montserrat',sans-serif", '5px dotted #ff5d8f', false],
        'ballons' => ['Ballons', 'radial-gradient(circle at 15% 20%,#ff8fab 0 60px,transparent 61px),radial-gradient(circle at 85% 35%,#7bdff2 0 75px,transparent 76px),radial-gradient(circle at 25% 80%,#ffd166 0 65px,transparent 66px),#3a1c71', '#fffdf8', '#3a1c71', '#e0568a', "'Great Vibes',cursive", '4px solid #ffd166', false],
        'nuage' => ['Petit nuage', 'radial-gradient(circle at 20% 15%,#fff 0 50px,transparent 51px),radial-gradient(circle at 28% 17%,#fff 0 65px,transparent 66px),radial-gradient(circle at 80% 65%,#fff 0 70px,transparent 71px),#bfe0f5', '#fbfdff', '#2f5d80', '#79aed1', "'Great Vibes',cursive", '2px solid #a9d0ea', false],
        'recueillement' => ['Recueillement', 'linear-gradient(#17181c,#2b2e36)', '#f4f4f2', '#26272b', '#8c8c93', "'Cormorant Garamond',serif", '1px solid #8c8c93', false],
        'lumiere' => ['Lumière', 'radial-gradient(circle at 50% 0,#fff3d6,#8d8578 45%,#34302a)', '#fdfbf6', '#3b352b', '#a8956a', "'Cormorant Garamond',serif", '6px double #a8956a', false],
        'nuit_paix' => ['Nuit de paix', 'radial-gradient(#cfd8ff 1px,transparent 1.5px) 0 0/60px 60px,linear-gradient(#0b1026,#1d2749)', '#151c38', '#e8ebf7', '#9aa6d1', "'Cormorant Garamond',serif", '1px solid #6d7aa8', false],
    ];

    // Les modèles proposés pour chaque type d'événement
    public const FOR = [
        'mariage' => ['classique', 'jardin', 'romantique', 'royal', 'champagne', 'pagne', 'kente', 'moderne'],
        'anniversaire' => ['confettis', 'ballons', 'nuit', 'ocean', 'kente', 'moderne'],
        'bapteme' => ['nuage', 'aquarelle', 'ocean', 'minimal', 'classique'],
        'deuil' => ['recueillement', 'lumiere', 'nuit_paix'],
        'autre' => ['moderne', 'minimal', 'classique', 'royal', 'bogolan'],
    ];

    // Un modèle qui ne convient pas au type est remplacé par le premier de la liste
    public static function resolve(string $type, ?string $template): string
    {
        $list = self::FOR[$type] ?? self::FOR['autre'];

        return in_array($template, $list) ? $template : $list[0];
    }

    public static function keys(): array
    {
        return array_keys(self::BASE + self::EXTRA);
    }
}
