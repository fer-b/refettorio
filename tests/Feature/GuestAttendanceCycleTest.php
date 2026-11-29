<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\GuestCycle;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestAttendanceCycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_completes_90_attendances_and_starts_a_new_cycle_after_pause(): void
    {
        $role = Role::create([
            'nombre' => 'Personal administrativo',
        ]);

        $user = User::forceCreate([
            'name' => 'Usuario de prueba',
            'username' => 'prueba',
            'email' => 'prueba@example.com',
            'password' => 'Password123!',
            'role_id' => $role->id,
            'estado' => 'Activa',
            'debe_cambiar_password' => false,
        ]);

        $guest = Guest::create([
            'guest_code' => 'G-0001',
            'paternal_surname' => 'Prueba',
            'first_names' => 'Invitado',
            'is_active' => true,
        ]);

        $startDate = Carbon::parse('2026-01-01');

        // Registrar 90 asistencias en 90 días distintos.
        for ($day = 0; $day < 90; $day++) {
            Carbon::setTestNow($startDate->copy()->addDays($day));

            $this->actingAs($user)
                ->post(route('guests.attendances.store', $guest))
                ->assertSessionHas('success');
        }

        $cycle = GuestCycle::where('guest_id', $guest->id)
            ->where('cycle_number', 1)
            ->firstOrFail();

        $this->assertSame('in_pause', $cycle->status);
        $this->assertSame(90, $cycle->attendances()->where('status', 'valid')->count());

        // Durante el último día de pausa no debe permitir asistencia.
        Carbon::setTestNow($startDate->copy()->addDays(119));

        $this->post(route('guests.attendances.store', $guest))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('guest_cycles', 1);

        // Al terminar la pausa debe permitir iniciar el segundo ciclo.
        Carbon::setTestNow($startDate->copy()->addDays(120));

        $this->post(route('guests.attendances.store', $guest))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('guest_cycles', [
            'guest_id' => $guest->id,
            'cycle_number' => 2,
            'status' => 'active',
        ]);

        Carbon::setTestNow();
    }

    public function test_cancelling_an_attendance_reactivates_a_completed_cycle(): void
    {
        $role = Role::create([
            'nombre' => 'Personal administrativo',
        ]);

        $user = User::forceCreate([
            'name' => 'Usuario de prueba',
            'username' => 'prueba',
            'email' => 'prueba@example.com',
            'password' => 'Password123!',
            'role_id' => $role->id,
            'estado' => 'Activa',
            'debe_cambiar_password' => false,
        ]);

        $guest = Guest::create([
            'guest_code' => 'G-0001',
            'paternal_surname' => 'Prueba',
            'first_names' => 'Invitado',
            'is_active' => true,
        ]);

        $cycle = GuestCycle::create([
            'guest_id' => $guest->id,
            'cycle_number' => 1,
            'started_at' => '2026-01-01',
            'completed_at' => '2026-03-31',
            'pause_ends_at' => '2026-04-30',
            'status' => 'in_pause',
        ]);

        for ($day = 0; $day < 90; $day++) {
            $cycle->attendances()->create([
                'guest_id' => $guest->id,
                'user_id' => $user->id,
                'attended_at' => Carbon::parse('2026-01-01')->addDays($day),
                'status' => 'valid',
            ]);
        }

        $attendance = $cycle->attendances()->first();

        $this->actingAs($user)
            ->patch(route('guests.attendances.cancel', [$guest, $attendance]))
            ->assertSessionHas('success');

        $this->assertSame('active', $cycle->fresh()->status);
        $this->assertNull($cycle->fresh()->completed_at);
        $this->assertNull($cycle->fresh()->pause_ends_at);
        $this->assertSame(89, $cycle->attendances()->where('status', 'valid')->count());
    }

    public function test_correcting_attendance_to_an_existing_date_is_rejected(): void
    {
        $role = Role::create([
            'nombre' => 'Personal administrativo',
        ]);

        $user = User::forceCreate([
            'name' => 'Usuario de prueba',
            'username' => 'prueba',
            'email' => 'prueba@example.com',
            'password' => 'Password123!',
            'role_id' => $role->id,
            'estado' => 'Activa',
            'debe_cambiar_password' => false,
        ]);

        $guest = Guest::create([
            'guest_code' => 'G-0001',
            'paternal_surname' => 'Prueba',
            'first_names' => 'Invitado',
            'is_active' => true,
        ]);

        $cycle = GuestCycle::create([
            'guest_id' => $guest->id,
            'cycle_number' => 1,
            'started_at' => '2026-01-01',
            'status' => 'active',
        ]);

        $firstAttendance = $cycle->attendances()->create([
            'guest_id' => $guest->id,
            'user_id' => $user->id,
            'attended_at' => '2026-01-01 10:00:00',
            'status' => 'valid',
        ]);

        $secondAttendance = $cycle->attendances()->create([
            'guest_id' => $guest->id,
            'user_id' => $user->id,
            'attended_at' => '2026-01-02 10:00:00',
            'status' => 'valid',
        ]);

        $this->actingAs($user)
            ->patch(route('guests.attendances.update', [$guest, $secondAttendance]), [
                'attended_at' => '2026-01-01 12:00:00',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('guest_attendances', [
            'id' => $firstAttendance->id,
            'status' => 'valid',
            'attended_at' => '2026-01-01 10:00:00',
        ]);

        $this->assertDatabaseHas('guest_attendances', [
            'id' => $secondAttendance->id,
            'status' => 'valid',
            'attended_at' => '2026-01-02 10:00:00',
        ]);
    }
}