<?php

use Faker\Factory;
use Froiden\RestAPI\Tests\Models\DummyComment;
use Froiden\RestAPI\Tests\Models\DummyPost;
use Froiden\RestAPI\Tests\Models\DummyUser;
use Froiden\RestAPI\Tests\TestCase;

class DummyUserTest extends TestCase
{
    /**
     * Test User Index Page.
     *
     * @return void
     */
    public function test_user_index()
    {
        // Send Simple Index Request
        $response = $this->call('GET', '/dummyUser');

        $this->assertEquals(200, $response->status());
    }

    public function test_user_index_with_fields()
    {
        $response = $this->call('GET', '/dummyUser',
            [
                'fields' => 'id,name,email,age',
            ]);

        $this->assertEquals(200, $response->status());
    }

    public function test_one_to_one_relation_with_fields_parameter()
    {

        $response = $this->call('GET', '/dummyUser',
            [
                'fields' => 'id,name,email,phone',
            ]);
        $responseContent = json_decode($response->getContent(), true);
        $this->assertNotNull($responseContent['data']['0']['phone']);
        $this->assertEquals(200, $response->status());
    }

    public function test_one_to_many_relation_with_fields_parameter()
    {
        // Get Data With Related Post
        $response = $this->call('GET', '/dummyUser',
            [
                'fields' => 'id,name,email,posts',
            ]);
        $responseContent = json_decode($response->getContent(), true);
        $this->assertNotEmpty($responseContent['data']['0']['posts']);
        $this->assertEquals(200, $response->status());

        // Get Data With User Comments on Post
        $response = $this->call('GET', '/dummyUser',
            [
                'fields' => 'id,name,email,comments',
            ]);
        $responseContent = json_decode($response->getContent(), true);
        $this->assertNotEmpty($responseContent['data']['0']['comments']);
        $this->assertEquals(200, $response->status());

    }

    public function test_user_index_with_filters()
    {
        $createFactory = Illuminate\Database\Eloquent\Factory::construct(Factory::create(),
            base_path().'/laravel-rest-api/tests/Factories');

        $userId = $createFactory->of(DummyUser::class)->create();

        // Use "filters" to modify The result
        $response = $this->call('GET', '/dummyUser',
            [
                'filters' => 'age lt 7',
            ]);
        $this->assertEquals(200, $response->status());

        // With 'lk' operator
        $response = $this->call('GET', '/dummyUser',
            [
                'fields' => 'id,name',
                'filters' => 'name lk "%'.$userId->name.'%"',
            ]);
        $this->assertEquals(200, $response->status());
    }

    public function test_user_index_with_limit()
    {
        // Use "Limit" to get required number of result
        $response = $this->call('GET', '/dummyUser',
            [
                'limit' => '5',
            ]);

        $this->assertEquals(200, $response->status());
    }

    public function test_user_index_withs_order_parameter()
    {
        // Define order of result
        $response = $this->call('GET', '/dummyUser',
            [
                'order' => 'id desc',
            ]);

        $this->assertEquals(200, $response->status());

        $response = $this->call('GET', '/dummyUser',
            [
                'order' => 'id asc',
            ]);

        $this->assertEquals(200, $response->status());

    }

    public function test_user_show_function()
    {
        $user = DummyUser::all()->random();
        $response = $this->call('GET', '/dummyUser/'.$user->id);

        $this->assertEquals(200, $response->status());
    }

    public function test_show_comments_by_user_relations_endpoint()
    {
        $user = DummyUser::all()->random();

        $post = DummyPost::all()->random();

        $createFactory = Illuminate\Database\Eloquent\Factory::construct(Factory::create(),
            base_path().'/laravel-rest-api/tests/Factories');

        $comment = $createFactory->of(DummyComment::class)->create([
            'comment' => 'Dummy Comments',
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
        $response = $this->call('GET', '/dummyUser/'.$user->id.'/comments');

        $responseContent = json_decode($response->getContent(), true);

        $this->assertNotEmpty($responseContent['data']);

        $this->assertEquals(200, $response->status());
    }

    public function test_show_posts_by_user_relations_endpoint()
    {
        // region Insert Dummy Data
        $user = DummyUser::all()->random();

        $createFactory = Illuminate\Database\Eloquent\Factory::construct(Factory::create(),
            base_path().'/laravel-rest-api/tests/Factories');

        $createFactory->of(DummyPost::class)->create([
            'post' => 'dummy POst',
            'user_id' => $user->id,
        ]);

        // endregion

        $response = $this->call('GET', '/dummyUser/'.$user->id.'/posts');

        $responseContent = json_decode($response->getContent(), true);

        $this->assertNotEmpty($responseContent['data']);

        $this->assertEquals(200, $response->status());
    }

    public function test_user_store()
    {
        $response = $this->call('POST', '/dummyUser',
            [
                'name' => 'Dummy User',
                'email' => 'dummy@test.com',
                'age' => 25,
            ]);
        $this->assertEquals(200, $response->status());

    }

    public function test_user_update()
    {
        $user = DummyUser::all()->random();

        $response = $this->call('PUT', '/dummyUser/'.$user->id,
            [
                'name' => 'Dummy1 User',
                'email' => 'dummy2@test.com',
                'age' => 25,
            ]);
        $this->assertEquals(200, $response->status());
    }

    /**
     * Test User Delete  Function.
     *
     * @return void
     */
    public function test_user_delete()
    {
        $user = DummyUser::all()->random();

        $response = $this->call('DELETE', '/dummyUser/'.$user->id);

        $this->assertEquals(200, $response->status());
    }
}
