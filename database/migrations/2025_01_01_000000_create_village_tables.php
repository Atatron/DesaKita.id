<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        Schema::create('officials', function (Blueprint $t) {      // struktur aparatur
            $t->id();
            $t->string('name');
            $t->string('position');
            $t->string('photo')->nullable();
            $t->string('phone', 30)->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);                // "Log Aktif"
            $t->timestamp('last_active_at')->nullable();
            $t->timestamps();
        });

        Schema::create('statistics', function (Blueprint $t) {      // infografis
            $t->id();
            $t->string('category', 30);   // wilayah | lahan | penduduk | umur | pendidikan | pekerjaan | fasilitas | desil | prioritas | sdgs
            $t->unsignedSmallInteger('year')->nullable();
            $t->string('label');
            $t->decimal('value', 14, 2)->default(0);
            $t->string('unit', 30)->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('map_points', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('category', 40);
            $t->decimal('lat', 10, 7);
            $t->decimal('lng', 10, 7);
            $t->text('description')->nullable();
            $t->string('status', 15)->default('disetujui');         // menunggu | disetujui | ditolak
            $t->timestamps();
        });

        Schema::create('budgets', function (Blueprint $t) {        // APBDes
            $t->id();
            $t->unsignedSmallInteger('year');
            $t->string('type', 15);                                 // pendapatan | belanja
            $t->string('description');
            $t->string('note')->nullable();
            $t->decimal('planned', 16, 2)->default(0);
            $t->decimal('realized', 16, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('aid_programs', function (Blueprint $t) {   // bansos
            $t->id();
            $t->string('name');
            $t->string('period', 40);
            $t->unsignedInteger('recipients')->default(0);
            $t->decimal('amount_per_recipient', 14, 2)->default(0);
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('news', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('category', 20)->default('berita');          // berita | bencana | pengumuman
            $t->text('excerpt')->nullable();
            $t->longText('body');
            $t->string('image')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        Schema::create('events', function (Blueprint $t) {         // kalender agenda
            $t->id();
            $t->string('title');
            $t->date('event_date');
            $t->string('time', 30)->nullable();
            $t->string('location')->nullable();
            $t->string('contact_person')->nullable();
            $t->string('type', 30)->default('kegiatan');            // kegiatan | posyandu | rapat | gotong-royong
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('emergency_contacts', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone', 30);
            $t->string('note')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('showcases', function (Blueprint $t) {      // galpot: wisata | umkm | supplier | galeri
            $t->id();
            $t->string('type', 20);
            $t->string('name');
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->string('contact', 60)->nullable();
            $t->string('price', 60)->nullable();
            $t->string('producer', 100)->nullable();
            $t->string('availability', 20)->default('tersedia');   // tersedia | pre-order | habis
            $t->string('min_order', 60)->nullable();
            $t->string('address')->nullable();
            $t->string('status', 15)->default('disetujui');
            $t->timestamps();
        });

        Schema::create('crop_infos', function (Blueprint $t) {    // info tanam-panen
            $t->id();
            $t->string('commodity');
            $t->string('planting_period', 60);
            $t->string('harvest_period', 60);
            $t->string('area', 60)->nullable();
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('polls', function (Blueprint $t) {
            $t->id();
            $t->string('question');
            $t->text('description')->nullable();
            $t->text('options');                                    // satu opsi per baris
            $t->boolean('is_open')->default(true);
            $t->timestamps();
        });

        Schema::create('poll_votes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('poll_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('option_index');
            $t->timestamps();
            $t->unique(['poll_id', 'user_id']);
        });

        Schema::create('complaints', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('ticket', 20)->unique();
            $t->string('category', 40);
            $t->string('title');
            $t->text('body');
            $t->string('location')->nullable();
            $t->string('status', 15)->default('diterima');          // diterima | diproses | selesai
            $t->string('assigned_to')->nullable();
            $t->text('progress_note')->nullable();
            $t->timestamps();
        });

        Schema::create('letters', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('ticket', 20)->unique();
            $t->string('type', 60);
            $t->text('purpose');
            // diajukan -> perlu_revisi | diverifikasi -> terbit | dikembalikan
            $t->string('status', 20)->default('diajukan');
            $t->text('note')->nullable();
            $t->string('letter_number', 60)->nullable();
            $t->string('verify_code', 40)->nullable();
            $t->timestamp('issued_at')->nullable();
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {          // basis pengetahuan Si Deka
            $t->id();
            $t->string('question');
            $t->text('answer');
            $t->string('keywords')->nullable();
            $t->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('subject')->nullable();
            $t->text('message');
            $t->boolean('is_read')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_messages','faqs','letters','complaints','poll_votes','polls','crop_infos','showcases','emergency_contacts','events','news','aid_programs','budgets','map_points','statistics','officials','settings'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
