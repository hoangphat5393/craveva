<?php

use Faker\Factory;
use Faker\Generator;
use Froiden\RestAPI\Tests\Models\DummyComment;
use Froiden\RestAPI\Tests\Models\DummyPhone;
use Froiden\RestAPI\Tests\Models\DummyPost;
use Froiden\RestAPI\Tests\Models\DummyUser;

$factory->define(
    DummyUser::class,
    function (Generator $faker) {
        return [
            'name' => $faker->name,
            'email' => $faker->email,
            'age' => $faker->randomDigitNotNull,

        ];
    }
);

$factory->define(
    DummyPhone::class,
    function (Generator $faker) {

        return [
            'name' => $faker->name,
            'modal_no' => $faker->swiftBicNumber,
            'user_id' => DummyUser::all()->random()->id,
        ];
    }
);

$factory->define(DummyPost::class,
    function (Generator $faker) {
        $createFactory = Illuminate\Database\Eloquent\Factory::construct(Factory::create(),
            base_path().'/laravel-rest-api/tests/Factories');

        return [
            'post' => $faker->company,
            'user_id' => DummyUser::all()->random()->id,
        ];
    }
);

$factory->define(DummyComment::class,
    function (Generator $faker) {
        $createFactory = Illuminate\Database\Eloquent\Factory::construct(Factory::create(),
            base_path().'/laravel-rest-api/tests/Factories');

        return [
            'comment' => $faker->text,
            'user_id' => DummyUser::all()->random()->id,
            'post_id' => DummyPost::all()->random()->id,
        ];
    }
);
