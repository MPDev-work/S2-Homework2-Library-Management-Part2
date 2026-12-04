<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Member::query()->exists()) {
            return;
        }

        $members = [
            ['member_code' => 'MEM-0001', 'first_name' => 'Sok', 'last_name' => 'Dara', 'email' => 'dara.sok@student.rupp.edu.kh', 'phone' => '012 345 678', 'join_date' => '2026-09-15'],
            ['member_code' => 'MEM-0002', 'first_name' => 'Chan', 'last_name' => 'Sophea', 'email' => 'sophea.chan@student.rupp.edu.kh', 'phone' => '097 221 908', 'join_date' => '2026-09-15'],
            ['member_code' => 'MEM-0003', 'first_name' => 'Kim', 'last_name' => 'Lida', 'email' => null, 'phone' => '088 765 432', 'join_date' => '2026-10-02'],
            ['member_code' => 'MEM-0004', 'first_name' => 'Heng', 'last_name' => 'Rithy', 'email' => 'rithy.heng@student.rupp.edu.kh', 'phone' => null, 'join_date' => '2026-10-10'],
            ['member_code' => 'MEM-0005', 'first_name' => 'Ly', 'last_name' => 'Bopha', 'email' => 'bopha.ly@student.rupp.edu.kh', 'phone' => '016 554 320', 'join_date' => '2026-10-21'],
            ['member_code' => 'MEM-0006', 'first_name' => 'Phan', 'last_name' => 'Vanna', 'email' => 'vanna.phan@student.rupp.edu.kh', 'phone' => '011 234 567', 'join_date' => '2026-10-25'],
            ['member_code' => 'MEM-0007', 'first_name' => 'Chhim', 'last_name' => 'Kosal', 'email' => 'kosal.chhim@student.rupp.edu.kh', 'phone' => '092 889 102', 'join_date' => '2026-10-28'],
            ['member_code' => 'MEM-0008', 'first_name' => 'Keo', 'last_name' => 'Maly', 'email' => 'maly.keo@student.rupp.edu.kh', 'phone' => '015 441 789', 'join_date' => '2026-11-01'],
            ['member_code' => 'MEM-0009', 'first_name' => 'Seng', 'last_name' => 'Piseth', 'email' => 'piseth.seng@student.rupp.edu.kh', 'phone' => '077 320 451', 'join_date' => '2026-11-03'],
            ['member_code' => 'MEM-0010', 'first_name' => 'Meas', 'last_name' => 'Nary', 'email' => 'nary.meas@student.rupp.edu.kh', 'phone' => '096 612 340', 'join_date' => '2026-11-05'],
            ['member_code' => 'MEM-0011', 'first_name' => 'Ouk', 'last_name' => 'Rattana', 'email' => 'rattana.ouk@student.rupp.edu.kh', 'phone' => '010 998 112', 'join_date' => '2026-11-08'],
            ['member_code' => 'MEM-0012', 'first_name' => 'Tep', 'last_name' => 'Chanthou', 'email' => null, 'phone' => '089 551 209', 'join_date' => '2026-11-10'],
            ['member_code' => 'MEM-0013', 'first_name' => 'Nhem', 'last_name' => 'Sovann', 'email' => 'sovann.nhem@student.rupp.edu.kh', 'phone' => '017 643 210', 'join_date' => '2026-11-12'],
            ['member_code' => 'MEM-0014', 'first_name' => 'Vong', 'last_name' => 'Rachana', 'email' => 'rachana.vong@student.rupp.edu.kh', 'phone' => '078 901 234', 'join_date' => '2026-11-14'],
            ['member_code' => 'MEM-0015', 'first_name' => 'Khun', 'last_name' => 'Visal', 'email' => 'visal.khun@student.rupp.edu.kh', 'phone' => null, 'join_date' => '2026-11-16'],
            ['member_code' => 'MEM-0016', 'first_name' => 'Pich', 'last_name' => 'Kanha', 'email' => 'kanha.pich@student.rupp.edu.kh', 'phone' => '093 412 876', 'join_date' => '2026-11-18'],
            ['member_code' => 'MEM-0017', 'first_name' => 'Touch', 'last_name' => 'Sothea', 'email' => 'sothea.touch@student.rupp.edu.kh', 'phone' => '012 778 901', 'join_date' => '2026-11-20'],
            ['member_code' => 'MEM-0018', 'first_name' => 'Lim', 'last_name' => 'Chenda', 'email' => 'chenda.lim@student.rupp.edu.kh', 'phone' => '086 334 512', 'join_date' => '2026-11-22'],
            ['member_code' => 'MEM-0019', 'first_name' => 'Sam', 'last_name' => 'Borey', 'email' => 'borey.sam@student.rupp.edu.kh', 'phone' => '099 112 456', 'join_date' => '2026-11-25'],
            ['member_code' => 'MEM-0020', 'first_name' => 'Yim', 'last_name' => 'Sreymom', 'email' => 'sreymom.yim@student.rupp.edu.kh', 'phone' => '081 765 098', 'join_date' => '2026-11-28'],
        ];

        Member::query()->insert($members);
    }
}
