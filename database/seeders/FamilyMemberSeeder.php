<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FamilyMember;
use Carbon\Carbon;

class FamilyMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // erase all
        DB::table('family_members')->truncate();

        $familyMembers = [
            [
                'id' => 1,
                'name' => '金子 裕昌',
                'last_name' => '金子',
                'first_name' => '裕昌',
                'last_name_kana' => 'カネコ',
                'first_name_kana' => 'ヒロマサ',
                'birth_date' => Carbon::create(1980, 1, 1),
                'gender' => '男性',
                'blood_type' => 'B',
                'rh_factor' => '+',
                'height' => 177.5,
                'weight' => 70,
                'bmi' => 20.22,
                'temperature' => 36.5,
                'next_hospital_visit' => Carbon::now()->addMonths(3),
                'current_medication' => 'ワセリン',
                'past_medication' => '花粉症の薬',
                'current_condition' => '良好',
                'preventive_care_record' => '年1回の健康診断',
                'icon' => 'default_icon.png',
            ],
            [
                'name' => '山田 太郎',
                'last_name' => '山田',
                'first_name' => '太郎',
                'last_name_kana' => 'ヤマダ',
                'first_name_kana' => 'タロウ',
                'birth_date' => Carbon::create(1980, 1, 1),
                'gender' => '男性',
                'blood_type' => 'A',
                'rh_factor' => '+',
                'height' => 170,
                'weight' => 70,
                'bmi' => 24.22,
                'temperature' => 36.5,
                'next_hospital_visit' => Carbon::now()->addMonths(3),
                'current_medication' => '風邪薬',
                'past_medication' => 'アレルギー薬',
                'current_condition' => '良好',
                'preventive_care_record' => '年1回の健康診断',
                'icon' => 'default_icon.png',
            ],
            [
                'name' => '山田 花子',
                'last_name' => '山田',
                'first_name' => '花子',
                'last_name_kana' => 'ヤマダ',
                'first_name_kana' => 'ハナコ',
                'birth_date' => Carbon::create(1985, 5, 5),
                'gender' => '女性',
                'blood_type' => 'O',
                'rh_factor' => '-',
                'height' => 160,
                'weight' => 55,
                'bmi' => 21.48,
                'temperature' => 36.2,
                'next_hospital_visit' => Carbon::now()->addMonths(6),
                'current_medication' => 'ビタミンサプリメント',
                'past_medication' => '胃薬',
                'current_condition' => '良好',
                'preventive_care_record' => '6ヶ月ごとの歯科検診',
                'icon' => 'default_icon_female.png',
            ],
        ];

        foreach ($familyMembers as $member) {
            FamilyMember::create($member);
        }
    }
}
