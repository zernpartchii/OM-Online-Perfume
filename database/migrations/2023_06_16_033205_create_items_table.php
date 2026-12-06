<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item');
            $table->text('description');
            $table->string('image');
            $table->integer('qty');
            $table->decimal('price', 8, 2);
            $table->timestamps();
        });

        DB::table('items')->insert([
            [
                'id' => 1,
                'item' => 'Red Rose',
                'description' => 'Female Perfume',
                'image' => 'storage/images/1741779904.jpeg',
                'qty' => 20,
                'price' => 1750,
            ],
            [
                'id' => 2,
                'item' => 'Black Rose',
                'description' => 'Male Perfume',
                'image' => 'storage/images/1741779923.jpeg',
                'qty' => 15,
                'price' => 1850,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('items');
    }
}
