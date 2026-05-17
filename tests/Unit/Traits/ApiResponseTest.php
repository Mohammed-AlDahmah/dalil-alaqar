<?php

namespace Tests\Unit\Traits;

use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class ApiResponseTest extends TestCase
{
    use ApiResponse;

    public function test_success_response_returns_correct_structure(): void
    {
        $response = $this->successResponse(['id' => 1, 'name' => 'Test'], 'تمت العملية بنجاح');

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());

        $data = $response->getData(true);
        $this->assertTrue($data['success']);
        $this->assertEquals('تمت العملية بنجاح', $data['message']);
        $this->assertEquals(['id' => 1, 'name' => 'Test'], $data['data']);
    }

    public function test_success_response_with_custom_status_code(): void
    {
        $response = $this->successResponse(['id' => 1], 'تم الإنشاء بنجاح', 201);

        $this->assertEquals(201, $response->getStatusCode());
        $data = $response->getData(true);
        $this->assertTrue($data['success']);
    }

    public function test_success_response_with_null_data(): void
    {
        $response = $this->successResponse(null, 'تمت العملية بنجاح');

        $data = $response->getData(true);
        $this->assertTrue($data['success']);
        $this->assertNull($data['data']);
    }

    public function test_success_response_with_empty_message(): void
    {
        $response = $this->successResponse(['key' => 'value']);

        $data = $response->getData(true);
        $this->assertTrue($data['success']);
        $this->assertEquals('', $data['message']);
    }

    public function test_error_response_returns_correct_structure(): void
    {
        $response = $this->errorResponse('حدث خطأ في الخادم', 500);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(500, $response->getStatusCode());

        $data = $response->getData(true);
        $this->assertFalse($data['success']);
        $this->assertEquals('حدث خطأ في الخادم', $data['message']);
        $this->assertArrayNotHasKey('errors', $data);
    }

    public function test_error_response_with_errors_array(): void
    {
        $errors = ['email' => ['البريد الإلكتروني مطلوب']];
        $response = $this->errorResponse('بيانات غير صالحة', 422, $errors);

        $this->assertEquals(422, $response->getStatusCode());

        $data = $response->getData(true);
        $this->assertFalse($data['success']);
        $this->assertEquals('بيانات غير صالحة', $data['message']);
        $this->assertArrayHasKey('errors', $data);
        $this->assertEquals($errors, $data['errors']);
    }

    public function test_error_response_excludes_errors_key_when_empty(): void
    {
        $response = $this->errorResponse('غير مصرح', 403, []);

        $data = $response->getData(true);
        $this->assertArrayNotHasKey('errors', $data);
    }

    public function test_error_response_default_code_is_400(): void
    {
        $response = $this->errorResponse('طلب غير صالح');

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_paginated_response_returns_correct_structure(): void
    {
        $items = [
            ['id' => 1, 'name' => 'عقار 1'],
            ['id' => 2, 'name' => 'عقار 2'],
        ];

        $paginator = new LengthAwarePaginator(
            items: $items,
            total: 10,
            perPage: 2,
            currentPage: 1
        );

        $response = $this->paginatedResponse($paginator, 'تم جلب البيانات');

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());

        $data = $response->getData(true);
        $this->assertTrue($data['success']);
        $this->assertEquals('تم جلب البيانات', $data['message']);
        $this->assertCount(2, $data['data']);
        $this->assertArrayHasKey('meta', $data);
        $this->assertEquals(1, $data['meta']['current_page']);
        $this->assertEquals(5, $data['meta']['last_page']);
        $this->assertEquals(2, $data['meta']['per_page']);
        $this->assertEquals(10, $data['meta']['total']);
    }

    public function test_paginated_response_with_empty_message(): void
    {
        $paginator = new LengthAwarePaginator(
            items: [],
            total: 0,
            perPage: 15,
            currentPage: 1
        );

        $response = $this->paginatedResponse($paginator);

        $data = $response->getData(true);
        $this->assertTrue($data['success']);
        $this->assertEquals('', $data['message']);
        $this->assertEmpty($data['data']);
        $this->assertEquals(0, $data['meta']['total']);
    }
}
