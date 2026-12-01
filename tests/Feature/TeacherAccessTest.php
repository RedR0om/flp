<?php

use App\Models\ClassroomContribution;
use App\Models\Section;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();

    foreach (Roles::ALL as $role) {
        Role::findOrCreate($role);
    }
});

test('a teacher can open only the overview, classroom contribution, and activity pages', function () {
    $cluster = makeCluster(6);
    $school = makeSchool($cluster, 'Silangan Elem. Sch.');
    $teacher = User::factory()->create([
        'cluster_id' => $cluster->id,
        'school_id' => $school->id,
    ]);
    $teacher->assignRole(Roles::TEACHER);

    $this->actingAs($teacher)->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('TeacherOverview'));

    $this->actingAs($teacher)->get(route('classroom-contributions.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('ClassroomContribution'));

    $this->actingAs($teacher)->get(route('activity.index'))->assertOk();

    $this->actingAs($teacher)->get(route('schools.index'))->assertForbidden();
    $this->actingAs($teacher)->get(route('users.index'))->assertForbidden();
    $this->actingAs($teacher)->get(route('events.index'))->assertForbidden();
});

test('a teacher saves a classroom contribution for an assigned section', function () {
    $cluster = makeCluster(6);
    $school = makeSchool($cluster, 'Silangan Elem. Sch.');
    $other = makeSchool($cluster, 'Other School');
    $section = Section::query()->create(['school_id' => $school->id, 'name' => 'Grade 6 - Rizal']);
    $outside = Section::query()->create(['school_id' => $other->id, 'name' => 'Grade 1']);
    $teacher = User::factory()->create([
        'cluster_id' => $cluster->id,
        'school_id' => $school->id,
    ]);
    $teacher->assignRole(Roles::TEACHER);

    $this->actingAs($teacher)
        ->post(route('classroom-contributions.store'), [
            'section_id' => $outside->id,
            'learners_eligible' => 40,
            'learners_reached' => 32,
            'concern' => 'Learner reach',
        ])
        ->assertForbidden();

    $this->actingAs($teacher)
        ->post(route('classroom-contributions.store'), [
            'section_id' => $section->id,
            'learners_eligible' => 40,
            'learners_reached' => 32,
            'concern' => 'Learning-material follow-up',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->actingAs($teacher)
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('totals.classrooms', 1)
            ->where('totals.eligible', 40)
            ->where('totals.reached', 32)
            ->where('totals.status', 'Pending')
        );

    expect(ClassroomContribution::query()->where('section_id', $section->id)->count())->toBe(1);
});

test('a division administrator assigns a teacher to a school', function () {
    $cluster = makeCluster(6);
    $school = makeSchool($cluster, 'Silangan Elem. Sch.');
    $admin = User::factory()->create();
    $admin->assignRole(Roles::DIVISION_ADMIN);

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Silangan Teacher',
            'email' => 'teacher.silangan@flp.test',
            'role' => Roles::TEACHER,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertSessionHasErrors('school_id');

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Silangan Teacher',
            'email' => 'teacher.silangan@flp.test',
            'role' => Roles::TEACHER,
            'school_id' => $school->id,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $teacher = User::query()->where('email', 'teacher.silangan@flp.test')->first();

    expect($teacher)->not->toBeNull()
        ->and($teacher->hasRole(Roles::TEACHER))->toBeTrue()
        ->and($teacher->school_id)->toBe($school->id)
        ->and($teacher->cluster_id)->toBe($cluster->id);
});

test('another role cannot open the classroom contribution page', function () {
    $admin = User::factory()->create();
    $admin->assignRole(Roles::DIVISION_ADMIN);

    $this->actingAs($admin)->get(route('classroom-contributions.index'))->assertForbidden();
});
