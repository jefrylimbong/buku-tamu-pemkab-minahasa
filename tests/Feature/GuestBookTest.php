<?php

use App\Filament\Resources\Guests\GuestResource;
use App\Models\Guest;
use App\Models\Opd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('super admin can view guests from all OPDs', function () {
    $superAdmin = User::factory()->create([
        'role' => 'super_admin',
    ]);

    $opd1 = Opd::create(['name' => 'Dinas A', 'code' => 'DINA']);
    $opd2 = Opd::create(['name' => 'Dinas B', 'code' => 'DINB']);

    Guest::create([
        'opd_id' => $opd1->id,
        'name' => 'Tamu A',
        'institution' => 'Instansi X',
        'purpose' => 'Kunjungan Kerja',
    ]);

    Guest::create([
        'opd_id' => $opd2->id,
        'name' => 'Tamu B',
        'institution' => 'Instansi Y',
        'purpose' => 'Koordinasi',
    ]);

    $this->actingAs($superAdmin);

    $guestsQuery = GuestResource::getEloquentQuery();

    expect($guestsQuery->count())->toBe(2);
});

test('OPD admin can only view guests from their own OPD', function () {
    $opd1 = Opd::create(['name' => 'Dinas A', 'code' => 'DINA']);
    $opd2 = Opd::create(['name' => 'Dinas B', 'code' => 'DINB']);

    $opdAdmin = User::factory()->create([
        'role' => 'opd_admin',
        'opd_id' => $opd1->id,
    ]);

    Guest::create([
        'opd_id' => $opd1->id,
        'name' => 'Tamu Dinas A',
        'institution' => 'Instansi X',
        'purpose' => 'Kunjungan Kerja',
    ]);

    Guest::create([
        'opd_id' => $opd2->id,
        'name' => 'Tamu Dinas B',
        'institution' => 'Instansi Y',
        'purpose' => 'Koordinasi',
    ]);

    $this->actingAs($opdAdmin);

    $guestsQuery = GuestResource::getEloquentQuery();

    expect($guestsQuery->count())->toBe(1);
    expect($guestsQuery->first()->name)->toBe('Tamu Dinas A');
});
