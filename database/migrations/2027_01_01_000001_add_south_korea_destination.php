<?php

use App\Models\Destination;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Destination::firstOrCreate(['slug' => 'south-korea'], [
            'name' => 'South Korea',
            'summary' => 'Cutting-edge technology, rich culture, and fast-growing academic opportunities.',
            'sort' => 4,
            'is_published' => true,
            'overview' => "Studying in South Korea is a major decision. Our counselors help you compare courses, locations and total costs, and plan your application timeline.\n\n## How we help\n\n- Shortlisting courses that match your background and goals\n- Preparing your application documents\n- Planning your language test\n- Understanding the D-2 student visa process",
            'requirements' => "Requirements differ between institutions and programmes. You will usually need:\n\n- A valid passport\n- Academic certificates and transcripts\n- A Korean or English language test result accepted by your institution\n- Evidence of funds\n- A D-2 student visa, applied for after you receive an offer\n\nRules and fees change often. Always confirm the current requirements with the institution and the official government immigration website.",
        ]);
    }

    public function down(): void
    {
        // The record may have been edited by staff, so it is left in place.
    }
};
