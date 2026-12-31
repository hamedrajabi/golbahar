<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGolbaharTables extends Migration
{
    /**
     * Create all site tables matching the golbahar database dump.
     */
    public function up()
    {
        Schema::create('basevalues', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->tinyIncrements('id');
            $table->string('title', 500);
            $table->string('image_name', 50);
            $table->string('address', 300)->default('');
            $table->string('tel', 100)->default('');
            $table->string('email', 100)->default('');
        });

        Schema::create('mainpage_header', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id')->primary()->default(1);
            $table->string('header_1', 200)->nullable();
            $table->string('p_1', 200)->nullable();
            $table->string('btn_1', 200)->nullable();
            $table->string('btn_2', 200)->nullable();
            $table->string('main_page_image', 200)->nullable();
        });

        Schema::create('tblrole', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->tinyIncrements('id');
            $table->string('title', 50);
        });

        Schema::create('users', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('username', 50);
            $table->string('pass', 400);
            $table->tinyInteger('role_id')->default(0);
            $table->boolean('state')->default(false);
            $table->string('createdate', 10)->default('');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('title', 200);
            $table->string('description', 5000);
            $table->string('image_name', 50);
            $table->string('image_other', 400)->default('[]');
            $table->string('banner_image', 100)->nullable();
            $table->boolean('state')->default(true);
            $table->integer('order_id')->default(1);
            $table->datetime('created_at');
            $table->datetime('updated_at');
        });

        Schema::create('tblbanner', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->integer('product_id')->default(0);
            $table->string('image', 50)->default('');
        });

        Schema::create('sliders', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('title', 100);
            $table->string('image_name', 50);
            $table->string('link', 300)->default('');
        });

        Schema::create('aboutme', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('img', 50);
            $table->longText('rights');
            $table->longText('lefts');
        });

        Schema::create('social_responsibility', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('h2', 200);
            $table->string('p', 3000);
            $table->string('img', 50);
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('title', 200);
            $table->integer('teacher_id')->default(0);
            $table->string('image', 50);
            $table->integer('category_id')->default(0);
            $table->mediumText('body');
            $table->string('key_word', 800)->default('');
            $table->integer('seen')->default(0);
            $table->char('fa_date', 10);
        });

        Schema::create('article_comment', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->integer('article_id');
            $table->string('name', 100);
            $table->string('body', 2000);
            $table->char('fa_date', 10);
            $table->boolean('active')->default(false);
            $table->boolean('deleted')->default(false);
        });

        Schema::create('contact_us', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('name', 100);
            $table->string('email', 50);
            $table->string('title', 400);
            $table->string('body', 1400);
            $table->char('fa_date', 10);
            $table->boolean('isread')->default(false);
        });

        Schema::create('tblsite_user', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->bigIncrements('id');
            $table->string('user_id', 50);
            $table->char('mobile_number', 10)->nullable();
            $table->string('register_code', 50)->default('');
            $table->boolean('code_use')->default(false);
            $table->string('validation_code', 50)->default('');
            $table->boolean('validation_use')->default(false);
            $table->string('ref_link', 150)->default('');
            $table->string('google_id', 50)->nullable();
            $table->string('username', 200)->nullable();
            $table->string('firstname', 200)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('avatar', 400)->nullable();
            $table->string('create_date', 10);
            $table->string('like_str', 5000)->default('[]');
            $table->string('ip', 30);
        });
    }

    public function down()
    {
        foreach ([
            'tblsite_user', 'contact_us', 'article_comment', 'articles',
            'social_responsibility', 'aboutme', 'sliders', 'tblbanner',
            'products', 'users', 'tblrole', 'mainpage_header', 'basevalues',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
}
