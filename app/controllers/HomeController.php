<?php

declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title' => 'AuraVoices | Voice Over Talent',
            'description' => 'Landing page portfolio AuraVoices, voice over talent untuk iklan, dubbing, narasi, dan brand storytelling.',
            'portfolio' => [
                [
                    'title' => 'Commercial Voice Over',
                    'description' => 'Vokal persuasif untuk iklan digital, radio, dan campaign brand.',
                    'image' => BASE_URL . '/assets/images/portfolio-commercial.svg',
                ],
                [
                    'title' => 'Character Dubbing',
                    'description' => 'Karakter suara ekspresif untuk animasi, edukasi, dan konten kreatif.',
                    'image' => BASE_URL . '/assets/images/portfolio-dubbing.svg',
                ],
                [
                    'title' => 'Company Profile',
                    'description' => 'Narasi hangat dan profesional untuk profil bisnis dan brand story.',
                    'image' => BASE_URL . '/assets/images/portfolio-company.svg',
                ],
            ],
            'testimonials' => [
                [
                    'name' => 'Agency Kreatif Jakarta',
                    'content' => 'Suaranya sangat cocok untuk iklan produk kami. Profesional, cepat, dan hasilnya clean.',
                    'rating' => '★★★★★',
                ],
                [
                    'name' => 'Produser Indie Film',
                    'content' => 'Artikulasi jelas dan mudah mengikuti arahan. Karakter vokalnya langsung hidup.',
                    'rating' => '★★★★★',
                ],
                [
                    'name' => 'Tech Startup Bandung',
                    'content' => 'Company profile kami terasa lebih premium dan meyakinkan setelah memakai narasinya.',
                    'rating' => '★★★★★',
                ],
            ],
        ]);
    }
}

