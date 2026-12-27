<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ContactEvent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('demo1234');

        // ---------------------------------------------------------------------
        // Categories — idempotent (keyed by slug). Covers the full spectrum of
        // traditional Moroccan craft sectors.
        // ---------------------------------------------------------------------
        $categories = [
            ['name' => 'Poterie',                          'slug' => 'poterie',              'image_url' => 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Tapis et tissage',                  'slug' => 'tapis-tissage',        'image_url' => 'https://images.unsplash.com/photo-1600166898405-da9535204843?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Maroquinerie',                      'slug' => 'maroquinerie',         'image_url' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Zellige',                           'slug' => 'zellige',              'image_url' => 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Bijouterie',                        'slug' => 'bijoux',               'image_url' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Décoration',                        'slug' => 'decoration',           'image_url' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Menuiserie et sculpture sur bois',  'slug' => 'menuiserie-bois',      'image_url' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Dinanderie et cuivrerie',           'slug' => 'dinanderie-cuivrerie', 'image_url' => 'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Broderie marocaine',                'slug' => 'broderie',             'image_url' => 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Couture traditionnelle',            'slug' => 'couture',              'image_url' => 'https://images.unsplash.com/photo-1594736797933-d0401ba2fe65?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Menuiserie et travail du bois',      'slug' => 'menuiserie-travail-bois', 'image_url' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Menuiserie aluminium',               'slug' => 'menuiserie-aluminium',  'image_url' => 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?auto=format&fit=crop&w=900&q=70'],
            ['name' => 'Ferronnerie et soudure',             'slug' => 'ferronnerie-soudure',   'image_url' => 'https://images.unsplash.com/photo-1523805429322-c8b3e2d2b4a3?auto=format&fit=crop&w=900&q=70'],
        ];

        $cat = [];
        foreach ($categories as $c) {
            $cat[$c['slug']] = Category::updateOrCreate(
                ['slug' => $c['slug']],
                ['name' => $c['name'], 'image_url' => $c['image_url']],
            );
        }

        // ---------------------------------------------------------------------
        // Users — idempotent (keyed by email) so existing accounts are never
        // wiped. New artisans are added; existing ones are left untouched.
        // ---------------------------------------------------------------------
        $artisans = [

            // Client (demo)
            ['role' => 'client', 'full_name' => 'Bouchra Mallouk', 'email' => 'bouchra.mallouk@example.com',
             'phone' => '+212 6 12 34 56 78', 'city' => 'Nador',
             'bio' => "Passionnée d'artisanat marocain et de belles matières.",
             'avatar_url' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=70',
             'is_verified' => true, 'newsletter_opt_in' => true,
             'favorite_categories' => 'Poterie,Tapis et tissage,Bijouterie', 'profile_views' => 0,
             'created_at' => '2026-11-04 10:00:00'],

            // Existing vendors
            ['role' => 'vendeur', 'full_name' => 'Youssef El Amrani', 'email' => 'youssef.atelier@example.com',
             'phone' => '+212 6 55 44 33 22', 'city' => 'Fès',
             'bio' => "Artisan maroquinier de père en fils depuis 1998. Chaque pièce est taillée et cousue main dans notre atelier de Fès.",
             'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1523805429322-c8b3e2d2b4a3?auto=format&fit=crop&w=1600&q=80',
             'workshop_name' => 'Atelier de cuir — Youssef', 'specialty' => 'Maroquinerie artisanale',
             'is_verified' => true, 'newsletter_opt_in' => true, 'profile_views' => 328,
             'created_at' => '2026-08-12 09:30:00'],

            ['role' => 'vendeur', 'full_name' => 'Fatima Zahra', 'email' => 'fatima.poterie@example.com',
             'phone' => '+212 6 11 22 33 44', 'city' => 'Safi',
             'bio' => 'Poterie traditionnelle de Safi, façonnée au tour et peinte à la main.',
             'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1600&q=80',
             'workshop_name' => 'Atelier Nour — Poterie', 'specialty' => 'Poterie artisanale',
             'is_verified' => true, 'profile_views' => 191, 'created_at' => '2026-07-20 14:00:00'],

            ['role' => 'vendeur', 'full_name' => 'Hassan Aït Ali', 'email' => 'hassan.tapis@example.com',
             'phone' => '+212 6 77 88 99 00', 'city' => 'Azilal',
             'bio' => 'Tapis berbères tissés main, laine naturelle et teintures végétales.',
             'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1600166898405-da9535204843?auto=format&fit=crop&w=1600&q=80',
             'workshop_name' => 'Coopérative Azilal — Tapis', 'specialty' => 'Tapis & tissage',
             'is_verified' => true, 'profile_views' => 254, 'created_at' => '2026-06-02 11:15:00'],

            ['role' => 'vendeur', 'full_name' => 'Karim Idrissi', 'email' => 'karim.bijoux@example.com',
             'phone' => '+212 6 33 44 55 66', 'city' => 'Tiznit',
             'bio' => 'Bijouterie en argent massif, filigrane et gravure traditionnelle amazighe.',
             'avatar_url' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?auto=format&fit=crop&w=1600&q=80',
             'workshop_name' => 'Argent & Héritage — Karim', 'specialty' => 'Bijouterie en argent',
             'is_verified' => true, 'profile_views' => 142, 'created_at' => '2026-05-18 16:40:00'],

            ['role' => 'vendeur', 'full_name' => 'Salima Bennani', 'email' => 'salima.zellige@example.com',
             'phone' => '+212 6 99 00 11 22', 'city' => 'Marrakech',
             'bio' => 'Zellige et lanternes ciselées, travail du cuivre et de la céramique.',
             'avatar_url' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?auto=format&fit=crop&w=1600&q=80',
             'workshop_name' => 'Lumière de Médina — Salima', 'specialty' => 'Zellige & lanternes',
             'is_verified' => true, 'profile_views' => 205, 'created_at' => '2026-09-01 08:20:00'],

            ['role' => 'vendeur', 'full_name' => 'Omar Chraibi', 'email' => 'omar.deco@example.com',
             'phone' => '+212 6 44 55 66 77', 'city' => 'Meknès',
             'bio' => 'Objets de décoration en terre cuite et bois sculpté.',
             'avatar_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?auto=format&fit=crop&w=1600&q=80',
             'workshop_name' => 'Terre & Bois — Omar', 'specialty' => 'Décoration & terre cuite',
             'is_verified' => false, 'profile_views' => 88, 'created_at' => '2026-10-10 13:05:00'],

            // New artisans — expanded categories & craft cities
            ['role' => 'vendeur', 'full_name' => 'Ahmed Bennis', 'email' => 'ahmed.bois@example.com',
             'phone' => '+212 6 20 30 40 50', 'city' => 'Fès',
             'bio' => "Maître ébéniste, je sculpte le cèdre et l'arganier depuis 2005. Chaque pièce raconte une histoire de la médina de Fès.",
             'avatar_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#7A4A2B',
             'workshop_name' => 'Dar Nqach — Ahmed', 'specialty' => 'Menuiserie & sculpture sur bois',
             'is_verified' => true, 'newsletter_opt_in' => true, 'profile_views' => 176,
             'created_at' => '2026-04-14 10:10:00'],

            ['role' => 'vendeur', 'full_name' => 'Rachid Berrada', 'email' => 'rachid.cuivre@example.com',
             'phone' => '+212 6 71 82 93 04', 'city' => 'Salé',
             'bio' => 'Dinanderie et cuivrerie artisanale. Plateaux, théières et objets martelés main dans notre atelier de Salé.',
             'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#B87333',
             'workshop_name' => 'Cuivrerie Berrada', 'specialty' => 'Dinanderie & cuivrerie',
             'is_verified' => true, 'newsletter_opt_in' => true, 'profile_views' => 149,
             'created_at' => '2026-03-22 11:45:00'],

            ['role' => 'vendeur', 'full_name' => 'Khadija Tounsi', 'email' => 'khadija.broderie@example.com',
             'phone' => '+212 6 12 23 34 45', 'city' => 'Tétouan',
             'bio' => "Brodeuse depuis 1994, perpétuant la tradition de la broderie de Tétouan. Fils de soie et coton, motifs floraux et amazighs.",
             'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#9C2A5B',
             'workshop_name' => 'Broderie Tétouan — Khadija', 'specialty' => 'Broderie marocaine',
             'is_verified' => true, 'profile_views' => 233, 'created_at' => '2026-02-08 09:00:00'],

            ['role' => 'vendeur', 'full_name' => 'Amina Rahmani', 'email' => 'amina.couture@example.com',
             'phone' => '+212 6 34 45 56 67', 'city' => 'Essaouira',
             'bio' => 'Couture traditionnelle et caftans brodés main. Un savoir-faire transmis de mère en fille à Essaouira.',
             'avatar_url' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1594736797933-d0401ba2fe65?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#2A6F97',
             'workshop_name' => 'Atelier Amina — Couture', 'specialty' => 'Couture traditionnelle',
             'is_verified' => true, 'newsletter_opt_in' => true, 'profile_views' => 118,
             'created_at' => '2026-05-30 15:20:00'],

            ['role' => 'vendeur', 'full_name' => 'Brahim Oukrim', 'email' => 'brahim.taroudant@example.com',
             'phone' => '+212 6 45 56 67 78', 'city' => 'Taroudant',
             'bio' => 'Costumes et djellabas traditionnels du Souss, tissés et cousus main à Taroudant.',
             'avatar_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1594736797933-d0401ba2fe65?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#C1121F',
             'workshop_name' => 'Costumes de Taroudant', 'specialty' => 'Couture traditionnelle',
             'is_verified' => false, 'profile_views' => 64, 'created_at' => '2026-06-18 12:30:00'],

            ['role' => 'vendeur', 'full_name' => 'Mohammed Tazi', 'email' => 'mohammed.sculpture@example.com',
             'phone' => '+212 6 56 67 78 89', 'city' => 'Taroudant',
             'bio' => "Sculpteur sur bois d'arganier et de thuya. Objets uniques, huilés et polis main.",
             'avatar_url' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#5C3A21',
             'workshop_name' => 'Bois & Argan — Mohammed', 'specialty' => 'Sculpture sur bois',
             'is_verified' => true, 'profile_views' => 97, 'created_at' => '2026-01-25 16:10:00'],

            // New trades — woodworking, aluminium, ironwork
            ['role' => 'vendeur', 'full_name' => 'Younes Alaoui', 'email' => 'younes.bois@example.com',
             'phone' => '+212 6 90 12 34 56', 'city' => 'Casablanca',
             'bio' => "Menuisier à Casablanca depuis 2001, spécialisé dans le mobilier sur mesure et le bois de cèdre sculpté. Atelier familial transmis sur trois générations.",
             'avatar_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#8B5A2B',
             'workshop_name' => 'Menuiserie Alaoui', 'specialty' => 'Menuiserie et travail du bois',
             'is_verified' => true, 'newsletter_opt_in' => true, 'profile_views' => 264,
             'created_at' => '2026-02-14 09:20:00'],

            ['role' => 'vendeur', 'full_name' => 'Hamid Bousetta', 'email' => 'hamid.aluminium@example.com',
             'phone' => '+212 6 91 23 45 67', 'city' => 'Tanger',
             'bio' => "Fabricant de menuiseries en aluminium à Tanger. Fenêtres double vitrage, portes et façades vitrées posées avec soin depuis 2010.",
             'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#4A6FA5',
             'workshop_name' => 'Alu Bousetta', 'specialty' => 'Menuiserie aluminium',
             'is_verified' => true, 'newsletter_opt_in' => true, 'profile_views' => 178,
             'created_at' => '2026-03-05 14:40:00'],

            ['role' => 'vendeur', 'full_name' => 'Saïd Lahlou', 'email' => 'said.ferronnerie@example.com',
             'phone' => '+212 6 92 34 56 78', 'city' => 'Marrakech',
             'bio' => "Ferronnier et soudeur à Marrakech. Portail en fer forgé, grilles de protection et garde-corps alliant sécurité et esthétique artisanale.",
             'avatar_url' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=300&q=70',
             'banner_url' => 'https://images.unsplash.com/photo-1523805429322-c8b3e2d2b4a3?auto=format&fit=crop&w=1600&q=80',
             'theme_color' => '#2F3437',
             'workshop_name' => 'Fer & Soudure Lahlou', 'specialty' => 'Ferronnerie et soudure',
             'is_verified' => true, 'profile_views' => 203,
             'created_at' => '2026-04-18 11:05:00'],
        ];

        $users = [];
        foreach ($artisans as $a) {
            $created = $a['created_at'] ?? null;
            unset($a['created_at']);
            $a['password'] = $password;

            $user = User::firstOrCreate(
                ['email' => $a['email']],
                $a,
            );

            if ($user->wasRecentlyCreated && $created) {
                $user->created_at = $created;
                $user->save();
            }

            $users[$a['email']] = $user;
        }

        $bouchra = $users['bouchra.mallouk@example.com'];
        $youssef = $users['youssef.atelier@example.com'];

        // ---------------------------------------------------------------------
        // Products — idempotent (keyed by artisan + title). A representative
        // catalogue across every craft category.
        // ---------------------------------------------------------------------
        $products = [
            // Existing (kept for continuity)
            ['artisan' => 'youssef.atelier@example.com', 'cat' => 'maroquinerie', 'title' => 'Sac en cuir naturel', 'price' => 650, 'city' => 'Fès', 'img' => 'photo-1548036328-c9fa89d128fa', 'desc' => 'Sac en cuir de chèvre tanné végétal, cousu main à Fès. Bandoulière réglable, doublure coton tissé et finitions laiton.', 'views' => 412, 'date' => '2026-10-12 10:00:00'],
            ['artisan' => 'salima.zellige@example.com', 'cat' => 'decoration', 'title' => 'Lanterne ciselée', 'price' => 420, 'city' => 'Marrakech', 'img' => 'photo-1616486338812-3dadae4b4ace', 'desc' => 'Lanterne en cuivre ciselé et verre coloré, ajourée à la main. Diffuse une lumière chaude.', 'views' => 356, 'date' => '2026-09-28 10:00:00'],
            ['artisan' => 'youssef.atelier@example.com', 'cat' => 'maroquinerie', 'title' => 'Babouches artisanales', 'price' => 280, 'city' => 'Fès', 'img' => 'photo-1543163521-1bf539c55dd2', 'desc' => 'Babouches en cuir souple, cousues main. Semelle en cuir naturel, coloris safran.', 'views' => 288, 'date' => '2026-09-15 10:00:00'],
            ['artisan' => 'fatima.poterie@example.com', 'cat' => 'poterie', 'title' => 'Tajine peint à la main', 'price' => 180, 'city' => 'Safi', 'img' => 'photo-1547592180-85f173990554', 'desc' => 'Tajine en terre cuite de Safi, peint à la main de motifs géométriques. Compatible tous feux doux.', 'views' => 501, 'date' => '2026-10-30 10:00:00'],
            ['artisan' => 'hassan.tapis@example.com', 'cat' => 'tapis-tissage', 'title' => 'Tapis Azilal', 'price' => 890, 'city' => 'Azilal', 'img' => 'photo-1600166898405-da9535204843', 'desc' => "Tapis berbère noué main en laine vierge, motifs abstraits colorés. Teintures végétales. 2m x 1,5m.", 'views' => 623, 'date' => '2026-11-02 10:00:00'],
            ['artisan' => 'karim.bijoux@example.com', 'cat' => 'bijoux', 'title' => 'Parure en argent', 'price' => 350, 'city' => 'Tiznit', 'img' => 'photo-1611652022419-a9419f74343d', 'desc' => "Parure en argent massif 925, collier et boucles d'oreilles gravés de motifs amazighs.", 'views' => 377, 'date' => '2026-10-05 10:00:00'],
            ['artisan' => 'salima.zellige@example.com', 'cat' => 'zellige', 'title' => 'Zellige décoratif', 'price' => 320, 'city' => 'Fès', 'img' => 'photo-1512632578888-169bbbc64f33', 'desc' => 'Panneau de zellige artisanal, émaillé et découpé à la main. Teintes bleu Majorelle et blanc.', 'views' => 244, 'date' => '2026-09-20 10:00:00'],
            ['artisan' => 'fatima.poterie@example.com', 'cat' => 'poterie', 'title' => 'Vase en terre cuite', 'price' => 240, 'city' => 'Safi', 'img' => 'photo-1578749556568-bc2c40e68b61', 'desc' => 'Vase tourné main en terre cuite naturelle, non émaillé, finition brute.', 'views' => 198, 'date' => '2026-08-25 10:00:00'],

            // Menuiserie et sculpture sur bois
            ['artisan' => 'ahmed.bois@example.com', 'cat' => 'menuiserie-bois', 'title' => 'Boîte sculptée en cèdre', 'price' => 320, 'city' => 'Fès', 'img' => 'photo-1533090161767-e6ffed986c88', 'desc' => 'Boîte en bois de cèdre sculptée main, motifs géométriques et couvercle marqueté. Intérieur doublé de velours.', 'views' => 210, 'date' => '2026-10-18 10:00:00'],
            ['artisan' => 'mohammed.sculpture@example.com', 'cat' => 'menuiserie-bois', 'title' => 'Plateau sculpté en arganier', 'price' => 450, 'city' => 'Taroudant', 'img' => 'photo-1600585154340-be6161a56a0c', 'desc' => "Plateau en bois d'arganier massif, sculpté et huilé main. Pièce unique aux veines naturelles.", 'views' => 132, 'date' => '2026-09-30 10:00:00'],

            // Dinanderie et cuivrerie
            ['artisan' => 'rachid.cuivre@example.com', 'cat' => 'dinanderie-cuivrerie', 'title' => 'Plateau ciselé en cuivre', 'price' => 540, 'city' => 'Salé', 'img' => 'photo-1544441893-675973e31985', 'desc' => 'Plateau en cuivre martelé et ciselé main, finition dorée à la feuille. Motifs floraux traditionnels.', 'views' => 188, 'date' => '2026-10-22 10:00:00'],
            ['artisan' => 'rachid.cuivre@example.com', 'cat' => 'dinanderie-cuivrerie', 'title' => 'Théière en cuivre', 'price' => 380, 'city' => 'Salé', 'img' => 'photo-1610701596007-11502861dcfa', 'desc' => 'Théière traditionnelle en cuivre poli, gravée de motifs floraux et ciselée à la main.', 'views' => 156, 'date' => '2026-08-14 10:00:00'],

            // Broderie marocaine
            ['artisan' => 'khadija.broderie@example.com', 'cat' => 'broderie', 'title' => 'Nappe brodée main', 'price' => 620, 'city' => 'Tétouan', 'img' => 'photo-1558769132-cb1aea458c5e', 'desc' => 'Nappe en lin brodée main de fils de soie, motifs floraux typiques de la broderie de Tétouan.', 'views' => 274, 'date' => '2026-11-05 10:00:00'],
            ['artisan' => 'khadija.broderie@example.com', 'cat' => 'broderie', 'title' => 'Coussin brodé', 'price' => 190, 'city' => 'Tétouan', 'img' => 'photo-1616486338812-3dadae4b4ace', 'desc' => 'Coussin en coton brodé main, motifs géométriques amazighs colorés.', 'views' => 143, 'date' => '2026-09-12 10:00:00'],

            // Couture traditionnelle
            ['artisan' => 'amina.couture@example.com', 'cat' => 'couture', 'title' => 'Caftan traditionnel brodé', 'price' => 1250, 'city' => 'Essaouira', 'img' => 'photo-1594736797933-d0401ba2fe65', 'desc' => 'Caftan en soie brodé main, ceinture mdamma et finitions dorées. Coupe traditionnelle ajustée.', 'views' => 389, 'date' => '2026-10-28 10:00:00'],
            ['artisan' => 'brahim.taroudant@example.com', 'cat' => 'couture', 'title' => 'Djellaba en laine', 'price' => 480, 'city' => 'Taroudant', 'img' => 'photo-1594736797933-d0401ba2fe65', 'desc' => 'Djellaba en laine mérinos tissée et cousue main, capuche brodée de motifs du Souss.', 'views' => 121, 'date' => '2026-07-19 10:00:00'],

            // Extra pieces for the original categories
            ['artisan' => 'youssef.atelier@example.com', 'cat' => 'maroquinerie', 'title' => 'Ceinture en cuir tressé', 'price' => 160, 'city' => 'Fès', 'img' => 'photo-1548036328-c9fa89d128fa', 'desc' => 'Ceinture en cuir tressé main, boucle en laiton massif. Fabrication artisanale à Fès.', 'views' => 95, 'date' => '2026-08-30 10:00:00'],
            ['artisan' => 'fatima.poterie@example.com', 'cat' => 'poterie', 'title' => 'Service à thé en terre cuite', 'price' => 300, 'city' => 'Safi', 'img' => 'photo-1547592180-85f173990554', 'desc' => 'Service à thé complet en terre cuite de Safi, peint main. Théière et six verres.', 'views' => 167, 'date' => '2026-09-08 10:00:00'],
            ['artisan' => 'hassan.tapis@example.com', 'cat' => 'tapis-tissage', 'title' => 'Plaid tissé berbère', 'price' => 260, 'city' => 'Azilal', 'img' => 'photo-1600166898405-da9535204843', 'desc' => 'Plaid tissé main en laine naturelle, rayures colorées et franges nouées.', 'views' => 142, 'date' => '2026-10-01 10:00:00'],
            ['artisan' => 'salima.zellige@example.com', 'cat' => 'zellige', 'title' => 'Miroir en zellige', 'price' => 410, 'city' => 'Marrakech', 'img' => 'photo-1512632578888-169bbbc64f33', 'desc' => 'Miroir encadré de zellige artisanal émaillé main, teintes bleu et vert.', 'views' => 128, 'date' => '2026-09-25 10:00:00'],
            ['artisan' => 'karim.bijoux@example.com', 'cat' => 'bijoux', 'title' => 'Bague en argent gravée', 'price' => 240, 'city' => 'Tiznit', 'img' => 'photo-1611652022419-a9419f74343d', 'desc' => 'Bague en argent massif 925, gravée main de symboles amazighs. Taille ajustable.', 'views' => 176, 'date' => '2026-10-10 10:00:00'],
            ['artisan' => 'omar.deco@example.com', 'cat' => 'decoration', 'title' => 'Vase décoratif en terre cuite', 'price' => 220, 'city' => 'Meknès', 'img' => 'photo-1578749556568-bc2c40e68b61', 'desc' => 'Vase décoratif en terre cuite brute, forme organique sculptée main.', 'views' => 84, 'date' => '2026-08-20 10:00:00'],

            // Menuiserie et travail du bois
            ['artisan' => 'younes.bois@example.com', 'cat' => 'menuiserie-travail-bois', 'title' => 'Table de salon marocain en bois de cèdre sculpté', 'price' => 1800, 'city' => 'Casablanca', 'img' => 'photo-1533090161767-e6ffed986c88', 'desc' => "Table de salon basse en bois de cèdre massif, plateau sculpté main de motifs marocains. Finition huilée naturelle. 120 x 70 cm.", 'views' => 312, 'date' => '2026-10-15 10:00:00'],
            ['artisan' => 'younes.bois@example.com', 'cat' => 'menuiserie-travail-bois', 'title' => "Porte d'entrée traditionnelle en bois sculpté", 'price' => 2400, 'city' => 'Casablanca', 'img' => 'photo-1600585154340-be6161a56a0c', 'desc' => "Porte d'entrée en bois de cèdre sculpté main, motifs géométriques et ferrures artisanales. Sur mesure.", 'views' => 276, 'date' => '2026-09-22 10:00:00'],
            ['artisan' => 'younes.bois@example.com', 'cat' => 'menuiserie-travail-bois', 'title' => 'Placard / Meuble de rangement en bois sur mesure', 'price' => 3200, 'city' => 'Casablanca', 'img' => 'photo-1594736797933-d0401ba2fe65', 'desc' => 'Placard en bois massif fabriqué sur mesure, portes sculptées et tiroirs coulissants. Installation incluse.', 'views' => 198, 'date' => '2026-08-30 10:00:00'],
            ['artisan' => 'younes.bois@example.com', 'cat' => 'menuiserie-travail-bois', 'title' => 'Coffret artisanal en bois de thuya', 'price' => 260, 'city' => 'Casablanca', 'img' => 'photo-1616486338812-3dadae4b4ace', 'desc' => 'Coffret à bijoux en bois de thuya parfumé, sculpté et marqueté main. Intérieur velours.', 'views' => 154, 'date' => '2026-07-25 10:00:00'],

            // Menuiserie aluminium
            ['artisan' => 'hamid.aluminium@example.com', 'cat' => 'menuiserie-aluminium', 'title' => 'Fenêtre en aluminium double vitrage', 'price' => 950, 'city' => 'Tanger', 'img' => 'photo-1512632578888-169bbbc64f33', 'desc' => 'Fenêtre en aluminium à double vitrage, isolation phonique et thermique. Pose soignée et garantie.', 'views' => 287, 'date' => '2026-10-20 10:00:00'],
            ['artisan' => 'hamid.aluminium@example.com', 'cat' => 'menuiserie-aluminium', 'title' => 'Porte en aluminium moderne pour cuisine ou salle de bain', 'price' => 1400, 'city' => 'Tanger', 'img' => 'photo-1616486338812-3dadae4b4ace', 'desc' => "Porte en aluminium résistante à l'humidité, finition laquée moderne. Idéale cuisine et salle de bain.", 'views' => 231, 'date' => '2026-09-18 10:00:00'],
            ['artisan' => 'hamid.aluminium@example.com', 'cat' => 'menuiserie-aluminium', 'title' => 'Séparation / Façade vitrée en aluminium', 'price' => 2100, 'city' => 'Tanger', 'img' => 'photo-1600585154340-be6161a56a0c', 'desc' => 'Façade vitrée et cloison en aluminium pour magasins et maisons. Verre sécurit, montage rapide.', 'views' => 176, 'date' => '2026-08-12 10:00:00'],
            ['artisan' => 'hamid.aluminium@example.com', 'cat' => 'menuiserie-aluminium', 'title' => 'Placard de cuisine en aluminium', 'price' => 1750, 'city' => 'Tanger', 'img' => 'photo-1578749556568-bc2c40e68b61', 'desc' => 'Placard de cuisine en aluminium résistant à la rouille et à l’humidité, sur mesure et facile à entretenir.', 'views' => 142, 'date' => '2026-07-30 10:00:00'],

            // Ferronnerie et soudure
            ['artisan' => 'said.ferronnerie@example.com', 'cat' => 'ferronnerie-soudure', 'title' => "Portail / Porte d'entrée en fer forgé sécurisée", 'price' => 3800, 'city' => 'Marrakech', 'img' => 'photo-1523805429322-c8b3e2d2b4a3', 'desc' => "Portail en fer forgé main, motifs décoratifs et structure renforcée. Peinture antirouille et pose incluses.", 'views' => 341, 'date' => '2026-11-01 10:00:00'],
            ['artisan' => 'said.ferronnerie@example.com', 'cat' => 'ferronnerie-soudure', 'title' => 'Grille de protection de fenêtre en fer forgé', 'price' => 650, 'city' => 'Marrakech', 'img' => 'photo-1512632578888-169bbbc64f33', 'desc' => 'Grille de fenêtre en fer forgé soudé main, barreaudage décoratif et fixations robustes.', 'views' => 218, 'date' => '2026-09-28 10:00:00'],
            ['artisan' => 'said.ferronnerie@example.com', 'cat' => 'ferronnerie-soudure', 'title' => "Garde-corps / Rampe d'escalier en fer forgé", 'price' => 1600, 'city' => 'Marrakech', 'img' => 'photo-1533090161767-e6ffed986c88', 'desc' => "Garde-corps et rampe d'escalier en fer forgé, style moderne ou traditionnel, fabrication sur mesure.", 'views' => 189, 'date' => '2026-08-22 10:00:00'],
            ['artisan' => 'said.ferronnerie@example.com', 'cat' => 'ferronnerie-soudure', 'title' => 'Étagère / Table industrielle en métal soudé', 'price' => 1200, 'city' => 'Marrakech', 'img' => 'photo-1548036328-c9fa89d128fa', 'desc' => 'Étagère et table au style industriel en métal soudé et plateau bois. Robuste et design.', 'views' => 167, 'date' => '2026-07-15 10:00:00'],
        ];

        $created = [];
        foreach ($products as $p) {
            $artisan = $users[$p['artisan']];

            $product = Product::firstOrCreate(
                ['artisan_id' => $artisan->id, 'title' => $p['title']],
                [
                    'category_id' => $cat[$p['cat']]->id,
                    'description' => $p['desc'],
                    'price_mad' => $p['price'],
                    'city' => $p['city'],
                    'image_url' => 'https://images.unsplash.com/' . $p['img'] . '?auto=format&fit=crop&w=900&q=70',
                    'status' => 'publié',
                    'views_count' => $p['views'],
                ],
            );

            if ($product->wasRecentlyCreated) {
                $product->created_at = $p['date'];
                $product->save();
            }

            $created[] = $product;
        }

        // ---------------------------------------------------------------------
        // Contact events — idempotent demo activity.
        // ---------------------------------------------------------------------
        ContactEvent::firstOrCreate(
            ['product_id' => $created[0]->id, 'client_id' => $bouchra->id, 'contact_type' => 'whatsapp', 'created_at' => '2026-11-20 12:00:00'],
            ['artisan_id' => $youssef->id],
        );
        ContactEvent::firstOrCreate(
            ['product_id' => $created[0]->id, 'client_id' => $bouchra->id, 'contact_type' => 'telephone', 'created_at' => '2026-11-22 09:00:00'],
            ['artisan_id' => $youssef->id],
        );
        ContactEvent::firstOrCreate(
            ['product_id' => $created[2]->id, 'client_id' => null, 'contact_type' => 'email', 'created_at' => '2026-11-25 15:30:00'],
            ['artisan_id' => $youssef->id],
        );
    }
}