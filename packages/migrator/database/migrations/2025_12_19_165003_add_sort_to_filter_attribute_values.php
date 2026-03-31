<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $attrsSort = [
            '01978ca0-a552-714a-8de4-964d56a0c2f5' => 10,
            '01979c2f-b66b-710a-91c1-9ddab8280795' => 20,
            '01979c2c-af34-725f-ad06-6f8df1f1ad37' => 30,
            '0197ac2e-b0e3-71c3-8833-08fe511fe1c5' => 40,
            '0197a13d-612d-7033-b08b-13abee015ec0' => 50,
        ];

        foreach ($attrsSort as $id => $sort) {
            DB::table('attributes')
                ->where('id', $id)
                ->update(['sort' => $sort]);
        }

        $attrValuesSort = [
            '01978ca4-c31c-712e-8f84-e1c8e6181a9b' => 10,
            '01978ca4-e9a1-7385-9b66-c284dc009eda' => 20,
            '01978ca5-0bb5-73b7-8b0a-27cfebccd9fe' => 30,
            '01978ca5-2bb9-71ee-b83f-980e9a507a8f' => 40,
            '01978ca5-83ba-7200-baf4-1672c3e045e0' => 50,
            '01978ca5-a8a6-71c5-bf5b-c29dc757be46' => 60,
            '01978ca6-1bef-7320-bbf6-9443b25566cb' => 70,
            '01978ca3-5cd1-710a-a743-8c9cb41aa7c7' => 80,
            '01978ca3-9af3-7068-8f93-3af19fc936c1' => 90,
            '01978ca3-c636-7303-ae01-b1bc80a791d3' => 100,
        ];

        foreach ($attrValuesSort as $id => $sort) {
            DB::table('attribute_values')
                ->where('id', $id)
                ->update(['sort' => $sort]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
