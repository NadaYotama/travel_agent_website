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
            ['participants' => [['name' => 'Test Participant', 'id_number' => '1234567890123456', 'phone' => '+62abc-1234']], 'pickup_address' => 'Jl. Merdeka No. 1'],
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
            ['participants' => [['name' => 'Test Participant', 'id_number' => '1234567890123456', 'phone' => '08123456789']], 'pickup_address' => 'Jl. Merdeka No. 1'],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertFalse($validator->fails());
    }

    public function test_participant_phone_must_contain_between_eleven_and_thirteen_digits(): void
    {
        $request = new StoreBookingRequest;
        foreach (['0812345678', '08123456789012'] as $phone) {
            $validator = Validator::make(
                ['participants' => [['name' => 'Test Participant', 'id_number' => '1234567890123456', 'phone' => $phone]], 'pickup_address' => 'Jl. Merdeka No. 1'],
                $request->rules(),
                $request->messages(),
                $request->attributes()
            );

            $this->assertTrue($validator->fails());
            $this->assertSame(
                'Nomor telepon peserta harus terdiri dari 11 sampai 13 angka.',
                $validator->errors()->first('participants.0.phone')
            );
        }
    }

    public function test_participant_id_number_rejects_non_numeric_characters(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            ['participants' => [['name' => 'Test Participant', 'id_number' => 'ID-ABCDEFGHIJKLM', 'phone' => '08123456789']], 'pickup_address' => 'Jl. Merdeka No. 1'],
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
            ['participants' => [['name' => 'Test Participant', 'id_number' => '1234567890123456', 'phone' => '08123456789']], 'pickup_address' => 'Jl. Merdeka No. 1'],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertFalse($validator->fails());
    }

    public function test_participant_id_number_must_contain_exactly_sixteen_digits(): void
    {
        $request = new StoreBookingRequest;
        foreach (['123456789012345', '12345678901234567'] as $idNumber) {
            $validator = Validator::make(
                ['participants' => [['name' => 'Test Participant', 'id_number' => $idNumber, 'phone' => '08123456789']], 'pickup_address' => 'Jl. Merdeka No. 1'],
                $request->rules(),
                $request->messages(),
                $request->attributes()
            );

            $this->assertSame(
                'Nomor identitas peserta harus terdiri dari 16 angka.',
                $validator->errors()->first('participants.0.id_number')
            );
        }
    }

    public function test_booking_requires_name_id_number_and_phone_for_each_participant(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            ['participants' => [['name' => 'Test Participant']], 'pickup_address' => 'Jl. Merdeka No. 1'],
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

    public function test_booking_requires_a_pickup_address(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            [
                'participants' => [['name' => 'Test Participant', 'id_number' => '1234567890123456', 'phone' => '08123456789']],
            ],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertTrue($validator->fails());
        $this->assertSame('Alamat penjemputan wajib diisi.', $validator->errors()->first('pickup_address'));
    }

    public function test_booking_accepts_a_pickup_address_with_participant_data(): void
    {
        $request = new StoreBookingRequest;
        $validator = Validator::make(
            [
                'participants' => [['name' => 'Test Participant', 'id_number' => '1234567890123456', 'phone' => '08123456789']],
                'pickup_address' => 'Jl. Merdeka No. 1, dekat halte utama',
            ],
            $request->rules(),
            $request->messages(),
            $request->attributes()
        );

        $this->assertFalse($validator->fails());
    }
}
