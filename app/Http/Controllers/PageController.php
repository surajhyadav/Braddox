<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Home()
    {
        return view('pages/home');
    }

    public function about()
    {
        return view('pages/about');
    }


    public function jobs()
    {
        return view('pages/jobs');
    }

    public function clients()
    {
        return view('pages/clients');
    }

    public function services()
    {
        return view('pages/services');
    }

    public function recruitment()
    {
        return view('pages/recruitment');
    }

    public function placement()
    {
        return view('pages/placement');
    }

    public function outsource()
    {
        return view('pages/outsource');
    }

    public function payroll()
    {
        return view('pages/payroll');
    }

    public function chatsupport()
    {
        return view('pages/chatsupport');
    }

    

    public function study()
    {
        return view('pages/study');
    }

    public function contact()
    {
        return view('pages/contact');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
