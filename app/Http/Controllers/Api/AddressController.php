<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreAddressRequest;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        return $this->success($request->user()->addresses()->latest()->get());
    }

    public function store(StoreAddressRequest $request)
    {
        $data = $request->validated();
        if (! empty($data['is_default'])) {
            $request->user()->addresses()->update(['is_default' => false]);
        }
        $address = $request->user()->addresses()->create($data);
        return $this->success($address, 'Address created', 201);
    }

    public function update(StoreAddressRequest $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $data = $request->validated();
        if (! empty($data['is_default'])) {
            $request->user()->addresses()->update(['is_default' => false]);
        }
        $address->update($data);
        return $this->success($address, 'Address updated');
    }

    public function destroy(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $address->delete();
        return $this->success(null, 'Address deleted');
    }
}
