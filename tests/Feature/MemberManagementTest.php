<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_members_index_lists_members_and_formats_missing_fields(): void
    {
        Member::factory()->create([
            'member_code' => 'MEM-0001',
            'first_name' => 'Sok',
            'last_name' => 'Dara',
            'email' => 'dara.sok@student.rupp.edu.kh',
            'phone' => '012 345 678',
            'join_date' => '2026-09-15',
        ]);

        Member::factory()->create([
            'member_code' => 'MEM-0003',
            'first_name' => 'Kim',
            'last_name' => 'Lida',
            'email' => null,
            'phone' => '088 765 432',
            'join_date' => '2026-10-02',
        ]);

        $response = $this->get(route('members.index'));

        $response->assertOk()
            ->assertSee('MEM-0001')
            ->assertSee('Sok Dara')
            ->assertSee('dara.sok@student.rupp.edu.kh')
            ->assertSee('15 Sep 2026')
            ->assertSee('MEM-0003')
            ->assertSee('Kim Lida')
            ->assertSee('02 Oct 2026');
    }

    public function test_members_index_searches_by_name_or_member_code(): void
    {
        Member::factory()->create([
            'member_code' => 'MEM-0001',
            'first_name' => 'Sok',
            'last_name' => 'Dara',
        ]);

        Member::factory()->create([
            'member_code' => 'MEM-0002',
            'first_name' => 'Chan',
            'last_name' => 'Sophea',
        ]);

        $byCode = $this->get(route('members.index', ['search' => 'MEM-0002']));
        $byCode->assertOk()
            ->assertSee('Chan Sophea')
            ->assertDontSee('Sok Dara');

        $byName = $this->get(route('members.index', ['search' => 'Sok Dara']));
        $byName->assertOk()
            ->assertSee('Sok Dara')
            ->assertDontSee('Chan Sophea');
    }

    public function test_store_member_creates_member_and_auto_generates_code(): void
    {
        $response = $this->post(route('members.store'), [
            'first_name' => 'Ly',
            'last_name' => 'Bopha',
            'email' => 'bopha.ly@student.rupp.edu.kh',
            'phone' => '016 554 320',
            'join_date' => '2026-10-21',
        ]);

        $response->assertRedirect(route('members.index'))
            ->assertSessionHas('success', 'Member "Ly Bopha" created');

        $member = Member::query()->where('email', 'bopha.ly@student.rupp.edu.kh')->first();
        $this->assertNotNull($member);
        $this->assertMatchesRegularExpression('/^MEM-\d{4}$/', (string) $member->member_code);
    }

    public function test_home_and_about_pages_render_successfully(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('RUPP Library');
        $this->get(route('about'))->assertOk()->assertSee('About RUPP Library');
    }
}
