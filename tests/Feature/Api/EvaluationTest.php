<?php

namespace Tests\Feature\Api;

use App\Models\Evaluation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Str;
use Tests\TestCase;

class EvaluationTest extends TestCase
{

    /**
     * @return void
     */
    public function test_get_evaluations_empty(): void
    {
        $fakeCompany = '/evaluations/fake-company';

        $response = $this->getJson($fakeCompany);

        $response->dump();

        $response->assertStatus(200)->assertJsonCount(0, 'data');
    }


    /**
     * @return void
     */
    public function test_get_evaluations_company(): void
    {

        $company = (string) Str::uuid();

        Evaluation::factory()->count(3)->create([
            'company' => $company
        ]);

        $response = $this->getJson("/evaluations/{$company}");

        $response->dump();

        $response->assertStatus(200)->assertJsonCount(3, 'data');
    }

    /**
     * @return void
     */
    public function test_error_store_evaluation(): void
    {

        $company = 'fake-company';

        $response = $this->postJson("/evaluations/{$company}", []);

        $response->assertStatus(422);
    }

    /**
     * @return void
     */
    public function test__store_evaluation(): void
    {

        $company = 'fake-company';

        $data = [
            'company' => (string) Str::uuid(),
            'comment' => 'Novo Comentário Daora!',
            'stars' => 4,
        ];

        $response = $this->postJson("/evaluations/{$company}", $data);

        $response->assertStatus(404);
    }
}
