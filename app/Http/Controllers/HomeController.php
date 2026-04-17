<?php

namespace App\Http\Controllers;

use App\Models\profiles;
use App\Models\skill;
use App\Models\experience;
use App\Models\project;
use App\Models\contacts;

class HomeController extends Controller
{
    public function index()
    {
        $profile = profiles::first();
        $skills = skill::all();
        $experiences = experience::all();
        $projects = project::all();
        $contacts = contacts::first();

        return view('home', compact(
            'profile',
            'skills',
            'experiences',
            'projects',
            'contacts'
        ));
    }
}