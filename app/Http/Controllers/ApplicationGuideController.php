<?php

namespace App\Http\Controllers;

use App\Support\Module;
use Illuminate\Routing\Controller;

class ApplicationGuideController extends Controller
{
    public function index()
    {
        return view('guide.overview', $this->data());
    }

    public function steps()
    {
        return view('guide.steps', $this->data());
    }

    public function mobile()
    {
        return view('guide.mobile', $this->data());
    }

    private function data(): array
    {
        return [
            'guide' => config('guide'),
            'moduleKey' => 'guide',
            'module' => Module::module('guide'),
        ];
    }
}
