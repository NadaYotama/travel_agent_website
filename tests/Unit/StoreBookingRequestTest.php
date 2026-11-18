<?php

namespace Tests\Unit;

use App\Http\Requests\User\StoreBookingRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreBookingRequestTest extends TestCase
{
    public function test_participant_phone_rejects_non_numeric_characters(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            ['participants' => [['name' => 'Test Participant', 'id_number' => '123456', 'phone' => '+62abc-123']]],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'Nomor telepon peserta hanya boleh berisi angka.',
            $validator->errors()->first('participants.0.phone')
        );
    }

    public function test_participant_phone_accepts_digits(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            ['participants' => [['name' => 'Test Participant', 'id_number' => '123456', 'phone' => '08123456789']]],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertFalse($validator->fails());
    }

    public function test_participant_id_number_rejects_non_numeric_characters(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            ['participants' => [['name' => 'Test Participant', 'id_number' => 'ID-ABC123', 'phone' => '08123456789']]],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'Nomor identitas peserta hanya boleh berisi angka.',
            $validator->errors()->first('participants.0.id_number')
        );
    }

    public function test_participant_id_number_accepts_digits(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            ['participants' => [['name' => 'Test Participant', 'id_number' => '123456789012', 'phone' => '08123456789']]],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertFalse($validator->fails());
    }

    public function test_booking_requires_name_id_number_and_phone_for_each_participant(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            ['participants' => [['name' => 'Test Participant']]],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'Nomor identitas setiap peserta wajib diisi.',
            $validator->errors()->first('participants.0.id_number')
        );
        $this->assertSame(
            'Nomor telepon setiap peserta wajib diisi.',
            $validator->errors()->first('participants.0.phone')
        );
    }
}
