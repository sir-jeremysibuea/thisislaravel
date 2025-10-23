<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        $characters = $this->getAllCharacters();
        return view('pages.characters.index', compact('characters'));
    }

    public function show($id)
    {
        $characters = $this->getAllCharacters();
        $character = collect($characters)->firstWhere('id', (int)$id);
        
        if (!$character) {
            abort(404, 'Character not found');
        }

        // Get previous and next characters for navigation
        $currentIndex = array_search($character, $characters);
        $previousCharacter = $currentIndex > 0 ? $characters[$currentIndex - 1] : null;
        $nextCharacter = $currentIndex < count($characters) - 1 ? $characters[$currentIndex + 1] : null;

        return view('pages.characters.show', compact('character', 'previousCharacter', 'nextCharacter'));
    }

    private function getAllCharacters()
    {
        return [
            [
                'id' => 1,
                'name' => 'Yuta Okkutsu',
                'japanese_name' => '乙骨 憂太',
                'image' => 'char1.jpg',
                'grade' => 'Special Grade',
                'badge_class' => 'badge-special',
                'affiliation' => 'Tokyo Jujutsu High',
                'status' => 'Active',
                'cursed_technique' => 'Copy / Rika',
                'domain_expansion' => 'Unknown',
                'short_description' => 'A special grade sorcerer with immense cursed energy and the cursed spirit Rika.',
                'background' => 'Yuta Okkutsu is a special grade jujutsu sorcerer and a second-year student at Tokyo Jujutsu High. He was the main protagonist in Jujutsu Kaisen 0. He possesses immense cursed energy and is connected to the special grade cursed spirit Rika Orimoto.',
                'abilities' => [
                    'Immense Cursed Energy Reserve',
                    'Cursed Technique Copy',
                    'Reverse Cursed Technique',
                    'Swordsmanship',
                    'Rika\'s Full Manifestation'
                ],
                'battles' => [
                    'vs. Geto Suguru - Victory',
                    'vs. Multiple Curses - Overwhelming Victory',
                    'vs. Yuji Itadori - Training Match'
                ],
                'energy' => 95,
                'combat' => 90,
                'intelligence' => 85,
                'stats' => [
                    'power' => 95,
                    'speed' => 88,
                    'intelligence' => 85,
                    'overall' => 89
                ]
            ],
            [
                'id' => 2,
                'name' => 'Panda',
                'japanese_name' => 'パンダ',
                'image' => 'char2.jpg',
                'grade' => 'Grade 1',
                'badge_class' => 'badge-sorcerer',
                'affiliation' => 'Tokyo Jujutsu High',
                'status' => 'Active',
                'cursed_technique' => 'Three Core System',
                'domain_expansion' => 'None',
                'short_description' => 'A unique cursed corpse with three cores and distinct personalities.',
                'background' => 'Panda is not an actual panda but a cursed corpse created by Principal Yaga. He has three cores representing different personalities and can transform between modes for combat.',
                'abilities' => [
                    'Three Core System',
                    'Gorilla Mode Transformation',
                    'Trichimera Mode',
                    'Enhanced Physical Strength',
                    'Cursed Energy Reinforcement'
                ],
                'battles' => [
                    'vs. Mechamaru - Victory',
                    'vs. Kashimo - Defeat',
                    'vs. Multiple Curses - Various battles'
                ],
                'energy' => 75,
                'combat' => 80,
                'intelligence' => 70,
                'stats' => [
                    'power' => 80,
                    'speed' => 75,
                    'intelligence' => 70,
                    'overall' => 75
                ]
            ],
            [
                'id' => 3,
                'name' => 'Aoi Todo',
                'japanese_name' => '東堂 葵',
                'image' => 'char3.jpg',
                'grade' => 'Grade 1',
                'badge_class' => 'badge-sorcerer',
                'affiliation' => 'Kyoto Jujutsu High',
                'status' => 'Active',
                'cursed_technique' => 'Boogie Woogie',
                'domain_expansion' => 'None',
                'short_description' => 'A grade 1 sorcerer from Kyoto High with incredible physical prowess.',
                'background' => 'Aoi Todo is a grade 1 jujutsu sorcerer from Kyoto Jujutsu High. Known for his incredible physical strength and unique cursed technique Boogie Woogie. He values friendship and has a unique taste in women.',
                'abilities' => [
                    'Boogie Woogie (Spatial Transposition)',
                    'Superhuman Physical Strength',
                    'Enhanced Speed and Reflexes',
                    'Black Flash User',
                    'Strategic Combat Intelligence'
                ],
                'battles' => [
                    'vs. Mahito - Victory with Yuji',
                    'vs. Hanami - Victory with Yuji',
                    'vs. Yuji Itadori - Sparring Match'
                ],
                'energy' => 85,
                'combat' => 90,
                'intelligence' => 80,
                'stats' => [
                    'power' => 90,
                    'speed' => 85,
                    'intelligence' => 80,
                    'overall' => 85
                ]
            ],
            [
                'id' => 4,
                'name' => 'Mahito',
                'japanese_name' => '真人',
                'image' => 'char4.jpg',
                'grade' => 'Special Grade',
                'badge_class' => 'badge-curse',
                'affiliation' => 'Curses',
                'status' => 'Defeated',
                'cursed_technique' => 'Idle Transfiguration',
                'domain_expansion' => 'Self-Embodiment of Perfection',
                'short_description' => 'A special grade cursed spirit born from human hatred and fear.',
                'background' => 'Mahito is a special grade cursed spirit born from the hatred and fear humans have for each other. He can manipulate souls and transform humans into grotesque creatures using his Idle Transfiguration technique.',
                'abilities' => [
                    'Idle Transfiguration',
                    'Soul Manipulation',
                    'Domain Expansion',
                    'Shape-shifting',
                    'Reverse Cursed Technique'
                ],
                'battles' => [
                    'vs. Yuji Itadori - Multiple battles',
                    'vs. Nanami Kento - Victory',
                    'vs. Nobara Kugisaki - Mutual defeat'
                ],
                'energy' => 90,
                'combat' => 85,
                'intelligence' => 88,
                'stats' => [
                    'power' => 90,
                    'speed' => 85,
                    'intelligence' => 88,
                    'overall' => 88
                ]
            ],
            [
                'id' => 5,
                'name' => 'Maki Zenin',
                'japanese_name' => '禪院 真希',
                'image' => 'char5.jpg',
                'grade' => 'God\'s Touch',
                'badge_class' => 'badge-special',
                'affiliation' => 'Tokyo Jujutsu High',
                'status' => 'Active',
                'cursed_technique' => 'Heavenly Restriction',
                'domain_expansion' => 'None',
                'short_description' => 'A sorcerer with heavenly restriction granting superhuman physical abilities.',
                'background' => 'Maki Zenin comes from the prestigious Zenin family but was ostracized for having little cursed energy. Through heavenly restriction, she gained superhuman physical abilities and became an incredibly powerful combatant.',
                'abilities' => [
                    'Heavenly Restriction',
                    'Superhuman Physical Prowess',
                    'Master Weapon Specialist',
                    'Enhanced Senses',
                    'Cursed Tool Proficiency'
                ],
                'battles' => [
                    'vs. Zenin Clan - Complete victory',
                    'vs. Naoya Zenin - Victory',
                    'vs. Multiple Curses - Various battles'
                ],
                'energy' => 5,
                'combat' => 95,
                'intelligence' => 85,
                'stats' => [
                    'power' => 95,
                    'speed' => 90,
                    'intelligence' => 85,
                    'overall' => 90
                ]
            ],
            [
                'id' => 6,
                'name' => 'Kugisaki Nobara',
                'japanese_name' => '釘崎 野薔薇',
                'image' => 'char6.jpg',
                'grade' => 'Grade 2',
                'badge_class' => 'badge-sorcerer',
                'affiliation' => 'Tokyo Jujutsu High',
                'status' => 'Injured',
                'cursed_technique' => 'Straw Doll Technique',
                'domain_expansion' => 'None',
                'short_description' => 'A confident grade 2 sorcerer with unique resonance techniques.',
                'background' => 'Nobara Kugisaki is a grade 2 jujutsu sorcerer from Tokyo Jujutsu High. She uses a hammer and nails combined with her straw doll technique to attack the souls of her enemies through resonance.',
                'abilities' => [
                    'Straw Doll Technique',
                    'Resonance',
                    'Hairpin Technique',
                    'Cursed Energy Imbued Attacks',
                    'Strategic Combat'
                ],
                'battles' => [
                    'vs. Eso and Kechizu - Victory',
                    'vs. Mahito - Mutual defeat',
                    'vs. Haruta Shigemo - Victory'
                ],
                'energy' => 75,
                'combat' => 80,
                'intelligence' => 78,
                'stats' => [
                    'power' => 75,
                    'speed' => 80,
                    'intelligence' => 78,
                    'overall' => 78
                ]
            ],
            [
                'id' => 7,
                'name' => 'Yuji Itadori',
                'japanese_name' => '虎杖 悠仁',
                'image' => 'char7.jpg',
                'grade' => 'Grade 1',
                'badge_class' => 'badge-sorcerer',
                'affiliation' => 'Tokyo Jujutsu High',
                'status' => 'Active',
                'cursed_technique' => 'Divergent Fist / Sukuna\'s Techniques',
                'domain_expansion' => 'Not Yet Mastered',
                'short_description' => 'The main protagonist and vessel of Sukuna with superhuman abilities.',
                'background' => 'Yuji Itadori was an ordinary high school student with exceptional physical abilities until he swallowed Sukuna\'s finger to protect his friends. He became a jujutsu sorcerer to consume all of Sukuna\'s fingers and help people.',
                'abilities' => [
                    'Superhuman Physical Abilities',
                    'Divergent Fist',
                    'Black Flash',
                    'Sukuna\'s Techniques (when permitted)',
                    'Rapid Learning Ability'
                ],
                'battles' => [
                    'vs. Mahito - Multiple encounters',
                    'vs. Choso - Intense battle',
                    'vs. Jogo - Assisted by Sukuna',
                    'vs. Finger Bearers - Various victories'
                ],
                'energy' => 85,
                'combat' => 90,
                'intelligence' => 75,
                'stats' => [
                    'power' => 90,
                    'speed' => 88,
                    'intelligence' => 75,
                    'overall' => 84
                ]
            ],
            [
                'id' => 8,
                'name' => 'Choso Itadori',
                'japanese_name' => '虎杖 血操',
                'image' => 'char8.jpg',
                'grade' => 'Special Grade',
                'badge_class' => 'badge-special',
                'affiliation' => 'Formerly Curses, Now Independent',
                'status' => 'Active',
                'cursed_technique' => 'Blood Manipulation',
                'domain_expansion' => 'Unknown',
                'short_description' => 'Death Painting Womb and older brother to Yuji Itadori.',
                'background' => 'Choso is a half-human half-cursed spirit known as a Death Painting Womb. He initially sought revenge against Yuji but later recognized him as his younger brother through their blood connection.',
                'abilities' => [
                    'Blood Manipulation',
                    'Supernova',
                    'Flowing Red Scale',
                    'Convergence',
                    'Piercing Blood'
                ],
                'battles' => [
                    'vs. Yuji Itadori - Intense battle',
                    'vs. Kenjaku - Confrontation',
                    'vs. Uraume - Battle'
                ],
                'energy' => 88,
                'combat' => 85,
                'intelligence' => 82,
                'stats' => [
                    'power' => 85,
                    'speed' => 83,
                    'intelligence' => 82,
                    'overall' => 83
                ]
            ],
            [
                'id' => 9,
                'name' => 'Kento Nanami',
                'japanese_name' => '七海 建人',
                'image' => 'char9.jpg',
                'grade' => 'Grade 1',
                'badge_class' => 'badge-sorcerer',
                'affiliation' => 'Tokyo Jujutsu High',
                'status' => 'Deceased',
                'cursed_technique' => 'Ratio Technique',
                'domain_expansion' => 'None',
                'short_description' => 'A rational and skilled grade 1 sorcerer who mentored Yuji.',
                'background' => 'Kento Nanami was a grade 1 jujutsu sorcerer who initially left jujutsu society to work as a salaryman but returned. He served as a mentor to Yuji Itadori and was known for his rational approach to sorcery.',
                'abilities' => [
                    'Ratio Technique',
                    'Collapse',
                    'Black Flash',
                    'Cursed Tool Usage',
                    'Analytical Combat'
                ],
                'battles' => [
                    'vs. Mahito - Multiple encounters',
                    'vs. Haruta Shigemo - Victory',
                    'vs. Dagon - Battle'
                ],
                'energy' => 82,
                'combat' => 85,
                'intelligence' => 90,
                'stats' => [
                    'power' => 82,
                    'speed' => 80,
                    'intelligence' => 90,
                    'overall' => 84
                ]
            ],
            [
                'id' => 10,
                'name' => 'Toji Fushiguro',
                'japanese_name' => '伏黒 甚爾',
                'image' => 'char10.jpg',
                'grade' => 'God\'s Touch',
                'badge_class' => 'badge-special',
                'affiliation' => 'Formerly Zenin Clan, Now Mercenary',
                'status' => 'Deceased',
                'cursed_technique' => 'Heavenly Restriction',
                'domain_expansion' => 'None',
                'short_description' => 'The Sorcerer Killer with zero cursed energy and superhuman abilities.',
                'background' => 'Toji Fushiguro, born Toji Zenin, was a non-sorcerer from the Zenin family who possessed a heavenly restriction that granted him superhuman physical abilities in exchange for no cursed energy. He was known as the Sorcerer Killer.',
                'abilities' => [
                    'Heavenly Restriction',
                    'Superhuman Physical Prowess',
                    'Master Weapon Specialist',
                    'Inventory Curse',
                    'Enhanced Senses and Reflexes'
                ],
                'battles' => [
                    'vs. Satoru Gojo - Victory (initially)',
                    'vs. Dagon - Overwhelming victory',
                    'vs. Multiple Sorcerers - Various'
                ],
                'energy' => 0,
                'combat' => 98,
                'intelligence' => 88,
                'stats' => [
                    'power' => 98,
                    'speed' => 95,
                    'intelligence' => 88,
                    'overall' => 94
                ]
            ],
            [
                'id' => 11,
                'name' => 'Ryomen Sukuna',
                'japanese_name' => '両面宿儺',
                'image' => 'char11.jpg',
                'grade' => 'Curses',
                'badge_class' => 'badge-curse',
                'affiliation' => 'None',
                'status' => 'Sealed in Yuji',
                'cursed_technique' => 'Cleave / Dismantle / Fire Arrow',
                'domain_expansion' => 'Malevolent Shrine',
                'short_description' => 'The King of Curses, the most powerful cursed spirit in history.',
                'background' => 'Sukuna was a human sorcerer in the Heian era who became a cursed spirit after death. He is regarded as the undisputed strongest in history, with immense cursed energy and multiple powerful techniques. Currently sealed within Yuji Itadori.',
                'abilities' => [
                    'Cleave and Dismantle',
                    'Fire Arrow',
                    'Domain Expansion: Malevolent Shrine',
                    'Reverse Cursed Technique',
                    'Immense Cursed Energy Reserve'
                ],
                'battles' => [
                    'vs. Jogo - Overwhelming Victory',
                    'vs. Mahoraga - Victory',
                    'vs. Multiple Sorcerers - Historical battles'
                ],
                'energy' => 100,
                'combat' => 100,
                'intelligence' => 95,
                'stats' => [
                    'power' => 100,
                    'speed' => 95,
                    'intelligence' => 95,
                    'overall' => 97
                ]
            ],
            [
                'id' => 12,
                'name' => 'Geto Suguru',
                'japanese_name' => '夏油 傑',
                'image' => 'char12.jpg',
                'grade' => 'Special Grade',
                'badge_class' => 'badge-special',
                'affiliation' => 'Formerly Tokyo Jujutsu High, Now Curses',
                'status' => 'Deceased',
                'cursed_technique' => 'Cursed Spirit Manipulation',
                'domain_expansion' => 'Unknown',
                'short_description' => 'Former special grade sorcerer who turned against humanity.',
                'background' => 'Suguru Geto was formerly a special grade jujutsu sorcerer and best friend of Satoru Gojo. After a mission that broke his spirit, he turned against non-sorcerers and sought to create a world only for jujutsu sorcerers.',
                'abilities' => [
                    'Cursed Spirit Manipulation',
                    'Uzumaki Technique',
                    'Multiple Cursed Spirits Control',
                    'Strategic Planning',
                    'Cursed Energy Mastery'
                ],
                'battles' => [
                    'vs. Yuta Okkutsu - Defeat',
                    'vs. Satoru Gojo - Defeat',
                    'vs. Jujutsu Society - Various'
                ],
                'energy' => 92,
                'combat' => 88,
                'intelligence' => 90,
                'stats' => [
                    'power' => 92,
                    'speed' => 85,
                    'intelligence' => 90,
                    'overall' => 89
                ]
            ],
            [
                'id' => 13,
                'name' => 'Gojo Satoru',
                'japanese_name' => '五条 悟',
                'image' => 'char13.jpg',
                'grade' => 'Special Grade',
                'badge_class' => 'badge-special',
                'affiliation' => 'Tokyo Jujutsu High',
                'status' => 'Sealed/Inactive',
                'cursed_technique' => 'Limitless / Six Eyes',
                'domain_expansion' => 'Unlimited Void',
                'short_description' => 'The strongest jujutsu sorcerer in the modern era.',
                'background' => 'Satoru Gojo is a special grade jujutsu sorcerer and widely recognized as the strongest in the world. He comes from the Gojo family and possesses both the Limitless cursed technique and the Six Eyes. He is a teacher at Tokyo Jujutsu High.',
                'abilities' => [
                    'Limitless Technique',
                    'Six Eyes',
                    'Infinity',
                    'Cursed Technique Reversal: Red',
                    'Hollow Technique: Purple',
                    'Domain Expansion: Unlimited Void'
                ],
                'battles' => [
                    'vs. Toji Fushiguro - Victory (rematch)',
                    'vs. Jogo - Overwhelming victory',
                    'vs. Hanami - Victory',
                    'vs. Multiple Special Grades - Various victories'
                ],
                'energy' => 100,
                'combat' => 100,
                'intelligence' => 98,
                'stats' => [
                    'power' => 100,
                    'speed' => 100,
                    'intelligence' => 98,
                    'overall' => 99
                ]
            ]
        ];
    }
}