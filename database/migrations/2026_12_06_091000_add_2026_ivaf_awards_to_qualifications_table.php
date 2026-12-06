<?php

use App\Models\Qualification;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('qualifications')) {
            return;
        }

        // Update Ph.D. record with official Certificate ID IAMA00344 & conferral date
        Qualification::where('title', 'like', '%Ph.D.%')->update([
            'year' => 'Conferred Sep 03, 2026 • Cert ID: IAMA00344',
            'highlights' => 'Officially conferred Doctor of Philosophy in Astrology (Issued Oct 01, 2026, Cert ID: IAMA00344) with specialized doctoral research in Online Astro Counselling and psychological Vedic synthesis.',
        ]);

        // Add the two latest 2026 IVAF International Astrology Maha Summit Awards
        Qualification::firstOrCreate(
            ['title' => 'Mahakal Jyotish Ratna Award 2026'],
            [
                'institution' => 'International Vedic Astrology Federation (IVAF LLC — USA, India, Australia)',
                'year' => '27th November 2026 • Indore, Madhya Pradesh',
                'highlights' => 'Presented in recognition of valued participation and scholarly contribution at the International Astrology Maha Summit held on 27th November 2026 in Indore.',
                'badge_text' => 'IVAF Award 2026',
                'sort_order' => 2,
            ]
        );

        Qualification::firstOrCreate(
            ['title' => 'Vedic Astrology Excellence Award 2026 (Certificate of Excellence)'],
            [
                'institution' => 'International Vedic Astrology Federation (IVAF — International Astrology Forum)',
                'year' => '27th November 2026 • Indore, Madhya Pradesh',
                'highlights' => 'Official Certificate of Excellence honoring distinction in traditional Vedic astrology, ethical astro-counselling, and participation in the International Astrology Maha Summit.',
                'badge_text' => 'Excellence Award 2026',
                'sort_order' => 3,
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('qualifications')) {
            Qualification::whereIn('title', [
                'Mahakal Jyotish Ratna Award 2026',
                'Vedic Astrology Excellence Award 2026 (Certificate of Excellence)',
            ])->delete();
        }
    }
};
