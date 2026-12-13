<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $r)
    {
        return Service::when(
            $r->attributes->get('actor')['role'] !== 'admin',
            fn($q) => $q->where('is_active', true)
        )->get();
    }

    public function store(Request $r)
    {
        $this->admin($r);

        return response()->json(
            Service::create($r->validate($this->rules())),
            201
        );
    }

    public function update(Request $r, Service $service)
    {
        $this->admin($r);

        $service->update(
            $r->validate($this->rules(true))
        );

        return $service;
    }

    public function destroy(Request $r, Service $service)
    {
        $this->admin($r);

        $service->update(['is_active' => false]);

        return response()->noContent();
    }

    private function admin($r)
    {
        abort_unless(
            $r->attributes->get('actor')['role'] === 'admin',
            403
        );
    }

    private function rules($partial = false)
    {
        $req = $partial
            ? ['sometimes', 'required']
            : ['required'];

        return [
            'name' => [...$req, 'string', 'max:255'],
            'price' => [...$req, 'numeric', 'min:0', 'max:99999999.99'],
            'duration_minutes' => [...$req, 'integer', 'min:1', 'max:540'],
            'is_active' => ['sometimes', 'boolean']
        ];
    }
}
